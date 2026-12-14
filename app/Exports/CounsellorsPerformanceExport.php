<?php

declare(strict_types=1);

namespace App\Exports;
        
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Counsellors Performance export.
 *
 * The controller supplies the exact, already-filtered counsellor roster.
 * This class deliberately exports individual counsellor records only; it
 * ignores aggregate/team-summary rows that do not contain a counsellor.
 *
 * Fixed row contract (array() and styles() use the same positions):
 *   1       Report title
 *   2       Subtitle
 *   3       Spacer
 *   4-5     Primary filter labels and values
 *   6-7     Secondary filter labels and values
 *   8       Spacer
 *   9       Performance Summary band
 *   10-11   KPI labels and values
 *   12      Spacer
 *   13      The only nine-column table header
 *   14+     One individual counsellor per row
 *   Final   Grand Total
 *
 * No cells in or below the table header are merged. Freeze Panes are not used.
 */
class CounsellorsPerformanceExport implements FromArray, WithStyles, WithColumnFormatting, WithTitle, WithStrictNullComparison
{
    private const TABLE_HEADER_ROW = 13;
    private const DATA_START_ROW = 14;

    /** @var array<int, array{name:string, team:string, target:float, achieved:float, pending:float, applications:float, percentage:float, status:string}> */
    private array $counsellors = [];

    private float $totalTarget = 0.0;
    private float $totalAchieved = 0.0;
    private float $totalPending = 0.0;
    private float $totalApplications = 0.0;

    /**
     * @param array<int, array<string, mixed>> $counsellorRows
     * @param array<string, mixed> $filters
     */
    public function __construct(array $counsellorRows, private array $filters = [])
    {
        foreach ($counsellorRows as $row) {
            if (!is_array($row)) {
                continue;
            }

            // A valid page row contains a counsellor model/array. Team-summary
            // rows have no counsellor and must never appear in this table.
            $counsellor = $row['counsellor'] ?? null;
            $hasCounsellorRecord = is_object($counsellor) || is_array($counsellor);

            // Support an explicitly flattened counsellor row as well, while
            // refusing aggregate rows that only contain team/performance data.
            $hasFlattenedCounsellor = isset($row['counsellor_name']) || isset($row['counsellor_id']);
            if (!$hasCounsellorRecord && !$hasFlattenedCounsellor) {
                continue;
            }

            $counsellorId = $this->readValue($counsellor, 'id') ?? ($row['counsellor_id'] ?? null);
            $name = trim((string) (
                $this->readValue($counsellor, 'name')
                ?? ($row['counsellor_name'] ?? '')
            ));

            if ($name === '') {
                $name = $counsellorId !== null
                    ? 'Name not recorded (#' . $counsellorId . ')'
                    : 'Name not recorded';
            }

            $teamValue = $row['team'] ?? null;
            $teamName = is_scalar($teamValue)
                ? (string) $teamValue
                : (string) ($this->readValue($teamValue, 'name') ?? 'Unassigned team');

            $target = (float) ($row['target'] ?? 0);
            $achieved = (float) ($row['achieved'] ?? 0);
            $pending = (float) ($row['pending'] ?? max(0, $target - $achieved));
            $applications = (float) ($row['applications'] ?? $achieved);
            $percentage = (float) ($row['percentage'] ?? ($target > 0 ? ($achieved / $target) * 100 : 0));
            $percentage = round($percentage, 1);

            $status = trim((string) ($row['status'] ?? ''));
            if ($status === '') {
                $status = $percentage >= 90
                    ? 'Top'
                    : ($percentage >= 60
                        ? 'Needs Improvement'
                        : ($target > 0 ? 'At Risk' : 'No Data'));
            }

            $this->counsellors[] = [
                'name' => $name,
                'team' => $teamName,
                'target' => $target,
                'achieved' => $achieved,
                'pending' => $pending,
                'applications' => $applications,
                'percentage' => $percentage,
                'status' => $status,
            ];

            $this->totalTarget += $target;
            $this->totalAchieved += $achieved;
            $this->totalPending += $pending;
            $this->totalApplications += $applications;
        }
    }

    public function title(): string
    {
        return 'Counsellors Performance';
    }

    /**
     * @return mixed
     */
    private function readValue(mixed $source, string $key): mixed
    {
        if (is_array($source)) {
            return $source[$key] ?? null;
        }

        if (is_object($source)) {
            return $source->{$key} ?? null;
        }

        return null;
    }

