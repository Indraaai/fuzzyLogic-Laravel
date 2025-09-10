<div>
    <div class="card">
        <div class="card-header">Manajemen Alternatif Lokasi</div>
        <div class="card-body">
            <form wire:submit="save">
                <div class="input-group mb-3">
                    <input type="text" wire:model="nama_lokasi" class="form-control"
                        placeholder="Masukkan Nama Lokasi Baru...">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
                @error('nama_lokasi')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </form>

            <table class="table">
                <thead>
                    <tr>
                        <th>Nama Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alternatifs as $alternatif)
                        <tr>
                            <td>{{ $alternatif->nama_lokasi }}</td>
                            <td><button wire:click="delete({{ $alternatif->id }})"
                                    class="btn btn-danger btn-sm">Hapus</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
