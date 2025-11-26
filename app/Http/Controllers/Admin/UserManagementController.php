<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ArchivedUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    /**
     * Simple helper para siguraduhing admin yung user.
     */
    protected function ensureAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admins only.');
        }
    }

    /**
     * Admin dashboard – list of users by role.
     */
    public function index()
    {
        $this->ensureAdmin();

        $passengers = User::where('role', 'passenger')->get();
        $drivers    = User::where('role', 'driver')->get();
        $admins     = User::where('role', 'admin')->get();

        return view('admin.dashboard', compact('passengers', 'drivers', 'admins'));
    }

    /**
     * Edit form para sa isang user.
     */
    public function edit(User $user)
    {
        $this->ensureAdmin();

        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update ng user info.
     */
    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,' . $user->id,
            'phone'         => 'nullable|string|max:20',
            'role'          => 'required|in:admin,driver,passenger',
            'vehicle_type'  => 'nullable|string|max:255',
            'plate_number'  => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Archive user instead of permanent delete.
     */
    public function archiveUser(Request $request, User $user)
    {
        $this->ensureAdmin();

        // optional: huwag i-allow na i-archive ang sariling admin account
        if (auth()->id() === $user->id) {
            return back()->with('error', "You can't archive your own admin account.");
        }

        DB::transaction(function () use ($user, $request) {
            // Archive user data
            ArchivedUser::create([
                'user_data' => $user->toArray(),
                'original_user_id' => $user->id,
                'user_type' => $user->role,
                'archived_by' => auth()->id(),
                'reason' => $request->reason ?? 'No reason provided',
                'archived_at' => now()
            ]);

            // Delete the user
            $user->delete();
        });

        return back()->with('success', 'User archived successfully! Data saved in archive.');
    }

    /**
     * Bulk archive multiple users.
     */
    // Add these methods to your existing UserManagementController

/**
 * Bulk archive multiple users.
 */
public function bulkArchive(Request $request)
{
    $this->ensureAdmin();

    $ids = $request->input('ids', []);
    $reason = $request->input('reason', 'Bulk archive operation');
    
    if (empty($ids)) {
        return back()->with('error', 'No users selected for archiving.');
    }

    $users = User::whereIn('id', $ids)->get();
    $archived = 0;

    foreach ($users as $user) {
        // Skip if trying to archive own account
        if (auth()->id() === $user->id) {
            continue;
        }

        $this->archiveUser(new Request(['reason' => $reason]), $user);
        $archived++;
    }

    $message = "Successfully archived {$archived} users.";
    if ($archived < count($ids)) {
        $message .= " Some users were skipped (including your own account).";
    }

    return back()->with('success', $message);
}

    /**
     * Delete user permanently (original method - keep for compatibility).
     */
    public function destroy(User $user)
    {
        $this->ensureAdmin();

        // optional: huwag i-allow na i-delete ang sariling admin account
        if (auth()->id() === $user->id) {
            return back()->with('error', "You can't delete your own admin account.");
        }

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    /**
     * Show archive management page.
     */
            public function showArchivedUsers()
        {
            $this->ensureAdmin();

            $archivedUsers = ArchivedUser::latest()->paginate(20);
            
            return view('admin.archive.in', compact('archivedUsers')); // Changed to 'in'
        }

    /**
     * Restore user from archive.
     */
    public function restoreUser($archiveId)
    {
        $this->ensureAdmin();

        $archivedUser = ArchivedUser::findOrFail($archiveId);
        
        DB::transaction(function () use ($archivedUser) {
            // Check if user already exists (by email)
            $existingUser = User::where('email', $archivedUser->user_data['email'])->first();
            
            if ($existingUser) {
                throw new \Exception("A user with email {$archivedUser->user_data['email']} already exists.");
            }

            // Restore user
            User::create($archivedUser->user_data);
            
            // Remove from archive
            $archivedUser->delete();
        });

        return back()->with('success', 'User restored successfully!');
    }

    /**
     * Permanently delete from archive.
     */
    public function permanentDelete($archiveId)
    {
        $this->ensureAdmin();

        $archivedUser = ArchivedUser::findOrFail($archiveId);
        $userName = $archivedUser->user_data['name'] ?? 'Unknown User';
        $archivedUser->delete();

        return back()->with('success', "User '{$userName}' permanently deleted from archive!");
    }

    /**
     * Cleanup old archives (older than 30 days).
     */
    public function cleanupOldArchives()
    {
        $this->ensureAdmin();

        $days = request()->get('days', 30);
        $cutoffDate = now()->subDays($days);
        
        $deleted = ArchivedUser::where('created_at', '<', $cutoffDate)->delete();
        
        return back()->with('success', "Cleaned up {$deleted} archives older than {$days} days.");
    }
    
}