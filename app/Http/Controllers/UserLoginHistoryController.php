<?php

namespace App\Http\Controllers;

use App\Exports\UserLoginHistoryExport;
use App\Models\User;
use App\Models\UserLoginDailyActivity;
use App\Models\UserLoginSession;
use App\Services\UserLoginActivityService;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\View\View;

class UserLoginHistoryController extends Controller
{
    public function __construct(private readonly UserLoginActivityService $activity)
    {
    }

    /** Heartbeat endpoint for every authenticated application role. */
    public function heartbeat(Request $request)
    {
        $validated = $request->validate([
            'page_active' => ['required', 'boolean'],
            'activity_age_seconds' => ['required', 'integer', 'min:0', 'max:86400'],
        ]);

        $result = $this->activity->heartbeat(
            $request,
            (bool) $validated['page_active'],
            (int) $validated['activity_age_seconds']
        );

        return response()->json($result, 200, [
            'Cache-Control' => 'no-store, private',
        ]);
    }

    /** Super Admin monitoring centre: sessions, daily activity, inactivity and security. */
    public function index(Request $request): View
    {
        $this->activity->markStaleSessions();

        $timezone = (string) config('app.timezone', 'Asia/Kolkata');
        $now = Carbon::now($timezone);
        $today = $now->toDateString();

        $tab = (string) $request->query('tab', 'sessions');
        if (!in_array($tab, ['sessions', 'daily', 'inactivity', 'security'], true)) {
            $tab = 'sessions';
        }

        $request->validate([
            'activity_date' => ['nullable', 'date'],
            'activity_role' => ['nullable', 'in:all,super_admin,admin,mis,qa,counsellor'],
            'activity_search' => ['nullable', 'string', 'max:255'],
            'inactivity_level' => ['nullable', 'in:all,no_record,3_6,7_14,15_plus'],
            'inactivity_role' => ['nullable', 'in:all,super_admin,admin,mis,qa,counsellor'],
            'inactivity_search' => ['nullable', 'string', 'max:255'],
            'security_search' => ['nullable', 'string', 'max:255'],
            'security_severity' => ['nullable', 'in:all,info,warning,high'],
        ]);

        $activityDate = (string) $request->query('activity_date', $today);
        if ($activityDate === '') {
            $activityDate = $today;
        }

        $summary = [
            'active_sessions' => UserLoginSession::query()->where('session_status', 'active')->count(),
            'idle_sessions' => UserLoginSession::query()->where('session_status', 'idle')->count(),
            'logins_today' => UserLoginSession::query()->whereDate('login_at', $today)->count(),
            'active_seconds_today' => (int) UserLoginDailyActivity::query()
                ->where('activity_date', $today)->sum('active_seconds'),
            // This means no login has been captured since tracking was installed;
            // it does not claim the person has never used the application before.
            'no_recorded_login' => User::query()
                ->where('is_active', true)
                ->whereNotExists(function ($query) {
                    $query->selectRaw('1')
                        ->from('user_login_sessions as login_history')
                        ->whereColumn('login_history.user_id', 'users.id');
                })->count(),
            'failed_attempts_24h' => Schema::hasTable('user_login_security_events')
                ? DB::table('user_login_security_events')->where('attempted_at', '>=', $now->copy()->subDay()->toDateTimeString())->count()
                : 0,
            'generated_at' => $now,
        ];

        $sessions = null;
        $dailyActivity = null;
        $dailySummary = null;
        $inactiveUsers = null;
        $inactivityCounts = null;
        $failedLoginEvents = null;
        $newIpLogins = null;
        $accountSecurityEvents = null;
        $accountSecuritySummary = ['events_24h' => 0, 'high_24h' => 0];
        $securitySummary = null;

        if ($tab === 'sessions') {
            $sessions = $this->filteredQuery($request)
                ->withSum('dailyActivities as active_seconds_total', 'active_seconds')
                ->withSum('dailyActivities as idle_seconds_total', 'idle_seconds')
                ->orderByDesc('login_at')
                ->paginate(30)
                ->withQueryString();
        }

        if ($tab === 'daily') {
            $dailyAggregate = DB::table('user_login_daily_activity')
                ->select('user_id')
                ->selectRaw('COUNT(DISTINCT login_session_id) AS activity_sessions')
                ->selectRaw('SUM(active_seconds) AS active_seconds')
                ->selectRaw('SUM(idle_seconds) AS idle_seconds')
                ->whereDate('activity_date', $activityDate)
                ->whereNotNull('user_id')
                ->groupBy('user_id');

            $loginAggregate = DB::table('user_login_sessions')
                ->select('user_id')
                ->selectRaw('COUNT(*) AS sessions_started')
                ->selectRaw('MIN(login_at) AS first_login_at')
                ->selectRaw('MAX(COALESCE(logout_at, ended_at, last_seen_at)) AS last_session_activity_at')
                ->whereDate('login_at', $activityDate)
                ->whereNotNull('user_id')
                ->groupBy('user_id');

            $dailyQuery = DB::table('users as u')
                ->leftJoinSub($dailyAggregate, 'daily', 'daily.user_id', '=', 'u.id')
                ->leftJoinSub($loginAggregate, 'logins', 'logins.user_id', '=', 'u.id')
                ->where(function ($query) {
                    $query->whereNotNull('daily.user_id')->orWhereNotNull('logins.user_id');
                })
                ->select([
                    'u.id', 'u.name', 'u.email', 'u.role', 'u.is_active',
                    'daily.activity_sessions', 'daily.active_seconds', 'daily.idle_seconds',
                    'logins.sessions_started', 'logins.first_login_at', 'logins.last_session_activity_at',
                ])
                ->when($request->query('activity_role', 'all') !== 'all', function ($query) use ($request) {
                    $query->where('u.role', $request->query('activity_role'));
                })
                ->when(trim((string) $request->query('activity_search', '')) !== '', function ($query) use ($request) {
                    $search = trim((string) $request->query('activity_search'));
                    $query->where(function ($nested) use ($search) {
                        $nested->where('u.name', 'like', '%' . $search . '%')
                            ->orWhere('u.email', 'like', '%' . $search . '%');
                    });
                })
                ->orderBy('u.name');

            $dailyActivity = $dailyQuery->paginate(30, ['*'], 'daily_page')->withQueryString();

            $dailySummary = [
                'users_with_login' => (int) DB::table('user_login_sessions')
                    ->whereDate('login_at', $activityDate)->whereNotNull('user_id')->distinct()->count('user_id'),
                'sessions_started' => (int) DB::table('user_login_sessions')->whereDate('login_at', $activityDate)->count(),
                'active_seconds' => (int) UserLoginDailyActivity::query()->where('activity_date', $activityDate)->sum('active_seconds'),
                'idle_seconds' => (int) UserLoginDailyActivity::query()->where('activity_date', $activityDate)->sum('idle_seconds'),
            ];
        }

        if ($tab === 'inactivity') {
            $lastLogins = DB::table('user_login_sessions')
                ->select('user_id')
                ->selectRaw('MAX(login_at) AS last_login_at')
                ->whereNotNull('user_id')
                ->groupBy('user_id');

            $inactivityBase = DB::table('users as u')
                ->leftJoinSub($lastLogins, 'last_login', 'last_login.user_id', '=', 'u.id')
                ->where('u.is_active', true);

            $cutoff3 = $now->copy()->subDays(3)->toDateTimeString();
            $cutoff7 = $now->copy()->subDays(7)->toDateTimeString();
            $cutoff15 = $now->copy()->subDays(15)->toDateTimeString();

            $inactivityCounts = [
                'no_record' => (clone $inactivityBase)->whereNull('last_login.last_login_at')->count(),
                '3_6' => (clone $inactivityBase)->where('last_login.last_login_at', '<', $cutoff3)->where('last_login.last_login_at', '>=', $cutoff7)->count(),
                '7_14' => (clone $inactivityBase)->where('last_login.last_login_at', '<', $cutoff7)->where('last_login.last_login_at', '>=', $cutoff15)->count(),
                '15_plus' => (clone $inactivityBase)->where('last_login.last_login_at', '<', $cutoff15)->count(),
            ];

            $inactiveQuery = (clone $inactivityBase)
                ->select([
                    'u.id', 'u.name', 'u.email', 'u.role', 'u.is_active',
                    'last_login.last_login_at',
                ])
                ->selectRaw('TIMESTAMPDIFF(HOUR, last_login.last_login_at, ?) AS hours_since_login', [$now->toDateTimeString()])
                ->where(function ($query) use ($cutoff3) {
                    $query->whereNull('last_login.last_login_at')
                        ->orWhere('last_login.last_login_at', '<', $cutoff3);
                })
                ->when($request->query('inactivity_role', 'all') !== 'all', function ($query) use ($request) {
                    $query->where('u.role', $request->query('inactivity_role'));
                })
                ->when(trim((string) $request->query('inactivity_search', '')) !== '', function ($query) use ($request) {
                    $search = trim((string) $request->query('inactivity_search'));
                    $query->where(function ($nested) use ($search) {
                        $nested->where('u.name', 'like', '%' . $search . '%')
                            ->orWhere('u.email', 'like', '%' . $search . '%');
                    });
                });

            $level = (string) $request->query('inactivity_level', 'all');
            if ($level === 'no_record') {
                $inactiveQuery->whereNull('last_login.last_login_at');
            } elseif ($level === '3_6') {
                $inactiveQuery->where('last_login.last_login_at', '<', $cutoff3)
                    ->where('last_login.last_login_at', '>=', $cutoff7);
            } elseif ($level === '7_14') {
                $inactiveQuery->where('last_login.last_login_at', '<', $cutoff7)
                    ->where('last_login.last_login_at', '>=', $cutoff15);
            } elseif ($level === '15_plus') {
                $inactiveQuery->where('last_login.last_login_at', '<', $cutoff15);
            }

            $inactiveUsers = $inactiveQuery
                ->orderByRaw('last_login.last_login_at IS NOT NULL ASC')
                ->orderBy('last_login.last_login_at')
                ->paginate(30, ['*'], 'inactive_page')
                ->withQueryString();
        }

        if ($tab === 'security') {
            $since30Days = $now->copy()->subDays(30);
            $since24Hours = $now->copy()->subDay()->toDateTimeString();
            $securitySearch = trim((string) $request->query('security_search', ''));
            $securitySeverity = (string) $request->query('security_severity', 'all');

            $failedLoginEvents = null;
            $accountSecurityEvents = null;
            $accountSecuritySummary = [
                'events_24h' => 0,
                'high_24h' => 0,
            ];

            if (Schema::hasTable('user_login_security_events')) {
                $failedQuery = DB::table('user_login_security_events as event')
                    ->leftJoin('users as account', 'account.id', '=', 'event.user_id')
                    ->where('event.attempted_at', '>=', $since30Days->toDateTimeString())
                    ->select([
                        'event.*',
                        'account.name as account_name',
                    ])
                    ->when($securitySearch !== '', function ($query) use ($securitySearch) {
                        $query->where(function ($nested) use ($securitySearch) {
                            $nested->where('event.attempted_email', 'like', '%' . $securitySearch . '%')
                                ->orWhere('event.ip_address', 'like', '%' . $securitySearch . '%')
                                ->orWhere('account.name', 'like', '%' . $securitySearch . '%');
                        });
                    })
                    ->orderByDesc('event.attempted_at');

                $failedLoginEvents = $failedQuery->paginate(15, ['*'], 'failed_page')->withQueryString();
            }

            if (Schema::hasTable('account_security_events')) {
                $accountEventsQuery = DB::table('account_security_events as event')
                    ->leftJoin('users as account', 'account.id', '=', 'event.user_id')
                    ->where('event.created_at', '>=', $since30Days->toDateTimeString())
                    ->select([
                        'event.*',
                        'account.name as account_name',
                        'account.email as account_email',
                        'account.role as account_role',
                    ])
                    ->when($securitySeverity !== 'all', function ($query) use ($securitySeverity) {
                        $query->where('event.severity', $securitySeverity);
                    })
                    ->when($securitySearch !== '', function ($query) use ($securitySearch) {
                        $query->where(function ($nested) use ($securitySearch) {
                            $nested->where('event.attempted_email', 'like', '%' . $securitySearch . '%')
                                ->orWhere('event.old_email', 'like', '%' . $securitySearch . '%')
                                ->orWhere('event.ip_address', 'like', '%' . $securitySearch . '%')
                                ->orWhere('event.event_type', 'like', '%' . $securitySearch . '%')
                                ->orWhere('account.name', 'like', '%' . $securitySearch . '%')
                                ->orWhere('account.email', 'like', '%' . $securitySearch . '%');
                        });
                    })
                    ->orderByDesc('event.created_at');

                $accountSecurityEvents = $accountEventsQuery
                    ->paginate(20, ['*'], 'account_security_page')
                    ->withQueryString();

                $accountSecuritySummary = [
                    'events_24h' => (int) DB::table('account_security_events')
                        ->where('created_at', '>=', $since24Hours)->count(),
                    'high_24h' => (int) DB::table('account_security_events')
                        ->where('severity', 'high')
                        ->where('created_at', '>=', $since24Hours)->count(),
                ];
            }

            $newIpQuery = $this->firstSeenIpQuery($since30Days)
                ->when($securitySearch !== '', function ($query) use ($securitySearch) {
                    $query->where(function ($nested) use ($securitySearch) {
                        $nested->where('login.user_name', 'like', '%' . $securitySearch . '%')
                            ->orWhere('login.user_email', 'like', '%' . $securitySearch . '%')
                            ->orWhere('login.ip_address', 'like', '%' . $securitySearch . '%');
                    });
                })
                ->orderByDesc('login.login_at');

            $newIpLogins = $newIpQuery->paginate(15, ['login.*'], 'ip_page')->withQueryString();

            $securitySummary = [
                'failed_24h' => Schema::hasTable('user_login_security_events')
                    ? (int) DB::table('user_login_security_events')->where('attempted_at', '>=', $since24Hours)->count()
                    : 0,
                'rate_limited_24h' => Schema::hasTable('user_login_security_events')
                    ? (int) DB::table('user_login_security_events')->where('event_type', 'rate_limited')->where('attempted_at', '>=', $since24Hours)->count()
                    : 0,
                'new_ips_30d' => (clone $this->firstSeenIpQuery($since30Days))->count(),
                'account_events_24h' => $accountSecuritySummary['events_24h'],
                'high_risk_24h' => $accountSecuritySummary['high_24h'],
            ];
        }

        return view('users.login-history.index', [
            'tab' => $tab,
            'sessions' => $sessions,
            'dailyActivity' => $dailyActivity,
            'dailySummary' => $dailySummary,
            'activityDate' => $activityDate,
            'inactiveUsers' => $inactiveUsers,
            'inactivityCounts' => $inactivityCounts,
            'inactivityLevel' => (string) $request->query('inactivity_level', 'all'),
            'failedLoginEvents' => $failedLoginEvents,
            'newIpLogins' => $newIpLogins,
            'accountSecurityEvents' => $accountSecurityEvents,
            'accountSecuritySummary' => $accountSecuritySummary,
            'accountSecurityTableReady' => Schema::hasTable('account_security_events'),
            'securitySummary' => $securitySummary,
            'securityTableReady' => Schema::hasTable('user_login_security_events'),
            'securitySearch' => (string) $request->query('security_search', ''),
            'securitySeverity' => (string) $request->query('security_severity', 'all'),
            'filters' => $this->filterValues($request),
            'summary' => $summary,
        ]);
    }

