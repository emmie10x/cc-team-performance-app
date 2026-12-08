<?php

namespace App\Imports;

use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\PerformanceRecord;
use App\Models\Team;
use App\Models\UploadBatch;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToCollection;

class TeamSheetImport implements ToCollection
{
    protected string $teamName;

    protected UploadBatch $uploadBatch;

    public function __construct(
        string $teamName,
        UploadBatch $uploadBatch
    ) {
        $this->teamName = $teamName;
        $this->uploadBatch = $uploadBatch;
    }

    public function collection(Collection $rows): void
    {
        /*
        |--------------------------------------------------------------------------
        | Find Team
        |--------------------------------------------------------------------------
        */

        $team = Team::where(
            'name',
            $this->teamName
        )->first();

        if (! $team) {
            throw new \RuntimeException(
                "Team '{$this->teamName}' does not exist in the database."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Reporting Month
        |--------------------------------------------------------------------------
        |
        | Final system rule:
        | All performance uploads are monthly.
        |
        | Example:
        | 2026-07 -> 2026-07-01
        |
        */

        $reportingDate = Carbon::parse(
            $this->uploadBatch->reporting_date
        )->startOfMonth();

        /*
        |--------------------------------------------------------------------------
        | Academic Year
        |--------------------------------------------------------------------------
        |
        | Academic Year is determined by the actual reporting date.
        |
        | Example:
        | 2026-07-01 -> 2026-27
        |
        */

        $academicYear = $this->findAcademicYear(
            $reportingDate
        );

        if (! $academicYear) {
            throw new \RuntimeException(
                'No academic year exists for ' .
                $reportingDate->format('F Y') .
                '.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Excel Rows
        |--------------------------------------------------------------------------
        |
        | Row 1 = blank
        | Row 2 = headings
        | Row 3 onwards = counsellor data
        |
        | A = Counsellor Name
        | B = Agency Name
        | C = DOJ
        | D = Email ID
        | E = Acknowledgment
        | F = Target
        | G = 90%
        | H = Achieved
        | I = Pending
        | J = %Achieved
        |
        */

        foreach ($rows as $index => $row) {

            if (! $row instanceof Collection) {
                $row = collect($row);
            }

            /*
            |--------------------------------------------------------------------------
            | Skip Blank / Header Rows
            |--------------------------------------------------------------------------
            */

            if ($index < 2) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Counsellor Name
            |--------------------------------------------------------------------------
            */

            $name = $this->cleanString(
                $row->get(0)
            );

            if (! $name) {
                continue;
            }

            $nameCheck = strtolower(
                trim($name)
            );

            /*
            |--------------------------------------------------------------------------
            | Ignore Total Rows
            |--------------------------------------------------------------------------
            */

            if (
                $nameCheck === 'total' ||
                $nameCheck === 'grand total'
            ) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Safety Check
            |--------------------------------------------------------------------------
            */

            if (is_numeric($name)) {
                throw new \RuntimeException(
                    "Invalid counsellor name '{$name}' " .
                    "in {$this->teamName} sheet."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Agency
            |--------------------------------------------------------------------------
            */

            $agency = $this->cleanString(
                $row->get(1)
            );

            /*
            |--------------------------------------------------------------------------
            | DOJ
            |--------------------------------------------------------------------------
            */

            $doj = $this->parseDate(
                $row->get(2)
            );

            /*
            |--------------------------------------------------------------------------
            | Email
            |--------------------------------------------------------------------------
            */

            $email = $this->cleanString(
                $row->get(3)
            );

            if (
                $email &&
                ! filter_var(
                    $email,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                throw new \RuntimeException(
                    "Invalid email '{$email}' " .
                    "for counsellor '{$name}' " .
                    "in {$this->teamName} sheet."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Acknowledgment
            |--------------------------------------------------------------------------
            */

            $acknowledgment = $this->cleanString(
                $row->get(4)
            );

            /*
            |--------------------------------------------------------------------------
            | Target
            |--------------------------------------------------------------------------
            */

            $targetRaw = $row->get(5);

            $target = $this->number(
                $targetRaw,
                'Target',
                $name
            );

            /*
            |--------------------------------------------------------------------------
            | 90%
            |--------------------------------------------------------------------------
            |
            | We calculate this ourselves.
            |
            */

            $target90 = $target > 0
                ? round(
                    $target * 0.90,
                    2
                )
                : 0;

            /*
            |--------------------------------------------------------------------------
            | Achieved
            |--------------------------------------------------------------------------
            */

            $achievedRaw = $row->get(7);

            $achieved = $this->number(
                $achievedRaw,
                'Achieved',
                $name
            );

            /*
            |--------------------------------------------------------------------------
            | Pending
            |--------------------------------------------------------------------------
            */

            $pending = $target - $achieved;

            /*
            |--------------------------------------------------------------------------
            | Achievement Percentage
            |--------------------------------------------------------------------------
            */

            $percentage = $target > 0
                ? round(
                    ($achieved / $target) * 100,
                    2
                )
                : 0;

            /*
            |--------------------------------------------------------------------------
            | Find Existing Counsellor
            |--------------------------------------------------------------------------
            |
            | Email is the preferred identifier.
            | Name + team is the fallback.
            |
            */

            $counsellor = null;

            if ($email) {
                $counsellor = Counsellor::where(
                    'email',
                    $email
                )->first();
            }

            if (! $counsellor) {
                $counsellor = Counsellor::where(
                    'name',
                    $name
                )
                    ->where(
                        'team_id',
                        $team->id
                    )
                    ->first();
            }

            /*
            |--------------------------------------------------------------------------
            | Create Counsellor When Required
            |--------------------------------------------------------------------------
            */

            $isNewCounsellor = false;

            if (! $counsellor) {
                $counsellor = new Counsellor();

                $isNewCounsellor = true;
            }

            /*
            |--------------------------------------------------------------------------
            | Preserve Historical / Former Employee Status
            |--------------------------------------------------------------------------
            |
            | IMPORTANT:
            |
            | Existing inactive counsellors must NOT be reactivated simply
            | because they appear in a historical or corrected workbook.
            |
            | New counsellors are created as active.
            |
            */

            if ($isNewCounsellor) {
                $counsellor->is_active = true;
            }

            /*
            |--------------------------------------------------------------------------
            | Update Counsellor Master Data
            |--------------------------------------------------------------------------
            |
            | Active/new counsellors can receive their current workbook details.
            |
            | Existing inactive counsellors retain their current master profile
            | and current team assignment. Their historical performance record
            | still receives the team from the workbook.
            |
            */

            if (
                $isNewCounsellor ||
                $counsellor->is_active
            ) {
                $counsellor->name = $name;

                $counsellor->team_id =
                    $team->id;

                if (
                    Schema::hasColumn(
                        'counsellors',
                        'agency_name'
                    )
                ) {
                    $counsellor->agency_name =
                        $agency;
                }

                if (
                    Schema::hasColumn(
                        'counsellors',
                        'doj'
                    )
                ) {
                    $counsellor->doj =
                        $doj;
                }

                if (
                    Schema::hasColumn(
                        'counsellors',
                        'email'
                    )
                ) {
                    $counsellor->email =
                        $email;
                }

                if (
                    Schema::hasColumn(
                        'counsellors',
                        'acknowledgment'
                    )
                ) {
                    $counsellor->acknowledgment =
                        $acknowledgment;
                }
            }

            $counsellor->save();

            /*
            |--------------------------------------------------------------------------
            | Performance Record
            |--------------------------------------------------------------------------
            |
            | NOTE:
            |
            | The Excel Target is stored as uploaded/raw performance data.
            | The official dashboard target must come from performance_targets.
            |
            */

            PerformanceRecord::updateOrCreate(
                [
                    'academic_year_id' =>
                        $academicYear->id,

                    'team_id' =>
                        $team->id,

                    'counsellor_id' =>
                        $counsellor->id,

                    'reporting_date' =>
                        $reportingDate,
                ],
                [
                    'upload_batch_id' =>
                        $this->uploadBatch->id,

                    'target' =>
                        $target,

                    'target_90' =>
                        $target90,

                    'achieved' =>
                        $achieved,

                    'pending' =>
                        $pending,

                    'achievement_percentage' =>
                        $percentage,

                    'feedback' =>
                        null,

                    /*
                    |--------------------------------------------------------------------------
                    | Application Counts
                    |--------------------------------------------------------------------------
                    |
                    | Business rule:
                    | Every application in the uploaded Excel is paid.
                    |
                    */

                    'total_applications' =>
                        $achieved,

                    'paid_applications' =>
                        $achieved,
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Clean String
    |--------------------------------------------------------------------------
    */

    private function cleanString($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim(
            (string) $value
        );

        return $value === ''
            ? null
            : $value;
    }

    /*
    |--------------------------------------------------------------------------
    | Convert Excel Value to Number
    |--------------------------------------------------------------------------
    */

    private function number(
        $value,
        string $field,
        string $counsellor
    ): int {
        if (
            $value === null ||
            $value === ''
        ) {
            return 0;
        }

        $value = str_replace(
            ',',
            '',
            trim((string) $value)
        );

        /*
        |--------------------------------------------------------------------------
        | Excel Formula Protection
        |--------------------------------------------------------------------------
        |
        | A formula must never silently become zero.
        |
        */

        if (
            str_starts_with(
                $value,
                '='
            )
        ) {
            throw new \RuntimeException(
                "Invalid {$field} value for counsellor " .
                "'{$counsellor}' in {$this->teamName} sheet. " .
                "The {$field} column contains an Excel formula. " .
                "Please upload the calculated numeric values."
            );
        }

        if (! is_numeric($value)) {
            throw new \RuntimeException(
                "Invalid {$field} value '{$value}' " .
                "for counsellor '{$counsellor}' " .
                "in {$this->teamName} sheet. " .
                "{$field} must be numeric."
            );
        }

        return (int) round(
            (float) $value
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Parse Excel Date
    |--------------------------------------------------------------------------
    */

    private function parseDate($value): ?Carbon
    {
        if (
            $value === null ||
            $value === ''
        ) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::
                        excelToDateTimeObject($value)
                );
            }

            return Carbon::parse(
                $value
            );
        } catch (\Throwable $e) {
            throw new \RuntimeException(
                "Invalid DOJ date in {$this->teamName} sheet."
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Find October - September Academic Year
    |--------------------------------------------------------------------------
    */

    private function findAcademicYear(
        Carbon $date
    ): ?AcademicYear {
        return AcademicYear::whereDate(
            'start_date',
            '<=',
            $date
        )
            ->whereDate(
                'end_date',
                '>=',
                $date
            )
            ->first();
    }
}