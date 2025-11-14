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
        // WAJIB jika pendaftaran BARU
        // OPSIONAL jika ini adalah REVISI
        $proofValidationRule = $existingSubscription ? 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048' : 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';

        // 1. VALIDASI DATA
        $validatedData = $request->validate([
            'name' => 'required|string|max:255', // 'name' dan 'email' masih ada di form (meski readonly)
            'email' => 'required|email|max:255',
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
            'akun_discord' => 'required|string|max:255',
            'package_id' => 'required|exists:packages,id', 
            'proof_of_payment' => $proofValidationRule, // Gunakan aturan validasi dinamis
            'agreement' => 'required', 
        ]);

        // 2. SIAPKAN DATA FORM
        $formData = [
            'no_wa' => $validatedData['no_wa'],
            'alamat' => $validatedData['alamat'],
            'akun_discord' => $validatedData['akun_discord'],
        ];

        // 3. LOGIKA PENYIMPANAN FILE (LEBIH CANGGIH)
        $path = null;
        if ($request->hasFile('proof_of_payment')) {
            // Jika user upload file BARU, simpan
            $path = $request->file('proof_of_payment')->store('bukti_bayar', 'public');
        }

        // 4. LOGIKA UPDATE-atau-CREATE
        if ($existingSubscription) {
            // JIKA REVISI: UPDATE data yang ada
            
            // Hanya ganti path jika file baru di-upload
            // Jika tidak, $path akan null, dan kita tidak akan update field-nya
            $updateData = [
                'package_id' => $validatedData['package_id'],
                'user_form_data' => $formData,
                'status' => 'pending', // Kembalikan status ke 'pending'
                'revision_note' => null, // Hapus catatan revisi
            ];

            if ($path) {
                $updateData['proof_of_payment_url'] = $path;
                // (Opsional: Hapus file lama di sini jika Anda mau)
            }

            $existingSubscription->update($updateData);

        } else {
            // JIKA BARU: CREATE data baru
            Subscription::create([
                'user_id' => Auth::id(), 
                'package_id' => $validatedData['package_id'],
                'user_form_data' => $formData, 
                'proof_of_payment_url' => $path, // $path di sini pasti ada (karena divalidasi 'required')
                'status' => 'pending', 
            ]);
        }

        // 5. REDIRECT DENGAN PESAN SUKSES
        return redirect()->route('dashboard')->with('success', 'Terima kasih! Pendaftaran Anda telah terkirim dan sedang kami proses.');
    }
    public function show(Subscription $subscription)
    {
    if ($subscription->user_id !== Auth::id()) {
        abort(403, 'AKSES DITOLAK');
    }
    return view('subscription.show', compact('subscription'));
    }
}