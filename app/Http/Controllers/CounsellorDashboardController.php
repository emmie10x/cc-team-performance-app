<?php


namespace App\Http\Controllers;


use App\Models\AcademicYear;
use App\Models\Counsellor;
use App\Models\CounsellorTlAssignment;
use App\Models\DailyApplicationCount;
use App\Models\CounsellorUnassignedAllocation;
use App\Models\CounsellorUnassignedBalance;
use App\Models\PerformanceTarget;
use App\Services\TlPortfolioService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;






class CounsellorDashboardController extends Controller


{

  /**







     * Counsellor's personal dashboard.







     */







    public function index(Request $request): View







    {







        $user = $request->user();















        /*







        |--------------------------------------------------------------------------







        | LOGGED-IN COUNSELLOR







        |--------------------------------------------------------------------------







        |







        | A counsellor user must be linked to a counsellor profile.







        |







        */















        $counsellor = Counsellor::query()







            ->with('team')







            ->whereKey($user->counsellor_id)







            ->where('is_active', true)







            ->first();















        if (!$counsellor) {







            abort(







                403,







                'Your user account is not linked to an active counsellor profile.'







            );







        }















        /*







        |--------------------------------------------------------------------------







        | SELECTED DATE







        |--------------------------------------------------------------------------







        |







        | Default = today.







        |







        | This lets the dashboard be opened for a historical date during







        | testing without changing the underlying data.







        |







        */















        $selectedDateInput = $request->input(







            'date',







            now()->toDateString()







        );















        try {







            $selectedDate = Carbon::createFromFormat(







                'Y-m-d',







                $selectedDateInput







            )->toDateString();







        } catch (\Throwable $e) {







            $selectedDate = now()->toDateString();







        }















        $selectedDateCarbon = Carbon::parse(







            $selectedDate







        );















        /*







        |--------------------------------------------------------------------------







        | ACADEMIC YEAR







        |--------------------------------------------------------------------------







        |







        | Academic year is determined by the selected date.







        |







        */















        $academicYears = AcademicYear::query()







            ->orderByDesc('start_date')







            ->get();















        /*







        |--------------------------------------------------------------------------\&#x20;







        | SELECTED ACADEMIC YEAR







        |--------------------------------------------------------------------------\&#x20;







        |







        | The academic year is an explicit dashboard filter.







        | If no year is supplied, default to the latest configured year.







        |







        */















        $selectedAcademicYearId = $request->input('academic_year');















        $academicYear = null;















        if (







            $selectedAcademicYearId !== null







            && $selectedAcademicYearId !== ''







        ) {







            $academicYear = $academicYears->firstWhere(







                'id',







                (int) $selectedAcademicYearId







            );







        }















        if (!$academicYear) {







            $academicYear = $academicYears->first();







        }















        $selectedAcademicYearId = $academicYear?->id;















        /*







        |--------------------------------------------------------------------------







        | DATE / ACADEMIC-YEAR ALIGNMENT







        |--------------------------------------------------------------------------







        |







        | The date remains the activity/performance cutoff.







        | When the selected date is outside the selected academic year,







        | monthly target reporting starts from the selected academic year's







        | first month so future planning targets can still be viewed.







        |







        */















        $selectedDateCarbon = Carbon::parse($selectedDate);















        $selectedDateWithinAcademicYear =







            $academicYear







            &&







            Carbon::parse($academicYear->start_date)







                ->startOfDay()







                ->lte($selectedDateCarbon->copy()->startOfDay())







            &&







            Carbon::parse($academicYear->end_date)







                ->endOfDay()







                ->gte($selectedDateCarbon->copy()->endOfDay());















        /*







        |--------------------------------------------------------------------------







        | CURRENT MONTH







        |--------------------------------------------------------------------------







        */















        if ($selectedDateWithinAcademicYear) {







            $selectedMonth = $selectedDateCarbon







                ->copy()







                ->startOfMonth();







        } elseif ($academicYear) {







            $selectedMonth = Carbon::parse(







                $academicYear->start_date







            )->startOfMonth();







        } else {







            $selectedMonth = $selectedDateCarbon







                ->copy()







                ->startOfMonth();







        }















        $selectedMonthKey = $selectedMonth







            ->format('Y-m-d');















        /*







        |--------------------------------------------------------------------------







        | RECEIVED UNASSIGNED ALLOCATIONS







        |--------------------------------------------------------------------------







        |







        | Allocated targets and achievements are monthly credit adjustments.







        | They are not inserted into the original target or daily-application







        | tables. Only allocations recorded on or before the selected date







        | are included in this historical dashboard view.







        |







        | Daily charts and selected-day application figures remain based on







        | actual DailyApplicationCount rows because allocations have no







        | individual application date.







        |







        */















        $receivedTargetByMonth = collect();







        $receivedAchievementByMonth = collect();















        if ($academicYear) {







            $allocationAcademicYearStart = Carbon::parse(







                $academicYear->start_date







            )->startOfMonth()->toDateString();















            $allocationAcademicYearEnd = Carbon::parse(







                $academicYear->end_date







            )->startOfMonth()->toDateString();















            $receivedAllocations = CounsellorUnassignedAllocation::query()







                ->with([







                    'balance:id,academic_year_id,period_month,balance_type',







                ])







                ->where('destination_counsellor_id', $counsellor->id)







                ->whereDate('created_at', '<=', $selectedDate)







                ->whereHas('balance', function ($query) use (







                    $academicYear,







                    $allocationAcademicYearStart,







                    $allocationAcademicYearEnd,







                    $selectedDate







                ) {







                    $query







                        ->where('academic_year_id', $academicYear->id)







                        ->whereBetween('period_month', [







                            $allocationAcademicYearStart,







                            $allocationAcademicYearEnd,







                        ])







                        // An allocation cannot appear in a historical snapshot

                        // before its source balance was released.

                        ->whereDate('created_at', '<=', $selectedDate)



                        ->whereIn('balance_type', [







                            CounsellorUnassignedBalance::TYPE_TARGET,







                            CounsellorUnassignedBalance::TYPE_ACHIEVEMENT,







                        ]);







                })







                ->get();















            $receivedTargetByMonth = $receivedAllocations







                ->filter(function ($allocation) {







                    return $allocation->balance







                        && $allocation->balance->period_month







                        && $allocation->balance->balance_type







                            === CounsellorUnassignedBalance::TYPE_TARGET;







                })







                ->groupBy(function ($allocation) {







                    return Carbon::parse(







                        $allocation->balance->period_month







                    )->format('Y-m');







                })







                ->map(function ($monthAllocations) {







                    return (int) $monthAllocations->sum('amount');







                });















            $receivedAchievementByMonth = $receivedAllocations







                ->filter(function ($allocation) {







                    return $allocation->balance







                        && $allocation->balance->period_month







                        && $allocation->balance->balance_type







                            === CounsellorUnassignedBalance::TYPE_ACHIEVEMENT;







                })







                ->groupBy(function ($allocation) {







                    return Carbon::parse(







                        $allocation->balance->period_month







                    )->format('Y-m');







                })







                ->map(function ($monthAllocations) {







                    return (int) $monthAllocations->sum('amount');







                });







        }















        $monthlyAllocationKey = $selectedMonth->format('Y-m');







        $monthlyAllocatedTarget = (int) $receivedTargetByMonth->get(







            $monthlyAllocationKey,







            0







        );







        $monthlyAllocatedAchievement = (int) $receivedAchievementByMonth->get(







            $monthlyAllocationKey,







            0







        );















        /*







        |--------------------------------------------------------------------------







        | TODAY / SELECTED-DAY APPLICATIONS







        |--------------------------------------------------------------------------







        */















        $selectedDayApplications = (int) DailyApplicationCount::query()







            ->where(







                'counsellor_id',







                $counsellor->id







            )







            ->whereDate(







                'application_date',







                $selectedDate







            )







            ->sum('application_count');















        /*







        |--------------------------------------------------------------------------







        | MONTHLY TARGET







        |--------------------------------------------------------------------------







        |







        | Source of truth:







        | monthly_counsellor target assigned by management.







        |







        */















        $monthlyTarget = (int) PerformanceTarget::query()







            ->where(







                'academic_year_id',







                $academicYear?->id







            )







            ->where(







                'counsellor_id',







                $counsellor->id







            )







            ->where(







                'target_scope',







                'monthly_counsellor'







            )







            ->whereDate(







                'target_month',







                $selectedMonthKey







            )







            ->sum('target');















        $monthlyTarget += $monthlyAllocatedTarget;















        /*







        |--------------------------------------------------------------------------







        | MONTHLY ACHIEVEMENT







        |--------------------------------------------------------------------------







        |







        | Daily application entries from the first day of the month







        | through the selected date.







        |







        */















        $monthlyAchieved = (int) DailyApplicationCount::query()







            ->where(







                'counsellor_id',







                $counsellor->id







            )







            ->whereBetween(







                'application_date',







                [







                    $selectedMonth->toDateString(),







                    $selectedDate,







                ]







            )







            ->sum('application_count');















        $monthlyAchieved += $monthlyAllocatedAchievement;















        /*







        |--------------------------------------------------------------------------







        | MONTHLY PERCENTAGE







        |--------------------------------------------------------------------------







        */















        $monthlyAchievementPercentage =







            $monthlyTarget > 0







                ? round(







                    (







                        $monthlyAchieved /







                        $monthlyTarget







                    ) * 100,







                    2







                )







                : 0;















        /*







        |--------------------------------------------------------------------------







        | MONTHLY STATUS







        |--------------------------------------------------------------------------







        */















        if (!$academicYear) {







            $monthlyStatus = 'No Academic Year';







            $monthlyStatusClass = 'none';







        } elseif (!$selectedDateWithinAcademicYear) {







            $monthlyStatus = 'Planning View';







            $monthlyStatusClass = 'none';







        } elseif ($monthlyTarget <= 0) {







            $monthlyStatus = 'Monthly Target Pending';







            $monthlyStatusClass = 'none';







        } elseif ($monthlyAchievementPercentage >= 110) {







            $monthlyStatus = 'Over Target';







            $monthlyStatusClass = 'over';







        } elseif ($monthlyAchievementPercentage >= 90) {







            $monthlyStatus = 'Target Achieved';







            $monthlyStatusClass = 'green';







        } elseif ($monthlyAchievementPercentage >= 60) {







            $monthlyStatus = 'Approaching Target';







            $monthlyStatusClass = 'amber';







        } else {







            $monthlyStatus = 'Behind Target';







            $monthlyStatusClass = 'red';







        }















        /*







        |--------------------------------------------------------------------------







        | COUNSELLOR YEARLY TARGET







        |--------------------------------------------------------------------------







        |







        | The academic-year target shown on the personal dashboard is the







        | counsellor's own monthly target plan summed across the selected







        | academic year.







        |







        | The team seasonal target is intentionally NOT used here.







        |







        */















        $yearlyTarget = 0;















        if ($academicYear) {







            $yearlyTarget = (int) PerformanceTarget::query()







                ->where(







                    'academic_year_id',







                    $academicYear->id







                )







                ->where(







                    'counsellor_id',







                    $counsellor->id







                )







                ->where(







                    'target_scope',







                    'monthly_counsellor'







                )







                ->whereBetween(







                    'target_month',







                    [







                        Carbon::parse($academicYear->start_date)







                            ->startOfMonth()







                            ->toDateString(),







                        Carbon::parse($academicYear->end_date)







                            ->startOfMonth()







                            ->toDateString(),







                    ]







                )







                ->sum('target');







        }















        $yearlyAllocatedTarget = (int) $receivedTargetByMonth->sum();







        $yearlyTarget += $yearlyAllocatedTarget;















        /*







        |--------------------------------------------------------------------------







        | YEARLY ACHIEVEMENT







        |--------------------------------------------------------------------------







        |







        | Academic-year start through selected date.







        |







        */















        $yearlyAchieved = 0;















        if ($academicYear) {















            $academicYearStartDate = Carbon::parse(







                $academicYear->start_date







            )->startOfDay();















            $academicYearEndDate = Carbon::parse(







                $academicYear->end_date







            )->endOfDay();















            $achievementEndDate = $selectedDateCarbon







                ->copy()







                ->endOfDay();















            if ($achievementEndDate->gt($academicYearEndDate)) {







                $achievementEndDate = $academicYearEndDate->copy();







            }















            if ($achievementEndDate->gte($academicYearStartDate)) {







                $yearlyAchieved = (int) DailyApplicationCount::query()







                    ->where(







                        'counsellor_id',







                        $counsellor->id







                    )







                    ->whereBetween(







                        'application_date',







                        [







                            $academicYearStartDate->toDateString(),







                            $achievementEndDate->toDateString(),







                        ]







                    )







                    ->sum('application_count');







                $yearlyAllocatedAchievement = (int) $receivedAchievementByMonth







                    ->filter(function ($amount, $monthKey) use ($achievementEndDate) {







                        return $monthKey <= $achievementEndDate->format('Y-m');







                    })







                    ->sum();







                $yearlyAchieved += $yearlyAllocatedAchievement;







            }







        }















        if (!isset($yearlyAllocatedAchievement)) {







            $yearlyAllocatedAchievement = 0;







        }















        /*







        |--------------------------------------------------------------------------







        | YEARLY PERCENTAGE







        |--------------------------------------------------------------------------







        */















        $yearlyAchievementPercentage =







            $yearlyTarget > 0







                ? round(







                    (







                        $yearlyAchieved /







                        $yearlyTarget







                    ) * 100,







                    2







                )







                : 0;















        /*







        |--------------------------------------------------------------------------







        | YEARLY STATUS







        |--------------------------------------------------------------------------







        */















        if (!$academicYear) {







            $yearlyStatus = 'No Academic Year';







            $yearlyStatusClass = 'none';







        } elseif ($yearlyTarget <= 0) {







            $yearlyStatus = 'Academic-Year Target Pending';







            $yearlyStatusClass = 'none';







        } elseif ($yearlyAchievementPercentage >= 110) {







            $yearlyStatus = 'Over Target';







            $yearlyStatusClass = 'over';







        } elseif ($yearlyAchievementPercentage >= 90) {







            $yearlyStatus = 'Target Achieved';







            $yearlyStatusClass = 'green';







        } elseif ($yearlyAchievementPercentage >= 60) {







            $yearlyStatus = 'Approaching Target';







            $yearlyStatusClass = 'amber';







        } else {







            $yearlyStatus = 'Behind Target';







            $yearlyStatusClass = 'red';







        }















        /*







        |--------------------------------------------------------------------------







        | MONTHLY GAP







        |--------------------------------------------------------------------------







        */















        $monthlyRemaining = max(







            $monthlyTarget - $monthlyAchieved,







            0







        );















        /*







        |--------------------------------------------------------------------------







        | YEARLY GAP







        |--------------------------------------------------------------------------







        */















        $yearlyRemaining = max(







            $yearlyTarget - $yearlyAchieved,







            0







        );















        /*







        |--------------------------------------------------------------------------







        | LAST 7 DAYS







        |--------------------------------------------------------------------------







        */















        $sevenDaysStart = $selectedDateCarbon







            ->copy()







            ->subDays(6)







            ->startOfDay();















        $sevenDaysEnd = $selectedDateCarbon







            ->copy()







            ->endOfDay();















        $recentDailyTotals = DailyApplicationCount::query()







            ->where(







                'counsellor_id',







                $counsellor->id







            )







            ->whereBetween(







                'application_date',







                [







                    $sevenDaysStart->toDateString(),







                    $sevenDaysEnd->toDateString(),







                ]







            )







            ->selectRaw(







                'application_date, SUM(application_count) as total'







            )







            ->groupBy(







                'application_date'







            )







            ->orderBy(







                'application_date'







            )







            ->get();















        /*







        |--------------------------------------------------------------------------







        | MONTHLY DAILY TREND







        |--------------------------------------------------------------------------







        |







        | This is the detailed daily application trend for the selected month.







        |







        */















        $monthlyDailyTrend = DailyApplicationCount::query()







            ->where(







                'counsellor_id',







                $counsellor->id







            )







            ->whereBetween(







                'application_date',







                [







                    $selectedMonth->toDateString(),







                    $selectedDate,







                ]







            )







            ->selectRaw(







                'application_date, SUM(application_count) as total'







            )







            ->groupBy(







                'application_date'







            )







            ->orderBy(







                'application_date'







            )







            ->get();















        /*







        |--------------------------------------------------------------------------







        | ACADEMIC YEAR MONTHLY TREND







        |--------------------------------------------------------------------------







        |







        | October -> September.







        |







        | Actual achievement comes from daily application counts.







        | Target comes from the counsellor's official monthly target.







        |







        */















        $academicYearPerformance = collect();















        if ($academicYear) {















            $academicYearStart =







                Carbon::parse(







                    $academicYear->start_date







                )->startOfMonth();















            $academicYearEnd =







                Carbon::parse(







                    $academicYear->end_date







                )->startOfMonth();















            $monthlyTargets = PerformanceTarget::query()







                ->where(







                    'academic_year_id',







                    $academicYear->id







                )







                ->where(







                    'counsellor_id',







                    $counsellor->id







                )







                ->where(







                    'target_scope',







                    'monthly_counsellor'







                )







                ->whereBetween(







                    'target_month',







                    [







                        $academicYearStart->toDateString(),







                        $academicYearEnd->toDateString(),







                    ]







                )







                ->get()







                ->keyBy(







                    function ($target) {







                        return Carbon::parse(







                            $target->target_month







                        )->format('Y-m');







                    }







                );















            // Keep historical chart achievements aligned with the selected date.

            // The chart still shows all 12 months of targets, but actuals after

            // the selected date must not appear in a historical dashboard view.

            $achievementChartEndDate = $selectedDateCarbon->copy()->endOfDay();

            $academicYearChartEndDate = Carbon::parse(

                $academicYear->end_date

            )->endOfDay();



            if ($achievementChartEndDate->gt($academicYearChartEndDate)) {

                $achievementChartEndDate = $academicYearChartEndDate->copy();

            }



            $monthlyActuals = DailyApplicationCount::query()







                ->where(







                    'counsellor_id',







                    $counsellor->id







                )







                ->whereBetween(







                    'application_date',







                    [







                        Carbon::parse(







                            $academicYear->start_date







                        )->toDateString(),















                        $achievementChartEndDate->toDateString(),







                    ]







                )







                ->selectRaw(







                    "DATE_FORMAT(application_date, '%Y-%m') as month"







                )







                ->selectRaw(







                    'SUM(application_count) as total'







                )







                ->groupBy(







                    'month'







                )







                ->get()







                ->keyBy('month');















            $academicYearPerformance =







                collect(range(0, 11))







                    ->map(







                        function ($offset) use (







                            $academicYearStart,







                            $monthlyTargets,







                            $monthlyActuals,







                            $receivedTargetByMonth,







                            $receivedAchievementByMonth







                        ) {







                            $date =







                                $academicYearStart







                                    ->copy()







                                    ->addMonths($offset);















                            $monthKey =







                                $date->format('Y-m');















                            $targetRow =







                                $monthlyTargets->get(







                                    $monthKey







                                );















                            $actualRow =







                                $monthlyActuals->get(







                                    $monthKey







                                );















                            $target =







                                (int) (







                                    $targetRow?->target







                                    ?? 0







                                );















                            $target += (int) $receivedTargetByMonth->get(







                                $monthKey,







                                0







                            );















                            $achieved =







                                (int) (







                                    $actualRow?->total







                                    ?? 0







                                );















                            $achieved += (int) $receivedAchievementByMonth->get(







                                $monthKey,







                                0







                            );















                            $percentage =







                                $target > 0







                                    ? round(







                                        (







                                            $achieved /







                                            $target







                                        ) * 100,







                                        1







                                    )







                                    : 0;















                            return [







                                'month' =>







                                    $date->format('M'),















                                'month_key' =>







                                    $monthKey,















                                'target' =>







                                    $target,















                                'achieved' =>







                                    $achieved,















                                'percentage' =>







                                    $percentage,







                            ];







                        }







                    );







        }















        /*







        |--------------------------------------------------------------------------







        | QA NOTIFICATIONS







        |--------------------------------------------------------------------------







        |







        | Notifications sent by QA to this counsellor.







        | Keep the latest notifications available to the counsellor dashboard.







        |







        */















        $qaNotifications = DB::table('qa_notifications')







            ->where('counsellor_id', $counsellor->id)







            ->orderByDesc('sent_at')







            ->orderByDesc('id')







            ->limit(20)







            ->get();















        $unreadQaNotificationCount = $qaNotifications







            ->where('status', 'unread')







            ->count();















        /*







        |--------------------------------------------------------------------------







        | TOTAL APPLICATIONS







        |--------------------------------------------------------------------------







        |







        | For this dashboard:







        | applications = daily application count plus allocated monthly achievements.







        |







        */















        $totalApplications = $yearlyAchieved;















        /*







        |--------------------------------------------------------------------------







        | RETURN VIEW







        |--------------------------------------------------------------------------







        */















        /*
        |--------------------------------------------------------------------------
        | DEDICATED TL DISPLAY
        |--------------------------------------------------------------------------
        |
        | The counsellor dashboard displays only the assigned TL's name. Team
        | portfolio totals, teammate lists and other counsellor records are not
        | queried or passed to this view.
        |
        */
        $teamAsOfDate = Carbon::parse($selectedDate)->startOfDay();

        $currentTlAssignment = CounsellorTlAssignment::query()
            ->with('tl:id,name')
            ->where('counsellor_id', $counsellor->id)
            ->whereDate('effective_from', '<=', $teamAsOfDate->toDateString())
            ->where(function ($query) use ($teamAsOfDate) {
                $query->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $teamAsOfDate->toDateString());
            })
            ->whereNull('cancelled_at')
            ->orderByDesc('effective_from')
            ->orderByDesc('id')
            ->first();

