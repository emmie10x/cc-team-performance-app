<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Export;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * QA Audit History workbook.
 * Compatibility hotfix: use PhpSpreadsheet DefaultValueBinder and A1-style cell addresses.
 *
 * Sheet 1 aggregates repeat audits by counsellor + normalized student/lead phone.
 * Sheet 2 preserves each matching audit as an individual detail row.
 * Both sheets colour the complete data row based on the relevant AQS status.
 */
class QAAuditHistoryExport implements Export, WithMultipleSheets
{
    private array $accessibleTeamIds;

    public function __construct(
        array $teamIds,
        private Carbon $periodStart,
        private Carbon $periodEnd,
        private $selectedTeamId = null,
        private $selectedCounsellorId = null,
        private $selectedAuditType = 'all',
        private $selectedAqsStatus = 'all'
    ) {
        $this->accessibleTeamIds = collect($teamIds)
            ->map(static fn ($id): int => (int) $id)
            ->filter(static fn (int $id): bool => $id > 0)
            ->unique()
            ->values()
            ->all();
    }

    public function sheets(): array
    {
        $records = $this->loadAuditRecords();
        $aggregateRows = $this->buildAggregateRows($records);
        $detailRows = array_map(
            static fn (array $record): array => $record['detail_row'],
            $records
        );

        return [
            new QAAuditHistoryAggregateSheet($aggregateRows),
            new QAAuditHistoryDetailSheet($detailRows),
        ];
    }

    /**
     * Load only audits visible to this QA user's accessible teams and filters.
     * Phone comparison ignores spaces, brackets, hyphens and other punctuation.
     */
    private function loadAuditRecords(): array
    {
        if ($this->accessibleTeamIds === []) {
            return [];
        }

        $query = DB::table('qa_audits')
            ->join('counsellors', 'counsellors.id', '=', 'qa_audits.counsellor_id')
            ->join('teams', 'teams.id', '=', 'qa_audits.team_id')
            ->leftJoin('users', 'users.id', '=', 'qa_audits.qa_user_id')
            ->whereIn('qa_audits.team_id', $this->accessibleTeamIds)
            ->whereBetween('qa_audits.audited_at', [
                $this->periodStart,
                $this->periodEnd,
            ])
            ->select([
                'qa_audits.id',
                'qa_audits.counsellor_id',
                'qa_audits.team_id',
                'qa_audits.qa_user_id',
                'qa_audits.audit_type',
                'qa_audits.phone_number',
                'qa_audits.audited_at',
                'qa_audits.aqs_percentage',
                'qa_audits.qa_status',
                'qa_audits.feedback',
                'counsellors.name as counsellor_name',
                'teams.name as team_name',
                DB::raw("COALESCE(users.name, 'Former QA user') as qa_name"),
            ]);

        if ($this->selectedTeamId !== null && $this->selectedTeamId !== '') {
            $selectedTeamId = (int) $this->selectedTeamId;
            if (! in_array($selectedTeamId, $this->accessibleTeamIds, true)) {
                return [];
            }
            $query->where('qa_audits.team_id', $selectedTeamId);
        }

        if ($this->selectedCounsellorId !== null && $this->selectedCounsellorId !== '') {
            $query->where('qa_audits.counsellor_id', (int) $this->selectedCounsellorId);
        }

        $auditType = strtolower(trim((string) $this->selectedAuditType));
        if ($auditType === 'live') {
            $query->where('qa_audits.audit_type', 'live');
        } elseif ($auditType === 'regular') {
            $query->where('qa_audits.audit_type', 'regular')
                ->whereNotExists(static function ($subquery) {
                    $subquery->selectRaw('1')->from('qa_extra_audit_requests as ear')
                        ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
                });
        } elseif ($auditType === 'extra') {
            $query->whereExists(static function ($subquery) {
                $subquery->selectRaw('1')->from('qa_extra_audit_requests as ear')
                    ->whereColumn('ear.completed_audit_id', 'qa_audits.id');
            });
        }

        $aqsStatus = strtolower(trim((string) $this->selectedAqsStatus));
        if (in_array($aqsStatus, ['green', 'amber', 'red'], true)) {
            $query->where('qa_audits.qa_status', $aqsStatus);
        }

        $audits = $query
            ->orderByDesc('qa_audits.audited_at')
            ->orderByDesc('qa_audits.id')
            ->get();

        if ($audits->isEmpty()) {
            return [];
        }

        $extraAuditIds = DB::table('qa_extra_audit_requests')
            ->whereNotNull('completed_audit_id')
            ->whereIn('completed_audit_id', $audits->pluck('id')->all())
            ->pluck('completed_audit_id')
            ->map(static fn ($id): int => (int) $id)
            ->all();
        $extraAuditLookup = array_fill_keys($extraAuditIds, true);

        $auditIds = $audits->pluck('id')->map(static fn ($id): int => (int) $id)->all();
        $parametersByAudit = DB::table('qa_audit_parameters')
            ->whereIn('qa_audit_id', $auditIds)
            ->orderBy('parameter_code')
            ->get()
            ->groupBy('qa_audit_id');

        $records = [];
        foreach ($audits as $audit) {
            $auditDate = Carbon::parse($audit->audited_at);
            $parameterMap = [];
            foreach ($parametersByAudit->get($audit->id, collect()) as $parameter) {
                $code = strtoupper((string) $parameter->parameter_code);
                if (! in_array($code, range('A', 'H'), true)) {
                    continue;
                }

                $parameterMap[$code] = [
                    'rating' => strtolower(trim((string) ($parameter->rating ?? ''))),
                    'reason' => (string) ($parameter->detailed_reason ?? ''),
                ];
            }

            $phone = trim((string) ($audit->phone_number ?? ''));
            $phoneDigits = $this->normalisePhoneForGrouping($phone);
            $status = $this->normaliseStatus($audit->qa_status ?? '');
            $ratings = [];
            $reasons = [];
            foreach (range('A', 'H') as $code) {
                $rating = $parameterMap[$code]['rating'] ?? '';
                $ratings[$code] = match ($rating) {
                    'pass' => 'Pass',
                    'fail' => 'Fail',
                    'na' => 'NA',
                    default => '',
                };
                $reasons[$code] = $parameterMap[$code]['reason'] ?? '';
            }

            $detailRow = [
                ExcelDate::dateTimeToExcel($auditDate),
                (string) $audit->counsellor_name,
                (string) $audit->team_name,
                (string) $audit->qa_name,
                $this->titleCase(isset($extraAuditLookup[(int) $audit->id]) ? 'extra' : ($audit->audit_type ?? '')),
                $phone,
            ];
            foreach (range('A', 'H') as $code) {
                $detailRow[] = $ratings[$code];
                $detailRow[] = $reasons[$code] !== '' ? $reasons[$code] : null;
            }
            $detailRow[] = $audit->aqs_percentage !== null ? (float) $audit->aqs_percentage : null;
            $detailRow[] = $status;
            $detailRow[] = $audit->feedback !== null ? (string) $audit->feedback : null;

            $records[] = [
                'audit_id' => (int) $audit->id,
                'counsellor_id' => (int) $audit->counsellor_id,
                'counsellor_name' => (string) $audit->counsellor_name,
                'team_name' => (string) $audit->team_name,
                'qa_name' => (string) $audit->qa_name,
                'audit_type' => isset($extraAuditLookup[(int) $audit->id]) ? 'extra' : strtolower((string) $audit->audit_type),
                'phone' => $phone,
                'phone_key' => $phoneDigits,
                'audit_date' => $auditDate,
                'aqs' => $audit->aqs_percentage !== null ? (float) $audit->aqs_percentage : null,
                'status' => $status,
                'feedback' => (string) ($audit->feedback ?? ''),
                'ratings' => $parameterMap,
                'detail_row' => $detailRow,
            ];
        }

        return $records;
    }

