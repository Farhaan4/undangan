@extends('layouts.app')

@section('title', 'Manajemen Kategori')

@section('content')
<div class="container mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Daftar Kategori</h2>
        <a href="{{ route('admin.kategori.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center">
            <i class="bi bi-plus-lg mr-1"></i> Tambah Kategori
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="mb-4 p-3 rounded bg-green-100 text-green-800 border border-green-300 shadow">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full border border-gray-200 text-left border-collapse">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-3 py-2 border border-gray-200 w-[50px] text-center">No.</th>
                    <th class="px-3 py-2 border border-gray-200">Nama</th>
                    <th class="px-3 py-2 border border-gray-200">Deskripsi</th>
                    <th class="px-3 py-2 border border-gray-200 text-center w-[100px]">Foto</th>
                    <th class="px-3 py-2 border border-gray-200 text-center w-[150px]">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategori as $index => $kat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 border border-gray-200 text-center">{{ $index + 1 }}</td>
                        <td class="px-3 py-2 border border-gray-200">{{ $kat->nama }}</td>
                        <td class="px-3 py-2 border border-gray-200">{{ $kat->deskripsi ?? '-' }}</td>
                        <td class="px-3 py-2 border border-gray-200 text-center">
                            @if($kat->foto)
                                <div class="w-16 h-16 mx-auto rounded overflow-hidden bg-gray-100 flex items-center justify-center">
                                    <img src="{{ asset('storage/'.$kat->foto) }}"
                                         class="max-w-full max-h-full object-contain">
                                </div>
                            @else
                                <span class="text-gray-400 text-sm">Tidak ada</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 border border-gray-200 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('admin.kategori.edit', $kat->id) }}"
                                   class="px-3 py-1 rounded bg-yellow-500 text-white text-sm hover:bg-yellow-600 flex items-center">
                                    <i class="bi bi-pencil mr-1"></i> Edit
                                </a>
                                <form action="{{ route('admin.kategori.destroy', $kat->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 rounded bg-red-600 text-white text-sm hover:bg-red-700 flex items-center">
                                        <i class="bi bi-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5"
                            class="px-3 py-4 text-center text-gray-500 border border-gray-200">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
