@extends('layouts.admin')

@section('title','Tambah Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-3xl font-bold text-white">
                Tambah Produk
            </h1>

            <p class="text-slate-400">
                Tambahkan menu baru ke Nyam Nyum Cafe.
            </p>

        </div>

        <a href="{{ route('products.index') }}"
           class="rounded-xl bg-slate-700 px-5 py-3 text-white hover:bg-slate-600">

            ← Kembali

        </a>

    </div>

    <form
        action="{{ route('products.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-3xl bg-slate-900/70 backdrop-blur-xl border border-cyan-500/20 p-8 space-y-6">

        @csrf

        <div>

            <label class="block mb-2 text-white font-semibold">

                Kategori

            </label>

            <select
                name="category_id"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

                <option value="">-- Pilih Kategori --</option>

                @foreach($categories as $category)

                    <option value="{{ $category->id }}">

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div>

            <label class="block mb-2 text-white font-semibold">

                Nama Produk

            </label>

            <input
                type="text"
                name="name"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <div>

            <label class="block mb-2 text-white font-semibold">

                Deskripsi

            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white"></textarea>

        </div>

        <div class="grid grid-cols-2 gap-6">

            <div>

                <label class="block mb-2 text-white font-semibold">

                    Harga

                </label>

                <input
                    type="number"
                    name="price"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

            </div>

            <div>

                <label class="block mb-2 text-white font-semibold">

                    Stok

                </label>

                <input
                    type="number"
                    name="stock"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

            </div>

        </div>

        <div>

            <label class="block mb-2 text-white font-semibold">

                Foto Produk

            </label>

            <input
                type="file"
                name="image"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <button
            class="rounded-xl bg-cyan-600 px-8 py-3 font-bold text-white hover:bg-cyan-500">

            Simpan Produk

        </button>

    </form>

</div>

@endsection