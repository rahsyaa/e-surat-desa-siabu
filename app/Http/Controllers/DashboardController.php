<?php

namespace App\Http\Controllers;

use App\Models\LetterSubmission;
use App\Models\LetterType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function warga()
    {
        $user = auth()->user();
        
        $stats = [
            'total_submissions' => $user->letterSubmissions()->count(),
            'pending' => $user->letterSubmissions()->where('status', 'pending')->count(),
            'verified' => $user->letterSubmissions()->where('status', 'verified')->count(),
            'approved' => $user->letterSubmissions()->where('status', 'approved')->count(),
            'completed' => $user->letterSubmissions()->where('status', 'completed')->count(),
            'rejected' => $user->letterSubmissions()->where('status', 'rejected')->count(),
        ];

        $recentSubmissions = $user->letterSubmissions()
            ->with('letterType')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('warga.dashboard', compact('stats', 'recentSubmissions'));
    }

    public function staff()
    {
        $stats = [
            'total_submissions' => LetterSubmission::count(),
            'pending' => LetterSubmission::where('status', 'pending')->count(),
            'verified' => LetterSubmission::where('status', 'verified')->count(),
            'approved' => LetterSubmission::where('status', 'approved')->count(),
            'completed' => LetterSubmission::where('status', 'completed')->count(),
            'rejected' => LetterSubmission::where('status', 'rejected')->count(),
        ];

        $recentSubmissions = LetterSubmission::with(['user', 'letterType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Chart data - submissions by month
        $chartData = LetterSubmission::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        // Letter type statistics
        $letterTypeStats = LetterSubmission::select('letter_type_id', DB::raw('COUNT(*) as count'))
            ->with('letterType')
            ->groupBy('letter_type_id')
            ->get();

        return view('staff.dashboard', compact('stats', 'recentSubmissions', 'chartData', 'letterTypeStats'));
    }

    public function kepalaDesa()
    {
        $stats = [
            'total_submissions' => LetterSubmission::count(),
            'pending_approval' => LetterSubmission::where('status', 'verified')->count(),
            'approved' => LetterSubmission::where('status', 'approved')->count(),
            'completed' => LetterSubmission::where('status', 'completed')->count(),
            'total_users' => User::where('role', 'warga')->count(),
        ];

        $recentApprovals = LetterSubmission::with(['user', 'letterType'])
            ->where('status', 'verified')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Monthly statistics
        $monthlyStats = LetterSubmission::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as count')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->get();

        return view('kepala-desa.dashboard', compact('stats', 'recentApprovals', 'monthlyStats'));
    }

    public function admin()
    {
        $stats = [
            'total_users' => User::count(),
            'total_warga' => User::where('role', 'warga')->count(),
            'total_staff' => User::where('role', 'staff')->count(),
            'total_submissions' => LetterSubmission::count(),
            'total_letter_types' => LetterType::count(),
        ];

        $recentUsers = User::orderBy('created_at', 'desc')->limit(10)->get();
        $recentSubmissions = LetterSubmission::with(['user', 'letterType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSubmissions'));
    }
}
