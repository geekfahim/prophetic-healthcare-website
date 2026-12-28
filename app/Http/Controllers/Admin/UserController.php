<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = Admin::orderBy('name')->orderBy('id')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.edit', ['user' => new Admin]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = new Admin;
        $this->saveDetails($request, $user);

        return to_route('admin.users.edit', $user)->with('status', __('admin-users.created'));
    }

    public function edit(Admin $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, Admin $user): RedirectResponse
    {
        $this->saveDetails($request, $user);

        return to_route('admin.users.edit', $user)->with('status', __('admin-users.saved'));
    }

    public function password(): View
    {
        return view('admin.users.password');
    }

    public function changePassword(Request $request): RedirectResponse
    {
        $admin = $request->user('admin');
        $data = $this->passwordData($request);
        $this->savePassword($admin, $admin, $data);

        $locale = app()->getLocale();
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('admin_locale', $locale);

        return to_route('admin.login')->with('status', __('admin-users.sign_in_again'));
    }

    public function resetPassword(Request $request, Admin $user): RedirectResponse
    {
        $admin = $request->user('admin');
        abort_if($admin->is($user), 403);
        $this->savePassword($admin, $user, $this->passwordData($request));

        return to_route('admin.users.edit', $user)->with('status', __('admin-users.password_saved'));
    }

    public function destroy(Request $request, Admin $user): RedirectResponse
    {
        $admin = $request->user('admin');
        abort_if($admin->is($user), 403);
        $data = $request->validate(['current_password' => ['required', 'string', 'max:255', 'current_password:admin']], [
            'current_password.current_password' => __('admin-users.current_password_invalid'),
        ]);

        DB::transaction(function () use ($admin, $user, $data) {
            $accounts = $this->lockedAccounts($admin, $user);
            $this->confirmPassword($accounts->get($admin->id), $data['current_password']);
            $accounts->get($user->id)->delete();
        }, 3);

        return to_route('admin.users.index')->with('status', __('admin-users.removed'));
    }

    private function saveDetails(Request $request, Admin $user): void
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => Str::lower(trim($request->input('email')))]);
        }
        $unique = Rule::unique('admins', 'email');
        if ($user->exists) {
            $unique->ignore($user);
        }
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', $unique],
        ];
        if (! $user->exists) {
            $rules['password'] = $this->passwordRules();
        }
        $data = $request->validate($rules, ['email.unique' => __('admin-users.email_in_use')]);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        try {
            $user->fill($data)->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => __('admin-users.email_in_use')]);
        }
    }

    private function passwordRules(): array
    {
        return ['bail', 'required', 'string', 'confirmed', Password::min(12), function ($attribute, $value, $fail) {
            if (strlen($value) > 72) {
                $fail(__('admin-users.password_too_long'));
            }
            if (str_contains($value, "\0")) {
                $fail(__('admin-users.password_invalid'));
            }
        }];
    }

    private function passwordData(Request $request): array
    {
        return $request->validate([
            'current_password' => ['required', 'string', 'max:255', 'current_password:admin'],
            'password' => $this->passwordRules(),
        ], [
            'current_password.current_password' => __('admin-users.current_password_invalid'),
        ]);
    }

    private function savePassword(Admin $admin, Admin $user, array $data): void
    {
        $hash = Hash::make($data['password']);
        DB::transaction(function () use ($admin, $user, $data, $hash) {
            $accounts = $this->lockedAccounts($admin, $user);
            $this->confirmPassword($accounts->get($admin->id), $data['current_password']);
            $accounts->get($user->id)->update(['password' => $hash]);
        }, 3);
    }

    private function lockedAccounts(Admin $admin, Admin $user): Collection
    {
        $accounts = Admin::whereKey([$admin->id, $user->id])->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        abort_unless($accounts->has($admin->id), 403);
        abort_unless($accounts->has($user->id), 404);

        return $accounts;
    }

    private function confirmPassword(Admin $admin, string $password): void
    {
        if (! Hash::check($password, $admin->password)) {
            throw ValidationException::withMessages(['current_password' => __('admin-users.current_password_invalid')]);
        }
    }
}
