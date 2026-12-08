<?php



declare(strict_types=1);



namespace App\Exports;



use App\Models\AcademicYear;

use App\Models\Counsellor;

use App\Models\DailyApplicationCount;

use App\Models\PerformanceTarget;

use App\Models\Team;

use Carbon\Carbon;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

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

    * MIS workbook that follows the uploaded teamwise monthly-performance layout.

    * Actual applications come from daily_application_counts; official monthly

    * targets come from performance_targets. Unsupported target types are left blank.

    */

class MISApplicationTeamwiseReportExport implements Export, WithMultipleSheets

{

          public function __construct(

                    protected array $accessibleTeamIds,

                    protected Carbon $periodStart,

                    protected Carbon $periodEnd,

                    protected ?int $selectedTeamId = null,

          ) {

          }



          public function sheets(): array

          {

                    $teamIds = $this->scopedTeamIds();



                    $teams = $teamIds === []

                              ? collect()

                              : Team::query()

                                        ->where('is_active', true)

                                        ->whereIn('id', $teamIds)

                                        ->orderBy('name')

                                        ->get();



                    $counsellors = $teamIds === []

                              ? collect()

                              : Counsellor::query()

                                        ->with('team')

                                        ->where('is_active', true)

                                        ->whereNotIn('name', ['Total', 'Grand Total'])

                                        ->whereIn('team_id', $teamIds)

                                        ->orderBy('team_id')

                                        ->orderBy('name')

                                        ->get();



                    $targets = $this->targetMap($counsellors, $teamIds);

                    $achieved = $this->achievedMap($counsellors, $teamIds);



                    $sheets = [

                              new MISApplicationTeamwiseSummarySheet(

                                        $teams,

                                        $counsellors,

                                        $targets,

                                        $achieved,

                                        $this->periodStart,

                                        $this->periodEnd,

                              ),

                    ];



                    $usedTitles = ['Team Targets Summary' => true];

                    foreach ($teams as $team) {

                              $title = $this->safeSheetTitle((string) $team->name, $usedTitles);

                              $usedTitles[$title] = true;



                              $teamCounsellors = $counsellors

                                        ->filter(static fn (Counsellor $counsellor): bool =>

                                                  (int) $counsellor->team_id === (int) $team->id

                                        )

                                        ->values();



                              $sheets[] = new MISApplicationTeamwiseTeamSheet(

                                        $team,

                                        $teamCounsellors,

                                        $targets,

                                        $achieved,

                                        $this->periodStart,

                                        $this->periodEnd,

                                        $title,

                              );

                    }



                    return $sheets;

          }



          /** Only IDs accessible to the signed-in user can enter the workbook. */

          protected function scopedTeamIds(): array

          {

                    $allowed = collect($this->accessibleTeamIds)

                              ->map(static fn ($id): int => (int) $id)

                              ->filter(static fn (int $id): bool => $id > 0)

                              ->unique()

                              ->values()

                              ->all();



                    if ($this->selectedTeamId !== null) {

                              return in_array($this->selectedTeamId, $allowed, true)

                                        ? [$this->selectedTeamId]

                                        : [];

                    }



                    return $allowed;

          }



          protected function targetMap(Collection $counsellors, array $teamIds): Collection

