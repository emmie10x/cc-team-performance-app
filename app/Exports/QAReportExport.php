<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Professional three-sheet workbook used by QA Weekly, 15-Day and Custom Range reports.
 * Keeps the constructor contract used by QAReportController.
 */
class QAReportExport implements Export, WithMultipleSheets
{
    private $reports;
    private $audits;
    private string $reportLabel;
    private Carbon $periodStart;
    private Carbon $periodEnd;
    private string $academicYearName;
    private int $totalAudits;
    private int $greenAudits;
    private int $amberAudits;
    private int $redAudits;
    private $overallAverageAqs;

    public function __construct(
        $reports,
        $audits,
        string $reportLabel,
        Carbon $periodStart,
        Carbon $periodEnd,
        string $academicYearName,
        int $totalAudits,
        int $greenAudits,
        int $amberAudits,
        int $redAudits,
        $overallAverageAqs
    ) {
        $this->reports = $reports;
        $this->audits = $audits;
        $this->reportLabel = $reportLabel;
        $this->periodStart = $periodStart;
        $this->periodEnd = $periodEnd;
        $this->academicYearName = $academicYearName;
        $this->totalAudits = $totalAudits;
        $this->greenAudits = $greenAudits;
        $this->amberAudits = $amberAudits;
        $this->redAudits = $redAudits;
        $this->overallAverageAqs = $overallAverageAqs;
    }

    public function sheets(): array
    {
        $records = $this->buildAuditRecords();
        $aggregateRows = $this->buildStudentAggregateRows($records);
        $detailRows = array_map(
            static fn (array $record): array => $record['detail_row'],
            $records
        );

        return [
            new QAPerformanceSummarySheet(
                $this->buildCounsellorSummaryRows(),
                $this->metadataLine(),
                $this->totalAudits,
                $this->greenAudits,
                $this->amberAudits,
                $this->redAudits,
                $this->overallAverageAqs
            ),
            new QAStudentAggregateSheet($aggregateRows, $this->metadataLine()),
            new QAIndividualAuditDetailsSheet($detailRows, $this->metadataLine()),
        ];
    }

    private function metadataLine(): string
    {
        return 'Report Type: ' . $this->reportLabel
            . '   |   Academic Year: ' . $this->academicYearName
            . '   |   Reporting Period: ' . $this->periodStart->format('d M Y')
            . ' to ' . $this->periodEnd->format('d M Y');
    }

    private function buildCounsellorSummaryRows(): array
    {
        $rows = [];
        foreach ($this->reports as $report) {
            $average = $report['average_aqs'] ?? null;
            $rows[] = [
                (string) ($report['counsellor_name'] ?? '—'),
                (string) ($report['team_name'] ?? '—'),
                (int) ($report['total_audits'] ?? 0),
                (int) ($report['green_count'] ?? 0),
                (int) ($report['amber_count'] ?? 0),
                (int) ($report['red_count'] ?? 0),
                $average !== null ? (float) $average : null,
                $this->aggregateStatus($average),
            ];
        }

        usort($rows, static fn (array $a, array $b): int => strcasecmp($a[0], $b[0]));
        return $rows;
    }

