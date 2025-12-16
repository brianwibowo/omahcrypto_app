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
    // 1. Validasi Input
    $validated = $request->validate([
        'status' => 'required|in:active,revisi,failed,pending',
        'revision_note' => 'nullable|string',
        'admin_has_added_to_discord' => 'nullable|boolean',
    ]);

    // 2. Siapkan Data Update
    $updateData = [
        'status' => $validated['status'],
        'admin_has_added_to_discord' => $request->has('admin_has_added_to_discord'),
    ];

    // 3. Logika Khusus Status "Active"
    if ($validated['status'] === 'active') {
        // Hapus catatan revisi jika ada
        $updateData['revision_note'] = null;

        // Set Tanggal Mulai (Jika belum ada)
        if (!$subscription->subscription_start_date) {
            $updateData['subscription_start_date'] = now();
        }

        // Set Tanggal Berakhir (PENTING: Casting ke Integer)
        // Hitung durasi paket
        $duration = (int) $subscription->package->duration_in_days; 
        
        // Gunakan start date yang baru atau yang sudah ada
        $startDate = $subscription->subscription_start_date ? \Carbon\Carbon::parse($subscription->subscription_start_date) : now();
        
        $updateData['subscription_end_date'] = $startDate->copy()->addDays($duration);
    
    } elseif ($validated['status'] === 'revisi') {
        // Jika revisi, wajib simpan catatannya
        $updateData['revision_note'] = $validated['revision_note'];
    }

    // 4. Eksekusi Update
    $subscription->update($updateData);

    // 5. Redirect Balik
    return redirect()->route('admin.dashboard')
        ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
 }