<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-6">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative dark:bg-green-900 dark:border-green-600 dark:text-green-300" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @php
                        $activeSubscription = $subscriptions->firstWhere('status', 'active');
                        $pendingSubscription = $subscriptions->firstWhere('status', 'pending');
                    @endphp

                    @if (!$activeSubscription && !$pendingSubscription)
                        
                        <h3 class="text-lg font-medium mb-4">Lengkapi Pendaftaran Anda</h3>
                        <p class="mb-6">Satu langkah lagi untuk bergabung. Silakan lengkapi data di bawah ini.</p>

                        <form method="POST" action="{{ route('subscribe.store') }}" enctype="multipart/form-data">
                            @csrf <div>
                                <x-input-label for="name" :value="__('Nama Lengkap (Sesuai KTP)')" />
                                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="$user->name" required autofocus />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="email" :value="__('Email Aktif')" />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="$user->email" required />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="no_wa" :value="__('No. WhatsApp (Aktif)')" />
                                <x-text-input id="no_wa" class="block mt-1 w-full" type="text" name="no_wa" :value="old('no_wa')" required placeholder="Contoh: 08123456789" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="alamat" :value="__('Alamat (Domisiili)')" />
                                <textarea id="alamat" name="alamat" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('alamat') }}</textarea>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="akun_discord" :value="__('Akun Discord')" />
                                <x-text-input id="akun_discord" class="block mt-1 w-full" type="text" name="akun_discord" :value="old('akun_discord')" required placeholder="Contoh: budicrypto#1234" />
                            </div>

                            <div class="mt-4">
                                <x-input-label :value="__('Pilih Paket Langganan')" />
                                <div class="mt-2 space-y-2">
                                    @foreach ($packages as $package)
                                    <label for="package-{{ $package->id }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-lg">
                                        <input id="package-{{ $package->id }}" type="radio" name="package_id" value="{{ $package->id }}" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500" required>
                                        <span class="ml-3 block text-sm font-medium">
                                            {{ $package->name }} - Rp {{ number_format($package->price, 0, ',', '.') }}
                                            <span class="block text-xs text-gray-500 dark:text-gray-400">Durasi: {{ $package->duration_in_days }} hari</span>
                                        </span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-900 rounded-lg">
                                <h4 class="font-semibold">Informasi Pembayaran</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Silakan lakukan transfer ke salah satu rekening berikut:</p>
                                <ul class="list-disc list-inside text-sm mt-2 space-y-1">
                                    <li>BCA: 1234567890 (a.n. Omah Crypto Indonesia)</li>
                                    <li>Mandiri: 0987654321 (a.n. Omah Crypto Indonesia)</li>
                                    <li>E-Wallet (DANA/ShopeePay): 08129999999 (a.n. Omah Crypto)</li>
                                </ul>
                                <p class="text-sm font-bold mt-3">PENTING: Pastikan Anda mentransfer sesuai nominal paket yang dipilih.</p>
                            </div>

                            <div class="mt-4">
                                <x-input-label for="proof_of_payment" :value="__('Upload Bukti Pembayaran (JPG, PNG, PDF)')" />
                                <input id="proof_of_payment" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="proof_of_payment" required>
                            </div>

                            <div class="block mt-4">
                                <label for="agreement" class="inline-flex items-center">
                                    <input id="agreement" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="agreement" required>
                                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Saya menyetujui seluruh kebijakan dan privasi yang berlaku.') }}</span>
                                </label>
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <x-primary-button class="ms-3">
                                    {{ __('Kirim Pendaftaran') }}
                                </x-primary-button>
                            </div>
                        </form>
                    
                    @else

                        <h3 class="text-lg font-medium mb-4">Riwayat Langganan Anda</h3>
                        <p class="mb-6">Selamat datang kembali, {{ $user->name }}. Berikut adalah status langganan Anda.</p>

                        <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">No</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Jenis Pilihan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tanggal Berlangganan</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Langganan Berakhir</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach ($subscriptions as $subscription)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $loop->iteration }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $subscription->package->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                {{ $subscription->subscription_start_date ? \Carbon\Carbon::parse($subscription->subscription_start_date)->format('d M Y') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                {{ $subscription->subscription_end_date ? \Carbon\Carbon::parse($subscription->subscription_end_date)->format('d M Y') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if($subscription->status == 'pending')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">
                                                        Diproses
                                                    </span>
                                                @elseif($subscription->status == 'active')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                                        Aktif
                                                    </span>
                                                @elseif($subscription->status == 'expired')
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                        Berakhir
                                                    </span>
                                                @else
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">
                                                        Ditolak/Gagal
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <a href="#" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">Lihat Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @endif </div>
            </div>
        </div>
    </div>
</x-app-layout>