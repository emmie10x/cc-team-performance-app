<?php



namespace App\Http\Controllers;



use App\Models\Counsellor;

use App\Models\Team;

use App\Models\User;
use App\Models\UserLoginDailyActivity;
use App\Models\UserLoginSession;
use App\Services\AccessPermissionService;
use App\Services\AccountSecurityEventService;

use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\Rule;

use Illuminate\Validation\ValidationException;

use Illuminate\View\View;



class UsersController extends Controller

{

    /**

     * User Management directory.

     */



public function index(Request $request): View

{

    // Existing User Directory filters.

    $selectedRole = $request->input('role', 'all');

    $selectedStatus = $request->input('status', 'active');

    $search = trim((string) $request->input('search', ''));



    $allowedRoles = [

        'all',

        'super_admin',

        'admin',

        'mis',

        'qa',

        'counsellor',

    ];



    $allowedStatuses = [

        'active',

        'inactive',

        'all',

    ];



    if (!in_array($selectedRole, $allowedRoles, true)) {

        $selectedRole = 'all';

    }



    if (!in_array($selectedStatus, $allowedStatuses, true)) {

        $selectedStatus = 'active';

    }



    // Prepare login summaries in two grouped subqueries to avoid N+1 queries.
    $today = now(config('app.timezone', 'Asia/Kolkata'))->toDateString();

    $lastLoginSubquery = UserLoginSession::query()
        ->select('user_id', DB::raw('MAX(login_at) AS last_login_at'))
        ->whereNotNull('user_id')
        ->groupBy('user_id');

    $todayActivitySubquery = UserLoginDailyActivity::query()
        ->select('user_id', DB::raw('SUM(active_seconds) AS active_seconds_today'))
        ->where('activity_date', $today)
        ->whereNotNull('user_id')
        ->groupBy('user_id');

    // Existing User Directory query, extended with login summary columns.
    $usersQuery = User::query()
        ->leftJoinSub($lastLoginSubquery, 'login_last', function ($join) {
            $join->on('users.id', '=', 'login_last.user_id');
        })
        ->leftJoinSub($todayActivitySubquery, 'login_today', function ($join) {
            $join->on('users.id', '=', 'login_today.user_id');
        })
        ->select('users.*', 'login_last.last_login_at')
        ->selectRaw('COALESCE(login_today.active_seconds_today, 0) AS active_seconds_today')
        ->with([
            'counsellor.team',
            'teams',
        ])
        ->orderBy('users.name');



    if ($selectedRole !== 'all') {

        $usersQuery->where('role', $selectedRole);

    }



    if ($selectedStatus !== 'all') {

        $usersQuery->where(

            'is_active',

            $selectedStatus === 'active'

        );

    }



    if ($search !== '') {

        $usersQuery->where(function ($query) use ($search) {

            $query

                ->where('name', 'like', "%{$search}%")

                ->orWhere('email', 'like', "%{$search}%");

        });

    }



    $users = $usersQuery->get();



    // -----------------------------------------------------

    // Separate Counsellor Profiles filters.

    // These do not interfere with User Directory filters.

    // -----------------------------------------------------



    $counsellorSearch = trim(

        (string) $request->input('counsellor_search', '')

    );



    $selectedCounsellorStatus = $request->input(

        'counsellor_status',

        'active'

    );



    $allowedCounsellorStatuses = [

        'active',

        'inactive',

        'all',

    ];



    if (!in_array(

        $selectedCounsellorStatus,

        $allowedCounsellorStatuses,

        true

    )) {

        $selectedCounsellorStatus = 'active';

    }



    // Load profiles independently of login account status.

    $counsellorsQuery = Counsellor::query()

        ->with([

            'team:id,name',

            'users:id,name,email,role,is_active,counsellor_id',

        ])

        ->orderByDesc('is_active')

        ->orderBy('name');



    if ($selectedCounsellorStatus !== 'all') {

        $counsellorsQuery->where(

            'is_active',

            $selectedCounsellorStatus === 'active'

        );

    }



    if ($counsellorSearch !== '') {

        $counsellorsQuery->where(function ($query) use ($counsellorSearch) {

            $query

                ->where('name', 'like', "%{$counsellorSearch}%")

                ->orWhere('email', 'like', "%{$counsellorSearch}%")

                ->orWhere('agency_name', 'like', "%{$counsellorSearch}%")

                ->orWhereHas('team', function ($teamQuery) use ($counsellorSearch) {

                    $teamQuery->where(

                        'name',

                        'like',

                        "%{$counsellorSearch}%"

                    );

                })

                ->orWhereHas('users', function ($userQuery) use ($counsellorSearch) {

                    $userQuery

                        ->where('name', 'like', "%{$counsellorSearch}%")

                        ->orWhere('email', 'like', "%{$counsellorSearch}%");

                });

        });

    }



    $counsellors = $counsellorsQuery->get();



    return view('users.index', [

        'users' => $users,

        'selectedRole' => $selectedRole,

        'selectedStatus' => $selectedStatus,

        'search' => $search,



        // New Counsellor Profiles data.

        'counsellors' => $counsellors,

        'counsellorSearch' => $counsellorSearch,

        'selectedCounsellorStatus' => $selectedCounsellorStatus,

    ]);

}