    /** @return array<int, array<int, mixed>> */
    public function array(): array
    {
        $academicYear = (string) ($this->filters['academic_year'] ?? '—');
        $period = (string) ($this->filters['period'] ?? '—');
        $teamFilter = (string) ($this->filters['cc_team'] ?? 'All CC Teams');
        $counsellorFilter = (string) ($this->filters['counsellor'] ?? 'All Counsellors');
        $roster = (string) ($this->filters['roster'] ?? 'Active Counsellors');
        $zone = (string) ($this->filters['performance_zone'] ?? 'All Zones');
        $generatedAt = (string) ($this->filters['generated_at'] ?? date('d M Y, h:i A'));

        $rows = [
            // Row 1 — title.
            ['CC TEAM PERFORMANCE  |  COUNSELLORS PERFORMANCE', '', '', '', '', '', '', '', ''],
            // Row 2 — subtitle.
            ['Counsellor-level target, achievement and performance status report', '', '', '', '', '', '', '', ''],
            // Row 3 — spacer.
            ['', '', '', '', '', '', '', '', ''],
            // Row 4 — primary filter labels.
            ['ACADEMIC YEAR', '', 'REPORTING PERIOD', '', 'CC TEAM', '', 'COUNSELLOR', '', ''],
            // Row 5 — primary filter values.
            [$academicYear, '', $period, '', $teamFilter, '', $counsellorFilter, '', ''],
            // Row 6 — secondary filter labels.
            ['ROSTER', '', 'PERFORMANCE ZONE', '', 'GENERATED', '', '', '', ''],
            // Row 7 — secondary filter values.
            [$roster, '', $zone, '', $generatedAt, '', '', '', ''],
            // Row 8 — spacer.
            ['', '', '', '', '', '', '', '', ''],
            // Row 9 — summary section title.
            ['PERFORMANCE SUMMARY', '', '', '', '', '', '', '', ''],
            // Row 10 — KPI labels.
            ['COUNSELLORS', '', 'TOTAL TARGET', '', 'ACHIEVED', '', 'PENDING', '', ''],
            // Row 11 — KPI values, calculated only from individual counsellor rows.
            [count($this->counsellors), '', $this->totalTarget, '', $this->totalAchieved, '', $this->totalPending, '', ''],
            // Row 12 — spacer.
            ['', '', '', '', '', '', '', '', ''],
            // Row 13 — one, complete, nine-column table header.
            ['#', 'Counsellor', 'CC Team', 'Target', 'Achieved', 'Pending', 'Applications', 'Achievement %', 'Status'],
        ];

        foreach ($this->counsellors as $index => $counsellor) {
            $rows[] = [
                $index + 1,
                $counsellor['name'],
                $counsellor['team'],
                $counsellor['target'],
                $counsellor['achieved'],
                $counsellor['pending'],
                $counsellor['applications'],
                $counsellor['percentage'],
                $counsellor['status'],
            ];
        }

        // The grand total is outside the AutoFilter range and contains no merges.
        $rows[] = [
            'GRAND TOTAL',
            '',
            '',
            $this->totalTarget,
            $this->totalAchieved,
            $this->totalPending,
            $this->totalApplications,
            $this->totalTarget > 0 ? round(($this->totalAchieved / $this->totalTarget) * 100, 1) : 0,
            '',
        ];

        return $rows;
    }

    /** @return array<int, mixed> */
    public function styles(Worksheet $sheet): array
    {
        $count = count($this->counsellors);
        $lastDataRow = self::TABLE_HEADER_ROW + $count;
        $totalRow = $lastDataRow + 1;

        $navy = '173B68';
        $blue = '244A70';
        $ink = '26384D';
        $muted = '65758B';
        $grid = 'DCE5EF';

        $sheet->setShowGridlines(false);

        // Base typography and vertical alignment.
        $sheet->getStyle("A1:I{$totalRow}")->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'color' => ['rgb' => $ink]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Merges are restricted to the report title, filters and KPI cards.
        // No merge is applied at row 13 or anywhere in the counsellor data table.
        $topMerges = [
            'A1:I1', 'A2:I2',
            'A4:B4', 'C4:D4', 'E4:F4', 'G4:I4',
            'A5:B5', 'C5:D5', 'E5:F5', 'G5:I5',
            'A6:B6', 'C6:D6', 'E6:I6',
            'A7:B7', 'C7:D7', 'E7:I7',
            'A9:I9',
            'A10:B10', 'C10:D10', 'E10:F10', 'G10:I10',
            'A11:B11', 'C11:D11', 'E11:F11', 'G11:I11',
        ];
        foreach ($topMerges as $range) {
            $sheet->mergeCells($range);
        }

        // Report title and subtitle.
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['name' => 'Calibri', 'bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $navy]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('A2:I2')->applyFromArray([
            'font' => ['name' => 'Calibri', 'size' => 10, 'color' => ['rgb' => 'E8F0FA']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $blue]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Filter metadata labels and values.
        foreach (['A4:B4', 'C4:D4', 'E4:F4', 'G4:I4', 'A6:B6', 'C6:D6', 'E6:I6'] as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['bold' => true, 'size' => 8, 'color' => ['rgb' => $muted]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5FA']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $grid]]],
            ]);
        }
        foreach (['A5:B5', 'C5:D5', 'E5:F5', 'G5:I5', 'A7:B7', 'C7:D7', 'E7:I7'] as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['size' => 10, 'color' => ['rgb' => $ink]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FFFFFF']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $grid]]],
            ]);
        }

