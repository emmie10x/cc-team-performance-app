<?php

namespace App\Imports;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\PerformanceTarget;
use App\Models\PerformanceTargetRevision;
use App\Models\Team;
use App\Models\User;
use App\Services\AccessPermissionService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\ToCollection;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class BulkCounsellorImport implements Import, ToCollection
{
    protected AcademicYear $academicYear;

    protected int $userId;
    
    protected string $mode;

    protected array $expectedHeaders = [
        'Counsellor Name',
        'Agency Name',
        'DOJ',
        'Email ID',
        'Acknowledgment',
        'CC Team',
        'Password',
        'October',
        'November',
        'December',
        'January',
        'February',
        'March',
        'April',
        'May',
        'June',
        'July',
        'August',
        'September',
    ];

    protected array $summary = [
        'rows' => 0,
        'counsellors_created' => 0,
        'counsellors_updated' => 0,
        'users_created' => 0,
        'passwords_updated' => 0,
        'targets_created' => 0,
        'targets_updated' => 0,
        'targets_unchanged' => 0,
    ];

    protected array $errors = [];
    
    protected array $generatedCredentials = [];

    /**
     * Month columns map to the 12-month academic-year cycle.
     */
    protected array $monthColumns = [
        7 => 'October',
        8 => 'November',
        9 => 'December',
        10 => 'January',
        11 => 'February',
        12 => 'March',
        13 => 'April',
        14 => 'May',
        15 => 'June',
        16 => 'July',
        17 => 'August',
        18 => 'September',
    ];

    public function __construct(
    AcademicYear $academicYear,
    int $userId,
    string $mode = 'full'
) {
    $this->academicYear = $academicYear;
    $this->userId = $userId;
    $this->mode = $mode;
}

    public function collection(Collection $rows): void
    {
        if ($rows->isEmpty()) {
            throw new \RuntimeException(
                'The uploaded Excel file is empty.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Read and validate headers
        |--------------------------------------------------------------------------
        */

        $headerRow = $rows->first();

        if (! $headerRow instanceof Collection) {
            $headerRow = collect($headerRow);
        }

        $actualHeaders = [];

        foreach ($this->expectedHeaders as $index => $expectedHeader) {
            $actualHeader = trim(
                (string) $headerRow->get($index)
            );

            $actualHeaders[] = $actualHeader;

            if (
                strtolower($actualHeader)
                !==
                strtolower($expectedHeader)
            ) {
                throw new \RuntimeException(
                    'Invalid Excel format: column ' .
                    ($index + 1) .
                    " must be '{$expectedHeader}', " .
                    "but found '" .
                    ($actualHeader ?: 'blank') .
                    "'."
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Prepare rows before writing anything
        |--------------------------------------------------------------------------
        |
        | This is important:
        | We validate the complete workbook first.
        | Only after every row is valid do we write to the database.
        |
        */

        $preparedRows = collect();

        $seenEmails = [];

        foreach ($rows->skip(1) as $index => $row) {
            if (! $row instanceof Collection) {
                $row = collect($row);
            }

            $excelRow = $index + 2;

            if ($this->isBlankRow($row)) {
                continue;
            }

            try {
                $prepared = $this->prepareRow(
                    $row,
                    $excelRow,
                    $seenEmails
                );

                $preparedRows->push($prepared);

                if (! empty($prepared['email'])) {
                    $seenEmails[] = strtolower($prepared['email']);
                }
            } catch (\Throwable $e) {
                $this->errors[] = [
                    'row' => $excelRow,
                    'message' => $e->getMessage(),
                ];
            }
        }

        if ($preparedRows->isEmpty() && empty($this->errors)) {
            throw new \RuntimeException(
                'The uploaded Excel file does not contain any counsellor data.'
            );
        }

        if (! empty($this->errors)) {
            throw new \RuntimeException(
                $this->formatErrors()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Write to database
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($preparedRows) {
            foreach ($preparedRows as $row) {
                $this->saveCounsellorRow($row);
            }
        });

        $this->summary['rows'] =
            $preparedRows->count();
    }

    /**
     * Prepare one row and validate its values.
     */
    protected function prepareRow(
        Collection $row,
        int $excelRow,
        array $seenEmails
    ): array {
        $name = $this->cleanString(
            $row->get(0)
        );

        if (! $name) {
            throw new \RuntimeException(
                'Counsellor Name is required.'
            );
        }

        if (is_numeric($name)) {
            throw new \RuntimeException(
                'Counsellor Name cannot be a number.'
            );
        }

        $agencyName = $this->cleanString(
            $row->get(1)
        );

        $doj = $this->parseDate(
            $row->get(2)
        );

        $email = $this->cleanString(
            $row->get(3)
        );

        if (! $email) {
            throw new \RuntimeException(
                'Email ID is required because the bulk upload creates counsellor login accounts.'
            );
        }

        $email = strtolower($email);

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException(
                "Invalid email address '{$email}'."
            );
        }

        if (in_array($email, $seenEmails, true)) {
            throw new \RuntimeException(
                "Duplicate email '{$email}' appears more than once in this upload."
            );
        }

        $acknowledgment = $this->cleanString(
            $row->get(4)
        );

        $teamName = $this->cleanString(
            $row->get(5)
        );

        if (! $teamName) {
            throw new \RuntimeException(
                'CC Team is required.'
            );
        }

        $team = Team::query()
            ->where('is_active', true)
            ->whereRaw(
                'LOWER(name) = ?',
                [strtolower($teamName)]
            )
            ->first();

        if (! $team) {
            throw new \RuntimeException(
                "Active CC Team '{$teamName}' was not found."
            );
        }

        $password = $this->cleanString(
            $row->get(6)
        );

        // In Full mode, any supplied password must meet the minimum length.
        // This validation runs before the database transaction starts.
        if (
            $this->mode === 'full'
            && $password !== null
            && mb_strlen($password) < 8
        ) {
            throw new \RuntimeException(
                "Password for '{$email}' must be at least 8 characters."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Monthly targets
        |--------------------------------------------------------------------------
        */

        $targets = [];

        foreach ($this->monthColumns as $columnIndex => $monthLabel) {
            $rawTarget = $row->get($columnIndex);

            if (
                $rawTarget === null
                ||
                trim((string) $rawTarget) === ''
            ) {
                /*
                | Blank means:
                | do not create a target and do not change an existing target.
                */
                $targets[$monthLabel] = null;
                continue;
            }

            $value = str_replace(
                ',',
                '',
                trim((string) $rawTarget)
            );

            if (str_starts_with($value, '=')) {
                throw new \RuntimeException(
                    "{$monthLabel} target cannot be an Excel formula. Enter the calculated numeric value."
                );
            }

            if (! is_numeric($value)) {
                throw new \RuntimeException(
                    "{$monthLabel} target must be numeric."
                );
            }

            $target = (int) round((float) $value);

            if ($target < 0) {
                throw new \RuntimeException(
                    "{$monthLabel} target cannot be negative."
                );
            }

            $targets[$monthLabel] = $target;
        }

        return [
            'excel_row' => $excelRow,
            'name' => $name,
            'agency_name' => $agencyName,
            'doj' => $doj,
            'email' => $email,
            'acknowledgment' => $acknowledgment,
            'team' => $team,
            'password' => $password,
            'targets' => $targets,
        ];
    }

    /**
     * Save one validated counsellor row.
     */
   /**
 * Save one validated counsellor row.
 */
protected function saveCounsellorRow(array $row): void
{
    /** @var Team $team */
    $team = $row['team'];

    /*
    |--------------------------------------------------------------------------
    | Find counsellor
    |--------------------------------------------------------------------------
    |
    | Targets Only:
    |     Email is the ONLY identifier.
    |
    | Full mode:
    |     Email first, then name + team fallback.
    |
    */

    $counsellor = Counsellor::query()
        ->with('team')
        ->lockForUpdate()
        ->whereRaw(
            'LOWER(email) = ?',
            [strtolower($row['email'])]
        )
        ->first();

    if ($this->mode === 'targets_only') {

        /*
        |--------------------------------------------------------------------------
        | TARGETS ONLY
        |--------------------------------------------------------------------------
        */

        if (! $counsellor) {
            throw new \RuntimeException(
                "No counsellor was found with email '{$row['email']}'. " .
                'Targets Only mode cannot create a new counsellor.'
            );
        }

        if (! $counsellor->is_active) {
            throw new \RuntimeException(
                "Counsellor '{$counsellor->name}' is inactive."
            );
        }

        if ((int) $counsellor->team_id !== (int) $team->id) {
            throw new \RuntimeException(
                "Team mismatch for '{$counsellor->name}' ({$row['email']}). " .
                "Excel team is '{$team->name}', but the counsellor is currently " .
                "assigned to '" .
                ($counsellor->team?->name ?? 'No Team') .
                "'."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        |
        | Do not modify:
        | - counsellor profile
        | - team
        | - login
        | - password
        |
        | Only monthly targets will be processed below.
        |
        */

    } else {

        /*
        |--------------------------------------------------------------------------
        | FULL MODE
        |--------------------------------------------------------------------------
        */

        if (! $counsellor) {

            /*
            | Email did not find a counsellor.
            | Full mode may use name + team fallback.
            */

            $counsellor = Counsellor::query()
                ->with('team')
                ->lockForUpdate()
                ->where('name', $row['name'])
                ->where('team_id', $team->id)
                ->first();
        }

        $isNewCounsellor = ! $counsellor;

        /*
        |--------------------------------------------------------------------------
        | Counsellor create / existing status
        |--------------------------------------------------------------------------
        */

        if (! $counsellor) {

            $counsellor = new Counsellor();

            $counsellor->is_active = true;

            $this->summary['counsellors_created']++;

        } else {

            if (! $counsellor->is_active) {
                throw new \RuntimeException(
                    "Counsellor '{$counsellor->name}' is inactive. " .
                    'Activate the counsellor before using bulk upload.'
                );
            }

            $this->summary['counsellors_updated']++;
        }

        /*
        |--------------------------------------------------------------------------
        | Counsellor master data
        |--------------------------------------------------------------------------
        */

        $counsellor->name =
            $row['name'];

        $counsellor->agency_name =
            $row['agency_name'];

        $counsellor->doj =
            $row['doj'];

        $counsellor->email =
            $row['email'];

        $counsellor->acknowledgment =
            $row['acknowledgment'];

        $counsellor->team_id =
            $team->id;

        $counsellor->save();

        /*
        |--------------------------------------------------------------------------
        | Login account
        |--------------------------------------------------------------------------
        */

        $user = User::query()
            ->where('counsellor_id', $counsellor->id)
            ->first();

        $emailUser = User::query()
            ->where('email', $row['email'])
            ->first();

        if (
            $emailUser
            &&
            (! $user || $emailUser->id !== $user->id)
        ) {
            throw new \RuntimeException(
                "Email '{$row['email']}' is already used by another user account."
            );
        }

        if ($user) {

            /*
            | Existing login:
            | A blank Password cell preserves the current password.
            | A supplied Password cell replaces it with a Laravel hash.
            */

            $user->name =
                $row['name'];

            if ($row['password'] !== null) {
                $user->password = Hash::make($row['password']);
                $this->summary['passwords_updated']++;
            }

            $user->save();

        } else {

            /*
            |--------------------------------------------------------------------------
            | New login
            |--------------------------------------------------------------------------
            */

            $plainPassword =
                $row['password'];

            $wasGenerated = false;

            if (! $plainPassword) {

                $plainPassword =
                    $this->generateTemporaryPassword();

                $wasGenerated = true;
            }

            $user = User::create([
                'name' =>
                    $row['name'],

                'email' =>
                    $row['email'],

                'password' =>
                    Hash::make($plainPassword),

                'role' =>
                    'counsellor',

                'is_active' =>
                    true,

                'counsellor_id' =>
                    $counsellor->id,
            ]);

            app(AccessPermissionService::class)->syncDefaultFunctionalGroups($user, $this->userId);

            if ($wasGenerated) {

                $this->generatedCredentials[] = [
                    'name' =>
                        $row['name'],

                    'email' =>
                        $row['email'],

                    'password' =>
                        $plainPassword,
                ];
            }

            $this->summary['users_created']++;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Monthly targets
    |--------------------------------------------------------------------------
    */

    $academicMonths =
        $this->academicMonths();

    foreach ($row['targets'] as $monthLabel => $targetValue) {

        if ($targetValue === null) {
            continue;
        }

        $monthDate =
            $academicMonths[$monthLabel];

        $this->saveMonthlyTarget(
            $counsellor,
            $team,
            $monthDate,
            $targetValue
        );
    }
}

       

    /**
     * Save / revise one monthly counsellor target.
     */
    protected function saveMonthlyTarget(
        Counsellor $counsellor,
        Team $team,
        \Carbon\Carbon $monthDate,
        int $targetValue
    ): void {
        $target = PerformanceTarget::query()
            ->where('academic_year_id', $this->academicYear->id)
            ->where('counsellor_id', $counsellor->id)
            ->where('target_scope', 'monthly_counsellor')
            ->whereDate('target_month', $monthDate)
            ->first();

        if (! $target) {
            PerformanceTarget::create([
                'academic_year_id' => $this->academicYear->id,
                'team_id' => $team->id,
                'counsellor_id' => $counsellor->id,
                'target_scope' => 'monthly_counsellor',
                'target_month' => $monthDate,
                'target' => $targetValue,
                'status' => 'approved',
                'set_by' => $this->userId,
                'notes' => 'Bulk counsellor upload',
            ]);

            $this->summary['targets_created']++;

            return;
        }

        if ((int) $target->target === $targetValue) {
            $target->update([
                'set_by' => $this->userId,
                'status' => 'approved',
            ]);

            $this->summary['targets_unchanged']++;

            return;
        }

        $oldTarget = (int) $target->target;

        /*
        |--------------------------------------------------------------------------
        | Preserve original team snapshot.
        |--------------------------------------------------------------------------
        */

        $target->update([
            'target' => $targetValue,
            'status' => 'approved',
            'set_by' => $this->userId,
        ]);

        PerformanceTargetRevision::create([
            'performance_target_id' => $target->id,
            'old_target' => $oldTarget,
            'new_target' => $targetValue,
            'changed_by' => $this->userId,
            'reason' => 'Bulk counsellor upload',
        ]);

        $this->summary['targets_updated']++;
    }

    /**
     * Build October -> September month map.
     */
    protected function academicMonths(): array
    {
        $start = $this->academicYear->start_date
            ->copy()
            ->startOfMonth();

        $months = [];

        for ($i = 0; $i < 12; $i++) {
            $date = $start->copy()->addMonths($i);

            $months[$date->format('F')] = $date;
        }

        return $months;
    }
    
    /**
 * Generate a strong temporary password.
 */
protected function generateTemporaryPassword(): string
{
    $characters =
        'ABCDEFGHJKLMNPQRSTUVWXYZ' .
        'abcdefghijkmnopqrstuvwxyz' .
        '23456789' .
        '@#$%';

    $password = '';

    $length = 12;

    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[
            random_int(
                0,
                strlen($characters) - 1
            )
        ];
    }

    return $password;
}

    /**
     * Parse Excel / text date.
     */
   protected function parseDate($value): ?\Carbon\Carbon
{
    if (
        $value === null
        ||
        trim((string) $value) === ''
    ) {
        return null;
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | Excel serial date
        |--------------------------------------------------------------------------
        */

        if (is_numeric($value)) {

            return \Carbon\Carbon::instance(
                ExcelDate::excelToDateTimeObject($value)
            );

        }


        /*
        |--------------------------------------------------------------------------
        | DateTime object
        |--------------------------------------------------------------------------
        */

        if ($value instanceof \DateTimeInterface) {

            return \Carbon\Carbon::instance($value);

        }


        /*
        |--------------------------------------------------------------------------
        | Text date
        |--------------------------------------------------------------------------
        |
        | Supported examples:
        |
        | 24/11/2025
        | 25/3/2026
        | 16/03/26
        | 15-07-2026
        |
        */

        $text = trim((string) $value);

        $text = preg_replace(
            '/\s+/',
            '',
            $text
        );


        if (
            preg_match(
                '/^(\d{1,2})[\/-](\d{1,2})[\/-](\d{2}|\d{4})$/',
                $text,
                $matches
            )
        ) {

            $day = (int) $matches[1];

            $month = (int) $matches[2];

            $year = (int) $matches[3];


            /*
            | Convert 2-digit years.
            |
            | 26 -> 2026
            | 25 -> 2025
            */

            if (strlen($matches[3]) === 2) {

                $year +=
                    $year <= 69
                        ? 2000
                        : 1900;

            }


            if (
                ! checkdate(
                    $month,
                    $day,
                    $year
                )
            ) {

                throw new \RuntimeException(
                    'Invalid DOJ date.'
                );

            }


            return \Carbon\Carbon::create(
                $year,
                $month,
                $day
            )->startOfDay();

        }


        /*
        |--------------------------------------------------------------------------
        | Other standard date formats
        |--------------------------------------------------------------------------
        */

        return \Carbon\Carbon::parse($text);

    } catch (\Throwable $e) {

        throw new \RuntimeException(
            'Invalid DOJ date.'
        );

    }
}

    /**
     * Convert blank values to null.
     */
    protected function cleanString($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === ''
            ? null
            : $value;
    }

    /**
     * Determine whether a row is completely blank.
     */
    protected function isBlankRow(Collection $row): bool
    {
        foreach ($row as $value) {
            if (
                $value !== null
                &&
                trim((string) $value) !== ''
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Format validation errors.
     */
    protected function formatErrors(): string
    {
        $messages = [];

        foreach ($this->errors as $error) {
            $messages[] =
                "Row {$error['row']}: {$error['message']}";
        }

        return "Bulk upload validation failed:\n"
            . implode("\n", $messages);
    }

    public function summary(): array
{
    return array_merge(
        $this->summary,
        [
            'generated_credentials' =>
                $this->generatedCredentials,
        ]
    );
}

    public function errors(): array
    {
        return $this->errors;
    }
}