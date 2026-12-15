<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(\App\Services\AccessPermissionService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('partials.sidebar', function ($view) {
            $user = auth()->user();
            $sidebarNotificationCount = 0;

            if (! $user) {
                $view->with(
                    'sidebarNotificationCount',
                    $sidebarNotificationCount
                );

                return;
            }

            $role = $user->role;

            $role = strtolower(
                $role instanceof \BackedEnum
                    ? $role->value
                    : (string) $role
            );

            /*
             * Counsellor: unread notifications in their own profile.
             */
            if ($role === 'counsellor') {
                if ($user->counsellor_id) {
                    $sidebarNotificationCount = DB::table('qa_notifications')
                        ->where('counsellor_id', $user->counsellor_id)
                        ->where('status', 'unread')
                        ->count();
                }
            }

            /*
             * QA: pending reschedule decisions assigned to this QA,
             * plus unread genuine escalation alerts for their own requests.
             */
            elseif ($role === 'qa') {
                $pendingReschedules = DB::table(
                    'qa_live_audit_reschedule_requests as sr'
                )
                    ->join(
                        'qa_live_audit_requests as r',
                        'r.id',
                        '=',
                        'sr.live_audit_request_id'
                    )
                    ->where('r.qa_user_id', $user->id)
                    ->where('sr.status', 'pending')
                    ->count();

                $unreadEscalations = DB::table(
                    'qa_live_audit_alerts as a'
                )
                    ->join(
                        'qa_live_audit_requests as r',
                        'r.id',
                        '=',
                        'a.request_id'
                    )
                    ->where('a.recipient_user_id', $user->id)
                    ->where('r.qa_user_id', $user->id)
                    ->whereNull('a.read_at')
                    ->whereIn('a.alert_type', [
                        'live_audit_ignored_auto',
                        'live_audit_ignored_manual',
                    ])
                    ->count();

                $sidebarNotificationCount =
                    $pendingReschedules + $unreadEscalations;
            }

            /*
             * Admin/TL: unread escalation alerts for their assigned teams.
             */
            elseif ($role === 'admin') {
                $teamIds = DB::table('team_user')
                    ->where('user_id', $user->id)
                    ->pluck('team_id')
                    ->all();

                if (! empty($teamIds)) {
                    $sidebarNotificationCount = DB::table(
                        'qa_live_audit_alerts as a'
                    )
                        ->join(
                            'qa_live_audit_requests as r',
                            'r.id',
                            '=',
                            'a.request_id'
                        )
                        ->where('a.recipient_user_id', $user->id)
                        ->whereIn('r.team_id', $teamIds)
                        ->whereNull('a.read_at')
                        ->whereIn('a.alert_type', [
                            'live_audit_ignored_auto',
                            'live_audit_ignored_manual',
                        ])
                        ->count();
                }
            }

            /*
             * Super Admin: unread escalation alerts assigned to them.
             */
            elseif ($role === 'super_admin') {
                $sidebarNotificationCount = DB::table(
                    'qa_live_audit_alerts'
                )
                    ->where('recipient_user_id', $user->id)
                    ->whereNull('read_at')
                    ->whereIn('alert_type', [
                        'live_audit_ignored_auto',
                        'live_audit_ignored_manual',
                    ])
                    ->count();
            }

            $view->with(
                'sidebarNotificationCount',
                (int) $sidebarNotificationCount
            );
        });
    }
}
