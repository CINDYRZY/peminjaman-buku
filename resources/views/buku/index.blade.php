<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Buku
        </h2>
    </x-slot>

    <div class="py-6 px-6">
        <a href="{{ route('buku.create') }}" class="bg-blue-500 text-grey px-4 py-2 rounded">
            Tambah Buku
        </a>

        @if(session('success'))
            <div class="mt-4 bg-green-200 p-2 rounded">
                {{ session('success') }}
            </div>
        @endif

        <table class="table-auto w-full mt-4 border">
            <tr class="bg-gray-200">
                <th class="border px-2">Judul</th>
                <th class="border px-2">Pengarang</th>
                <th class="border px-2">Penerbit</th>
                <th class="border px-2">Tahun</th>
                <th class="border px-2">Stok</th>
                <th class="border px-2">Aksi</th>
            </tr>

            @foreach($bukus as $buku)
            <tr>
                <td class="border px-2">{{ $buku->judul }}</td>
                <td class="border px-2">{{ $buku->pengarang }}</td>
                <td class="border px-2">{{ $buku->penerbit }}</td>
                <td class="border px-2">{{ $buku->tahun }}</td>
                <td class="border px-2">{{ $buku->stok }}</td>
                <td class="border px-2">
                    <a href="{{ route('buku.edit',$buku->id) }}" 
                       class="bg-yellow-500 text-grey px-2 py-1 rounded">
                        Edit
                    </a>

                    <form action="{{ route('buku.destroy',$buku->id) }}" 
                          method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 text-grey px-2 py-1 rounded"
                            onclick="return confirm('Yakin hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>