@extends('layouts.admin')

@section('title','Produk')

@section('content')

<div class="space-y-6">

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-3xl font-bold text-white">
                Produk
            </h1>

            <p class="text-slate-400 mt-1">
                Kelola seluruh menu Nyam Nyum Cafe.
            </p>

        </div>

        <a href="{{ route('products.create') }}"
           class="rounded-xl bg-cyan-600 px-6 py-3 font-semibold text-white hover:bg-cyan-500 transition">

            + Tambah Produk

        </a>

    </div>

    @if(session('success'))

        <div class="rounded-xl bg-green-500/20 border border-green-500/30 p-4 text-green-300">

            {{ session('success') }}

        </div>

    @endif

    <div class="overflow-hidden rounded-3xl border border-cyan-500/20 bg-slate-900/70 backdrop-blur-xl">

        <table class="w-full">

            <thead class="bg-slate-800">

                <tr>

                    <th class="px-5 py-4 text-left text-slate-300">No</th>

                    <th class="px-5 py-4 text-left text-slate-300">Foto</th>

                    <th class="px-5 py-4 text-left text-slate-300">Nama</th>

                    <th class="px-5 py-4 text-left text-slate-300">Kategori</th>

                    <th class="px-5 py-4 text-left text-slate-300">Harga</th>

                    <th class="px-5 py-4 text-left text-slate-300">Stok</th>

                    <th class="px-5 py-4 text-center text-slate-300">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($products as $product)

                <tr class="border-t border-slate-700 hover:bg-slate-800/40">

                    <td class="px-5 py-4 text-white">

                        {{ $loop->iteration }}

                    </td>

                    <td class="px-5 py-4">

                        @if($product->image)

                            <img src="{{ asset('storage/'.$product->image) }}"
                                 class="w-16 h-16 rounded-xl object-cover">

                        @else

                            <div class="w-16 h-16 rounded-xl bg-slate-700 flex items-center justify-center text-slate-400">

                                -

                            </div>

                        @endif

                    </td>

                    <td class="px-5 py-4 text-cyan-300 font-semibold">

                        {{ $product->name }}

                    </td>

                    <td class="px-5 py-4 text-white">

                        {{ $product->category->name }}

                    </td>

                    <td class="px-5 py-4 text-green-400">

                        Rp {{ number_format($product->price,0,',','.') }}

                    </td>

                    <td class="px-5 py-4 text-white">

                        {{ $product->stock }}

                    </td>

                    <td class="px-5 py-4">

                        <div class="flex justify-center gap-3">

                            <a href="{{ route('products.edit',$product) }}"
                               class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-500">

                                Edit

                            </a>

                            <form method="POST"
                                  action="{{ route('products.destroy',$product) }}">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Hapus produk ini?')"
                                    class="rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-500">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="7"
                        class="py-20 text-center text-slate-500">

                        Belum ada produk.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection