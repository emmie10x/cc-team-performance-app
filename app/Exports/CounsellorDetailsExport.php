<?php

namespace App\Exports;

use App\Models\Counsellor;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CounsellorDetailsExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles
{
    public function collection(): Collection
    {
        $counsellors = Counsellor::query()
            ->with('team')
            ->orderBy('name')
            ->get();

        $userMap = User::query()
            ->whereIn(
                'counsellor_id',
                $counsellors->pluck('id')->all()
            )
            ->get()
            ->keyBy('counsellor_id');

        return $counsellors->map(
            function (Counsellor $counsellor) use ($userMap) {

                $user = $userMap->get(
                    $counsellor->id
                );

                return [
                    'Counsellor ID' =>
                        $counsellor->id,

                    'Counsellor Name' =>
                        $counsellor->name,

                    'Agency Name' =>
                        $counsellor->agency_name,

                    'DOJ' =>
                        $counsellor->doj?->format('d-m-Y'),

                    'Email ID' =>
                        $counsellor->email,

                    'Acknowledgment' =>
                        $counsellor->acknowledgment,

                    'CC Team' =>
                        $counsellor->team?->name,

                    'Counsellor Status' =>
                        $counsellor->is_active
                            ? 'Active'
                            : 'Inactive',

                    'Login Created' =>
                        $user
                            ? 'Yes'
                            : 'No',

                    'Login Email' =>
                        $user?->email,

                    'Login Status' =>
                        $user
                            ? (
                                $user->is_active
                                    ? 'Active'
                                    : 'Inactive'
                            )
                            : '—',
                ];
            }
        );
    }

    public function headings(): array
    {
        return [
            'Counsellor ID',
            'Counsellor Name',
            'Agency Name',
            'DOJ',
            'Email ID',
            'Acknowledgment',
            'CC Team',
            'Counsellor Status',
            'Login Created',
            'Login Email',
            'Login Status',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}