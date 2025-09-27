<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-bold leading-tight text-gray-800">
            {{ __("Dashboard") }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
                
                <div class="overflow-hidden rounded-xl bg-white p-6 shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-500">
                            <i class="ri-team-line text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Karyawan</p>
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $totalKaryawan }}</h2>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl bg-white p-6 shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 text-green-500">
                            <i class="ri-fingerprint-fill text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Karyawan Hadir</p>
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $rekapPresensi->jml_kehadiran }}</h2>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl bg-white p-6 shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-100 text-red-500">
                            <i class="ri-hospital-line text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Karyawan Sakit</p>
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $rekapPengajuanPresensi->jml_sakit }}</h2>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl bg-white p-6 shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 text-yellow-500">
                            <i class="ri-file-text-line text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Karyawan Izin</p>
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $rekapPengajuanPresensi->jml_izin }}</h2>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl bg-white p-6 shadow-lg transition-transform duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-orange-100 text-orange-500">
                            <i class="ri-time-line text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Karyawan Terlambat</p>
                            <h2 class="text-2xl font-semibold text-gray-800">{{ $rekapPresensi->jml_terlambat }}</h2>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>