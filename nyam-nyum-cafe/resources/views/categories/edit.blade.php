@extends('layouts.admin')

@section('title','Edit Kategori')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-white">
                Edit Kategori
            </h1>

            <p class="text-slate-400">
                Perbarui data kategori.
            </p>
        </div>

        <a href="{{ route('categories.index') }}"
           class="rounded-xl bg-slate-700 px-5 py-3 text-white hover:bg-slate-600">

            ← Kembali

        </a>

    </div>

    <form
        action="{{ route('categories.update', $category) }}"
        method="POST"
        class="rounded-3xl bg-slate-900/70 backdrop-blur-xl border border-cyan-500/20 p-8 space-y-6">

        @csrf
        @method('PUT')

        <div>

            <label class="block text-white mb-2 font-semibold">

                Nama Kategori

            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <div>

            <label class="block text-white mb-2 font-semibold">

                Deskripsi

            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">{{ old('description', $category->description) }}</textarea>

        </div>

        <button
            type="submit"
            class="rounded-xl bg-cyan-600 px-8 py-3 font-bold text-white hover:bg-cyan-500">

            Update Kategori

        </button>

    </form>

</div>

@endsection