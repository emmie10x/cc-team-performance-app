<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AcademicYearsController extends Controller
{
    public function index(): View
{
    $today = now()->startOfDay();

    $academicYears = AcademicYear::query()
        ->withCount('performanceTargets')
        ->orderByDesc('start_date')
        ->get();

    $currentAcademicYear = $academicYears
        ->first(function ($year) use ($today) {
            return $year->start_date->startOfDay()->lte($today)
                && $year->end_date->endOfDay()->gte($today);
        });

    return view('academic-years.index', [
        'academicYears' => $academicYears,
        'currentAcademicYear' => $currentAcademicYear,
    ]);
}

    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'regex:/^\d{4}-\d{2}$/',
        ],
    ], [
        'name.regex' => 'Academic year must be in the format YYYY-YY, for example 2028-29.',
    ]);

    $name = $validated['name'];

    /*
     * University Academic Year Rule
     *
     * 2028-29
     * = 01 October 2027
     * -> 30 September 2028
     *
     * Therefore:
     * start calendar year = first year - 1
     * end calendar year   = first year
     */

    [$academicYearStart, $academicYearEndShort] = explode('-', $name);

    $academicYearStart = (int) $academicYearStart;
    $academicYearEndShort = (int) $academicYearEndShort;

    $expectedEndShort = ($academicYearStart + 1) % 100;

    /*
     * Validate the YYYY-YY label.
     *
     * 2027-28 -> valid
     * 2028-29 -> valid
     * 2028-28 -> invalid
     */
    if ($academicYearEndShort !== $expectedEndShort) {
        $expectedName = $academicYearStart . '-' . sprintf(
            '%02d',
            $expectedEndShort
        );

        return back()
            ->withInput()
            ->withErrors([
                'name' => "The academic year {$name} is invalid. "
                    . "The correct academic year is {$expectedName}.",
            ]);
    }

    /*
     * Calculate the actual university academic-year period.
     */
    $calendarStartYear = $academicYearStart - 1;
    $calendarEndYear = $academicYearStart;

    $startDate = Carbon::create(
        $calendarStartYear,
        10,
        1
    )->startOfDay();

    $endDate = Carbon::create(
        $calendarEndYear,
        9,
        30
    )->endOfDay();

    /*
     * Prevent duplicate academic years.
     */
    $alreadyExists = AcademicYear::query()
        ->where('name', $name)
        ->exists();

    if ($alreadyExists) {
        return back()
            ->withInput()
            ->withErrors([
                'name' => "Academic year {$name} already exists.",
            ]);
    }

    /*
     * Prevent overlapping academic years.
     */
    $overlapExists = AcademicYear::query()
        ->where(function ($query) use ($startDate, $endDate) {
            $query
                ->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($query) use ($startDate, $endDate) {
                    $query
                        ->where('start_date', '<=', $startDate)
                        ->where('end_date', '>=', $endDate);
                });
        })
        ->exists();

    if ($overlapExists) {
        return back()
            ->withInput()
            ->withErrors([
                'name' => "Academic year {$name} overlaps an existing academic year.",
            ]);
    }

    AcademicYear::create([
        'name' => $name,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'is_active' => true,
    ]);

    return redirect()
        ->route('academic-years')
        ->with(
            'success',
            "Academic year {$name} created successfully."
        );
}
}