<?php

namespace App\Livewire;

use App\Models\Alternatif;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class AlternatifManager extends Component
{
    public $nama_lokasi = '';

    public function save()
    {
        $this->validate(['nama_lokasi' => 'required|string|max:255']);

        Auth::user()->alternatifs()->create([
            'nama_lokasi' => $this->nama_lokasi
        ]);

        $this->reset('nama_lokasi');
    }

    public function delete($id)
    {
        $alternatif = Alternatif::where('user_id', Auth::id())->findOrFail($id);
        $alternatif->delete();
    }

    public function render()
    {
        $alternatifs = Auth::user()->alternatifs()->latest()->get();
        return view('livewire.alternatif-manager', ['alternatifs' => $alternatifs]);
    }
}