          {

                    $counsellorIds = $counsellors

                              ->pluck('id')

                              ->map(static fn ($id): int => (int) $id)

                              ->values()

                              ->all();



                    if ($counsellorIds === [] || $teamIds === []) {

                              return collect();

                    }



                    $academicYearIds = AcademicYear::query()

                              ->whereDate('start_date', '<=', $this->periodEnd->toDateString())

                              ->whereDate('end_date', '>=', $this->periodStart->toDateString())

                              ->pluck('id')

                              ->map(static fn ($id): int => (int) $id)

                              ->values()

                              ->all();



                    if ($academicYearIds === []) {

                              return collect();

                    }



                    $monthKeys = [];

                    $month = $this->periodStart->copy()->startOfMonth();

                    $lastMonth = $this->periodEnd->copy()->startOfMonth();

                    while ($month->lte($lastMonth)) {

                              $monthKeys[] = $month->toDateString();

                              $month->addMonth();

                    }



                    // Base targets belong to the currently active counsellor roster.
// Offboarded source counsellors are intentionally absent from $counsellors,
// so their released targets are not counted a second time here.
$map = PerformanceTarget::query()
    ->whereIn('academic_year_id', $academicYearIds)
    ->whereIn('team_id', $teamIds)
    ->whereIn('counsellor_id', $counsellorIds)
    ->where('target_scope', 'monthly_counsellor')
    ->whereIn('target_month', $monthKeys)
    ->get()
    ->groupBy('counsellor_id')
    ->map(static fn (Collection $rows): int => (int) $rows->sum('target'));

// Add only the amount actually allocated to each active recipient.
// The remaining unassigned balance is not performance credit.
$allocatedTargets = DB::table('counsellor_unassigned_allocations as allocation')
    ->join(
        'counsellor_unassigned_balances as balance',
        'balance.id',
        '=',
        'allocation.balance_id'
    )
    ->where('balance.balance_type', 'target')
    ->whereIn('balance.academic_year_id', $academicYearIds)
    ->whereIn('balance.period_month', $monthKeys)
    ->whereIn('allocation.destination_counsellor_id', $counsellorIds)
    ->whereIn('allocation.destination_team_id', $teamIds)
    ->selectRaw('allocation.destination_counsellor_id, SUM(allocation.amount) as allocated_amount')
    ->groupBy('allocation.destination_counsellor_id')
    ->get();

foreach ($allocatedTargets as $allocation) {
    $recipientId = (int) $allocation->destination_counsellor_id;
    $map->put(
        $recipientId,
        (int) ($map->get($recipientId, 0)) + (int) $allocation->allocated_amount
    );
}

return $map;

          }



          protected function achievedMap(Collection $counsellors, array $teamIds): Collection

          {

                    $counsellorIds = $counsellors

                              ->pluck('id')

                              ->map(static fn ($id): int => (int) $id)

                              ->values()

                              ->all();



                    if ($counsellorIds === [] || $teamIds === []) {

                              return collect();

                    }



                    // Base actuals are retained from the original daily application rows.
// Offboarded source counsellors are not in the active workbook roster.
$map = DailyApplicationCount::query()
    ->whereIn('team_id', $teamIds)
    ->whereIn('counsellor_id', $counsellorIds)
    ->whereBetween('application_date', [
        $this->periodStart->toDateString(),
        $this->periodEnd->toDateString(),
    ])
    ->selectRaw('counsellor_id, SUM(application_count) as achieved')
    ->groupBy('counsellor_id')
    ->get()
    ->mapWithKeys(static fn ($row): array => [
        (int) $row->counsellor_id => (int) $row->achieved,
    ]);

// Achievements are released at monthly granularity, not per application
// date. Credit them only when this export contains the whole calendar
// month; never invent a date for a daily or partial-month export.
$fullMonthKeys = $this->fullyCoveredMonthKeys();
if ($fullMonthKeys === []) {
    return $map;
}

$academicYearIds = AcademicYear::query()
    ->whereDate('start_date', '<=', $this->periodEnd->toDateString())
    ->whereDate('end_date', '>=', $this->periodStart->toDateString())
    ->pluck('id')
    ->map(static fn ($id): int => (int) $id)
    ->all();

if ($academicYearIds === []) {
    return $map;
}

// Add only allocations actually received by active counsellors.
// Unallocated achievements remain in the unassigned pool.
$allocatedAchievements = DB::table('counsellor_unassigned_allocations as allocation')
    ->join(
        'counsellor_unassigned_balances as balance',
        'balance.id',
        '=',
        'allocation.balance_id'
    )
    ->where('balance.balance_type', 'achievement')
    ->whereIn('balance.academic_year_id', $academicYearIds)
    ->whereIn('balance.period_month', $fullMonthKeys)
    ->whereIn('allocation.destination_counsellor_id', $counsellorIds)
    ->whereIn('allocation.destination_team_id', $teamIds)
    ->selectRaw('allocation.destination_counsellor_id, SUM(allocation.amount) as allocated_amount')
    ->groupBy('allocation.destination_counsellor_id')
    ->get();

foreach ($allocatedAchievements as $allocation) {
    $recipientId = (int) $allocation->destination_counsellor_id;
    $map->put(
        $recipientId,
        (int) ($map->get($recipientId, 0)) + (int) $allocation->allocated_amount
    );
}

return $map;

          }



