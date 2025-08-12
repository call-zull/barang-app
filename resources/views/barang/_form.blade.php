@props(['barang' => null])

<div class="space-y-6">
    <div>
        <x-input-label for="kode_barang" value="Kode Barang" />
        <x-text-input id="kode_barang" name="kode_barang" type="text" class="mt-1 block w-full"
            :value="old('kode_barang', $barang->kode_barang ?? '')" required autofocus />
        <x-input-error :messages="$errors->get('kode_barang')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nama_barang" value="Nama Barang" />
        <x-text-input id="nama_barang" name="nama_barang" type="text" class="mt-1 block w-full"
            :value="old('nama_barang', $barang->nama_barang ?? '')" required />
        <x-input-error :messages="$errors->get('nama_barang')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="deskripsi" value="Deskripsi" />
        <textarea id="deskripsi" name="deskripsi" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-300" rows="4">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="jumlah" value="Jumlah" />
        <x-text-input id="jumlah" name="jumlah" type="number" min="0" class="mt-1 block w-full"
            :value="old('jumlah', $barang->jumlah ?? 0)" required />
        <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
    </div>
</div>