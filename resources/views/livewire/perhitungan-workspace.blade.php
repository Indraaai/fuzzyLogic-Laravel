<div>
    {{-- Tampilan Input Kriteria --}}
    <div class="card">
        <div class="card-header">Input Kriteria & Perhitungan</div>
        <div class="card-body">
            @if (session()->has('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            <table class="table table-bordered">
                {{-- Table header --}}
                <tbody>
                    @foreach ($alternatifs as $index => $alternatif)
                        <tr>
                            <td>{{ $alternatif['nama_lokasi'] }}</td>
                            <td><input type="number" wire:model="alternatifs.{{ $index }}.kepadatan_penduduk"
                                    class="form-control" placeholder="Penduduk"></td>
                            {{-- Input lainnya --}}
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-end">
                <button wire:click="saveKriteria" class="btn btn-secondary me-2">Simpan Kriteria</button>
                <button wire:click="calculate" class="btn btn-primary">Hitung Peringkat</button>
            </div>
        </div>
    </div>

    {{-- Tampilan Hasil --}}
    @if (!empty($hasil_analisis))
        <div class="card mt-4">
            {{-- Tabel Hasil Peringkat seperti di jawaban sebelumnya --}}
        </div>
    @endif
</div>