    /** Individual user's historical sessions. */
    public function show(Request $request, User $user): View
    {
        $this->activity->markStaleSessions();

        $query = $this->filteredQuery($request, $user->id)
            ->withSum('dailyActivities as active_seconds_total', 'active_seconds')
            ->withSum('dailyActivities as idle_seconds_total', 'idle_seconds')
            ->orderByDesc('login_at');

        $sessions = $query->paginate(25)->withQueryString();
        $today = Carbon::now(config('app.timezone', 'Asia/Kolkata'))->toDateString();

        $summary = [
            'sessions' => UserLoginSession::query()->where('user_id', $user->id)->count(),
            'last_login_at' => UserLoginSession::query()->where('user_id', $user->id)->max('login_at'),
            'active_seconds_today' => (int) UserLoginDailyActivity::query()
                ->where('user_id', $user->id)->where('activity_date', $today)->sum('active_seconds'),
            'active_seconds_total' => (int) UserLoginDailyActivity::query()
                ->where('user_id', $user->id)->sum('active_seconds'),
            'idle_seconds_total' => (int) UserLoginDailyActivity::query()
                ->where('user_id', $user->id)->sum('idle_seconds'),
        ];

        return view('users.login-history.show', [
            'user' => $user,
            'sessions' => $sessions,
            'summary' => $summary,
            'filters' => $this->filterValues($request),
        ]);
    }

