<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccessPermissionService;
use App\Services\UserLoginActivityService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $submittedEmail = strtolower(trim((string) $request->input('email')));
        if (DB::table('user_pending_email_changes')->whereRaw('LOWER(pending_email) = ?', [$submittedEmail])->where('expires_at', '>', now())->exists()) {
            throw ValidationException::withMessages([
                'email' => 'This email address is awaiting verification for another account and cannot be used yet.',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'counsellor',
        ]);

        app(AccessPermissionService::class)->syncDefaultFunctionalGroups($user);

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('auth_session_version', (int) ($user->session_version ?? 1));
        app(UserLoginActivityService::class)->startSession($request, $user);

        return redirect(route('dashboard', absolute: false));
    }
}