        $upcomingTlAssignment = CounsellorTlAssignment::query()
            ->with('tl:id,name')
            ->where('counsellor_id', $counsellor->id)
            ->whereDate('effective_from', '>', $teamAsOfDate->toDateString())
            ->whereNull('cancelled_at')
            ->orderBy('effective_from')
            ->orderBy('id')
            ->first();

        $displayTlAssignment = $currentTlAssignment ?: $upcomingTlAssignment;
        $tlTeamContext = [
            'tl' => $displayTlAssignment?->tl,
        ];

        return view(
            'dashboard.counsellor',







            compact(







                'user',







                'counsellor',







                'academicYears',







                'academicYear',







                'selectedAcademicYearId',







                'selectedDateWithinAcademicYear',







                'selectedDate',







                'selectedMonth',







                'selectedMonthKey',







                'selectedDayApplications',







                'monthlyTarget',







                'monthlyAllocatedTarget',







                'monthlyAchieved',







                'monthlyAllocatedAchievement',







                'monthlyAchievementPercentage',







                'monthlyStatus',







                'monthlyStatusClass',







                'monthlyRemaining',







                'yearlyTarget',







                'yearlyAllocatedTarget',







                'yearlyAchieved',







                'yearlyAllocatedAchievement',







                'yearlyAchievementPercentage',







                'yearlyStatus',







                'yearlyStatusClass',







                'yearlyRemaining',







                'recentDailyTotals',







                'monthlyDailyTrend',







                'academicYearPerformance',







                'totalApplications',







                'qaNotifications',







                'unreadQaNotificationCount',

                'tlTeamContext'







            )







        );







    }















    /**







     * Respond to a QA notification belonging to the logged-in counsellor.







     *







     * Response options:







     * - coming:     counsellor is coming to QA







     * - on_call:    counsellor is currently on a call







     *







     * The legacy "acknowledge" state is retained as a fallback so the







     * existing route remains backward-compatible until the dashboard







     * popup is updated.







     */















