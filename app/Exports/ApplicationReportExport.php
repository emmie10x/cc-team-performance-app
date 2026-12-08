<?php

declare(strict_types=1);

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Application report workbook following the MIS team-wise workbook layout.
 *
 * Team sheets intentionally use the MIS performance columns requested by the
 * user, without the Reporting Period / Team Scope metadata rows and without
 * the Non-Negotiable column (which is not independently stored in the schema).
 */
class ApplicationReportExport implements Export, WithMultipleSheets
{
    public function __construct(
        private Collection $teams,
        private Collection $counsellors,
        private Collection $targets,
        private Collection $achieved,
    ) {
    }

    /** @return array<int, object> */
    public function sheets(): array
    {
        $teams = $this->teams->sortBy('name')->values();
        $counsellorsByTeam = $this->counsellors
            ->sortBy('name')
            ->groupBy(static fn ($counsellor): int => (int) $counsellor->team_id);

        $sheets = [
            new ApplicationReportSummarySheet(
                $teams,
                $this->counsellors,
                $this->targets,
                $this->achieved,
            ),
        ];

        $usedTitles = ['Application Summary' => true];
        foreach ($teams as $team) {
            $sheetTitle = $this->safeSheetTitle((string) $team->name, $usedTitles);
            $usedTitles[$sheetTitle] = true;

            $sheets[] = new ApplicationReportTeamSheet(
                $team,
                $counsellorsByTeam->get((int) $team->id, collect())->values(),
                $this->targets,
                $this->achieved,
                $sheetTitle,
            );
        }

        return $sheets;
    }

    private function safeSheetTitle(string $requested, array $used): string
    {
        $title = trim((string) preg_replace('/[\\\[\]:*?\/\\\\]/', ' ', $requested));
        $title = $title !== '' ? mb_substr($title, 0, 31) : 'Team';

        if (strcasecmp($title, 'History') === 0) {
            $title = 'Team History';
        }

        $base = $title;
        $suffix = 2;
        while (isset($used[$title])) {
            $tail = ' ' . $suffix++;
            $title = mb_substr($base, 0, 31 - mb_strlen($tail)) . $tail;
        }

        return $title;
    }
}

/** Team-wise application / target summary. */
class ApplicationReportSummarySheet implements FromArray, WithStrictNullComparison, WithTitle, WithStyles, WithColumnFormatting
{
    public function __construct(
        private Collection $teams,
        private Collection $counsellors,
        private Collection $targets,
        private Collection $achieved,
    ) {
    }

    public function title(): string
    {
        return 'Application Summary';
    }

    public function array(): array
    {
        $rows = [
            ['CC Performance — Application Report', '', '', '', '', '', ''],
            ['', '', '', '', '', '', ''],
            ['S.No', 'CC Team', 'Counsellors', 'Overall', 'Achieved', 'Pending', '%Achieved'],
        ];

        $grandCounsellors = 0;
        $grandTarget = 0;
        $grandAchieved = 0;
        $serial = 1;

        foreach ($this->teams as $team) {
            $teamCounsellors = $this->counsellors->filter(
                static fn ($counsellor): bool => (int) $counsellor->team_id === (int) $team->id
            );

            $target = 0;
            $achieved = 0;
            foreach ($teamCounsellors as $counsellor) {
                $id = (int) $counsellor->id;
                $target += (int) ($this->targets->get($id) ?? 0);
                $achieved += (int) ($this->achieved->get($id) ?? 0);
            }

            $pending = $target - $achieved;
            $percentage = $target > 0 ? $achieved / $target : 0;

            $grandCounsellors += $teamCounsellors->count();
            $grandTarget += $target;
            $grandAchieved += $achieved;

            $rows[] = [
                $serial++,
                (string) $team->name,
                $teamCounsellors->count(),
                $target,
                $achieved,
                $pending,
                $percentage,
            ];
        }

        $rows[] = [
            'Grand Total',
            '',
            $grandCounsellors,
            $grandTarget,
            $grandAchieved,
            $grandTarget - $grandAchieved,
            $grandTarget > 0 ? $grandAchieved / $grandTarget : 0,
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $totalRow = max(4, 3 + $this->teams->count() + 1);
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells("A{$totalRow}:B{$totalRow}");

        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A3:G3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getStyle("A4:G{$totalRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$totalRow}:G{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
        ]);

        $sheet->getStyle("D4:F{$totalRow}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');
        $sheet->getStyle("G4:G{$totalRow}")->getNumberFormat()->setFormatCode('0.0%');

        $widths = ['A' => 12, 'B' => 30, 'C' => 17, 'D' => 15, 'E' => 15, 'F' => 15, 'G' => 14];
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(3)->setRowHeight(30);
        $sheet->freezePane('A4');
        if ($this->teams->isNotEmpty()) {
            $sheet->setAutoFilter('A3:G' . ($totalRow - 1));
        }

        return [];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0;[Red]-#,##0',
            'E' => '#,##0;[Red]-#,##0',
            'F' => '#,##0;[Red]-#,##0',
            'G' => '0.0%',
        ];
    }
}

