<?php

declare(strict_types=1);

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Page-specific workbook for the logged-in TL's counsellor-wise portfolio.
 * It does not alter the existing Admin/TL team-wise workbook.
 */
class TlAssignedPortfolioExport implements Export, WithMultipleSheets
{
    public function __construct(
        private readonly array $summaryRows,
        private readonly array $teamRows,
        private readonly array $counsellorRows,
        private readonly array $dailyRows,
    ) {
    }

    public function sheets(): array
    {
        return [
            new TlPortfolioArraySheet('Portfolio Summary', $this->summaryRows),
            new TlPortfolioArraySheet('Team Summary', $this->teamRows),
            new TlPortfolioArraySheet('Counsellor Details', $this->counsellorRows),
            new TlPortfolioArraySheet('Daily Applications', $this->dailyRows),
        ];
    }
}

/** Small reusable array sheet with a consistent header style. */
class TlPortfolioArraySheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly string $sheetTitle,
        private readonly array $rows,
    ) {
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '173B70'],
                ],
            ],
        ];
    }
}