    /** Download the filtered login history as an XLSX workbook. */
    public function export(Request $request)
    {
        $query = $this->filteredQuery($request)
            ->withSum('dailyActivities as active_seconds_total', 'active_seconds')
            ->withSum('dailyActivities as idle_seconds_total', 'idle_seconds')
            ->orderByDesc('login_at');

        $filename = 'user-login-history-'
            . Carbon::now(config('app.timezone', 'Asia/Kolkata'))->format('Ymd-His')
            . '.xlsx';

        return Excel::download(new UserLoginHistoryExport($query), $filename);
    }

    /** First recorded IP address per user, used as a review prompt rather than a fraud verdict. */
    private function firstSeenIpQuery(Carbon $since): QueryBuilder
    {
        $firstIpIds = DB::table('user_login_sessions')
            ->selectRaw('MIN(id) AS first_id')
            ->whereNotNull('user_id')
            ->whereNotNull('ip_address')
            ->where('ip_address', '<>', '')
            ->groupBy('user_id', 'ip_address');

        return DB::table('user_login_sessions as login')
            ->joinSub($firstIpIds, 'first_ip', function ($join) {
                $join->on('first_ip.first_id', '=', 'login.id');
            })
            ->where('login.login_at', '>=', $since->toDateTimeString())
            ->select('login.*');
    }