    /**
     * Reuses the current report's already-filtered audit collection, then loads A-H ratings.
     * Only the visible period/team/counsellor/status records passed by the controller are exported.
     */
    private function buildAuditRecords(): array
    {
        $audits = collect($this->audits)->values();
        if ($audits->isEmpty()) {
            return [];
        }

        $auditIds = $audits->pluck('id')
            ->map(static fn ($id): int => (int) $id)
            ->filter(static fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();

        $parametersByAudit = empty($auditIds)
            ? collect()
            : DB::table('qa_audit_parameters')
                ->whereIn('qa_audit_id', $auditIds)
                ->orderBy('parameter_code')
                ->get()
                ->groupBy('qa_audit_id');

        $records = [];
        foreach ($audits as $audit) {
            $auditId = (int) ($audit->id ?? 0);
            $date = !empty($audit->audited_at)
                ? Carbon::parse($audit->audited_at)
                : null;
            $phone = trim((string) ($audit->phone_number ?? ''));
            $phoneKey = $this->normalisePhoneForGrouping($phone);
            $parameterMap = [];
            $ratings = [];
            $reasons = [];

            foreach ($parametersByAudit->get($auditId, collect()) as $parameter) {
                $code = strtoupper(trim((string) ($parameter->parameter_code ?? '')));
                if (!in_array($code, range('A', 'H'), true)) {
                    continue;
                }

                $rating = strtolower(trim((string) ($parameter->rating ?? '')));
                $reason = (string) ($parameter->detailed_reason ?? '');
                $parameterMap[$code] = ['rating' => $rating, 'reason' => $reason];
                $ratings[$code] = match ($rating) {
                    'pass' => 'Pass',
                    'fail' => 'Fail',
                    'na' => 'NA',
                    default => '',
                };
                $reasons[$code] = $reason;
            }

            $detailRow = [
                $date ? ExcelDate::dateTimeToExcel($date) : null,
                $auditId > 0 ? $auditId : null,
                (string) ($audit->counsellor_name ?? '—'),
                (string) ($audit->team_name ?? '—'),
                (string) ($audit->qa_name ?? '—'),
                $this->titleCase((string) ($audit->display_audit_type ?? $audit->audit_type ?? '')),
                $phone !== '' ? $phone : null,
            ];
            foreach (range('A', 'H') as $code) {
                $detailRow[] = $ratings[$code] ?? '';
                $detailRow[] = ($reasons[$code] ?? '') !== '' ? $reasons[$code] : null;
            }
            $detailRow[] = ($audit->aqs_percentage ?? null) !== null
                ? (float) $audit->aqs_percentage
                : null;
            $detailRow[] = $this->normaliseStatus($audit->qa_status ?? '');
            $detailRow[] = trim((string) ($audit->feedback ?? '')) !== ''
                ? (string) $audit->feedback
                : null;

            $records[] = [
                'audit_id' => $auditId,
                'counsellor_id' => (int) ($audit->counsellor_id ?? 0),
                'counsellor_name' => (string) ($audit->counsellor_name ?? '—'),
                'team_name' => (string) ($audit->team_name ?? '—'),
                'qa_name' => trim((string) ($audit->qa_name ?? '')),
                'audit_type' => strtolower(trim((string) ($audit->display_audit_type ?? $audit->audit_type ?? ''))),
                'phone' => $phone,
                'phone_key' => $phoneKey,
                'audit_date' => $date,
                'aqs' => ($audit->aqs_percentage ?? null) !== null ? (float) $audit->aqs_percentage : null,
                'status' => $this->normaliseStatus($audit->qa_status ?? ''),
                'feedback' => (string) ($audit->feedback ?? ''),
                'parameter_map' => $parameterMap,
                'detail_row' => $detailRow,
            ];
        }

        usort($records, static function (array $a, array $b): int {
            $aTime = $a['audit_date'] ? $a['audit_date']->getTimestamp() : 0;
            $bTime = $b['audit_date'] ? $b['audit_date']->getTimestamp() : 0;
            return ($bTime <=> $aTime) ?: ($b['audit_id'] <=> $a['audit_id']);
        });

        return $records;
    }

    /** One row per counsellor plus normalized student/lead phone number. */
    private function buildStudentAggregateRows(array $records): array
    {
        $groups = [];
        foreach ($records as $record) {
            // Without a phone number we cannot prove two records belong to the same student.
            $phoneKey = $record['phone_key'] !== ''
                ? $record['phone_key']
                : 'missing-phone-audit-' . $record['audit_id'];
            $key = $record['counsellor_id'] . '|' . $phoneKey;
            $groups[$key][] = $record;
        }

        $rows = [];
        foreach ($groups as $group) {
            usort($group, static function (array $a, array $b): int {
                $aTime = $a['audit_date'] ? $a['audit_date']->getTimestamp() : 0;
                $bTime = $b['audit_date'] ? $b['audit_date']->getTimestamp() : 0;
                return ($bTime <=> $aTime) ?: ($b['audit_id'] <=> $a['audit_id']);
            });

            $dates = array_values(array_filter(
                array_map(static fn (array $item) => $item['audit_date'], $group),
                static fn ($date): bool => $date instanceof Carbon
            ));
            usort($dates, static fn (Carbon $a, Carbon $b): int => $a->getTimestamp() <=> $b->getTimestamp());
            $firstDate = $dates[0] ?? null;
            $latestDate = $dates !== [] ? $dates[count($dates) - 1] : null;
            $latest = $group[0];

            $aqsValues = array_values(array_filter(
                array_map(static fn (array $item) => $item['aqs'], $group),
                static fn ($value): bool => $value !== null
            ));
            $averageAqs = $aqsValues !== [] ? round(array_sum($aqsValues) / count($aqsValues), 1) : null;

            $statusCounts = ['Green' => 0, 'Amber' => 0, 'Red' => 0];
            foreach ($group as $item) {
                if (isset($statusCounts[$item['status']])) {
                    $statusCounts[$item['status']]++;
                }
            }

            $qaNames = array_values(array_unique(array_filter(array_map(
                static fn (array $item): string => $item['qa_name'],
                $group
            ))));
            $auditTypes = array_values(array_unique(array_filter(array_map(
                fn (array $item): string => $item['audit_type'],
                $group
            ))));

            $parameterPercentages = [];
            foreach (range('A', 'H') as $code) {
                $recorded = 0;
                $passOrNa = 0;
                foreach ($group as $item) {
                    $rating = strtolower(trim((string) ($item['parameter_map'][$code]['rating'] ?? '')));
                    if (!in_array($rating, ['pass', 'fail', 'na'], true)) {
                        continue;
                    }
                    $recorded++;
                    if ($rating === 'pass' || $rating === 'na') {
                        $passOrNa++;
                    }
                }
                // 0 is an intentional result; StrictNullComparison preserves it in Excel.
                $parameterPercentages[$code] = $recorded > 0 ? $passOrNa / $recorded : null;
            }

            $rows[] = [
                $latest['counsellor_name'],
                $latest['team_name'],
                $latest['phone'] !== '' ? $latest['phone'] : null,
                count($group),
                $firstDate ? ExcelDate::dateTimeToExcel($firstDate) : null,
                $latestDate ? ExcelDate::dateTimeToExcel($latestDate) : null,
                $averageAqs,
                $this->aggregateStatus($averageAqs),
                $statusCounts['Green'],
                $statusCounts['Amber'],
                $statusCounts['Red'],
                implode(', ', $qaNames),
                implode(', ', array_map(fn (string $value): string => $this->titleCase($value), $auditTypes)),
                $parameterPercentages['A'],
                $parameterPercentages['B'],
                $parameterPercentages['C'],
                $parameterPercentages['D'],
                $parameterPercentages['E'],
                $parameterPercentages['F'],
                $parameterPercentages['G'],
                $parameterPercentages['H'],
                trim($latest['feedback']) !== '' ? $latest['feedback'] : null,
            ];
        }

        usort($rows, static fn (array $a, array $b): int => ((float) ($b[5] ?? 0)) <=> ((float) ($a[5] ?? 0)));
        return $rows;
    }

    private function normalisePhoneForGrouping(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }
        return $digits;
    }