    /** One row per counsellor and student/lead phone number. */
    private function buildAggregateRows(array $records): array
    {
        $groups = [];
        foreach ($records as $record) {
            // If a phone is missing, keep each audit separate; do not combine unknown students.
            $phoneKey = $record['phone_key'] !== ''
                ? $record['phone_key']
                : 'missing-phone-audit-' . $record['audit_id'];
            $key = $record['counsellor_id'] . '|' . $phoneKey;
            $groups[$key][] = $record;
        }

        $rows = [];
        foreach ($groups as $group) {
            $dates = array_map(static fn (array $item) => $item['audit_date'], $group);
            usort($dates, static fn (Carbon $a, Carbon $b): int => $a->getTimestamp() <=> $b->getTimestamp());
            $firstDate = $dates[0] ?? null;
            $latestDate = $dates !== [] ? $dates[count($dates) - 1] : null;

            // Input query is newest-first, so first item is the latest record.
            $latestRecord = $group[0];
            $aqsValues = array_values(array_filter(
                array_map(static fn (array $item) => $item['aqs'], $group),
                static fn ($value): bool => $value !== null
            ));
            $averageAqs = $aqsValues !== [] ? array_sum($aqsValues) / count($aqsValues) : null;
            $aggregateStatus = $this->aggregateStatus($averageAqs);

            $qaNames = array_values(array_unique(array_filter(array_map(
                static fn (array $item): string => $item['qa_name'],
                $group
            ))));
            $auditTypes = array_values(array_unique(array_filter(array_map(
                static fn (array $item): string => $item['audit_type'],
                $group
            ))));

            $parameterPercentages = [];
            foreach (range('A', 'H') as $code) {
                $recorded = 0;
                $passOrNa = 0;
                foreach ($group as $item) {
                    $rating = strtolower(trim((string) ($item['ratings'][$code]['rating'] ?? '')));
                    if (! in_array($rating, ['pass', 'fail', 'na'], true)) {
                        continue;
                    }
                    $recorded++;
                    if ($rating === 'pass' || $rating === 'na') {
                        $passOrNa++;
                    }
                }
                $parameterPercentages[$code] = $recorded > 0 ? $passOrNa / $recorded : null;
            }

            $rows[] = [
                $latestRecord['counsellor_name'],
                $latestRecord['team_name'],
                $latestRecord['phone'],
                count($group),
                $firstDate ? ExcelDate::dateTimeToExcel($firstDate) : null,
                $latestDate ? ExcelDate::dateTimeToExcel($latestDate) : null,
                $averageAqs !== null ? round($averageAqs, 1) : null,
                $aggregateStatus,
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
                trim($latestRecord['feedback']) !== '' ? $latestRecord['feedback'] : null,
            ];
        }

        // Newest latest audit first in the aggregate sheet.
        usort($rows, static function (array $a, array $b): int {
            return ((float) ($b[5] ?? 0)) <=> ((float) ($a[5] ?? 0));
        });

        return $rows;
    }

