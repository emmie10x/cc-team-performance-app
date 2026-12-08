<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicationRulesController extends Controller
{
    private const TABLE = 'application_rule_versions';

    public function index(): View
    {
        $version = $this->currentVersion();
        abort_if(!$version, 503, 'Application Rules have not been initialized. Please run the supplied SQL setup script.');

        return view('application-rules.show', [
            'version' => $version,
            'document' => $this->documentContent($version),
            'canManage' => $this->canManage(auth()->user()),
            'isCurrent' => true,
        ]);
    }

    public function history(): View
    {
        $versions = DB::table(self::TABLE)
            ->leftJoin('users', 'users.id', '=', self::TABLE . '.published_by')
            ->select(self::TABLE . '.*', 'users.name as publisher_name')
            ->orderByDesc(self::TABLE . '.version_number')
            ->get();

        return view('application-rules.history', [
            'versions' => $versions,
            'canManage' => $this->canManage(auth()->user()),
        ]);
    }

    public function showVersion(int $version): View
    {
        $record = $this->versionQuery()->where('application_rule_versions.version_number', $version)->first();
        abort_if(!$record, 404);

        return view('application-rules.show', [
            'version' => $record,
            'document' => $this->documentContent($record),
            'canManage' => $this->canManage(auth()->user()),
            'isCurrent' => (bool) $record->is_current,
        ]);
    }

    public function edit(): View
    {
        $version = $this->currentVersion();
        abort_if(!$version, 503, 'Application Rules have not been initialized. Please run the supplied SQL setup script.');

        return view('application-rules.edit', [
            'version' => $version,
            'document' => $this->documentContent($version),
        ]);
    }

    public function publish(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'intro' => ['required', 'string', 'max:3000'],
            'definitions' => ['required', 'array', 'min:1', 'max:20'],
            'definitions.*.term' => ['required', 'string', 'max:120'],
            'definitions.*.definition' => ['required', 'string', 'max:1500'],
            'rules' => ['required', 'array', 'min:1', 'max:20'],
            'rules.*.heading' => ['required', 'string', 'max:255'],
            'rules.*.body' => ['required', 'string', 'max:12000', 'regex:/\S/'],
            'change_summary' => ['nullable', 'string', 'max:500'],
        ]);

        $definitions = collect($validated['definitions'])->map(fn (array $row) => [
            'term' => trim($row['term']),
            'definition' => trim($row['definition']),
        ])->values()->all();

        $rules = collect($validated['rules'])->map(function (array $row, int $index) {
            $bullets = collect(preg_split('/\r\n|\r|\n/', $row['body']) ?: [])
                ->map(fn ($line) => trim($line))
                ->filter(fn ($line) => $line !== '')
                ->values()
                ->all();

            if ($bullets === []) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    "rules.{$index}.body" => 'Enter at least one bullet point for this rule.',
                ]);
            }

            return [
                'heading' => trim($row['heading']),
                'bullets' => $bullets,
            ];
        })->values()->all();

        $newVersion = DB::transaction(function () use ($validated, $definitions, $rules) {
            // Lock the currently published row before choosing a new version number.
            DB::table(self::TABLE)->where('is_current', 1)->lockForUpdate()->first();
            $nextVersion = ((int) DB::table(self::TABLE)->max('version_number')) + 1;

            DB::table(self::TABLE)->where('is_current', 1)->update([
                'is_current' => 0,
                'updated_at' => now(),
            ]);

            DB::table(self::TABLE)->insert([
                'version_number' => $nextVersion,
                'title' => trim($validated['title']),
                'subtitle' => trim((string) ($validated['subtitle'] ?? '')),
                'intro' => trim($validated['intro']),
                'definitions_json' => json_encode($definitions, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'rules_json' => json_encode($rules, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                'change_summary' => trim((string) ($validated['change_summary'] ?? '')) ?: 'Updated application assignment rules',
                'source_pdf_path' => 'documents/application-assignment-rules-original.pdf',
                'published_by' => auth()->id(),
                'published_at' => now(),
                'is_current' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $nextVersion;
        });

        return redirect()
            ->route('application-rules.index')
            ->with('success', "Application Rules version {$newVersion} has been published.");
    }

    public function restore(int $version): RedirectResponse
    {
        $source = DB::table(self::TABLE)
            ->where('version_number', $version)
            ->first();
        abort_if(!$source, 404);

        $newVersion = DB::transaction(function () use ($source, $version) {
            // Lock the currently published row before choosing a new version number.
            DB::table(self::TABLE)->where('is_current', 1)->lockForUpdate()->first();
            $nextVersion = ((int) DB::table(self::TABLE)->max('version_number')) + 1;

            DB::table(self::TABLE)->where('is_current', 1)->update([
                'is_current' => 0,
                'updated_at' => now(),
            ]);

            DB::table(self::TABLE)->insert([
                'version_number' => $nextVersion,
                'title' => $source->title,
                'subtitle' => $source->subtitle,
                'intro' => $source->intro,
                'definitions_json' => $source->definitions_json,
                'rules_json' => $source->rules_json,
                'change_summary' => "Restored from version {$version}",
                'source_pdf_path' => $source->source_pdf_path ?: 'documents/application-assignment-rules-original.pdf',
                'published_by' => auth()->id(),
                'published_at' => now(),
                'is_current' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $nextVersion;
        });

        return redirect()
            ->route('application-rules.index')
            ->with('success', "Version {$version} has been restored as new version {$newVersion}.");
    }

    private function currentVersion(): ?object
    {
        return $this->versionQuery()
            ->where('application_rule_versions.is_current', 1)
            ->orderByDesc('application_rule_versions.version_number')
            ->first()
            ?? $this->versionQuery()->orderByDesc('application_rule_versions.version_number')->first();
    }

    private function versionQuery()
    {
        return DB::table(self::TABLE)
            ->leftJoin('users', 'users.id', '=', self::TABLE . '.published_by')
            ->select(self::TABLE . '.*', 'users.name as publisher_name');
    }

    private function documentContent(object $version): array
    {
        $definitions = json_decode((string) $version->definitions_json, true);
        $rules = json_decode((string) $version->rules_json, true);

        return [
            'title' => $version->title,
            'subtitle' => $version->subtitle,
            'intro' => $version->intro,
            'definitions' => is_array($definitions) ? $definitions : [],
            'rules' => is_array($rules) ? $rules : [],
        ];
    }

    private function canManage($user): bool
    {
        if (!$user) {
            return false;
        }

        $role = $user->role;
        $roleValue = is_object($role) && property_exists($role, 'value') ? $role->value : (string) $role;

        return in_array($roleValue, ['super_admin', 'mis'], true);
    }
}