    private function normaliseStatus($status): string
    {
        return match (strtolower(trim((string) $status))) {
            'green' => 'Green',
            'amber' => 'Amber',
            'red' => 'Red',
            default => 'Unclassified',
        };
    }

    private function aggregateStatus($averageAqs): string
    {
        if ($averageAqs === null) {
            return 'Unclassified';
        }
        if ((float) $averageAqs >= 100.0) {
            return 'Green';
        }
        if ((float) $averageAqs >= 88.0) {
            return 'Amber';
        }
        return 'Red';
    }

    private function titleCase(string $value): string
    {
        $value = trim(str_replace(['_', '-'], ' ', $value));
        return $value === '' ? '—' : ucwords($value);
    }
}

/** Shared layout, column formatting and full-row status colouring for QA report sheets. */
abstract class QAProfessionalReportSheet extends DefaultValueBinder implements FromArray, WithTitle, WithEvents, WithCustomValueBinder, WithStrictNullComparison
{
    protected array $rows;
    protected string $sheetTitle;
    protected int $headerRow;
    protected string $statusColumn;
    protected ?string $phoneColumn;
    protected array $columnWidths;
    protected array $dateColumns;
    protected array $percentageColumns;
    protected array $aqsColumns;
    protected array $longTextColumns;
    protected ?int $sectionRow;
    protected ?string $sectionEndColumn;