    private function filteredQuery(Request $request, ?int $userId = null): EloquentBuilder
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'in:all,super_admin,admin,mis,qa,counsellor'],
            'status' => ['nullable', 'in:all,active,idle,logged_out,interrupted'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'ip' => ['nullable', 'string', 'max:45'],
        ]);

        return UserLoginSession::query()
            ->when($userId !== null, fn (EloquentBuilder $query) => $query->where('user_id', $userId))
            ->when(!empty($filters['search']), function (EloquentBuilder $query) use ($filters) {
                $search = trim($filters['search']);
                $query->where(function (EloquentBuilder $nested) use ($search) {
                    $nested->where('user_name', 'like', "%{$search}%")
                        ->orWhere('user_email', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%");
                });
            })
            ->when(!empty($filters['role']) && $filters['role'] !== 'all', fn (EloquentBuilder $query) => $query->where('user_role', $filters['role']))
            ->when(!empty($filters['status']) && $filters['status'] !== 'all', fn (EloquentBuilder $query) => $query->where('session_status', $filters['status']))
            ->when(!empty($filters['date_from']), fn (EloquentBuilder $query) => $query->whereDate('login_at', '>=', $filters['date_from']))
            ->when(!empty($filters['date_to']), fn (EloquentBuilder $query) => $query->whereDate('login_at', '<=', $filters['date_to']))
            ->when(!empty($filters['ip']), fn (EloquentBuilder $query) => $query->where('ip_address', 'like', '%' . trim($filters['ip']) . '%'));
    }

    private function filterValues(Request $request): array
    {
        return [
            'search' => (string) $request->query('search', ''),
            'role' => (string) $request->query('role', 'all'),
            'status' => (string) $request->query('status', 'all'),
            'date_from' => (string) $request->query('date_from', ''),
            'date_to' => (string) $request->query('date_to', ''),
            'ip' => (string) $request->query('ip', ''),
        ];
    }
}
