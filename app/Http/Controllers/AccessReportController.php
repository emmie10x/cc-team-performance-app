<?php

namespace App\Http\Controllers;

use App\Exports\AccessAuditExport;
use App\Exports\AccessRegisterExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AccessReportController extends Controller
{
    public function register(): BinaryFileResponse
    {
        return Excel::download(
            new AccessRegisterExport(),
            'user-access-register-'.now()->format('Ymd-His').'.xlsx'
        );
    }

    public function audit(): BinaryFileResponse
    {
        return Excel::download(
            new AccessAuditExport(),
            'access-change-history-'.now()->format('Ymd-His').'.xlsx'
        );
    }
}