    public function __construct(
        array $rows,
        string $sheetTitle,
        int $headerRow,
        string $statusColumn,
        ?string $phoneColumn,
        array $columnWidths,
        array $dateColumns = [],
        array $percentageColumns = [],
        array $aqsColumns = [],
        array $longTextColumns = [],
        ?int $sectionRow = null,
        ?string $sectionEndColumn = null
    ) {
        $this->rows = $rows;
        $this->sheetTitle = $sheetTitle;
        $this->headerRow = $headerRow;
        $this->statusColumn = $statusColumn;
        $this->phoneColumn = $phoneColumn;
        $this->columnWidths = $columnWidths;
        $this->dateColumns = $dateColumns;
        $this->percentageColumns = $percentageColumns;
        $this->aqsColumns = $aqsColumns;
        $this->longTextColumns = $longTextColumns;
        $this->sectionRow = $sectionRow;
        $this->sectionEndColumn = $sectionEndColumn;
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function title(): string
    {
        return $this->sheetTitle;
    }

    public function bindValue(Cell $cell, $value): bool
    {
        // Keep phone numbers as text; this preserves leading zeroes and avoids scientific notation.
        if (
            $this->phoneColumn !== null
            && $cell->getRow() > $this->headerRow
            && $cell->getColumn() === $this->phoneColumn
            && $value !== null
            && $value !== ''
        ) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function registerEvents(): array
    {
        return [AfterSheet::class => [$this, 'afterSheet']];
    }

    public function afterSheet(AfterSheet $event): void
    {
        $sheet = $event->sheet->getDelegate();
        $lastRow = max(1, $sheet->getHighestRow());
        $lastColumn = $sheet->getHighestColumn();

        $sheet->mergeCells('A1:' . $lastColumn . '1');
        $sheet->mergeCells('A2:' . $lastColumn . '2');
        if ($this->sectionRow !== null && $this->sectionEndColumn !== null) {
            $sheet->mergeCells('A' . $this->sectionRow . ':' . $this->sectionEndColumn . $this->sectionRow);
        }

        $sheet->getDefaultRowDimension()->setRowHeight(24);
        $sheet->getRowDimension(1)->setRowHeight(32);
        $sheet->getRowDimension(2)->setRowHeight(28);
        $sheet->getRowDimension($this->headerRow)->setRowHeight(34);

        $sheet->getStyle('A1:' . $lastColumn . '1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 16],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '17365D']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->getStyle('A2:' . $lastColumn . '2')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '44546A'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EAF0F6']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);

        if ($this->sectionRow !== null && $this->sectionEndColumn !== null) {
            $sectionRange = 'A' . $this->sectionRow . ':' . $this->sectionEndColumn . $this->sectionRow;
            $sheet->getRowDimension($this->sectionRow)->setRowHeight(25);
            $sheet->getStyle($sectionRange)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '17365D'], 'size' => 12],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DCE6F1']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        $headerRange = 'A' . $this->headerRow . ':' . $lastColumn . $this->headerRow;
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '17365D']]],
        ]);

        if ($lastRow > $this->headerRow) {
            $bodyRange = 'A' . ($this->headerRow + 1) . ':' . $lastColumn . $lastRow;
            $sheet->getStyle($bodyRange)->applyFromArray([
                'font' => ['color' => ['rgb' => '243247'], 'size' => 10],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]],
            ]);

            // Light banding for neutral/unclassified records; status fills below take precedence.
            for ($row = $this->headerRow + 1; $row <= $lastRow; $row++) {
                if ($row % 2 === 0) {
                    $sheet->getStyle('A' . $row . ':' . $lastColumn . $row)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F7F9FC']],
                    ]);
                }
            }
        }

        foreach ($this->columnWidths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        foreach ($this->dateColumns as $column) {
            if ($lastRow > $this->headerRow) {
                $sheet->getStyle($column . ($this->headerRow + 1) . ':' . $column . $lastRow)
                    ->getNumberFormat()->setFormatCode('dd mmm yyyy, h:mm AM/PM');
            }
        }
        foreach ($this->percentageColumns as $column) {
            if ($lastRow > $this->headerRow) {
                $sheet->getStyle($column . ($this->headerRow + 1) . ':' . $column . $lastRow)
                    ->getNumberFormat()->setFormatCode('0.0%');
            }
        }
        foreach ($this->aqsColumns as $column) {
            if ($lastRow > $this->headerRow) {
                $sheet->getStyle($column . ($this->headerRow + 1) . ':' . $column . $lastRow)
                    ->getNumberFormat()->setFormatCode('0.0"%"');
            }
        }
        foreach ($this->longTextColumns as $column) {
            $sheet->getStyle($column . '1:' . $column . $lastRow)->getAlignment()->setWrapText(true);
        }

        // Shade each full record based on its recorded or aggregate QA status.
        if ($lastRow > $this->headerRow) {
            for ($row = $this->headerRow + 1; $row <= $lastRow; $row++) {
                $status = strtolower(trim((string) $sheet->getCell($this->statusColumn . $row)->getValue()));
                $fill = match ($status) {
                    'green' => 'D9EAD3',
                    'amber' => 'FFF2CC',
                    'red' => 'F4CCCC',
                    default => null,
                };
                if ($fill !== null) {
                    $sheet->getStyle('A' . $row . ':' . $lastColumn . $row)->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $fill]],
                    ]);
                }
            }
        }

        $sheet->freezePane('A' . ($this->headerRow + 1));
        $sheet->setAutoFilter('A' . $this->headerRow . ':' . $lastColumn . max($this->headerRow, $lastRow));
        $sheet->getPageSetup()->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)->setFitToWidth(1)->setFitToHeight(0);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($this->headerRow, $this->headerRow);
        $sheet->getPageMargins()->setTop(0.35)->setBottom(0.35)->setLeft(0.25)->setRight(0.25);
    }
}

