<?php

// app/Http/Controllers/Admin/UserController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->toString();
        $users = User::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['is_admin'] = (bool) ($data['is_admin'] ?? false);

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created.');
    }

    public function show(User $user): View
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Optional password change
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Admin safety: don't allow demoting the last admin
        if (isset($data['is_admin']) && !$data['is_admin'] && $user->is_admin) {
            $otherAdminsExist = User::where('is_admin', true)
                ->where('id', '!=', $user->id)
                ->exists();
            if (!$otherAdminsExist) {
                return back()->withErrors(['is_admin' => 'You cannot demote the last admin.']);
            }
        }

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_admin' => (bool)($data['is_admin'] ?? false),
            ...($data['password'] ?? []) // no-op; just keeping clarity
        ] + (isset($data['password']) ? ['password' => $data['password']] : []));

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated.');
    }

    /**
     * Remove the specified user from storage.
     */

    public function destroy(User $user): RedirectResponse
    {
        // Safety: cannot delete self
        if (auth()->id() === $user->id) {
            return back()->withErrors(['delete' => 'You cannot delete your own account.']);
        }
        // Safety: cannot delete last admin
        if ($user->is_admin) {
            $otherAdminsExist = User::where('is_admin', true)
                ->where('id', '!=', $user->id)
                ->exists();
            if (!$otherAdminsExist) {
                return back()->withErrors(['delete' => 'You cannot delete the last admin.']);
            }
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted.');
    }
}
