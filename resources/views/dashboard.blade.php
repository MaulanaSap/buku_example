@extends('app')

@include('navbar')

@section('content')
 

<div x-data="{ 
        createModal: false, 
        editModal: false, 
        editData: { id: '', judul_buku: '', tahun_terbit: '', pengarang: '', harga: '' } 
    }" 
    x-cloak 
    class="p-6"
>

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-semibold text-gray-800">Daftar Buku</h2>
        <div class="space-x-2">
            <button 
                @click="createModal = true" 
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
                + Tambah Buku
            </button>
            <button onclick="location.href='{{ route('export') }}'" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Export</button>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        
        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
            <thead class="text-left">
                <tr>
                    <th class="px-4 py-2 font-medium text-gray-900">Judul Buku</th>
                    <th class="px-4 py-2 font-medium text-gray-900">Tahun Terbit</th>
                    <th class="px-4 py-2 font-medium text-gray-900">Pengarang</th>
                    <th class="px-4 py-2 font-medium text-gray-900">Harga</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($buku as $item)
                <tr>
                    <td class="px-4 py-2 text-gray-900">{{ $item->judul_buku }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $item->tahun_terbit }}</td>
                    <td class="px-4 py-2 text-gray-700">{{ $item->pengarang }}</td>
                    <td class="px-4 py-2 text-gray-700">Rp. {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-2 whitespace-nowrap flex space-x-2">
                        <!-- Tombol Edit -->
                        <button 
                            @click="editModal = true; editData = {{ json_encode($item) }}" 
                            class="bg-indigo-600 text-white px-3 py-1 rounded text-xs hover:bg-indigo-700">
                            Edit
                        </button>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button 
                                type="submit"
                                onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal Tambah Buku -->
    <div 
        x-show="createModal" 
        x-cloak
        x-transition
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
    >
        <div @click.away="createModal = false" class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-semibold mb-4">Tambah Buku</h3>

            <form method="POST" action="{{ route('store') }}">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Judul Buku</label>
                    <input type="text" name="judul_buku" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" min="1900" max="2099" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Pengarang</label>
                    <input type="text" name="pengarang" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Harga</label>
                    <input type="number" name="harga" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">Simpan</button>
                    <button type="button" @click="createModal = false" class="bg-gray-300 px-4 py-2 rounded text-sm">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div 
        x-show="editModal" 
        x-cloak
        x-transition
        class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50"
    >
        <div @click.away="editModal = false" class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h3 class="text-lg font-semibold mb-4">Edit Buku</h3>

            <form :action="`/update/${editData.id}`" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Judul Buku</label>
                    <input type="text" name="judul_buku" x-model="editData.judul_buku" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" x-model="editData.tahun_terbit" min="1900" max="2099" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Pengarang</label>
                    <input type="text" name="pengarang" x-model="editData.pengarang" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700">Harga</label>
                    <input type="number" name="harga" x-model="editData.harga" class="w-full border border-gray-300 rounded p-2 text-sm" required>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Update</button>
                    <button type="button" @click="editModal = false" class="bg-gray-300 px-4 py-2 rounded text-sm">Batal</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Chart -->
    <div class="my-6">
        {!! $chart->renderHtml() !!}
    </div>
</div>

@endsection

@section('javascript')
    {!! $chart->renderChartJsLibrary() !!}
    {!! $chart->renderJs() !!}
@endsection





