<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff users.
     */
    public function index()
    {
        $staffs = User::where('role', 'staff')
            ->latest()
            ->paginate(10);

        return view('staff.index', compact('staffs'));
    }

    /**
     * Show the form for creating a new staff user.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created staff user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Staff baru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified staff user.
     */
    public function edit($id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        return view('staff.edit', compact('staff'));
    }

    /**
     * Update the specified staff user in storage.
     */
    public function update(Request $request, $id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($staff->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $staff->name = $validated['name'];
        $staff->email = $validated['email'];

        if (!empty($validated['password'])) {
            $staff->password = Hash::make($validated['password']);
        }

        $staff->save();

        return redirect()->route('staff.index')
            ->with('success', 'Data staff berhasil diperbarui.');
    }

    /**
     * Remove the specified staff user from storage.
     */
    public function destroy($id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);
        
        // Prevent deleting oneself just in case, but since we check role is 'staff'
        // and current user is 'kepala_divisi', this is safe.
        $staff->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Staff berhasil dihapus.');
    }
}