    private function normalisePhoneForGrouping(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        // Treat common Indian formats as the same number (e.g. +91 9876543210 and 9876543210).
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

    private function aggregateStatus(?float $averageAqs): string
    {
        if ($averageAqs === null) {
            return 'Unclassified';
        }

        if ($averageAqs >= 99.5) {
            return 'Green';
        }

        if ($averageAqs >= 88) {
            return 'Amber';
        }

        return 'Red';
    }

    private function titleCase($value): string
    {
        $value = trim(str_replace(['_', '-'], ' ', (string) $value));
        return $value === '' ? '—' : ucwords(strtolower($value));
    }
}

/** Common formatting for each sheet; complete rows are filled by status. */
abstract class QAAuditHistoryBaseSheet extends DefaultValueBinder implements FromArray, WithHeadings, WithTitle, WithEvents, WithCustomValueBinder, WithStrictNullComparison
{
    protected array $rows;
    protected array $columnWidths;
    protected string $sheetTitle;
    protected string $statusColumn;
    protected ?string $phoneColumn;
    protected array $dateColumns;
    protected array $percentColumns;
    protected array $longTextColumns;

    public function __construct(
        array $rows,
        string $sheetTitle,
        string $statusColumn,
        ?string $phoneColumn,
        array $columnWidths,
        array $dateColumns = [],
        array $percentColumns = [],
        array $longTextColumns = []
    ) {
        $this->rows = $rows;
        $this->sheetTitle = $sheetTitle;
        $this->statusColumn = $statusColumn;
        $this->phoneColumn = $phoneColumn;
        $this->columnWidths = $columnWidths;
        $this->dateColumns = $dateColumns;
        $this->percentColumns = $percentColumns;
        $this->longTextColumns = $longTextColumns;
    }

