<?php

namespace App\Livewire;

use App\Models\Alternatif;
use App\Services\FuzzySugenoService;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class PerhitunganWorkspace extends Component
{
    public $alternatifs = [];
    public $hasil_analisis = [];

    public function mount()
    {
        $this->alternatifs = auth()->user()->alternatifs()->get()->toArray();
    }

    public function saveKriteria()
    {
        foreach ($this->alternatifs as $data) {
            $alternatif = Alternatif::find($data['id']);
            if ($alternatif) {
                $alternatif->update([
                    'kepadatan_penduduk' => $data['kepadatan_penduduk'] ?: null,
                    'daya_beli' => $data['daya_beli'] ?: null,
                    'kompetitor_terdekat' => $data['kompetitor_terdekat'] ?: null,
                    'biaya_sewa' => $data['biaya_sewa'] ?: null,
                ]);
            }
        }
        session()->flash('message', 'Data kriteria berhasil disimpan.');
    }

    public function calculate(FuzzySugenoService $fuzzyService)
    {
        $this->saveKriteria(); // Simpan data terbaru sebelum menghitung
        $alternatifsFromDb = auth()->user()->alternatifs()->get();
        $results = [];
        foreach ($alternatifsFromDb as $alternatif) {
            if ($this->areCriteriaComplete($alternatif)) {
                $skor = $fuzzyService->calculate(
                    (float)$alternatif->kepadatan_penduduk,
                    (float)$alternatif->daya_beli,
                    (float)$alternatif->kompetitor_terdekat,
                    (float)$alternatif->biaya_sewa
                );
                $results[] = ['nama' => $alternatif->nama_lokasi, 'skor' => $skor];
            }
        }
        usort($results, fn($a, $b) => $b['skor'] <=> $a['skor']);
        $this->hasil_analisis = $results;
    }

    private function areCriteriaComplete($alternatif)
    {
        return isset($alternatif->kepadatan_penduduk, $alternatif->daya_beli, $alternatif->kompetitor_terdekat, $alternatif->biaya_sewa);
    }

    public function render()
    {
        return view('livewire.perhitungan-workspace');
    }
}
