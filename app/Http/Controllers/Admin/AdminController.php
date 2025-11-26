<?php
// app/Http/Controllers/Admin/ArchiveController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArchivedUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArchiveController extends Controller
{
    public function index()
    {
        $archivedUsers = ArchivedUser::latest()->paginate(20);
        return view('admin.archive.index', compact('archivedUsers'));
    }

    public function restore($id)
    {
        $archivedUser = ArchivedUser::findOrFail($id);
        
        DB::transaction(function () use ($archivedUser) {
            // Restore user
            User::create($archivedUser->user_data);
            
            // Remove from archive
            $archivedUser->delete();
        });

        return redirect()->back()->with('success', 'User restored successfully!');
    }

    public function permanentDelete($id)
    {
        $archivedUser = ArchivedUser::findOrFail($id);
        $archivedUser->delete();

        return redirect()->back()->with('success', 'User permanently deleted!');
    }

    public function cleanupOldArchives()
    {
        $days = request()->get('days', 30);
        $cutoffDate = now()->subDays($days);
        
        $deleted = ArchivedUser::where('created_at', '<', $cutoffDate)->delete();
        
        return redirect()->back()->with('success', "Cleaned up {$deleted} archives older than {$days} days.");
    }

    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No users selected for restoration.');
        }

        $restored = 0;
        foreach ($ids as $id) {
            $this->restore($id);
            $restored++;
        }

        return redirect()->back()->with('success', "Successfully restored {$restored} users.");
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No archives selected for deletion.');
        }

        $deleted = ArchivedUser::whereIn('id', $ids)->delete();

        return redirect()->back()->with('success', "Permanently deleted {$deleted} archives.");
    }
}