final class QAPerformanceSummarySheet extends QAProfessionalReportSheet
{
    public function __construct(
        array $counsellorRows,
        string $metadata,
        int $totalAudits,
        int $greenAudits,
        int $amberAudits,
        int $redAudits,
        $averageAqs
    ) {
        $rows = [
            array_merge(['QA PERFORMANCE SUMMARY'], array_fill(0, 7, null)),
            array_merge([$metadata], array_fill(0, 7, null)),
            array_fill(0, 8, null),
            ['TOTAL AUDITS', $totalAudits, 'GREEN AUDITS', $greenAudits, 'AMBER AUDITS', $amberAudits, 'RED AUDITS', $redAudits],
            ['AVERAGE AQS', $averageAqs !== null ? (float) $averageAqs : null, 'Counsellor performance is summarized below. Repeated student audits are combined on the Student-wise Aggregate sheet.', null, null, null, null, null],
            array_fill(0, 8, null),
            array_merge(['COUNSELLOR PERFORMANCE'], array_fill(0, 7, null)),
            ['Counsellor', 'Team', 'Total Audits', 'Green', 'Amber', 'Red', 'Average AQS', 'Overall Status'],
        ];
        foreach ($counsellorRows as $row) {
            $rows[] = $row;
        }

        parent::__construct(
            $rows,
            'QA Performance Summary',
            8,
            'H',
            null,
            ['A' => 28, 'B' => 22, 'C' => 14, 'D' => 12, 'E' => 12, 'F' => 12, 'G' => 16, 'H' => 18],
            [],
            [],
            ['G'],
            [],
            7,
            'H'
        );
    }