/** Counsellor-level details for one CC Team. */
class ApplicationReportTeamSheet implements FromArray, WithStrictNullComparison, WithTitle, WithStyles, WithColumnFormatting
{
    public function __construct(
        private object $team,
        private Collection $counsellors,
        private Collection $targets,
        private Collection $achieved,
        private string $sheetTitle,
    ) {
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function array(): array
    {
        $rows = [
            [(string) $this->team->name . ' — Application Report', '', '', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', '', ''],
            ['S.No', 'Counsellor Name', 'Agency Name', 'DOJ', 'Email ID', 'Overall', 'Acknowledgment', 'Achieved', 'Pending', '%Achieved'],
        ];

        $grandTarget = 0;
        $grandAchieved = 0;
        $serial = 1;

        foreach ($this->counsellors as $counsellor) {
            $counsellorId = (int) $counsellor->id;
            $target = (int) ($this->targets->get($counsellorId) ?? 0);
            $achieved = (int) ($this->achieved->get($counsellorId) ?? 0);
            $pending = $target - $achieved;
            $percentage = $target > 0 ? $achieved / $target : 0;

            $grandTarget += $target;
            $grandAchieved += $achieved;

            $dojValue = null;
            if (!empty($counsellor->doj)) {
                try {
                    $dojValue = ExcelDate::dateTimeToExcel(Carbon::parse($counsellor->doj)->startOfDay());
                } catch (\Throwable) {
                    $dojValue = null;
                }
            }

            $rows[] = [
                $serial++,
                trim((string) ($counsellor->name ?? '')),
                trim((string) ($counsellor->agency_name ?? '')),
                $dojValue,
                trim((string) ($counsellor->email ?? '')),
                $target,
                trim((string) ($counsellor->acknowledgment ?? '')),
                $achieved,
                $pending,
                $percentage,
            ];
        }

        $rows[] = [
            'Grand Total', '', '', '', '',
            $grandTarget,
            '',
            $grandAchieved,
            $grandTarget - $grandAchieved,
            $grandTarget > 0 ? $grandAchieved / $grandTarget : 0,
        ];

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = max(4, 3 + $this->counsellors->count() + 1);
        $sheet->mergeCells('A1:J1');
        $sheet->mergeCells("A{$lastRow}:E{$lastRow}");

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A3:J3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getStyle("A4:J{$lastRow}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$lastRow}:J{$lastRow}")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],
        ]);

        $sheet->getStyle("F4:F{$lastRow}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');
        $sheet->getStyle("H4:I{$lastRow}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');
        $sheet->getStyle("J4:J{$lastRow}")->getNumberFormat()->setFormatCode('0.0%');
        $sheet->getStyle("D4:D" . max(4, $lastRow - 1))->getNumberFormat()->setFormatCode('dd-mmm-yyyy');

        $widths = [
            'A' => 12,
            'B' => 29,
            'C' => 22,
            'D' => 14,
            'E' => 34,
            'F' => 14,
            'G' => 20,
            'H' => 13,
            'I' => 13,
            'J' => 13,
        ];
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $sheet->getRowDimension(1)->setRowHeight(28);
        $sheet->getRowDimension(3)->setRowHeight(32);
        $sheet->freezePane('A4');
        if ($this->counsellors->isNotEmpty()) {
            $sheet->setAutoFilter('A3:J' . ($lastRow - 1));
        }

        return [];
    }

    public function columnFormats(): array
    {
        return [
            'D' => 'dd-mmm-yyyy',
            'F' => '#,##0;[Red]-#,##0',
            'H' => '#,##0;[Red]-#,##0',
            'I' => '#,##0;[Red]-#,##0',
            'J' => '0.0%',
        ];
    }
}
