<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{       


    public function reports()
    {
        $reports = \App\Models\Report::with(['user', 'product'])
            ->latest()
            ->get();

        return view('admin.reports', compact('reports'));
    }

    public function updateReportStatus(Request $request, \App\Models\Report $report)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:reviewed,dismissed'],
        ]);

        $report->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Report status updated successfully.');
    }
     public function deleteReport(\App\Models\Report $report)
    {
        $report->delete();

        return back()->with('success', 'Report deleted successfully.');
    }


    public function deleteProduct(\App\Models\Product $product)
    {
       
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }

    public function products()
    {
        $products = \App\Models\Product::with(['user', 'category'])
            ->latest()
            ->get();

        return view('admin.products', compact('products'));
    }

    public function dashboard()
    {
        $totalUsers = User::count();

        $totalAdmins = User::where('role', 'admin')->count();

        $totalStudents = User::where('role', 'user')->count();

        $totalPendingReports = \App\Models\Report::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalAdmins',
            'totalStudents',
            'totalPendingReports'
        ));
    }
    // Display all registered users
    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    // Delete a user account
    public function deleteUser(User $user)
    {
        // Prevent admin from deleting their own account
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return back()->with('success', 'User account deleted successfully!');
    }
}