    public function bindValue(Cell $cell, $value): bool
    {
        // Keep phone numbers as text at write time so leading zeroes are preserved.
        if (
            $this->phoneColumn !== null
            && $cell->getRow() > 1
            && $cell->getColumn() === $this->phoneColumn
            && $value !== null
            && $value !== ''
        ) {
            $cell->setValueExplicit((string) $value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function array(): array
    {
        return $this->rows;
    }

    public function title(): string
    {
        return $this->sheetTitle;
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
        $fullRange = 'A1:' . $lastColumn . $lastRow;

        $sheet->freezePane('A2');
        $sheet->setAutoFilter('A1:' . $lastColumn . $lastRow);
        $sheet->getDefaultRowDimension()->setRowHeight(20);
        $sheet->getRowDimension(1)->setRowHeight(32);

        $sheet->getStyle('A1:' . $lastColumn . '1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        if ($lastRow > 1) {
            $sheet->getStyle('A2:' . $lastColumn . $lastRow)->applyFromArray([
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'D9E2F3'],
                    ],
                ],
            ]);
        }

        foreach ($this->columnWidths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }

        foreach ($this->dateColumns as $column) {
            if ($lastRow > 1) {
                $sheet->getStyle($column . '2:' . $column . $lastRow)
                    ->getNumberFormat()->setFormatCode('dd mmm yyyy, h:mm AM/PM');
            }
        }

        foreach ($this->percentColumns as $column) {
            if ($lastRow > 1) {
                $sheet->getStyle($column . '2:' . $column . $lastRow)
                    ->getNumberFormat()->setFormatCode('0.0%');
            }
        }

        foreach ($this->longTextColumns as $column) {
            $sheet->getStyle($column . '1:' . $column . $lastRow)->getAlignment()->setWrapText(true);
        }

        // Write phone values explicitly as text to preserve leading zeroes and long numbers.
        if ($this->phoneColumn !== null && $lastRow > 1) {
            for ($row = 2; $row <= $lastRow; $row++) {
                $value = $sheet->getCell($this->phoneColumn . $row)->getValue();
                if ($value !== null && $value !== '') {
                    $sheet->setCellValueExplicit(
                        $this->phoneColumn . $row,
                        (string) $value,
                        DataType::TYPE_STRING
                    );
                }
            }
        }

        // Status fill is applied across every column of each data row, not just the Status cell.
        $statusColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($this->statusColumn);
        $statusColumnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($statusColumnIndex);
        for ($row = 2; $row <= $lastRow; $row++) {
            // Use A1-style coordinates for compatibility with PhpSpreadsheet 2.x+.
            $status = strtolower(trim((string) $sheet->getCell($statusColumnLetter . $row)->getValue()));
            $fill = match ($status) {
                'green' => 'D9EAD3',
                'amber' => 'FFF2CC',
                'red' => 'F4CCCC',
                default => null,
            };
            if ($fill !== null) {
                $sheet->getStyle('A' . $row . ':' . $lastColumn . $row)->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => $fill],
                    ],
                ]);
            }
        }

        // Keep body alignment practical and the output readable.
        $sheet->getStyle($fullRange)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    }
}

final class QAAuditHistoryAggregateSheet extends QAAuditHistoryBaseSheet
{
    public function __construct(array $rows)
    {
        parent::__construct(
            $rows,
            'Student-wise Aggregate',
            'H',
            'C',
            [
                'A' => 26, 'B' => 20, 'C' => 23, 'D' => 12,
                'E' => 22, 'F' => 22, 'G' => 15, 'H' => 18,
                'I' => 28, 'J' => 18,
                'K' => 14, 'L' => 14, 'M' => 14, 'N' => 14,
                'O' => 14, 'P' => 14, 'Q' => 14, 'R' => 14,
                'S' => 42,
            ],
            ['E', 'F'],
            ['K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R'],
            ['I', 'S']
        );
    }

    public function headings(): array
    {
        return [
            'Counsellor', 'Team', 'Student / Lead Phone Number', 'Audit Count',
            'First Audit', 'Latest Audit', 'Average AQS', 'Aggregate Status',
            'QA Reviewers', 'Audit Types',
            'A Pass/NA %', 'B Pass/NA %', 'C Pass/NA %', 'D Pass/NA %',
            'E Pass/NA %', 'F Pass/NA %', 'G Pass/NA %', 'H Pass/NA %',
            'Latest QA Feedback',
        ];
    }
}

final class QAAuditHistoryDetailSheet extends QAAuditHistoryBaseSheet
{
    public function __construct(array $rows)
    {
        parent::__construct(
            $rows,
            'Individual Audit Details',
            'X',
            'F',
            [
                'A' => 23, 'B' => 26, 'C' => 20, 'D' => 24, 'E' => 14, 'F' => 24,
                'G' => 12, 'H' => 32, 'I' => 12, 'J' => 32, 'K' => 12, 'L' => 32,
                'M' => 12, 'N' => 32, 'O' => 12, 'P' => 32, 'Q' => 12, 'R' => 32,
                'S' => 12, 'T' => 32, 'U' => 12, 'V' => 32, 'W' => 12, 'X' => 15, 'Y' => 42,
            ],
            ['A'],
            [],
            ['H', 'J', 'L', 'N', 'P', 'R', 'T', 'V', 'Y']
        );
    }

    public function headings(): array
    {
        return [
            'Audit Date', 'Counsellor', 'Team', 'QA', 'Audit Type',
            'Student / Lead Phone Number',
            'A Rating', 'A Reason', 'B Rating', 'B Reason',
            'C Rating', 'C Reason', 'D Rating', 'D Reason',
            'E Rating', 'E Reason', 'F Rating', 'F Reason',
            'G Rating', 'G Reason', 'H Rating', 'H Reason',
            'AQS', 'Status', 'QA Feedback',
        ];
    }

    public function afterSheet(AfterSheet $event): void
    {
        parent::afterSheet($event);
        $sheet = $event->sheet->getDelegate();
        $lastRow = $sheet->getHighestRow();
        if ($lastRow > 1) {
            $sheet->getStyle('W2:W' . $lastRow)
                ->getNumberFormat()->setFormatCode('0.0"%"');
        }
    }
}
