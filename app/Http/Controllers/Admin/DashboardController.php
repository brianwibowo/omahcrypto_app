<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request; // <-- TAMBAHKAN INI
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard admin dengan TAB FILTER.
     */
    public function index(Request $request) // <-- TAMBAHKAN 'Request $request'
    {
        // 1. Ambil filter status dari URL. Default-nya adalah 'pending' (Tab "Baru").
        $filterStatus = $request->query('status', 'pending');

        // 2. Buat query dasar
        // Kita akan 'eager load' relasi untuk efisiensi
        $query = Subscription::with('user', 'package');

        // 3. Terapkan filter berdasarkan status
        // Kita juga tambahkan tab "Semua"
        if ($filterStatus && $filterStatus !== 'semua') {
            $query->where('status', $filterStatus);
        }

        // 4. Ambil data yang sudah difilter
        $subscriptions = $query->latest('created_at')->get();

        // 5. Kirim data (beserta filter aktif) ke view
        return view('admin.dashboard', [
            'subscriptions' => $subscriptions,
            'currentStatus' => $filterStatus, // Untuk menandai tab mana yang aktif
        ]);
    }

    /**
     * Menampilkan detail satu pendaftaran.
     */
    public function show(Subscription $subscription)
    {
        $subscription->load('user', 'package');
        return view('admin.show', compact('subscription'));
    }


    /**
     * Meng-update status langganan (Setujui / Tolak / Revisi).
     */
    public function update(Request $request, Subscription $subscription)
    {
        // 1. Validasi data dari form
        $validatedData = $request->validate([
            'status' => 'required|in:active,failed,revisi',
            'admin_has_added_to_discord' => 'nullable|boolean',
            'revision_note' => 'required_if:status,revisi|nullable|string',
        ]);

        $status = $validatedData['status'];
        $discordChecked = isset($validatedData['admin_has_added_to_discord']);

        // 2. Update data langganan
        $subscription->status = $status;
        $subscription->admin_has_added_to_discord = $discordChecked;

        // 3. Logika baru untuk status
        if ($status === 'active') {
            $subscription->subscription_start_date = Carbon::now();
            $subscription->subscription_end_date = Carbon::now()->addDays($subscription->package->duration_in_days);
            $subscription->revision_note = null;
        } elseif ($status === 'revisi') {
            $subscription->revision_note = $validatedData['revision_note'];
            $subscription->subscription_start_date = null;
            $subscription->subscription_end_date = null;
        } else { // (failed)
            $subscription->revision_note = null;
            $subscription->subscription_start_date = null;
            $subscription->subscription_end_date = null;
        }

        // 4. Simpan ke database
        $subscription->save();

        // 5. Kirim email (NANTI)

        // 6. Redirect kembali ke dashboard admin dengan pesan sukses
        // Kita juga tambahkan ?status=... agar user kembali ke tab yang sama
        return redirect()->route('admin.dashboard', ['status' => $status])
                         ->with('success', 'Status pendaftaran telah berhasil diperbarui!');
    }
}