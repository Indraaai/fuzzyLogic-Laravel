<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Selamat Datang di Sistem Pendukung Keputusan (SPK)
                        Pemilihan Lokasi!</h3>
                    <p>
                        Aplikasi ini dirancang untuk membantu Anda dalam mengambil keputusan pemilihan lokasi cabang
                        usaha baru secara objektif. Sistem menggunakan metode **Logika Fuzzy Sugeno** untuk mengolah
                        data kualitatif (seperti "daya beli tinggi" atau "biaya sewa murah") menjadi skor kuantitatif
                        yang dapat diperbandingkan.
                    </p>
                    <p class="mt-2">
                        Alur penggunaan sistem:
                    <ol class="list-decimal list-inside">
                        <li>Buka menu **Alternatif** untuk menambah atau mengelola daftar nama lokasi.</li>
                        <li>Buka menu **Perhitungan** untuk memasukkan nilai kriteria pada setiap alternatif.</li>
                        <li>Tekan tombol **Hitung Peringkat** untuk melihat hasil analisis dan rekomendasi.</li>
                    </ol>
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Apa itu Logika Fuzzy? 🤔</h3>
                    <p>
                        Logika Fuzzy adalah sebuah metode penalaran yang mirip dengan cara berpikir manusia. Berbeda
                        dengan logika klasik yang hanya mengenal Benar/Salah (1 atau 0), logika fuzzy dapat
                        merepresentasikan nilai di antara keduanya (misalnya: 0.8). Hal ini memungkinkan sistem untuk
                        mengolah konsep yang bersifat tidak pasti atau "kabur" seperti "kepadatan penduduk yang **cukup
                        tinggi**".
                    </p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Aturan (Rules) yang Digunakan ⚙️</h3>
                    <p>Sistem ini menggunakan 5 aturan utama untuk menentukan skor kelayakan:</p>
                    <ul class="list-disc list-inside mt-2 space-y-1">
                        <li>
                            <strong>[R1] JIKA</strong> Kepadatan Penduduk <strong>Tinggi</strong> DAN Daya Beli
                            <strong>Tinggi</strong> AND Kompetitor <strong>Jauh</strong>, <strong>MAKA</strong>
                            Kelayakan = <span class="font-bold text-green-600">Sangat Layak (95)</span>.
                        </li>
                        <li>
                            <strong>[R2] JIKA</strong> Kepadatan Penduduk <strong>Rendah</strong> OR Daya Beli
                            <strong>Rendah</strong>, <strong>MAKA</strong> Kelayakan = <span
                                class="font-bold text-red-600">Tidak Layak (30)</span>.
                        </li>
                        <li>
                            <strong>[R3] JIKA</strong> Kepadatan Penduduk <strong>Tinggi</strong> AND Daya Beli
                            <strong>Tinggi</strong> AND Kompetitor <strong>Dekat</strong>, <strong>MAKA</strong>
                            Kelayakan = <span class="font-bold text-yellow-600">Cukup Layak (70)</span>.
                        </li>
                        <li>
                            <strong>[R4] JIKA</strong> Biaya Sewa <strong>Mahal</strong>, <strong>MAKA</strong>
                            Kelayakan = <span class="font-bold text-red-600">Tidak Layak (30)</span>.
                        </li>
                        <li>
                            <strong>[R5] JIKA</strong> Daya Beli <strong>Tinggi</strong> AND Biaya Sewa
                            <strong>Murah</strong>, <strong>MAKA</strong> Kelayakan = <span
                                class="font-bold text-yellow-600">Cukup Layak (80)</span>.
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