    /**

     * Create user form.

     */

    public function create(): View

    {

        $teams = Team::query()

            ->where('is_active', true)

            ->orderBy('name')

            ->get();



        $counsellors = Counsellor::query()

            ->with('team')

            ->where('is_active', true)

            ->whereNotIn('name', [

                'Total',

                'Grand Total',

            ])

            ->orderBy('name')

            ->get();



        return view('users.create', [

            'teams' => $teams,

            'counsellors' => $counsellors,

        ]);

    }



    /**

     * Store a new user.

     */

    public function store(Request $request): RedirectResponse

    {

        $validated = $request->validate([

            'name' => [

                'required',

                'string',

                'max:255',

            ],



            'email' => [

                'required',

                'string',

                'email',

                'max:255',

                'unique:users,email',

            ],



            'password' => [

                'required',

                'string',

                'min:8',

            ],



            'agency_name' => [

                'nullable',

                'string',

                'max:255',

            ],



            'doj' => [

                'nullable',

                'date',

            ],



            'acknowledgment' => [

                'nullable',

                'string',

                'max:255',

            ],



            'role' => [

                'required',

                Rule::in([

                    'super_admin',

                    'admin',

                    'mis',

                    'qa',

                    'counsellor',

                ]),

            ],



            /*

             * Counsellor linking:

             * - existing mode: send counsellor_id

             * - new mode: send team_id and leave counsellor_id empty

             */

            'counsellor_id' => [

                'nullable',

                'integer',

                'exists:counsellors,id',

            ],



            'team_id' => [

                'nullable',

                'integer',

                'exists:teams,id',

            ],



            'team_ids' => [

                'nullable',

                'array',

            ],



            'team_ids.*' => [

                'integer',

                'exists:teams,id',

            ],

        ]);

        $submittedEmail = strtolower(trim((string) $validated['email']));
        if (DB::table('user_pending_email_changes')->whereRaw('LOWER(pending_email) = ?', [$submittedEmail])->where('expires_at', '>', now())->exists()) {
            return back()->withInput()->withErrors([
                'email' => 'This email address is awaiting verification for another account and cannot be assigned yet.',
            ]);
        }


        /*

         * Counsellor users can now be created in one step.

         *

         * Existing counsellor:

         *   counsellor_id is supplied.

         *

         * New counsellor:

         *   counsellor_id is empty and team_id is supplied.

         */

        if ($validated['role'] === 'counsellor') {

            $hasExistingCounsellor = !empty($validated['counsellor_id']);

            $hasNewTeam = !empty($validated['team_id']);



            if (!$hasExistingCounsellor && !$hasNewTeam) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'team_id' =>

                            'Select a CC Team to create a new counsellor profile, or select an existing counsellor.',

                    ]);

            }



            if ($hasExistingCounsellor && $hasNewTeam) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'counsellor_id' =>

                            'Choose either an existing counsellor or a new counsellor profile, not both.',

                    ]);

            }



            if (!$hasExistingCounsellor) {

                $missingFields = [];



                if (empty(trim((string) ($validated['agency_name'] ?? '')))) {

                    $missingFields[] = 'Agency Name';

                }



                if (empty($validated['doj'])) {

                    $missingFields[] = 'DOJ';

                }



                if (empty(trim((string) ($validated['acknowledgment'] ?? '')))) {

                    $missingFields[] = 'Acknowledgment';

                }



                if ($missingFields !== []) {

                    return back()

                        ->withInput()

                        ->withErrors([

                            'agency_name' =>

                                'Please complete all mandatory counsellor profile fields: ' . implode(', ', $missingFields) . '.',

                        ]);

                }

            }

        }



        $user = DB::transaction(function () use ($validated) {

            $counsellorId = null;



            if ($validated['role'] === 'counsellor') {

                $email = strtolower(trim($validated['email']));



                /*

                 * Existing counsellor selected.

                 */

                if (!empty($validated['counsellor_id'])) {

                    $counsellor = Counsellor::query()

                        ->whereKey($validated['counsellor_id'])

                        ->where('is_active', true)

                        ->first();



                    if (!$counsellor) {

                        throw ValidationException::withMessages([

                            'counsellor_id' =>

                                'The selected counsellor profile is not active.',

                        ]);

                    }

                } else {

                    /*

                     * New counsellor profile.

                     *

                     * Do not silently create duplicates when the same

                     * counsellor email already exists.

                     */

                    $existingCounsellor = Counsellor::query()

                        ->where('email', $email)

                        ->first();



                    if ($existingCounsellor) {

                        throw ValidationException::withMessages([

                            'email' =>

                                'A counsellor profile with this email already exists. Select that counsellor from the existing-profile option.',

                        ]);

                    }



                    $counsellor = new Counsellor();

                    $counsellor->name = trim($validated['name']);

                    $counsellor->agency_name = trim($validated['agency_name']);

                    $counsellor->doj = $validated['doj'];

                    $counsellor->email = $email;

                    $counsellor->acknowledgment = trim($validated['acknowledgment']);

                    $counsellor->team_id = $validated['team_id'];

                    $counsellor->is_active = true;

                    $counsellor->save();

                }



                /*

                 * One counsellor profile should not have multiple login

                 * accounts. This protects counsellor-level dashboard scope.

                 */

                $alreadyLinked = User::query()

                    ->where('counsellor_id', $counsellor->id)

                    ->exists();



                if ($alreadyLinked) {

                    throw ValidationException::withMessages([

                        'counsellor_id' =>

                            'This counsellor already has a login account. Open the existing user from User Management instead.',

                    ]);

                }



                $counsellorId = $counsellor->id;

            }



            $user = User::create([

                'name' => trim($validated['name']),

                'email' => strtolower(trim($validated['email'])),

                'password' => $validated['password'],

                'role' => $validated['role'],

                'is_active' => true,

                'counsellor_id' => $counsellorId,

            ]);



            $this->syncTeamAccess(

                $user,

                $validated['role'],

                $validated['team_ids'] ?? []

            );



            app(AccessPermissionService::class)->syncDefaultFunctionalGroups($user, auth()->id());

            return $user;

        });



        return redirect()

            ->route('users')

            ->with('success', 'User created successfully.');

    }



    /**

     * Edit user.

     */

    public function edit(User $user): View

    {

        $user->load([

            'counsellor.team',

            'teams',

        ]);



        $teams = Team::query()

            ->where('is_active', true)

            ->orderBy('name')

            ->get();



        $counsellors = Counsellor::query()

            ->with('team')

            ->whereNotIn('name', [

                'Total',

                'Grand Total',

            ])

            ->orderBy('name')

            ->get();



        return view('users.edit', [

            'user' => $user,

            'teams' => $teams,

            'counsellors' => $counsellors,

        ]);

    }



    /**

     * Update user.

     */

    public function update(

        Request $request,

        User $user

    ): RedirectResponse {

        $validated = $request->validate([

            'name' => [

                'required',

                'string',

                'max:255',

            ],



            'email' => [

                'required',

                'string',

                'email',

                'max:255',

                Rule::unique('users', 'email')

                    ->ignore($user->id),

            ],



            'password' => [

                'nullable',

                'string',

                'min:8',

            ],



            'role' => [

                'required',

                Rule::in([

                    'super_admin',

                    'admin',

                    'mis',

                    'qa',

                    'counsellor',

                ]),

            ],



            'counsellor_id' => [

                'nullable',

                'integer',

                'exists:counsellors,id',

            ],



            'team_ids' => [

                'nullable',

                'array',

            ],



            'team_ids.*' => [

                'integer',

                'exists:teams,id',

            ],

        ]);

        // The User Management form must not bypass the verified self-service
        // email-change workflow. Account owners complete email changes from
        // their profile using their current password and an OTP sent to the
        // proposed address.
        if (strtolower(trim((string) $validated['email'])) !== strtolower((string) $user->email)) {
            app(AccountSecurityEventService::class)->record(
                $request,
                'admin_email_change_blocked',
                'warning',
                $user,
                (string) $validated['email'],
                (string) $user->email,
                ['actor_user_id' => (int) $request->user()->id, 'source' => 'user_management']
            );

            return back()
                ->withInput($request->except('password'))
                ->withErrors([
                    'email' => 'Email addresses cannot be changed from User Management. The account owner must request the change from their profile and verify the new address.',
                ]);
        }



        if (

            $validated['role'] === 'counsellor' &&

            empty($validated['counsellor_id'])

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'counsellor_id' =>

                        'A counsellor profile is required for a Counsellor user.',

                ]);

        }



        /*

        |--------------------------------------------------------------------------

        | Prevent accidental self-deactivation

        |--------------------------------------------------------------------------

        */



        if (

            $user->is(auth()->user()) &&

            !$user->is_active

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'status' =>

                        'You cannot deactivate your own account.',

                ]);

        }



        $user->loadMissing('counsellor');

        $previousRole = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;

        if (
            $previousRole === 'super_admin'
            && $validated['role'] !== 'super_admin'
            && $user->is_active
            && User::query()->where('role', 'super_admin')->where('is_active', true)->count() <= 1
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'You cannot change the role of the last active Manager account.',
                ]);
        }

        if (
            ($previousRole === 'counsellor' || $user->counsellor_id !== null || $user->counsellor !== null) &&
            $validated['role'] !== 'counsellor'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'role' => 'A counsellor login cannot be converted to another role. Offboard the counsellor to preserve historical records and release eligible balances.',
                ]);
        }

        $user->name = trim($validated['name']);

        $user->email = strtolower(trim($validated['email']));

        $user->role = $validated['role'];



        $user->counsellor_id =

            $validated['role'] === 'counsellor'

                ? $validated['counsellor_id']

                : null;



        if (!empty($validated['password'])) {

            $user->password = $validated['password'];

        }



        $user->save();



        if ($previousRole !== $validated['role']) {
            $accessPermissions = app(AccessPermissionService::class);
            $accessPermissions->syncDefaultFunctionalGroups($user, auth()->id());
            $accessPermissions->recordAudit(
                (int) auth()->id(),
                (int) $user->id,
                (string) $validated['role'],
                null,
                'system_role_changed',
                $previousRole,
                (string) $validated['role'],
                'System role changed through User Management.',
                ['source' => 'user_management'],
                $request->ip(),
                $request->userAgent(),
            );
        }

        $this->syncTeamAccess(
            $user,
            $validated['role'],
            $validated['team_ids'] ?? []
        );

        return redirect()

            ->route('users')

            ->with('success', 'User updated successfully.');

    }



    /**

     * Activate / deactivate user login access.

     */



public function toggleStatus(User $user): RedirectResponse
{
    // A counsellor must be removed through the balance-release workflow.
    // Directly disabling only the login would leave targets/achievements assigned.
    $user->loadMissing('counsellor');

    $isCounsellorAccount =
        $user->role === 'counsellor' ||
        $user->counsellor_id !== null ||
        $user->counsellor !== null;

    if ($isCounsellorAccount && $user->is_active) {
        return back()->withErrors([
            'status' => 'Use the Offboard action for counsellors. It releases eligible targets and achievements while preserving their history and disabling linked logins.',
        ]);
    }

    // Prevent accidental self-deactivation.
    if ($user->is(auth()->user()) && $user->is_active) {
        return back()->withErrors([
            'status' => 'You cannot deactivate your own account.',
        ]);
    }

    // Never deactivate the last active Manager login.
    $userRoleValue = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;
    if (
        $userRoleValue === 'super_admin'
        && $user->is_active
        && User::query()->where('role', 'super_admin')->where('is_active', true)->count() <= 1
    ) {
        return back()->withErrors([
            'status' => 'You cannot deactivate the last active Manager account.',
        ]);
    }

    // Do not reactivate a login belonging to an inactive counsellor profile.
    if (!$user->is_active) {
        if ($user->counsellor && !$user->counsellor->is_active) {
            return back()->withErrors([
                'status' => 'This login belongs to an inactive counsellor profile. The counsellor profile must be formally reactivated before login access can be restored.',
            ]);
        }
    }

    $user->update([
        'is_active' => !$user->is_active,
    ]);

    return redirect()
        ->route('users')
        ->with(
            'success',
            $user->is_active
                ? 'User activated successfully.'
                : 'User deactivated successfully.'
        );
}





    /**

     * Permanently delete a user login account.

     *

     * The linked counsellor profile and performance data are intentionally

     * preserved. The database handles team-user cleanup via cascade.

     */

    public function destroy(User $user): RedirectResponse
{
    if ($user->is(auth()->user())) {
        return back()->withErrors([
            'delete' => 'You cannot delete your own account.',
        ]);
    }

    $user->loadMissing('counsellor');


    // Retain historical TL assignment rows. The existing database table has a
    // restrictive foreign key to users.tl_user_id, so do not delete a user row
    // while history still references it. This is a data-integrity safeguard;
    // it does not enable or expose the retired assignment feature.
    if (DB::table('counsellor_tl_assignments')->where('tl_user_id', $user->id)->exists()) {
        return back()->withErrors([
            'status' => 'This account is referenced by retained historical TL records. Deactivate the account instead of permanently deleting it.',
        ]);
    }

    // Never delete a counsellor login directly, including after offboarding.
    // Keeping this row preserves the historical link to the counsellor profile.
    $isCounsellorAccount =
        $user->role === 'counsellor' ||
        $user->counsellor_id !== null ||
        $user->counsellor !== null;

    if ($isCounsellorAccount) {
        return back()->withErrors([
            'delete' => 'Counsellor accounts cannot be deleted directly. Use the Offboard action so eligible targets and achievements are released and all historical records remain preserved.',
        ]);
    }

    $userRoleValue = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;
    if (
        $userRoleValue === 'super_admin' &&
        $user->is_active &&
        User::query()->where('role', 'super_admin')->where('is_active', true)->count() <= 1
    ) {
        return back()->withErrors([
            'delete' => 'You cannot delete the last Manager account.',
        ]);
    }

    $user->delete();

    return redirect()
        ->route('users')
        ->with('success', 'User deleted successfully.');
}



    /**

     * Reset a user's password.

     */

    public function resetPassword(

        Request $request,

        User $user

    ): RedirectResponse {

        $validated = $request->validate([

            'password' => [

                'required',

                'string',

                'min:8',

            ],

        ]);



        $user->update([

            'password' => $validated['password'],

        ]);



        return redirect()

            ->route('users.edit', $user)

            ->with('success', 'Password reset successfully.');

    }



    /**

     * Sync role-based team access.

     */

    private function syncTeamAccess(

        User $user,

        string $role,

        array $teamIds

    ): void {

        if (in_array($role, ['admin', 'mis', 'qa'], true)) {

            $user->teams()->sync(

                collect($teamIds)

                    ->map(fn ($id) => (int) $id)

                    ->unique()

                    ->values()

                    ->all()

            );



            return;

        }



        $user->teams()->detach();

    }

}