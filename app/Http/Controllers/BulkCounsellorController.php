<?php

namespace App\Http\Controllers;

use App\Exports\BulkCounsellorCredentialsExport;
use App\Exports\BulkCounsellorTemplateExport;
use App\Imports\BulkCounsellorImport;
use App\Exports\CounsellorDetailsExport;
use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class BulkCounsellorController extends Controller
{
    /**
     * Bulk counsellor upload page.
     */
    public function index(): View
    {
        $academicYears = AcademicYear::query()
            ->orderByDesc('start_date')
            ->get();

        return view('users.bulk-upload', [
            'academicYears' => $academicYears,
            'selectedAcademicYearId' => $academicYears->first()?->id,
        ]);
    }

    /**
     * Download official bulk counsellor template.
     */
    public function template()
    {
        return Excel::download(
            new BulkCounsellorTemplateExport(),
            'bulk-counsellor-template.xlsx'
        );
    }
    
    /**
 * Download credentials generated during the latest bulk upload.
 */
public function credentials()
{
    $summary = session('bulk_import_summary', []);

    $credentials = $summary['generated_credentials'] ?? [];

    if (empty($credentials)) {
        return redirect()
            ->route('users.bulk-upload')
            ->withErrors([
                'credentials' =>
                    'There are no generated credentials available for download.'
            ]);
    }

    return Excel::download(
        new BulkCounsellorCredentialsExport($credentials),
        'bulk-counsellor-credentials.xlsx'
    );
}
    
    /**
 * Download current counsellor details.
 */
public function counsellors()
{
    return Excel::download(
        new CounsellorDetailsExport(),
        'counsellor-details.xlsx'
    );
}

    /**
     * Process bulk counsellor + monthly target Excel.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
    'academic_year_id' => [
        'required',
        'integer',
        'exists:academic_years,id',
    ],

    'mode' => [
        'required',
        'in:full,targets_only',
    ],

    'excel_file' => [
        'required',
        'file',
        'mimes:xlsx,xls',
        'max:10240',
    ],
]);

        $academicYear = AcademicYear::query()
            ->find($validated['academic_year_id']);

        if (! $academicYear) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year_id' =>
                        'Selected academic year could not be found.',
                ]);
        }

        try {
            $import = new BulkCounsellorImport(
    $academicYear,
    (int) $request->user()->id,
    $validated['mode']
);

            Excel::import(
                $import,
                $request->file('excel_file')
            );

            return redirect()
                ->route('users.bulk-upload')
                ->with(
                    'success',
                    'Bulk counsellor upload completed successfully.'
                )
                ->with(
                    'bulk_import_summary',
                    $import->summary()
                );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'excel_file' =>
                        'Bulk upload failed: ' .
                        $e->getMessage(),
                ]);
        }
    }
}