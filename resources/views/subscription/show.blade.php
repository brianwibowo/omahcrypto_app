<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Detail Pendaftaran Anda
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="md:col-span-2 space-y-4">
                        
                        <div>
                            <h3 class="text-lg font-medium">Data Pendaftar</h3>
                            <dl class="mt-2 border-t border-b border-gray-200 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user->name }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Email</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user->email }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">No. WhatsApp</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['no_wa'] }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Akun Discord</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['akun_discord'] }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Alamat</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->user_form_data['alamat'] }}</dd>
                                </div>
                            </dl>
                        </div>

                        <div>
                            <h3 class="text-lg font-medium">Data Paket</h3>
                            <dl class="mt-2 border-t border-b border-gray-200 dark:border-gray-700 divide-y divide-gray-200 dark:divide-gray-700">
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Paket Dipilih</dt>
                                    <dd class="text-gray-900 dark:text-white">{{ $subscription->package->name }}</dd>
                                </div>
                                <div class="py-3 flex justify-between text-sm font-medium">
                                    <dt class="text-gray-500 dark:text-gray-400">Harga</dt>
                                    <dd class="text-gray-900 dark:text-white">Rp {{ number_format($subscription->package->price, 0, ',', '.') }}</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="md:col-span-1 space-y-6">
                        
                        <div>
                            <h3 class="text-lg font-medium">Bukti Pembayaran</h3>
                            <div class="mt-2 border border-gray-200 dark:border-gray-700 rounded-lg p-2">
                                <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="rounded-lg w-full object-contain">
                                </a>
                                <a href="{{ asset('storage/' . $subscription->proof_of_payment_url) }}" target="_blank" rel="noopener noreferrer" 
                                   class="mt-2 block text-center text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">
                                    Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-900 p-4 rounded-lg shadow">
                            <h3 class="text-lg font-medium">Status Pendaftaran</h3>
                            <div class="mt-4">
                                @if($subscription->status == 'pending')
                                    <span class="w-full text-center px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                        Sedang Diproses
                                    </span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Pendaftaran Anda sedang diperiksa oleh Admin. Mohon tunggu (1x24 jam).</p>
                                @elseif($subscription->status == 'active')
                                    <span class="w-full text-center px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                        Aktif
                                    </span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Selamat! Akun Anda telah aktif. Silakan cek Discord Anda.</p>
                                @elseif($subscription->status == 'failed')
                                    <span class="w-full text-center px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">
                                        Ditolak / Gagal
                                    </span>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Maaf, pendaftaran Anda ditolak. Silakan hubungi admin untuk info lebih lanjut.</p>
                                @endif
                            </div>
                        </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>