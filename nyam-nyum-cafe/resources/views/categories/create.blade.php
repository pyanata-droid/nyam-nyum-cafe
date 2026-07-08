@extends('layouts.admin')

@section('title','Tambah Kategori')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>
            <h1 class="text-3xl font-bold text-white">
                Tambah Kategori
            </h1>

            <p class="text-slate-400">
                Tambahkan kategori baru.
            </p>
        </div>

        <a href="{{ route('categories.index') }}"
           class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-xl">

            ← Kembali

        </a>

    </div>

    <form action="{{ route('categories.store') }}"
          method="POST"
          class="bg-slate-900/70 backdrop-blur-xl rounded-3xl border border-cyan-500/20 p-8 space-y-6">

        @csrf

        <div>

            <label class="block text-white mb-2 font-semibold">

                Nama Kategori

            </label>

            <input
                type="text"
                name="name"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white">

        </div>

        <div>

            <label class="block text-white mb-2 font-semibold">

                Deskripsi

            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full rounded-xl bg-slate-800 border border-slate-700 px-4 py-3 text-white"></textarea>

        </div>

        <button
            class="bg-cyan-600 hover:bg-cyan-500 text-white font-bold px-8 py-3 rounded-xl">

            Simpan

        </button>

    </form>

</div>

@endsection