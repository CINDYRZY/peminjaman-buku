<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Buku
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block">Judul</label>
                <input type="text" name="judul"
                       value="{{ old('judul', $buku->judul) }}"
                       class="border w-full p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block">Pengarang</label>
                <input type="text" name="pengarang"
                       value="{{ old('pengarang', $buku->pengarang) }}"
                       class="border w-full p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block">Penerbit</label>
                <input type="text" name="penerbit"
                       value="{{ old('penerbit', $buku->penerbit) }}"
                       class="border w-full p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block">Tahun</label>
                <input type="number" name="tahun"
                       value="{{ old('tahun', $buku->tahun) }}"
                       class="border w-full p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block">Stok</label>
                <input type="number" name="stok"
                       value="{{ old('stok', $buku->stok) }}"
                       class="border w-full p-2 rounded">
            </div>

            <button class="bg-blue-500 text-grey px-4 py-2 rounded">
                Update
            </button>

            <a href="{{ route('buku.index') }}"
               class="bg-gray-500 text-grey px-4 py-2 rounded ml-2">
               Kembali
            </a>
        </form>
    </div>
</x-app-layout>