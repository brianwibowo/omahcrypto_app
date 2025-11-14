<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Dashboard') }}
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
                        // Definisikan tab kita
                        // 'key' (di URL) => 'Label' (di Tombol)
                        $tabs = [
                            'pending' => 'Baru',
                            'active' => 'Diterima',
                            'revisi' => 'Revisi',
                            'expired' => 'Selesai',
                            'failed' => 'Ditolak',
                            'semua' => 'Semua',
                        ];
                    @endphp

                    <div class="flex flex-col md:flex-row justify-between items-center mb-4">
                        <div class="flex flex-wrap border border-gray-300 dark:border-gray-700 rounded-lg overflow-hidden">
                            @foreach ($tabs as $statusKey => $statusLabel)
                                @php
                                    // Cek apakah tab ini adalah tab yang sedang aktif
                                    $isActive = ($currentStatus == $statusKey);
                                    
                                    // Tentukan style CSS berdasarkan status aktif
                                    $baseClasses = 'px-4 py-2 text-sm font-medium focus:outline-none border-b-2 md:border-b-0 md:border-r border-gray-300 dark:border-gray-700';
                                    $activeClasses = 'bg-indigo-600 text-white border-indigo-600'; // Style untuk tab aktif
                                    $inactiveClasses = 'bg-white text-gray-700 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 border-transparent';
                                @endphp

                                <a href="{{ route('admin.dashboard', ['status' => $statusKey]) }}"
                                   class="{{ $baseClasses }} {{ $isActive ? $activeClasses : $inactiveClasses }}">
                                    {{ $statusLabel }}
                                </a>
                            @endforeach
                        </div>

                        <div class="mt-4 md:mt-0">
                            <form action="{{ route('admin.dashboard') }}" method="GET">
                                <input type="hidden" name="status" value="{{ $currentStatus }}"> 
                                
                                <div class="flex rounded-md shadow-sm">
                                    <input type="text" name="search"
                                           class="block w-full border-gray-300 rounded-l-md dark:bg-gray-900 dark:border-gray-700 dark:text-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                                           placeholder="Cari User / Email..."
                                           value="{{ request('search') }}">
                                    <button type="submit"
                                            class="inline-flex items-center px-4 py-2 border border-l-0 border-indigo-600 bg-indigo-600 text-white rounded-r-md hover:bg-indigo-700">
                                        Cari
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-900"> <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Tgl Daftar</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Nama User</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Paket</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Status</th> 
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                
                                @forelse ($subscriptions as $sub)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $sub->created_at->format('d M Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">{{ $sub->user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $sub->package->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($sub->status == 'pending')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">Baru</span>
                                            @elseif($sub->status == 'active')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Diterima</span>
                                            @elseif($sub->status == 'revisi')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Revisi</span>
                                            @elseif($sub->status == 'expired')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">Selesai</span>
                                            @else <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="{{ route('admin.subscriptions.show', $sub) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-200">
                                                {{ ($sub->status == 'pending' || $sub->status == 'revisi') ? 'Verifikasi' : 'Lihat Detail' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Tidak ada data untuk filter ini.
                                        </td>
                                    </tr>
                                @endforelse </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>