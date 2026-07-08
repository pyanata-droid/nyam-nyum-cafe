@extends('layouts.admin')

@section('title','Kasir')

@section('content')

<div class="grid grid-cols-4 gap-6">

    {{-- ================= DAFTAR PRODUK ================= --}}

    <div class="col-span-3">

        <div class="rounded-3xl bg-slate-900/70 backdrop-blur-xl border border-cyan-500/20 p-6">

            <h1 class="text-3xl font-bold text-white mb-6">

                Kasir

            </h1>


            @foreach($categories as $category)

    <div class="mb-10">

        <h2 class="text-2xl font-bold text-cyan-400 mb-5">

            {{ $category->name }}

        </h2>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($category->products as $product)

                <div class="bg-slate-800 border border-cyan-500/20 rounded-2xl overflow-hidden shadow-lg">

                    <img
                        src="{{ asset('storage/'.$product->image) }}"
                        alt="{{ $product->name }}"
                        class="w-full h-36 object-cover">

                    <div class="p-4">

                        <h3 class="text-lg font-bold text-white">
                            {{ $product->name }}
                        </h3>

                        <p class="mt-2 text-green-400 font-bold">
                            Rp {{ number_format($product->price,0,',','.') }}
                        </p>

                        <p class="text-slate-400 text-sm mb-4">
                            Stok : {{ $product->stock }}
                        </p>

                        <form action="{{ route('pos.add',$product) }}" method="POST">
                            @csrf

                            <button
                                class="w-full bg-cyan-600 hover:bg-cyan-500 rounded-xl py-2 font-semibold text-white">
                                + Tambah
                            </button>
                        </form>

                    </div>

                </div>

            @empty

                <p class="text-slate-500">

                    Belum ada produk.

                </p>

            @endforelse

        </div>

    </div>

@endforeach

        </div>

    </div>

    {{-- ================= KERANJANG ================= --}}

    <div>

        <div class="rounded-3xl bg-slate-900/70 backdrop-blur-xl border border-cyan-500/20 p-6 sticky top-6">

            <h2 class="text-2xl font-bold text-white mb-5">

                Keranjang

            </h2>

            @php
                $total = 0;
            @endphp

            @forelse($cart as $item)

                @php
                    $total += $item['subtotal'];
                @endphp

                <div class="border-b border-slate-700 py-3">

                    <h3 class="text-white">

                        {{ $item['name'] }}

                    </h3>

                    <p class="text-slate-400">

                        {{ $item['qty'] }} x Rp {{ number_format($item['price'],0,',','.') }}

                    </p>

                    <p class="text-cyan-300 font-bold">

                        Rp {{ number_format($item['subtotal'],0,',','.') }}

                    </p>

                </div>

            @empty

                <p class="text-slate-500">

                    Keranjang kosong.

                </p>

            @endforelse

            <div class="mt-6 border-t border-slate-700 pt-5">

                <div class="flex justify-between">

                    <span class="text-white font-bold">

                        Total

                    </span>

                    <span class="text-cyan-300 font-bold">

                        Rp {{ number_format($total,0,',','.') }}

                    </span>

                </div>

            </div>

            <form
                action="{{ route('pos.checkout') }}"
                method="POST"
                class="mt-6">

                @csrf

                <button
                    class="w-full rounded-xl bg-green-600 py-3 text-white font-bold hover:bg-green-500">

                    Checkout

                </button>

            </form>

        </div>

    </div>

</div>

@endsection