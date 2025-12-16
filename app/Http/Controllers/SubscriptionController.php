<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Tampilkan form pendaftaran ATAU dashboard riwayat.
     */
    public function create()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $user = Auth::user(); 

        $subscriptions = $user->subscriptions()
                                ->with('package')
                                ->latest() 
                                ->get();

        $packages = Package::all();
        
        return view('dashboard', compact('packages', 'user', 'subscriptions'));
    }

    /**
     * Simpan data pendaftaran BARU atau pendaftaran REVISI.
     */
    public function store(Request $request)
    {
        // Cek dulu apakah ini pendaftaran revisi?
        $existingSubscription = Subscription::where('user_id', Auth::id())
                                            ->where('status', 'revisi')
                                            ->first();

        // Tentukan aturan validasi untuk bukti bayar
        $proofValidationRule = $existingSubscription ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120' : 'required|file|mimes:jpg,jpeg,png,pdf|max:5120';

        // 1. VALIDASI DATA (HAPUS name & email karena readonly)
        $validatedData = $request->validate([
            // 'name' => 'required|string|max:255',  // ❌ DIHAPUS - readonly field tidak terkirim
            // 'email' => 'required|email|max:255',  // ❌ DIHAPUS - readonly field tidak terkirim
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
            'akun_discord' => 'required|string|max:255',
            'package_id' => 'required|exists:packages,id', 
            'proof_of_payment' => $proofValidationRule, 
            'agreement' => 'required', 
            'addon_mentoring' => 'nullable|boolean', // Validasi checkbox add-on
        ]);

        // 2. SIAPKAN DATA FORM
        $formData = [
            'no_wa' => $validatedData['no_wa'],
            'alamat' => $validatedData['alamat'],
            'akun_discord' => $validatedData['akun_discord'],
        ];

        // 3. LOGIKA PENYIMPANAN FILE
        $path = null;
        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('bukti_bayar', 'public');
        }
        
        // 4. LOGIKA HARGA & ADD-ON
        // Ambil info paket dari database untuk mendapatkan harga dasar
        $package = Package::find($validatedData['package_id']);
        $totalPrice = $package->price;
        $isMentoring = false;

        // Cek apakah user mencentang checkbox mentoring?
        if ($request->has('addon_mentoring')) {
            $isMentoring = true;
            $totalPrice += 400000; // Tambah Rp 400.000
        }

        // 5. LOGIKA UPDATE-atau-CREATE
        if ($existingSubscription) {
            // JIKA REVISI: UPDATE data yang ada
            
            $updateData = [
                'package_id' => $validatedData['package_id'],
                'user_form_data' => $formData,
                'status' => 'pending', 
                'revision_note' => null, 
                'is_mentoring' => $isMentoring, // Update status mentoring
                // 'total_amount' => $totalPrice, // (Opsional) Jika ada kolom total_amount di DB
            ];

            if ($path) {
                $updateData['proof_of_payment_url'] = $path;
            }

            $existingSubscription->update($updateData);

        } else {
            // JIKA BARU: CREATE data baru
            Subscription::create([
                'user_id' => Auth::id(), 
                'package_id' => $validatedData['package_id'],
                'user_form_data' => $formData, 
                'proof_of_payment_url' => $path,
                'status' => 'pending', 
                'is_mentoring' => $isMentoring, // Simpan status mentoring
                // 'total_amount' => $totalPrice, // (Opsional) Simpan total harga
            ]);
        }

        // 6. REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('dashboard')->with('success', 'Terima kasih! Pendaftaran Anda telah terkirim dan sedang kami proses.');
    }

    public function show(Subscription $subscription)
    {
        return view('subscription.show', compact('subscription'));
    }
}