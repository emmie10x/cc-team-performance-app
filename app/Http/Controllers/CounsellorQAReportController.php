<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CounsellorQAReportController extends Controller
{
    /**
     * Show QA reports belonging only to the counsellor linked to the
     * currently authenticated user.
     */
    public function index(Request $request): View
    {
        $counsellor = $request->user()->counsellor;

        // Never accept a counsellor ID from the query string or browser.
        abort_unless($counsellor, 403, 'Your account is not linked to a counsellor profile.');

        $counsellorId = (int) $counsellor->id;

        $auditsQuery = DB::table('qa_audits')
            ->where('counsellor_id', $counsellorId);

        $totalAudits = (clone $auditsQuery)->count();

        $averageAqs = (float) ((clone $auditsQuery)
            ->whereNotNull('aqs_percentage')
            ->avg('aqs_percentage') ?? 0);

        $latestAudit = (clone $auditsQuery)
            ->orderByDesc('audited_at')
            ->orderByDesc('id')
            ->first();

        $audits = (clone $auditsQuery)
            ->orderByDesc('audited_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $pageAuditIds = $audits->getCollection()->pluck('id')->map(fn ($id) => (int) $id)->all();
        $extraAuditIds = $pageAuditIds === [] ? [] : DB::table('qa_extra_audit_requests')
            ->whereNotNull('completed_audit_id')
            ->whereIn('completed_audit_id', $pageAuditIds)
            ->pluck('completed_audit_id')->map(fn ($id) => (int) $id)->all();
        $extraLookup = array_fill_keys($extraAuditIds, true);
        $audits->getCollection()->transform(function ($audit) use ($extraLookup) {
            $audit->display_audit_type = isset($extraLookup[(int) $audit->id]) ? 'extra' : (string) ($audit->audit_type ?? 'regular');
            return $audit;
        });

        return view('counsellor.qa-reports.index', [
            'counsellor' => $counsellor,
            'audits' => $audits,
            'totalAudits' => $totalAudits,
            'averageAqs' => $averageAqs,
            'latestAudit' => $latestAudit,
        ]);
    }

    /**
     * Show a read-only QA report, strictly limited to the logged-in
     * counsellor's own audit record.
     */
    public function show(Request $request, int $audit): View
    {
        $counsellor = $request->user()->counsellor;

        abort_unless($counsellor, 403, 'Your account is not linked to a counsellor profile.');

        $auditRecord = DB::table('qa_audits')
            ->where('id', $audit)
            ->where('counsellor_id', (int) $counsellor->id)
            ->first();

        // Return 404 for reports that do not belong to this counsellor.
        abort_unless($auditRecord, 404);

        $auditRecord->display_audit_type = DB::table('qa_extra_audit_requests')
            ->where('completed_audit_id', (int) $auditRecord->id)->exists()
                ? 'extra'
                : (string) ($auditRecord->audit_type ?? 'regular');

        $storedParameters = DB::table('qa_audit_parameters')
            ->where('qa_audit_id', $auditRecord->id)
            ->orderBy('parameter_code')
            ->get()
            ->keyBy('parameter_code');

        $parameterNames = [
            'A' => 'Opening of the call',
            'B' => 'Language / Grammar / Sentence Construction / Punctuation',
            'C' => 'Active listening',
            'D' => 'Politeness',
            'E' => 'Was correct & complete Information provided',
            'F' => 'USP not informed',
            'G' => 'Call Closure',
            'H' => 'Lead Conversion',
        ];

        // Build the full A-H list so the detail page remains clear even if
        // an older audit is missing a parameter row.
        $parameters = collect(range('A', 'H'))->map(function (string $code) use (
            $storedParameters,
            $parameterNames
        ) {
            $row = $storedParameters->get($code);

            return (object) [
                'code' => $code,
                'name' => $row->parameter_name ?? $parameterNames[$code],
                'rating' => $row->rating ?? null,
                'detailed_reason' => $row->detailed_reason ?? null,
            ];
        });

        return view('counsellor.qa-reports.show', [
            'counsellor' => $counsellor,
            'audit' => $auditRecord,
            'parameters' => $parameters,
        ]);
    }
}
