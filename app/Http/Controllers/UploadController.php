<?php

namespace App\Http\Controllers;

use App\Imports\PerformanceImport;
use App\Models\PerformanceRecord;
use App\Models\UploadBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class UploadController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | UPLOAD HISTORY
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $uploads = UploadBatch::query()
            ->orderByDesc('uploaded_at')
            ->get();

        return view('uploads.index', compact('uploads'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE / IMPORT EXCEL
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDATE UPLOAD
        |--------------------------------------------------------------------------
        |
        | Final system rule:
        | Performance uploads are monthly only.
        |
        */

        $validated = $request->validate([
            'reporting_date' => [
                'required',
                'date_format:Y-m',
            ],

            'upload_frequency' => [
                'required',
                'in:monthly',
            ],

            'excel_file' => [
                'required',
                'file',
                'mimes:xlsx,xls',
                'max:10240',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | REPORTING DATE
        |--------------------------------------------------------------------------
        |
        | Store every monthly upload against the first day of its month.
        |
        | Example:
        | 2026-07 -> 2026-07-01
        |
        */

        $reportingDate = $validated['reporting_date'] . '-01';

        /*
        |--------------------------------------------------------------------------
        | PREVENT DUPLICATE MONTHLY UPLOAD
        |--------------------------------------------------------------------------
        |
        | A completed or currently-processing upload already exists for this
        | reporting month, so another upload for the same month is rejected.
        |
        | To intentionally replace a month later, the existing upload can be
        | deleted from Upload History first.
        |
        */

        $existingUpload = UploadBatch::query()
            ->whereDate('reporting_date', $reportingDate)
            ->whereIn('status', ['processing', 'completed'])
            ->first();

        if ($existingUpload) {
            $status = $existingUpload->status === 'processing'
                ? 'currently being processed'
                : 'already completed';

            return back()
                ->withInput()
                ->withErrors([
                    'reporting_date' =>
                        "A monthly upload for {$validated['reporting_date']} {$status}. "
                        . 'Delete the existing upload from Upload History before uploading '
                        . 'the month again.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | GET FILE
        |--------------------------------------------------------------------------
        */

        $file = $request->file('excel_file');

        /*
        |--------------------------------------------------------------------------
        | STORE EXCEL FILE
        |--------------------------------------------------------------------------
        |
        | Laravel generates the stored filename.
        | The original filename remains in upload_batches.file_name.
        |
        */

        $storedPath = $file->store('performance-uploads');

        if (! $storedPath) {
            return back()
                ->withInput()
                ->withErrors([
                    'excel_file' => 'Unable to store the uploaded Excel file.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE UPLOAD BATCH
        |--------------------------------------------------------------------------
        */

        $uploadBatch = UploadBatch::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $storedPath,
            'reporting_date' => $reportingDate,
            'upload_frequency' => 'monthly',
            'records_count' => 0,
            'status' => 'processing',
            'error_message' => null,
            'uploaded_at' => now(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | IMPORT EXCEL
        |--------------------------------------------------------------------------
        |
        | The database transaction protects the performance data.
        |
        | If any sheet/row/import validation fails, all performance records
        | created during this import are rolled back.
        |
        */

        try {
            DB::transaction(function () use ($uploadBatch, $storedPath) {
                $filePath = Storage::path($storedPath);

                if (! file_exists($filePath)) {
                    throw new \RuntimeException(
                        'Uploaded Excel file could not be found on the server.'
                    );
                }

                if (! is_readable($filePath)) {
                    throw new \RuntimeException(
                        'Uploaded Excel file is not readable.'
                    );
                }

                Excel::import(
                    new PerformanceImport($uploadBatch),
                    $filePath
                );

                /*
                |--------------------------------------------------------------------------
                | COUNT IMPORTED RECORDS
                |--------------------------------------------------------------------------
                */

                $recordsCount = $uploadBatch
                    ->performanceRecords()
                    ->count();

                /*
                |--------------------------------------------------------------------------
                | MARK UPLOAD COMPLETED
                |--------------------------------------------------------------------------
                */

                $uploadBatch->update([
                    'records_count' => $recordsCount,
                    'status' => 'completed',
                    'error_message' => null,
                ]);
            });

            /*
            |--------------------------------------------------------------------------
            | SUCCESS
            |--------------------------------------------------------------------------
            */

            $recordsCount = $uploadBatch
                ->fresh()
                ->performanceRecords()
                ->count();

            return back()->with(
                'success',
                "Import completed successfully. {$recordsCount} performance records imported."
            );
        } catch (\Throwable $e) {
            /*
            |--------------------------------------------------------------------------
            | SAFETY CLEANUP
            |--------------------------------------------------------------------------
            |
            | The transaction normally removes partial records automatically.
            | This explicit cleanup also protects us in case anything was
            | written outside the transaction boundary.
            |
            */

            try {
                PerformanceRecord::where(
                    'upload_batch_id',
                    $uploadBatch->id
                )->delete();
            } catch (\Throwable $cleanupException) {
                // Do not hide the original import error.
            }

            /*
            |--------------------------------------------------------------------------
            | MARK UPLOAD FAILED
            |--------------------------------------------------------------------------
            */

            $uploadBatch->update([
                'status' => 'failed',
                'records_count' => 0,
                'error_message' => $e->getMessage(),
            ]);

            /*
            |--------------------------------------------------------------------------
            | REMOVE STORED FILE
            |--------------------------------------------------------------------------
            */

            try {
                if (
                    $storedPath &&
                    Storage::exists($storedPath)
                ) {
                    Storage::delete($storedPath);
                }
            } catch (\Throwable $storageException) {
                // Preserve the original import error.
            }

            /*
            |--------------------------------------------------------------------------
            | RETURN ERROR
            |--------------------------------------------------------------------------
            */

            return back()
                ->withInput()
                ->withErrors([
                    'excel_file' => 'Import failed: ' . $e->getMessage(),
                ]);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE UPLOAD
    |--------------------------------------------------------------------------
    |
    | Deletes:
    |
    | 1. Performance records imported from this upload
    | 2. Physical Excel file
    | 3. Upload batch/history record
    |
    | Counsellor master data is NOT deleted.
    |
    */

    public function destroy(UploadBatch $uploadBatch)
    {
        try {
            DB::transaction(function () use ($uploadBatch) {
                /*
                |--------------------------------------------------------------------------
                | DELETE PERFORMANCE RECORDS
                |--------------------------------------------------------------------------
                */

                PerformanceRecord::where(
                    'upload_batch_id',
                    $uploadBatch->id
                )->delete();

                /*
                |--------------------------------------------------------------------------
                | DELETE EXCEL FILE
                |--------------------------------------------------------------------------
                */

                if (
                    $uploadBatch->file_path &&
                    Storage::exists($uploadBatch->file_path)
                ) {
                    Storage::delete($uploadBatch->file_path);
                }

                /*
                |--------------------------------------------------------------------------
                | DELETE UPLOAD BATCH
                |--------------------------------------------------------------------------
                */

                $uploadBatch->delete();
            });

            return redirect()
                ->route('uploads')
                ->with(
                    'success',
                    'Upload and its imported performance records were deleted successfully.'
                );
        } catch (\Throwable $e) {
            return redirect()
                ->route('uploads')
                ->withErrors([
                    'upload' =>
                        'Unable to delete upload: ' . $e->getMessage(),
                ]);
        }
    }
}