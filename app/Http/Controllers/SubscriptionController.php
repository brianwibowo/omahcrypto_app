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
     * Simpan data pendaftaran/langganan.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_wa' => 'required|string|max:20',
            'alamat' => 'required|string',
            'akun_discord' => 'required|string|max:255',
            'package_id' => 'required|exists:packages,id', 
            'proof_of_payment' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', 
            'agreement' => 'required', 
        ]);

        $path = $request->file('proof_of_payment')->store('bukti_bayar', 'public');

        $formData = [
            'no_wa' => $validatedData['no_wa'],
            'alamat' => $validatedData['alamat'],
            'akun_discord' => $validatedData['akun_discord'],
        ];

        Subscription::create([
            'user_id' => Auth::id(), 
            'package_id' => $validatedData['package_id'],
            'user_form_data' => json_encode($formData), 
            'proof_of_payment_url' => $path, 
            'status' => 'pending', 
        ]);

        return redirect()->route('dashboard')->with('success', 'Terima kasih! Pendaftaran Anda telah terkirim dan sedang kami proses.');
    }
}