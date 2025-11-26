<?php
// app/Http/Controllers/Admin/ArchiveController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchivedUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArchiveController extends Controller
{
    protected function ensureAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admins only.');
        }
    }

    public function index()
    {
        $this->ensureAdmin();

        $archivedUsers = ArchivedUser::latest()->paginate(20);
        
        return view('admin.archive.in', compact('archivedUsers'));
    }

    /**
     * Prepare user data for restoration with proper validation
     */
    protected function prepareUserDataForRestoration(array $userData): array
    {
        // Remove auto-increment and timestamp fields
        unset($userData['id'], $userData['created_at'], $userData['updated_at']);
        
        // Ensure required fields are present with safe defaults
        $requiredFields = [
            'password' => bcrypt(Str::random(16)), // Secure random password
            'email_verified_at' => null,
            'remember_token' => null,
            'is_available' => false,
            'is_online' => false,
            'current_lat' => null,
            'current_lng' => null,
        ];
        
        foreach ($requiredFields as $field => $defaultValue) {
            if (!isset($userData[$field]) || empty($userData[$field])) {
                $userData[$field] = $defaultValue;
            }
        }
        
        // Ensure string fields are properly set
        $stringFields = ['vehicle_type', 'plate_number', 'phone'];
        foreach ($stringFields as $field) {
            $userData[$field] = $userData[$field] ?? null;
        }
        
        return $userData;
    }

    /**
     * Restore user from archive
     */
    public function restore($id)
    {
        $this->ensureAdmin();

        $archivedUser = ArchivedUser::findOrFail($id);
        
        try {
            DB::transaction(function () use ($archivedUser) {
                // Check if user already exists
                $existingUser = User::where('email', $archivedUser->user_data['email'])->first();
                
                if ($existingUser) {
                    throw new \Exception("A user with email {$archivedUser->user_data['email']} already exists in active users.");
                }

                // Prepare user data for restoration
                $userData = $this->prepareUserDataForRestoration($archivedUser->user_data);
                
                // Validate required fields
                if (empty($userData['name']) || empty($userData['email'])) {
                    throw new \Exception("User data is missing required fields (name or email).");
                }
                
                // Create the restored user
                $restoredUser = User::create($userData);
                
                // Remove from archive
                $archivedUser->delete();
                
                \Log::info("User restored from archive", [
                    'original_id' => $archivedUser->original_user_id,
                    'new_id' => $restoredUser->id,
                    'email' => $restoredUser->email,
                    'restored_by' => auth()->id()
                ]);
            });

            return redirect()->back()->with('success', 'User restored successfully! The user will need to reset their password.');

        } catch (\Exception $e) {
            \Log::error("Failed to restore user from archive", [
                'archive_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to restore user: ' . $e->getMessage());
        }
    }

    /**
     * Permanently delete user from archive
     */
    public function permanentDelete($id)
    {
        $this->ensureAdmin();

        try {
            $archivedUser = ArchivedUser::findOrFail($id);
            $userName = $archivedUser->user_data['name'] ?? 'Unknown User';
            $userEmail = $archivedUser->user_data['email'] ?? 'No email';
            
            $archivedUser->delete();
            
            \Log::info("User permanently deleted from archive", [
                'original_id' => $archivedUser->original_user_id,
                'name' => $userName,
                'email' => $userEmail,
                'deleted_by' => auth()->id()
            ]);

            return redirect()->back()->with('success', "User '{$userName}' permanently deleted from archive!");

        } catch (\Exception $e) {
            \Log::error("Failed to permanently delete user from archive", [
                'archive_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    /**
     * Cleanup old archives (older than specified days)
     */
    public function cleanupOldArchives()
    {
        $this->ensureAdmin();

        try {
            $days = request()->get('days', 30);
            $cutoffDate = now()->subDays($days);
            
            $oldArchives = ArchivedUser::where('created_at', '<', $cutoffDate)->get();
            $deletedCount = 0;
            
            foreach ($oldArchives as $archive) {
                $archive->delete();
                $deletedCount++;
            }
            
            \Log::info("Old archives cleanup completed", [
                'days' => $days,
                'deleted_count' => $deletedCount,
                'cleaned_by' => auth()->id()
            ]);
            
            return redirect()->back()->with('success', "Cleaned up {$deletedCount} archives older than {$days} days.");

        } catch (\Exception $e) {
            \Log::error("Failed to cleanup old archives", [
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to cleanup archives: ' . $e->getMessage());
        }
    }

    /**
     * Bulk restore multiple users
     */
    public function bulkRestore(Request $request)
    {
        $this->ensureAdmin();

        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No users selected for restoration.');
        }

        $restored = 0;
        $errors = [];
        
        foreach ($ids as $id) {
            try {
                $archivedUser = ArchivedUser::findOrFail($id);
                DB::transaction(function () use ($archivedUser) {
                    $existingUser = User::where('email', $archivedUser->user_data['email'])->first();
                    
                    if ($existingUser) {
                        throw new \Exception("User with email {$archivedUser->user_data['email']} already exists.");
                    }

                    $userData = $this->prepareUserDataForRestoration($archivedUser->user_data);
                    
                    if (empty($userData['name']) || empty($userData['email'])) {
                        throw new \Exception("Missing required fields.");
                    }
                    
                    User::create($userData);
                    $archivedUser->delete();
                });
                $restored++;
            } catch (\Exception $e) {
                $errors[] = "ID {$id}: " . $e->getMessage();
            }
        }

        $message = "Successfully restored {$restored} users.";
        if (!empty($errors)) {
            $message .= " Failed to restore " . count($errors) . " users.";
        }

        return redirect()->back()->with(
            !empty($errors) ? 'warning' : 'success', 
            $message
        );
    }

    /**
     * Bulk delete multiple archives
     */
    public function bulkDelete(Request $request)
    {
        $this->ensureAdmin();

        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No archives selected for deletion.');
        }

        try {
            $deleted = ArchivedUser::whereIn('id', $ids)->delete();
            
            \Log::info("Bulk delete completed", [
                'deleted_count' => $deleted,
                'total_selected' => count($ids),
                'deleted_by' => auth()->id()
            ]);

            return redirect()->back()->with('success', "Permanently deleted {$deleted} archives.");

        } catch (\Exception $e) {
            \Log::error("Failed to bulk delete archives", [
                'ids' => $ids,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to delete archives: ' . $e->getMessage());
        }
    }

    /**
     * Show archive details (REMOVED since view doesn't exist)
     */
    // public function show($id)
    // {
    //     $this->ensureAdmin();
    //     $archivedUser = ArchivedUser::findOrFail($id);
    //     return view('admin.archive.show', compact('archivedUser'));
    // }

    /**
     * Export archives to CSV
     */
    public function export()
    {
        $this->ensureAdmin();

        try {
            $archivedUsers = ArchivedUser::latest()->get();
            
            $fileName = 'archived_users_' . now()->format('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            $callback = function() use ($archivedUsers) {
                $file = fopen('php://output', 'w');
                
                // Add CSV headers
                fputcsv($file, [
                    'Original ID',
                    'Name', 
                    'Email',
                    'Role',
                    'Phone',
                    'Archived By',
                    'Archived At',
                    'Reason'
                ]);

                // Add data rows
                foreach ($archivedUsers as $archive) {
                    fputcsv($file, [
                        $archive->original_user_id,
                        $archive->user_data['name'] ?? 'N/A',
                        $archive->user_data['email'] ?? 'N/A',
                        $archive->user_type,
                        $archive->user_data['phone'] ?? 'N/A',
                        $archive->archived_by,
                        $archive->archived_at->format('Y-m-d H:i:s'),
                        $archive->reason ?? 'No reason provided'
                    ]);
                }

                fclose($file);
            };

            \Log::info("Archives exported", [
                'exported_by' => auth()->id(),
                'record_count' => $archivedUsers->count()
            ]);

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error("Failed to export archives", [
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Failed to export archives: ' . $e->getMessage());
        }
    }

    /**
     * Search archives
     */
    public function search(Request $request)
    {
        $this->ensureAdmin();

        $query = ArchivedUser::query();
        
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('original_user_id', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('user_type', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('reason', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('user_data->name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('user_data->email', 'LIKE', "%{$searchTerm}%");
            });
        }

        if ($request->has('type') && !empty($request->type)) {
            $query->where('user_type', $request->type);
        }

        $archivedUsers = $query->latest()->paginate(20);
        
        return view('admin.archive.in', compact('archivedUsers'));
    }
}