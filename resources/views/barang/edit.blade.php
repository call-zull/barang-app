<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Barang') }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('barang.update', $barang) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('barang._form', ['barang' => $barang])
                    <div class="flex items-center gap-3">
                        <x-primary-button>Update</x-primary-button>
                        <a href="{{ route('barang.index') }}" class="text-gray-600 hover:underline">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>