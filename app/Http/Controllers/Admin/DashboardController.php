<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin dengan daftar langganan yang 'pending'.
     */
    public function index()
    {
        $pendingSubscriptions = Subscription::where('status', 'pending')
                                    ->with('user', 'package')
                                    ->latest()
                                    ->get();

        return view('admin.dashboard', compact('pendingSubscriptions'));
    }
}