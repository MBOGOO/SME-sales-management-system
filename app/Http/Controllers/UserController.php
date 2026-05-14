<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // USERS LIST
    public function index()
    {
        $users = User::latest()->paginate(15);

        return view('users.index', compact('users'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('users.create');
    }

    // SAVE NEW USER
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,manager,cashier,inventory_staff',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable',
            'password' => 'required|min:8|confirmed',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->has('is_active');

        $user = User::create($data);

        AuditLog::log('created_user', $user);

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    // SHOW EDIT FORM
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    // UPDATE USER
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role' => 'required|in:admin,manager,cashier,inventory_staff',
            'phone' => 'nullable|string|max:20',
            'is_active' => 'nullable',
            'password' => 'nullable|min:8|confirmed',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->has('is_active');

        $user->update($data);

        AuditLog::log('updated_user', $user);

        return redirect()->route('users.index')
            ->with('success', 'User updated.');
    }

    // DELETE USER
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted.');
    }

    // AUDIT LOGS
    public function auditLogs(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->user_id, fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->action, fn ($q) => $q->where('action', 'like', "%{$request->action}%"))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $users = User::all();

        return view('users.audit_logs', compact('logs', 'users'));
    }
}
