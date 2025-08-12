<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Daftar Barang') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="flex justify-between items-center mb-4">
                <form method="GET" class="flex gap-2">
                    <x-text-input name="q" value="{{ $q }}" placeholder="Cari kode/nama..." />
                    <x-primary-button>Cari</x-primary-button>
                </form>
                <a href="{{ route('barang.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md">
                    + Tambah
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left">Kode</th>
                                    <th class="px-4 py-2 text-left">Nama</th>
                                    <th class="px-4 py-2 text-left">Jumlah</th>
                                    <th class="px-4 py-2 text-left">Deskripsi</th>
                                    <th class="px-4 py-2 text-left">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($barangs as $barang)
                                    <tr class="border-b">
                                        <td class="px-4 py-2 font-medium">{{ $barang->kode_barang }}</td>
                                        <td class="px-4 py-2">{{ $barang->nama_barang }}</td>
                                        <td class="px-4 py-2">{{ number_format($barang->jumlah) }}</td>
                                        <td class="px-4 py-2 max-w-[28rem] truncate" title="{{ $barang->deskripsi }}">{{ $barang->deskripsi }}</td>
                                        <td class="px-4 py-2">
                                            <div class="flex gap-2">
                                                <a href="{{ route('barang.edit', $barang) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                                                <form action="{{ route('barang.destroy', $barang) }}" method="POST" onsubmit="return confirm('Hapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">{{ $barangs->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>