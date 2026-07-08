@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')

<div class="space-y-6">

    <!-- Header -->

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-white">

                Kategori

            </h1>

            <p class="text-slate-400 mt-1">

                Kelola seluruh kategori menu Nyam Nyum Cafe.

            </p>

        </div>

        <a
            href="{{ route('categories.create') }}"
            class="rounded-xl bg-cyan-600 px-6 py-3 font-semibold text-white transition hover:bg-cyan-500">

            + Tambah Kategori

        </a>

    </div>

    @if(session('success'))

        <div class="rounded-xl border border-green-500/30 bg-green-500/20 p-4 text-green-300">

            {{ session('success') }}

        </div>

    @endif

    <!-- Table -->

    <div class="overflow-hidden rounded-3xl border border-cyan-500/20 bg-slate-900/70 backdrop-blur-xl">

        <table class="w-full">

            <thead class="bg-slate-800/70">

                <tr>

                    <th class="px-6 py-4 text-left text-slate-300">

                        No

                    </th>

                    <th class="px-6 py-4 text-left text-slate-300">

                        Nama Kategori

                    </th>

                    <th class="px-6 py-4 text-left text-slate-300">

                        Deskripsi

                    </th>

                    <th class="px-6 py-4 text-center text-slate-300">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($categories as $category)

                <tr class="border-t border-slate-700 hover:bg-slate-800/40">

                    <td class="px-6 py-4 text-white">

                        {{ $loop->iteration }}

                    </td>

                    <td class="px-6 py-4 font-semibold text-cyan-300">

                        {{ $category->name }}

                    </td>

                    <td class="px-6 py-4 text-slate-300">

                        {{ $category->description ?? '-' }}

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-3">

                            <a
                                href="{{ route('categories.edit',$category) }}"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-500">

                                Edit

                            </a>

                            <form
                                action="{{ route('categories.destroy',$category) }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus kategori ini?')"
                                    class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-500">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="4"
                        class="py-16 text-center text-slate-500">

                        Belum ada kategori.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection