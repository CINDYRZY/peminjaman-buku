<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Buku
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="border w-full">
            </div>

            <div class="mb-3">
                <label>Pengarang</label>
                <input type="text" name="pengarang" class="border w-full">
            </div>

            <div class="mb-3">
                <label>Penerbit</label>
                <input type="text" name="penerbit" class="border w-full">
            </div>

            <div class="mb-3">
                <label>Tahun</label>
                <input type="number" name="tahun" class="border w-full">
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="border w-full">
            </div>

            <button class="bg-green-500 text-grey px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>