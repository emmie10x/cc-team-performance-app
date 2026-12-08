<?php

namespace App\Imports;

use App\Models\UploadBatch;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PerformanceImport implements Import, WithMultipleSheets
{
    protected UploadBatch $uploadBatch;

    protected array $requiredTeams = [
        'Engineering',
        'Management',
        'Media',
        'Law',
        'Design',
        'Inbound',
    ];

    protected array $allowedExtraSheets = [
        'Report',
    ];

    protected array $requiredHeaders = [
        'Counsellor Name',
        'Agency Name',
        'DOJ',
        'Email ID',
        'Acknowledgment',
        'Target',
        '90%',
        'Achieved',
        'Pending',
        '%Achieved',
    ];

    public function __construct(UploadBatch $uploadBatch)
    {
        $this->uploadBatch = $uploadBatch;
    }

    public function sheets(): array
    {
        $filePath = $this->getFilePath();

        $spreadsheet = $this->validateWorkbook(
            $filePath
        );

        $sheetMap = [];

        foreach ($spreadsheet->getSheetNames() as $sheetName) {

            $normalized = $this->normalizeSheetName(
                $sheetName
            );

            $sheetMap[$normalized] = $sheetName;
        }

        return [

            $sheetMap['Engineering'] => new TeamSheetImport(
                'Engineering',
                $this->uploadBatch
            ),

            $sheetMap['Management'] => new TeamSheetImport(
                'Management',
                $this->uploadBatch
            ),

            $sheetMap['Media'] => new TeamSheetImport(
                'Media',
                $this->uploadBatch
            ),

            $sheetMap['Law'] => new TeamSheetImport(
                'Law',
                $this->uploadBatch
            ),

            $sheetMap['Design'] => new TeamSheetImport(
                'Design',
                $this->uploadBatch
            ),

            $sheetMap['Inbound'] => new TeamSheetImport(
                'Inbound',
                $this->uploadBatch
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Get Uploaded File
    |--------------------------------------------------------------------------
    */

    private function getFilePath(): string
    {
        if (! $this->uploadBatch->file_path) {

            throw new \RuntimeException(
                'Uploaded file path is missing.'
            );
        }

        $path = storage_path(
            'app/private/'.
            $this->uploadBatch->file_path
        );

        if (! file_exists($path)) {

            throw new \RuntimeException(
                'Uploaded Excel file could not be found on the server.'
            );
        }

        if (! is_readable($path)) {

            throw new \RuntimeException(
                'Uploaded Excel file is not readable.'
            );
        }

        return $path;
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Workbook
    |--------------------------------------------------------------------------
    */

    private function validateWorkbook(
        string $filePath
    ): Spreadsheet {

        try {

            $spreadsheet = IOFactory::load(
                $filePath
            );

        } catch (\Throwable $e) {

            throw new \RuntimeException(
                'The uploaded file is not a valid Excel workbook.'
            );
        }

        $actualSheetNames =
            $spreadsheet->getSheetNames();

        $normalizedSheets = [];

        foreach ($actualSheetNames as $sheetName) {

            $normalized =
                $this->normalizeSheetName(
                    $sheetName
                );

            $normalizedSheets[$normalized] =
                $sheetName;
        }

        /*
        |--------------------------------------------------------------------------
        | Required Sheets
        |--------------------------------------------------------------------------
        */

        foreach ($this->requiredTeams as $requiredTeam) {

            if (
                ! array_key_exists(
                    $requiredTeam,
                    $normalizedSheets
                )
            ) {

                throw new \RuntimeException(
                    'Invalid Excel format: required sheet '.
                    "'{$requiredTeam}' is missing."
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Unexpected Sheets
        |--------------------------------------------------------------------------
        */

        $allowedSheets = array_merge(
            $this->requiredTeams,
            $this->allowedExtraSheets
        );

        foreach (
            $normalizedSheets as $normalizedName => $actualName
        ) {

            if (
                ! in_array(
                    $normalizedName,
                    $allowedSheets,
                    true
                )
            ) {

                throw new \RuntimeException(
                    'Invalid Excel format: unexpected sheet '.
                    "'{$actualName}' was found. ".
                    'Please upload the official CC Team Performance workbook.'
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Team Sheets
        |--------------------------------------------------------------------------
        */

        foreach ($this->requiredTeams as $teamName) {

            $actualSheetName =
                $normalizedSheets[$teamName];

            $sheet =
                $spreadsheet->getSheetByName(
                    $actualSheetName
                );

            if (! $sheet) {

                throw new \RuntimeException(
                    "Unable to read '{$actualSheetName}' sheet."
                );
            }

            $this->validateSheet(
                $sheet,
                $teamName
            );
        }

        return $spreadsheet;
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Individual Sheet
    |--------------------------------------------------------------------------
    */

    private function validateSheet(
        Worksheet $sheet,
        string $teamName
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Headers
        |--------------------------------------------------------------------------
        */

        $headers = $sheet->rangeToArray(
            'A2:J2',
            null,
            true,
            false
        );

        if (
            empty($headers) ||
            empty($headers[0])
        ) {

            throw new \RuntimeException(
                "Invalid Excel format: '{$teamName}' ".
                'sheet does not contain headers on row 2.'
            );
        }

        $actualHeaders = array_map(
            function ($header) {

                return trim(
                    (string) $header
                );

            },
            $headers[0]
        );

        /*
        |--------------------------------------------------------------------------
        | Validate Headers
        |--------------------------------------------------------------------------
        */

        foreach (
            $this->requiredHeaders as $index => $expectedHeader
        ) {

            $actualHeader =
                $actualHeaders[$index] ?? '';

            $normalizedExpected =
                $this->normalizeHeader(
                    $expectedHeader
                );

            $normalizedActual =
                $this->normalizeHeader(
                    $actualHeader
                );

            /*
            |--------------------------------------------------------------------------
            | 90% Header
            |--------------------------------------------------------------------------
            */

            if (
                $normalizedExpected === '90%'
            ) {

                $isValidPercentageHeader =
                    $normalizedActual === '90%'
                    ||
                    (
                        is_numeric($actualHeader)
                        &&
                        abs(
                            (float) $actualHeader - 0.9
                        ) < 0.000001
                    );

                if (! $isValidPercentageHeader) {

                    throw new \RuntimeException(
                        "Invalid Excel format in '{$teamName}' sheet: ".
                        'column '.
                        ($index + 1).
                        ' must be the 90% column, '.
                        "but found '".
                        ($actualHeader ?: 'blank').
                        "'."
                    );
                }

                continue;
            }

            if (
                $normalizedActual !==
                $normalizedExpected
            ) {

                throw new \RuntimeException(
                    "Invalid Excel format in '{$teamName}' sheet: ".
                    'column '.
                    ($index + 1).
                    " must be '{$expectedHeader}', ".
                    "but found '".
                    ($actualHeader ?: 'blank').
                    "'."
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Data Rows
        |--------------------------------------------------------------------------
        */

        $highestRow =
            $sheet->getHighestDataRow();

        if ($highestRow < 3) {

            throw new \RuntimeException(
                "Invalid Excel format: '{$teamName}' ".
                'sheet contains no counsellor data.'
            );
        }

        for (
            $rowNumber = 3;
            $rowNumber <= $highestRow;
            $rowNumber++
        ) {

            /*
            |--------------------------------------------------------------------------
            | Counsellor Name
            |--------------------------------------------------------------------------
            */

            $name = trim(
                (string) $sheet
                    ->getCell(
                        'A'.$rowNumber
                    )
                    ->getValue()
            );

            /*
            |--------------------------------------------------------------------------
            | Blank rows
            |--------------------------------------------------------------------------
            */

            if ($name === '') {
                continue;
            }

            $nameLower =
                strtolower($name);

            /*
            |--------------------------------------------------------------------------
            | Total Rows
            |--------------------------------------------------------------------------
            */

            if (
                $nameLower === 'total' ||
                $nameLower === 'grand total'
            ) {

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Counsellor Name
            |--------------------------------------------------------------------------
            */

            if (is_numeric($name)) {

                throw new \RuntimeException(
                    "Invalid Excel data in '{$teamName}' ".
                    "sheet, row {$rowNumber}: ".
                    'Counsellor Name cannot be a number '.
                    "('{$name}')."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Email
            |--------------------------------------------------------------------------
            */

            $email = trim(
                (string) $sheet
                    ->getCell(
                        'D'.$rowNumber
                    )
                    ->getValue()
            );

            /*
            | Empty email is allowed.
            */

            if (
                $email !== '' &&
                $email !== '_' &&
                ! filter_var(
                    $email,
                    FILTER_VALIDATE_EMAIL
                )
            ) {

                throw new \RuntimeException(
                    "Invalid Excel data in '{$teamName}' ".
                    "sheet, row {$rowNumber}: ".
                    "'{$email}' is not a valid email address."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Target
            |--------------------------------------------------------------------------
            |
            | Allowed:
            |
            | - Numeric value
            | - Excel formula
            | - Blank
            | - "_"
            |
            |--------------------------------------------------------------------------
            */

            $target = $sheet
                ->getCell(
                    'F'.$rowNumber
                )
                ->getValue();

            if (
                ! $this->isValidNumericCell(
                    $target
                )
            ) {

                throw new \RuntimeException(
                    "Invalid Excel data in '{$teamName}' ".
                    "sheet, row {$rowNumber}: ".
                    'Target must be numeric.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Achieved
            |--------------------------------------------------------------------------
            |
            | Allowed:
            |
            | - Numeric value
            | - Excel formula
            | - Blank
            | - "_"
            |
            |--------------------------------------------------------------------------
            */

            $achieved = $sheet
                ->getCell(
                    'H'.$rowNumber
                )
                ->getValue();

            if (
                ! $this->isValidNumericCell(
                    $achieved
                )
            ) {

                throw new \RuntimeException(
                    "Invalid Excel data in '{$teamName}' ".
                    "sheet, row {$rowNumber}: ".
                    'Achieved must be numeric or an Excel formula.'
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Validate Numeric Excel Cell
    |--------------------------------------------------------------------------
    */

    private function isValidNumericCell(
        $value
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | Empty cell
        |--------------------------------------------------------------------------
        */

        if (
            $value === null ||
            trim((string) $value) === ''
        ) {

            return true;
        }

        $valueString =
            trim((string) $value);

        /*
        |--------------------------------------------------------------------------
        | "_" is used in the workbook as an empty placeholder.
        |--------------------------------------------------------------------------
        */

        if ($valueString === '_') {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | Numeric value
        |--------------------------------------------------------------------------
        */

        if (is_numeric($value)) {
            return true;
        }

        /*
        |--------------------------------------------------------------------------
        | Excel formula
        |--------------------------------------------------------------------------
        */

        if (
            str_starts_with(
                $valueString,
                '='
            )
        ) {

            return true;
        }

        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Sheet Name
    |--------------------------------------------------------------------------
    */

    private function normalizeSheetName(
        string $name
    ): string {

        return trim(
            preg_replace(
                '/\s+/',
                ' ',
                $name
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Normalize Header
    |--------------------------------------------------------------------------
    */

    private function normalizeHeader(
        string $header
    ): string {

        return strtolower(
            preg_replace(
                '/\s+/',
                '',
                trim($header)
            )
        );
    }
}
