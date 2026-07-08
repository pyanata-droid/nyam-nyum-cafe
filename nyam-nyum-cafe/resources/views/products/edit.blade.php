@extends('layouts.admin')

@section('title','Edit Produk')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-3xl font-bold text-white">
                Edit Produk
            </h1>

            <p class="text-slate-400">
                Perbarui data produk.
            </p>

        </div>

        <a href="{{ route('products.index') }}"
           class="rounded-xl bg-slate-700 px-5 py-3 text-white hover:bg-slate-600">

            ← Kembali

        </a>

    </div>

    <form
        action="{{ route('products.update',$product) }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-3xl bg-slate-900/70 backdrop-blur-xl border border-cyan-500/20 p-8 space-y-6">

        @csrf
        @method('PUT')

        <div>

            <label class="block mb-2 text-white font-semibold">

                Kategori

            </label>

            <select
                name="category_id"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ $product->category_id==$category->id ? 'selected' : '' }}>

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
                value="{{ $product->name }}"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <div>

            <label class="block mb-2 text-white font-semibold">

                Deskripsi

            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">{{ $product->description }}</textarea>

        </div>

        <div class="grid grid-cols-2 gap-6">

            <div>

                <label class="block mb-2 text-white font-semibold">

                    Harga

                </label>

                <input
                    type="number"
                    name="price"
                    value="{{ $product->price }}"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

            </div>

            <div>

                <label class="block mb-2 text-white font-semibold">

                    Stok

                </label>

                <input
                    type="number"
                    name="stock"
                    value="{{ $product->stock }}"
                    class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

            </div>

        </div>

        <div>

            <label class="block mb-2 text-white font-semibold">

                Foto Produk

            </label>

            @if($product->image)

                <img
                    src="{{ asset('storage/'.$product->image) }}"
                    class="w-28 h-28 rounded-xl object-cover mb-4">

            @endif

            <input
                type="file"
                name="image"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <button
            class="rounded-xl bg-cyan-600 px-8 py-3 font-bold text-white hover:bg-cyan-500">

            Update Produk

        </button>

    </form>

</div>

@endsection