/**







 * Respond to a QA notification belonging to the logged-in counsellor.







 */







public function acknowledgeQaNotification(







    Request $request,







    int $notification







): RedirectResponse {







    $user = $request->user();















    $counsellor = Counsellor::query()







        ->whereKey($user->counsellor_id)







        ->where('is_active', true)







        ->first();















    if (! $counsellor) {







        abort(







            403,







            'Your user account is not linked to an active counsellor profile.'







        );







    }















    $responseStatus = $request->input(







        'response_status',







        'acknowledged'







    );















    if (! in_array(







        $responseStatus,







        ['acknowledged', 'coming', 'on_call', 'ready'],







        true







    )) {







        abort(422, 'Invalid QA notification response.');







    }















    // Only a Live Audit reminder can receive the separate "ready" response.







    $notificationRow = DB::table('qa_notifications')







        ->where('id', $notification)







        ->where('counsellor_id', $counsellor->id)







        ->where('status', 'unread')







        ->first();















    if (! $notificationRow) {







        abort(404);







    }















    if (







        $responseStatus === 'ready'







        && $notificationRow->type !== 'live_audit_reminder'







    ) {







        abort(







            422,







            'The ready response is only available for Live Audit reminders.'







        );







    }















    $updated = DB::table('qa_notifications')







        ->where('id', $notification)







        ->where('counsellor_id', $counsellor->id)







        ->where('status', 'unread')







        ->update([







            'status' => 'read',







            'seen_at' => now(),







            'response_status' => $responseStatus,







            'responded_at' => now(),







            'responded_by' => $user->id,







            'updated_at' => now(),







        ]);















    if ($updated === 0) {







        abort(404);







    }















    // Notify the original requester for every available desk-call response.
    // The notification is addressed to the QA/Admin user who originally sent the call.
    if (
        $notificationRow->type === 'desk_call'
        && ! empty($notificationRow->sent_by)
    ) {
        $responseTime = now();

        $responseLabel = match ($responseStatus) {
            'coming' => "I'm Coming",
            'on_call' => "I'm On Call",
            'acknowledged' => 'Acknowledged',
            default => ucfirst(str_replace('_', ' ', (string) $responseStatus)),
        };

        DB::table('desk_call_response_alerts')->insertOrIgnore([
            'recipient_user_id' => (int) $notificationRow->sent_by,
            'qa_notification_id' => (int) $notificationRow->id,
            'counsellor_id' => (int) $counsellor->id,
            'responded_by' => (int) $user->id,
            'response_status' => $responseStatus,
            'message' => "{$counsellor->name} responded to your Call to Desk request: {$responseLabel}.",
            'responded_at' => $responseTime,
            'read_at' => null,
            'created_at' => $responseTime,
            'updated_at' => $responseTime,
        ]);
    }

    $successMessage = match ($responseStatus) {







        'coming' =>







            'QA notified that you are coming.',















        'on_call' =>







            'QA notified that you are currently on a call.',















        'ready' =>







            'You confirmed that you are ready for the scheduled Live Audit.',















        default => $notificationRow->type === 'desk_call'
            ? 'QA has been notified that you acknowledged the desk call.'
            : 'Notification acknowledged.',







    };















    return back()->with(







        'qa_notification_success',







        $successMessage







    );







}















}