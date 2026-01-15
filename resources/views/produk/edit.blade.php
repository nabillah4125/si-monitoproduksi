@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-lg">

    <h2 class="text-xl font-bold mb-4">Edit Produk</h2>

    <form action="{{ route('produk.update', $produk->id_produk) }}"
          method="POST"
          class="bg-white shadow rounded p-4">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 font-medium">Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   value="{{ $produk->nama_produk }}"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Target Harian</label>
            <input type="number"
                   name="target_harian"
                   value="{{ $produk->target_harian }}"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('produk.index') }}"
               class="px-4 py-2 bg-gray-300 rounded">
                Batal
            </a>
            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Update
            </button>
        </div>
    </form>

</div>
@endsection