          /**
     * Return month-start keys only for calendar months fully contained in
     * the selected export range. Monthly achievement credits cannot safely
     * be assigned to a partial month or a single report date.
     */
    protected function fullyCoveredMonthKeys(): array
    {
        $keys = [];
        $month = $this->periodStart->copy()->startOfMonth();
        $lastMonth = $this->periodEnd->copy()->startOfMonth();
        $rangeStart = $this->periodStart->copy()->startOfDay();
        $rangeEnd = $this->periodEnd->copy()->endOfDay();

        while ($month->lte($lastMonth)) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            if ($rangeStart->lte($monthStart) && $rangeEnd->gte($monthEnd)) {
                $keys[] = $monthStart->toDateString();
            }

            $month->addMonth();
        }

        return $keys;
    }

    protected function safeSheetTitle(string $requested, array $used): string

          {

                    $title = trim((string) preg_replace('/[\\\\[\\]:\*?\\/\\\\\\\\]/', ' ', $requested));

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



class MISApplicationTeamwiseSummarySheet implements FromArray, WithStrictNullComparison, WithTitle, WithStyles, WithColumnFormatting

{

          public function __construct(

                    protected Collection $teams,

                    protected Collection $counsellors,

                    protected Collection $targets,

                    protected Collection $achieved,

                    protected Carbon $periodStart,

                    protected Carbon $periodEnd,

          ) {

          }



          public function title(): string

          {

                    return 'Team Targets Summary';

          }



          public function array(): array

          {

                    $rows = [

                              ['MIS Teamwise Performance Report', '', '', '', '', '', ''],

                              ['Reporting Period', $this->periodLabel(), '', '', '', '', ''],

                              ['Team Scope', $this->teams->isEmpty() ? 'No accessible teams in this selection' : $this->teams->pluck('name')->implode(', '), '', '', '', '', ''],

                              // Use explicit empty cells so the spacer row is retained by the Excel exporter.

                              ['', '', '', '', '', '', ''],

                              ['S.No', 'Team Name', 'Active Counsellors', 'Official Target', 'Achieved', 'Pending', '% Achieved'],

                    ];



                    $grandCounsellors = 0;

                    $grandTarget = 0;

                    $grandAchieved = 0;

                    $serial = 1;



                    foreach ($this->teams as $team) {

                              $teamCounsellors = $this->counsellors->filter(

                                        static fn (Counsellor $counsellor): bool => (int) $counsellor->team_id === (int) $team->id

                              );



                              $target = 0;

                              $achieved = 0;

                              foreach ($teamCounsellors as $counsellor) {

                                        $target += (int) ($this->targets->get((int) $counsellor->id) ?? 0);

                                        $achieved += (int) ($this->achieved->get((int) $counsellor->id) ?? 0);

                              }



                              $pending = $target - $achieved;

                              $percentage = $target > 0 ? $achieved / $target : 0;



                              $grandCounsellors += $teamCounsellors->count();

                              $grandTarget += $target;

                              $grandAchieved += $achieved;



                              $rows[] = [$serial++, $team->name, $teamCounsellors->count(), $target, $achieved, $pending, $percentage];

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



                    $rows[] = [];

                    $rows[] = ['Note', 'One official monthly counsellor target is stored. Allocated target credits are reflected in the target month. Allocated achievement credits are included only when the report covers the full calendar month; daily and partial-month exports exclude them because no individual application date is stored.'];



                    return $rows;

          }



          protected function periodLabel(): string

          {

                    return $this->periodStart->isSameDay($this->periodEnd)

                              ? $this->periodStart->format('d M Y')

                              : $this->periodStart->format('d M Y') . ' to ' . $this->periodEnd->format('d M Y');

          }



          public function styles(Worksheet $sheet): array

          {

                    $lastDataRow = 5 + $this->teams->count();

                    $totalRow = $lastDataRow + 1;

                    $noteRow = $totalRow + 2;



                    $sheet->mergeCells('A1:G1');

                    $sheet->mergeCells('B2:G2');

                    $sheet->mergeCells('B3:G3');

                    $sheet->mergeCells("A{$noteRow}:G{$noteRow}");



                    $sheet->getStyle('A1:G1')->applyFromArray([

                              'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => 'FFFFFF']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],

                              'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],

                    ]);

                    $sheet->getStyle('A2:G3')->applyFromArray([

                              'font' => ['size' => 10, 'color' => ['rgb' => '334155']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],

                              'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],

                    ]);

                    $sheet->getStyle('A5:G5')->applyFromArray([

                              'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],

                              'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],

                    ]);

                    if ($totalRow >= 6) {

                              $sheet->getStyle("A6:G{$totalRow}")->applyFromArray([

                                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]],

                                        'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],

                              ]);

                              $sheet->getStyle("A{$totalRow}:G{$totalRow}")->applyFromArray([

                                        'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],

                                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],

                              ]);

                    }

                    $sheet->getStyle("A{$noteRow}:G{$noteRow}")->applyFromArray([

                              'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748B']],

                              'alignment' => ['wrapText' => true, 'vertical' => Alignment::VERTICAL_CENTER],

                    ]);



                    $sheet->getStyle("G6:G{$totalRow}")->getNumberFormat()->setFormatCode('0.0%');

                    $sheet->getStyle("D6:F{$totalRow}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');

                    $sheet->getColumnDimension('A')->setWidth(13);

                    $sheet->getColumnDimension('B')->setWidth(29);

                    $sheet->getColumnDimension('C')->setWidth(20);

                    foreach (['D', 'E', 'F'] as $column) {

                              $sheet->getColumnDimension($column)->setWidth(17);

                    }

                    $sheet->getColumnDimension('G')->setWidth(14);

                    $sheet->getRowDimension(1)->setRowHeight(28);

                    $sheet->getRowDimension(5)->setRowHeight(30);

                    $sheet->getRowDimension($noteRow)->setRowHeight(30);

                    $sheet->freezePane('A6');

                    if ($totalRow > 6) {

                              $sheet->setAutoFilter("A5:G" . ($totalRow - 1));

                    }



                    return [];

          }



          public function columnFormats(): array

          {

                    return ['D' => '#,##0;[Red]-#,##0', 'E' => '#,##0;[Red]-#,##0', 'F' => '#,##0;[Red]-#,##0', 'G' => '0.0%'];

          }

}