    public function afterSheet(AfterSheet $event): void
    {
        parent::afterSheet($event);
        $sheet = $event->sheet->getDelegate();

        // KPI strip on row 4.
        foreach (['A', 'C', 'E', 'G'] as $column) {
            $sheet->getStyle($column . '4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '44546A'], 'size' => 9],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EAF0F6']],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            ]);
        }
        foreach (['B', 'D', 'F', 'H'] as $column) {
            $sheet->getStyle($column . '4')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '17365D'], 'size' => 14],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F7F9FC']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }
        $sheet->getStyle('A5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '44546A'], 'size' => 9],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'EAF0F6']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('B5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => '17365D'], 'size' => 14],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F7F9FC']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle('B5')->getNumberFormat()->setFormatCode('0.0"%"');
        $sheet->mergeCells('C5:H5');
        $sheet->getStyle('C5:H5')->applyFromArray([
            'font' => ['italic' => true, 'color' => ['rgb' => '64748B'], 'size' => 9],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F7F9FC']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(34);
        $sheet->getRowDimension(5)->setRowHeight(32);
    }
}

final class QAStudentAggregateSheet extends QAProfessionalReportSheet
{
    public function __construct(array $aggregateRows, string $metadata)
    {
        $rows = [
            array_merge(['STUDENT-WISE AGGREGATE'], array_fill(0, 21, null)),
            array_merge([$metadata], array_fill(0, 21, null)),
            array_fill(0, 22, null),
            [
                'Counsellor', 'Team', 'Student / Lead Phone Number', 'Audit Count',
                'First Audit', 'Latest Audit', 'Average AQS', 'Aggregate Status',
                'Green Audits', 'Amber Audits', 'Red Audits', 'QA Reviewers', 'Audit Types',
                'A Pass/NA %', 'B Pass/NA %', 'C Pass/NA %', 'D Pass/NA %',
                'E Pass/NA %', 'F Pass/NA %', 'G Pass/NA %', 'H Pass/NA %',
                'Latest QA Feedback',
            ],
        ];
        foreach ($aggregateRows as $row) {
            $rows[] = $row;
        }

        parent::__construct(
            $rows,
            'Student-wise Aggregate',
            4,
            'H',
            'C',
            [
                'A' => 27, 'B' => 21, 'C' => 24, 'D' => 12, 'E' => 22, 'F' => 22,
                'G' => 15, 'H' => 18, 'I' => 13, 'J' => 13, 'K' => 13, 'L' => 28,
                'M' => 18, 'N' => 14, 'O' => 14, 'P' => 14, 'Q' => 14, 'R' => 14,
                'S' => 14, 'T' => 14, 'U' => 14, 'V' => 42,
            ],
            ['E', 'F'],
            ['N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U'],
            ['G'],
            ['L', 'M', 'V']
        );
    }
}

final class QAIndividualAuditDetailsSheet extends QAProfessionalReportSheet
{
    public function __construct(array $detailRows, string $metadata)
    {
        $rows = [
            array_merge(['INDIVIDUAL AUDIT DETAILS'], array_fill(0, 25, null)),
            array_merge([$metadata], array_fill(0, 25, null)),
            array_fill(0, 26, null),
            [
                'Audit Date', 'Audit ID', 'Counsellor', 'Team', 'QA Reviewer', 'Audit Type',
                'Student / Lead Phone Number',
                'A Rating', 'A Reason', 'B Rating', 'B Reason', 'C Rating', 'C Reason',
                'D Rating', 'D Reason', 'E Rating', 'E Reason', 'F Rating', 'F Reason',
                'G Rating', 'G Reason', 'H Rating', 'H Reason', 'AQS', 'Status', 'QA Feedback',
            ],
        ];
        foreach ($detailRows as $row) {
            $rows[] = $row;
        }

        parent::__construct(
            $rows,
            'Individual Audit Details',
            4,
            'Y',
            'G',
            [
                'A' => 23, 'B' => 11, 'C' => 27, 'D' => 21, 'E' => 25, 'F' => 16, 'G' => 24,
                'H' => 12, 'I' => 36, 'J' => 12, 'K' => 36, 'L' => 12, 'M' => 36,
                'N' => 12, 'O' => 36, 'P' => 12, 'Q' => 36, 'R' => 12, 'S' => 36,
                'T' => 12, 'U' => 36, 'V' => 12, 'W' => 36, 'X' => 12, 'Y' => 15, 'Z' => 44,
            ],
            ['A'],
            [],
            ['X'],
            ['I', 'K', 'M', 'O', 'Q', 'S', 'U', 'W', 'Z']
        );
    }
}
