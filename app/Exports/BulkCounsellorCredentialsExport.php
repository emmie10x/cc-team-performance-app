<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BulkCounsellorCredentialsExport implements FromArray, ShouldAutoSize, WithStyles
{
    protected array $credentials;

    public function __construct(array $credentials)
    {
        $this->credentials = $credentials;
    }

    public function array(): array
    {
        $rows = [
            [
                'Counsellor',
                'Email',
                'Temporary Password',
            ],
        ];

        foreach ($this->credentials as $credential) {
            $rows[] = [
                $credential['name'] ?? '',
                $credential['email'] ?? '',
                $credential['password'] ?? '',
            ];
        }

        return $rows;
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