class MISApplicationTeamwiseTeamSheet implements FromArray, WithStrictNullComparison, WithTitle, WithStyles, WithColumnFormatting

{

          public function __construct(

                    protected Team $team,

                    protected Collection $counsellors,

                    protected Collection $targets,

                    protected Collection $achieved,

                    protected Carbon $periodStart,

                    protected Carbon $periodEnd,

                    protected string $sheetTitle,

          ) {

          }



          public function title(): string

          {

                    return $this->sheetTitle;

          }



          public function array(): array

          {

                    $rows = [

                              [$this->periodStart->format('F Y') . ' ' . $this->team->name . ' Team Performance Report', '', '', '', '', '', '', '', '', '', ''],

                              ['Reporting Period', $this->periodLabel(), '', '', '', '', '', '', '', '', ''],

                              ['Target Note', 'Non-Negotiable values are unavailable. Allocated target credits are reflected in the target month. Allocated achievement credits appear only for full calendar months; daily and partial-month exports exclude them because no application date is stored.', '', '', '', '', '', '', '', '', ''],

                              // Use explicit empty cells so the spacer row is retained by the Excel exporter.

                              ['', '', '', '', '', '', '', '', '', '', ''],

                              ['S.No', 'Counsellor Name', 'Agency Name', 'DOJ', 'Email ID', 'Non-Negotiable', 'Overall', 'Acknowledgment', 'Achieved', 'Pending', '%Achieved'],

                    ];



                    $grandTarget = 0;

                    $grandAchieved = 0;

                    $serial = 1;



                    foreach ($this->counsellors as $counsellor) {

                              $target = (int) ($this->targets->get((int) $counsellor->id) ?? 0);

                              $achieved = (int) ($this->achieved->get((int) $counsellor->id) ?? 0);

                              $pending = $target - $achieved;

                              $percentage = $target > 0 ? $achieved / $target : 0;



                              $grandTarget += $target;

                              $grandAchieved += $achieved;



                              $dojValue = null;

                              if (!empty($counsellor->doj)) {

                                        try {

                                                  $dojValue = ExcelDate::dateTimeToExcel(Carbon::parse($counsellor->doj)->startOfDay());

                                        } catch (\Throwable $e) {

                                                  $dojValue = null;

                                        }

                              }



                              $rows[] = [

                                        $serial++,

                                        trim((string) $counsellor->name),

                                        trim((string) ($counsellor->agency_name ?? '')),

                                        $dojValue,

                                        trim((string) ($counsellor->email ?? '')),

                                        null, // No independent Non-Negotiable target is stored in the current schema.

                                        $target,

                                        trim((string) ($counsellor->acknowledgment ?? '')),

                                        $achieved,

                                        $pending,

                                        $percentage,

                              ];

                    }



                    $rows[] = [

                              'Grand Total', '', '', '', '', null,

                              $grandTarget,

                              '',

                              $grandAchieved,

                              $grandTarget - $grandAchieved,

                              $grandTarget > 0 ? $grandAchieved / $grandTarget : 0,

                    ];



                    return $rows;

          }