        // Performance summary section.
        $sheet->getStyle('A9:I9')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $blue]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $kpiCards = [
            'A10:B11' => ['fill' => 'F2F5F9', 'value' => $navy],
            'C10:D11' => ['fill' => 'EEF4FF', 'value' => '285D9A'],
            'E10:F11' => ['fill' => 'EAF7F0', 'value' => '13865C'],
            'G10:I11' => ['fill' => 'FFF5E8', 'value' => 'AD6817'],
        ];
        foreach ($kpiCards as $range => $palette) {
            $sheet->getStyle($range)->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $palette['fill']]],
                'borders' => [
                    'outline' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => $grid]],
                    'insideHorizontal' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'E7EDF4']],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        foreach (['A10:B10', 'C10:D10', 'E10:F10', 'G10:I10'] as $range) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['bold' => true, 'size' => 8, 'color' => ['rgb' => $muted]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        foreach (['A11:B11' => $navy, 'C11:D11' => '285D9A', 'E11:F11' => '13865C', 'G11:I11' => 'AD6817'] as $range => $color) {
            $sheet->getStyle($range)->applyFromArray([
                'font' => ['bold' => true, 'size' => 17, 'color' => ['rgb' => $color]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        // The single true table header. It is always row 13.
        $sheet->getStyle('A13:I13')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $navy]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);

        // Individual counsellor rows only: row 14 onwards, one person per row.
        if ($count > 0) {
            for ($row = self::DATA_START_ROW; $row <= $lastDataRow; $row++) {
                $index = $row - self::DATA_START_ROW;
                $fill = ($index % 2 === 0) ? 'FFFFFF' : 'F5F8FC';

                $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                    'font' => ['size' => 9, 'color' => ['rgb' => $ink]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $fill]],
                    'borders' => ['bottom' => ['borderStyle' => Border::BORDER_HAIR, 'color' => ['rgb' => 'E5EBF2']]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                ]);

                $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("B{$row}:C{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle("D{$row}:H{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $sheet->getStyle("I{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $status = strtolower(trim($this->counsellors[$index]['status']));
                $statusStyle = match ($status) {
                    'top' => ['fill' => 'EAF7F0', 'font' => '13865C'],
                    'needs improvement' => ['fill' => 'FFF5E8', 'font' => 'AD6817'],
                    'at risk' => ['fill' => 'FDECEC', 'font' => 'C62828'],
                    default => ['fill' => 'EEF2F6', 'font' => '64758B'],
                };
                $sheet->getStyle("I{$row}")->applyFromArray([
                    'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => $statusStyle['font']]],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $statusStyle['fill']]],
                ]);
            }
        }

        // Table total. No merging: each total stays under its own column.
        $sheet->getStyle("A{$totalRow}:I{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => $navy]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EAF1FB']],
            'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => 'AFC3DA']]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle("D{$totalRow}:H{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        // Number formats: counts are integers and percentages are percentage points.
        $sheet->getStyle('A11')->getNumberFormat()->setFormatCode('#,##0');
        foreach (['C11', 'E11', 'G11'] as $cell) {
            $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('#,##0');
        }
        $sheet->getStyle("D" . self::DATA_START_ROW . ":G{$totalRow}")
            ->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0;0');
        $sheet->getStyle("H" . self::DATA_START_ROW . ":H{$totalRow}")
            ->getNumberFormat()->setFormatCode('0.0"%"');

        // Readable, controlled column widths.
        $widths = [
            'A' => 7,
            'B' => 29,
            'C' => 25,
            'D' => 13,
            'E' => 13,
            'F' => 13,
            'G' => 15,
            'H' => 17,
            'I' => 19,
        ];
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        $heights = [
            1 => 32, 2 => 21, 3 => 8, 4 => 17, 5 => 24,
            6 => 17, 7 => 24, 8 => 9, 9 => 21, 10 => 19,
            11 => 34, 12 => 10, self::TABLE_HEADER_ROW => 29,
        ];
        foreach ($heights as $row => $height) {
            $sheet->getRowDimension($row)->setRowHeight($height);
        }
        for ($row = self::DATA_START_ROW; $row <= $lastDataRow; $row++) {
            $sheet->getRowDimension($row)->setRowHeight(21);
        }
        $sheet->getRowDimension($totalRow)->setRowHeight(25);

        // Filter only the actual counsellor table. Grand Total is excluded.
        $sheet->setAutoFilter('A' . self::TABLE_HEADER_ROW . ':I' . max(self::TABLE_HEADER_ROW, $lastDataRow));

        // No freezePane call: the whole worksheet scrolls normally.
        $pageSetup = $sheet->getPageSetup();
        $pageSetup->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd(self::TABLE_HEADER_ROW, self::TABLE_HEADER_ROW);
        $pageSetup->setFitToPage(true);
        $sheet->getPageMargins()->setTop(0.35)->setBottom(0.35)->setLeft(0.25)->setRight(0.25);
        $sheet->getPageSetup()->setPrintArea("A1:I{$totalRow}");

        return [];
    }

    /** @return array<string, string> */
    public function columnFormats(): array
    {
        return [
            'D' => '#,##0;[Red]-#,##0;0',
            'E' => '#,##0;[Red]-#,##0;0',
            'F' => '#,##0;[Red]-#,##0;0',
            'G' => '#,##0;[Red]-#,##0;0',
            'H' => '0.0"%"',
        ];
    }
}
