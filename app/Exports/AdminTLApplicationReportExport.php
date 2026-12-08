<?php

declare(strict_types=1);

namespace App\Exports;

use App\Models\Counsellor;
use App\Models\DailyApplicationCount;
use App\Models\PerformanceTarget;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AdminTLApplicationReportExport implements Export, WithMultipleSheets
{
    public function __construct(
        protected array $accessibleTeamIds,
        protected Carbon $periodStart,
        protected Carbon $periodEnd,
        protected ?int $selectedTeamId = null,
        protected ?int $selectedCounsellorId = null,
    ) {
    }

    public function sheets(): array
    {
        $counsellors = $this->counsellors();
        $entries = $this->entries();
        $targets = $this->targets($counsellors);

        return [
            new AdminTLApplicationReportSummarySheet(
                $counsellors,
                $entries,
                $targets,
                $this->periodStart,
                $this->periodEnd,
            ),
            new AdminTLApplicationReportDetailsSheet(
                $counsellors,
                $entries,
                $this->periodStart,
                $this->periodEnd,
                $this->selectedTeamId,
            ),
        ];
    }

    protected function scopedTeamIds(): array
    {
        $ids = collect($this->accessibleTeamIds)
            ->map(static fn ($id) => (int) $id)
            ->filter(static fn (int $id) => $id > 0)
            ->values()
            ->all();

        if ($this->selectedTeamId !== null) {
            return in_array($this->selectedTeamId, $ids, true)
                ? [$this->selectedTeamId]
                : [];
        }

        return $ids;
    }

    protected function counsellors(): Collection
    {
        $teamIds = $this->scopedTeamIds();

        if ($teamIds === []) {
            return collect();
        }

        return Counsellor::query()
            ->with('team')
            ->where('is_active', true)
            ->whereIn('team_id', $teamIds)
            ->when(
                $this->selectedCounsellorId !== null,
                fn ($query) => $query->where('id', $this->selectedCounsellorId)
            )
            ->orderBy('team_id')
            ->orderBy('name')
            ->get();
    }

    protected function entries(): Collection
    {
        $teamIds = $this->scopedTeamIds();

        if ($teamIds === []) {
            return collect();
        }

        return DailyApplicationCount::query()
            ->with(['counsellor', 'team'])
            ->whereIn('team_id', $teamIds)
            ->when(
                $this->selectedCounsellorId !== null,
                fn ($query) => $query->where('counsellor_id', $this->selectedCounsellorId)
            )
            ->whereBetween('application_date', [
                $this->periodStart->toDateString(),
                $this->periodEnd->toDateString(),
            ])
            ->get()
            ->keyBy(static function (DailyApplicationCount $entry): string {
                return Carbon::parse($entry->application_date)->toDateString()
                    . ':'
                    . (int) $entry->counsellor_id;
            });
    }

    /**
     * Sum the monthly counsellor targets for the months covered by the report.
     * For a monthly export this is the month's target; for a wider custom range,
     * targets from each covered month are added together.
     */
    protected function targets(Collection $counsellors): Collection
    {
        if ($counsellors->isEmpty()) {
            return collect();
        }

        $counsellorIds = $counsellors
            ->pluck('id')
            ->map(static fn ($id) => (int) $id)
            ->values()
            ->all();

        $teamIds = $this->scopedTeamIds();

        if ($counsellorIds === [] || $teamIds === []) {
            return collect();
        }

        $rangeStart = $this->periodStart->copy()->startOfMonth()->toDateString();
        $rangeEnd = $this->periodEnd->copy()->startOfMonth()->toDateString();

        return PerformanceTarget::query()
            ->whereIn('counsellor_id', $counsellorIds)
            ->whereIn('team_id', $teamIds)
            ->where('target_scope', 'monthly_counsellor')
            ->whereBetween('target_month', [$rangeStart, $rangeEnd])
            ->get()
            ->groupBy('counsellor_id')
            ->map(static fn (Collection $rows): int => (int) $rows->sum('target'));
    }
}

class AdminTLApplicationReportSummarySheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    public function __construct(
        protected Collection $counsellors,
        protected Collection $entries,
        protected Collection $targets,
        protected Carbon $periodStart,
        protected Carbon $periodEnd,
    ) {
    }

    public function title(): string
    {
        return 'TL Performance Report';
    }

    public function array(): array
    {
        $title = $this->reportTitle();

        $rows = [
            [$title, '', '', '', '', '', ''],
            [
                'S. No',
                'Counsellor Name',
                'Team Name',
                'Overall',
                'Achieved',
                'Pending',
                '% Achieved',
            ],
        ];

        $grandOverall = 0;
        $grandAchieved = 0;
        $serial = 1;

        foreach ($this->counsellors as $counsellor) {
            $achieved = (int) $this->entries
                ->filter(static fn (DailyApplicationCount $entry): bool =>
                    (int) $entry->counsellor_id === (int) $counsellor->id
                )
                ->sum('application_count');

            $overall = (int) ($this->targets->get($counsellor->id) ?? 0);
            $pending = max(0, $overall - $achieved);
            $percentage = $overall > 0
                ? round(($achieved / $overall) * 100, 2)
                : 0;

            $grandOverall += $overall;
            $grandAchieved += $achieved;

            $rows[] = [
                $serial++,
                $counsellor->name,
                optional($counsellor->team)->name ?? 'Unassigned Team',
                $overall,
                $achieved,
                $pending,
                $percentage / 100,
            ];
        }

        $grandPending = max(0, $grandOverall - $grandAchieved);
        $grandPercentage = $grandOverall > 0
            ? $grandAchieved / $grandOverall
            : 0;

        $rows[] = [
            'Grand Total',
            '',
            '',
            $grandOverall,
            $grandAchieved,
            $grandPending,
            $grandPercentage,
        ];

        return $rows;
    }

    protected function reportTitle(): string
    {
        if ($this->periodStart->isSameMonth($this->periodEnd)) {
            return sprintf(
                '%s %s Team Performance Report',
                $this->periodStart->format('F'),
                $this->teamTitle()
            );
        }

        return sprintf(
            '%s to %s %s Team Performance Report',
            $this->periodStart->format('d M Y'),
            $this->periodEnd->format('d M Y'),
            $this->teamTitle()
        );
    }

    protected function teamTitle(): string
    {
        $teamNames = $this->counsellors
            ->map(static fn ($counsellor) => optional($counsellor->team)->name)
            ->filter()
            ->unique()
            ->values();

        return match ($teamNames->count()) {
            0 => 'CC',
            1 => $teamNames->first(),
            default => 'CC',
        };
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = max(3, $sheet->getHighestRow());
        $totalRow = $lastRow;

        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells("A{$totalRow}:C{$totalRow}");

        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 12,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'FFFF00'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'outline' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        $sheet->getStyle('A2:G2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'DDEBF7'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        if ($totalRow > 2) {
            $sheet->getStyle("A3:G{$totalRow}")->applyFromArray([
                'font' => [
                    'size' => 10,
                    'color' => ['rgb' => '000000'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);
        }

        $sheet->getStyle("A{$totalRow}:G{$totalRow}")->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 10,
                'color' => ['rgb' => '000000'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'BDD7EE'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        $sheet->getStyle('A1:G' . $totalRow)->getFont()->setName('Arial');

        $sheet->getColumnDimension('A')->setWidth(8);
        $sheet->getColumnDimension('B')->setWidth(28);
        $sheet->getColumnDimension('C')->setWidth(20);
        $sheet->getColumnDimension('D')->setWidth(12);
        $sheet->getColumnDimension('E')->setWidth(12);
        $sheet->getColumnDimension('F')->setWidth(12);
        $sheet->getColumnDimension('G')->setWidth(12);

        $sheet->getRowDimension(1)->setRowHeight(23);
        $sheet->getRowDimension(2)->setRowHeight(21);
        $sheet->getRowDimension($totalRow)->setRowHeight(21);

        if ($totalRow > 3) {
            for ($row = 3; $row < $totalRow; $row++) {
                $sheet->getRowDimension($row)->setRowHeight(19);
            }
        }

        $sheet->freezePane('A3');
        $sheet->setAutoFilter("A2:G" . max(2, $totalRow - 1));

        return [];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0',
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '0%',
        ];
    }
}

class AdminTLApplicationReportDetailsSheet implements FromArray, WithTitle, WithStyles, ShouldAutoSize, WithColumnFormatting
{
    public function __construct(
        protected Collection $counsellors,
        protected Collection $entries,
        protected Carbon $periodStart,
        protected Carbon $periodEnd,
        protected ?int $selectedTeamId = null,
    ) {
    }

    public function title(): string
    {
        return 'Daily Application Details';
    }

    public function array(): array
    {
        $rows = [
            [
                'Date',
                'Team',
                'Counsellor',
                'Email',
                'Applications',
                'Entry Status',
                'Entered By',
                'Updated At',
            ],
        ];

        $days = CarbonPeriod::create(
            $this->periodStart->copy()->startOfDay(),
            $this->periodEnd->copy()->startOfDay()
        );

        foreach ($days as $date) {
            $dateKey = $date->toDateString();

            foreach ($this->counsellors as $counsellor) {
                $key = $dateKey . ':' . (int) $counsellor->id;
                /** @var DailyApplicationCount|null $entry */
                $entry = $this->entries->get($key);

                $rows[] = [
                    $dateKey,
                    optional($counsellor->team)->name ?? 'Unassigned Team',
                    $counsellor->name,
                    $counsellor->email ?? '',
                    $entry ? (int) $entry->application_count : 0,
                    $entry ? 'Entered' : 'Pending',
                    $entry ? $this->enteredByName($entry) : '',
                    $entry && $entry->updated_at
                        ? Carbon::parse($entry->updated_at)->format('Y-m-d H:i:s')
                        : '',
                ];
            }
        }

        return $rows;
    }

    protected function enteredByName(DailyApplicationCount $entry): string
    {
        $enteredBy = $entry->entered_by ?? null;

        if (!$enteredBy) {
            return '';
        }

        static $userNames = [];

        $userId = (int) $enteredBy;

        if (!array_key_exists($userId, $userNames)) {
            $userNames[$userId] = optional(\App\Models\User::find($userId))->name
                ?? ('User #' . $userId);
        }

        return $userNames[$userId];
    }

    public function styles(Worksheet $sheet): array
    {
        $highestRow = max(1, $sheet->getHighestRow());
        $highestColumn = $sheet->getHighestColumn();

        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:{$highestColumn}{$highestRow}");

        $sheet->getStyle("A1:{$highestColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1F4E78'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        if ($highestRow >= 2) {
            $sheet->getStyle("A2:{$highestColumn}{$highestRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'D9E2F3'],
                    ],
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
        }

        $sheet->getRowDimension(1)->setRowHeight(24);

        return [];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0',
        ];
    }
}