          protected function periodLabel(): string

          {

                    return $this->periodStart->isSameDay($this->periodEnd)

                              ? $this->periodStart->format('d M Y')

                              : $this->periodStart->format('d M Y') . ' to ' . $this->periodEnd->format('d M Y');

          }



          public function styles(Worksheet $sheet): array

          {

                    $lastRow = max(6, $sheet->getHighestRow());

                    $sheet->mergeCells('A1:K1');

                    $sheet->mergeCells('B2:K2');

                    $sheet->mergeCells('B3:K3');

                    $sheet->mergeCells("A{$lastRow}:C{$lastRow}");



                    $sheet->getStyle('A1:K1')->applyFromArray([

                              'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => 'FFFFFF']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1F4E78']],

                              'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],

                    ]);

                    $sheet->getStyle('A2:K3')->applyFromArray([

                              'font' => ['size' => 9, 'color' => ['rgb' => '475569']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F8FAFC']],

                              'alignment' => ['vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],

                    ]);

                    $sheet->getStyle('A5:K5')->applyFromArray([

                              'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],

                              'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],

                    ]);

                    $sheet->getStyle("A6:K{$lastRow}")->applyFromArray([

                              'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9E2F3']]],

                              'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],

                    ]);

                    $sheet->getStyle("A{$lastRow}:K{$lastRow}")->applyFromArray([

                              'font' => ['bold' => true, 'color' => ['rgb' => '0F172A']],

                              'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DBEAFE']],

                    ]);



                    $sheet->getStyle("G6:J{$lastRow}")->getNumberFormat()->setFormatCode('#,##0;[Red]-#,##0');

                    $sheet->getStyle("K6:K{$lastRow}")->getNumberFormat()->setFormatCode('0.0%');

                    $sheet->getStyle("D6:D{$lastRow}")->getNumberFormat()->setFormatCode('dd-mmm-yyyy');



                    $widths = ['A' => 12, 'B' => 29, 'C' => 22, 'D' => 14, 'E' => 34, 'F' => 16, 'G' => 14, 'H' => 20, 'I' => 13, 'J' => 13, 'K' => 13];

                    foreach ($widths as $column => $width) {

                              $sheet->getColumnDimension($column)->setWidth($width);

                    }

                    $sheet->getRowDimension(1)->setRowHeight(28);

                    $sheet->getRowDimension(5)->setRowHeight(32);

                    $sheet->freezePane('A6');

                    if ($lastRow > 6) {

                              $sheet->setAutoFilter('A5:K' . ($lastRow - 1));

                    }



                    return [];

          }



          public function columnFormats(): array

          {

                    return [

                              'D' => 'dd-mmm-yyyy',

                              'G' => '#,##0;[Red]-#,##0',

                              'I' => '#,##0;[Red]-#,##0',

                              'J' => '#,##0;[Red]-#,##0',

                              'K' => '0.0%',

                    ];

          }

}
