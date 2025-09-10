<?php

namespace App\Services;

class FuzzySugenoService
{
    /**
     * Fungsi Keanggotaan Segitiga.
     */
    private function trimf(float $x, float $a, float $b, float $c): float
    {
        if ($x <= $a || $x >= $c) return 0.0;
        if ($x > $a && $x <= $b) return ($x - $a) / ($b - $a);
        if ($x > $b && $x < $c) return ($c - $x) / ($c - $b);
        return 0.0;
    }

    /**
     * DIUBAH: Menambahkan Fungsi Keanggotaan Trapesium.
     */
    private function trapmf(float $x, float $a, float $b, float $c, float $d): float
    {
        if ($x <= $a || $x >= $d) return 0.0;
        if ($x > $a && $x < $b) return ($x - $a) / ($b - $a);
        if ($x >= $b && $x <= $c) return 1.0;
        if ($x > $c && $x < $d) return ($d - $x) / ($d - $c);
        return 0.0;
    }

    /**
     * Fungsi utama untuk menghitung skor kelayakan.
     */
    public function calculate(float $kp, float $db, float $kt, float $bs): float
    {
        // --- TAHAP 1: FUZZIFIKASI (DIUBAH) ---
        // Menggunakan trapmf untuk rentang yang lebih baik antara Rendah dan Tinggi

        // Kepadatan Penduduk (KP)
        $kp_rendah = $this->trapmf($kp, 0, 0, 2000, 3500);
        $kp_tinggi = $this->trapmf($kp, 2500, 4000, 10000, 10001);

        // Daya Beli (DB)
        $db_rendah = $this->trapmf($db, 0, 0, 4, 6);
        $db_tinggi = $this->trapmf($db, 5, 7, 20, 21);

        // Kompetitor Terdekat (KT) - Dekat(Rendah), Jauh(Tinggi)
        $kt_dekat = $this->trapmf($kt, 0, 0, 500, 1000);
        $kt_jauh = $this->trapmf($kt, 800, 1500, 5000, 5001);

        // Biaya Sewa (BS) - Murah(Rendah), Mahal(Tinggi)
        $bs_murah = $this->trapmf($bs, 0, 0, 30, 50);
        $bs_mahal = $this->trapmf($bs, 40, 60, 100, 101);

        // --- TAHAP 2: INFERENSI (ATURAN BARU) ---
        $z_tidak_layak = 30;
        $z_cukup_layak_70 = 70;
        $z_cukup_layak_80 = 80;
        $z_sangat_layak = 95;

        // Aturan 1: Ideal
        $alpha1 = min($kp_tinggi, $db_tinggi, $kt_jauh);
        $z1 = $z_sangat_layak;

        // Aturan 2: Pasar tidak ada (OR diterjemahkan menjadi MAX)
        $alpha2 = max($kp_rendah, $db_rendah);
        $z2 = $z_tidak_layak;

        // Aturan 3: Pasar bagus tapi kompetitif
        $alpha3 = min($kp_tinggi, $db_tinggi, $kt_dekat);
        $z3 = $z_cukup_layak_70;

        // Aturan 4: Terlalu mahal
        $alpha4 = $bs_mahal;
        $z4 = $z_tidak_layak;

        // Aturan 5: Pelanggan kaya & sewa murah
        $alpha5 = min($db_tinggi, $bs_murah);
        $z5 = $z_cukup_layak_80;


        // --- TAHAP 3: DEFUZZIFIKASI (DIUBAH) ---
        $pembilang = ($alpha1 * $z1) + ($alpha2 * $z2) + ($alpha3 * $z3) + ($alpha4 * $z4) + ($alpha5 * $z5);
        $penyebut = $alpha1 + $alpha2 + $alpha3 + $alpha4 + $alpha5;

        if ($penyebut > 0) {
            return $pembilang / $penyebut;
        }

        return 0;
    }
}
