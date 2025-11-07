<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Enums\UserRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users with their departments
     */
    public function index()
    {
        $users = User::with('department')->paginate(10);
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $departments = Department::orderBy('faculty')->orderBy('name')->get();
        $roles = UserRole::options();
        return view('users.create', compact('departments', 'roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $roleOptions = implode(',', UserRole::values());
        
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:users',
            'role' => "required|in:{$roleOptions}",
            'department_id' => 'nullable|exists:departments,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $selectedRole = UserRole::from($validated['role']);

        // Check if role requires department
        if ($selectedRole->requiresDepartment() && !$validated['department_id']) {
            return back()->withErrors([
                'department_id' => "Department is required for {$selectedRole->label()} role."
            ])->withInput();
        }

        // Super admin doesn't need department
        if (!$selectedRole->requiresDepartment()) {
            $validated['department_id'] = null;
        }

        User::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'department_id' => $validated['department_id'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('users.index')
            ->with('success', "{$selectedRole->label()} berhasil dibuat dengan password yang telah ditentukan");
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit(User $user)
    {
        $userRole = UserRole::from($user->role);
        
        // Prevent editing roles that cannot be edited
        if (!$userRole->canBeEdited()) {
            return redirect()->route('users.index')
                ->with('error', "{$userRole->label()} tidak dapat diedit");
        }

        $departments = Department::orderBy('faculty')->orderBy('name')->get();
        $roles = UserRole::options();
        return view('users.edit', compact('user', 'departments', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user)
    {
        $userRole = UserRole::from($user->role);
        
        // Prevent editing roles that cannot be edited  
        if (!$userRole->canBeEdited()) {
            return redirect()->route('users.index')
                ->with('error', "{$userRole->label()} tidak dapat diedit");
        }

        $roleOptions = implode(',', UserRole::values());
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => "required|in:{$roleOptions}",
            'department_id' => 'nullable|exists:departments,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $selectedRole = UserRole::from($validated['role']);

        // Check if role requires department
        if ($selectedRole->requiresDepartment() && !$validated['department_id']) {
            return back()->withErrors([
                'department_id' => "Department is required for {$selectedRole->label()} role."
            ])->withInput();
        }

        // Super admin doesn't need department
        if (!$selectedRole->requiresDepartment()) {
            $validated['department_id'] = null;
        }

        // Only update password if provided
        if ($request->filled('password')) {
            $validated['password'] = bcrypt($request->password);
        } else {
            // Remove password from validated data if not provided
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', "{$selectedRole->label()} berhasil diupdate");
    }

    /**
    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        $userRole = UserRole::from($user->role);
        
        // Prevent deleting roles that cannot be deleted
        if (!$userRole->canBeDeleted()) {
            return redirect()->route('users.index')
                ->with('error', "{$userRole->label()} tidak dapat dihapus");
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', "{$userRole->label()} {$userName} berhasil dihapus");
    }
}
