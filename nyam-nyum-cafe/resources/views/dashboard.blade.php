@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<div class="space-y-8">

    {{-- HEADER --}}

    <div class="flex items-center justify-between">

        <div>

            <h1 class="text-4xl font-bold text-white">
                Dashboard
            </h1>

            <p class="mt-2 text-slate-400">
                Selamat datang kembali,
                <span class="font-semibold text-cyan-400">
                    {{ Auth::user()->name }}
                </span>
            </p>

        </div>

        <div class="flex items-center gap-4">

            <div class="rounded-2xl bg-slate-900/70 border border-cyan-500/20 px-6 py-3">

                <p class="text-sm text-slate-400">
                    Hari Ini
                </p>

                <h3 class="text-lg font-bold text-white">
                    {{ now()->format('d M Y') }}
                </h3>

            </div>

        </div>

    </div>

    {{-- CARD STATISTIK --}}

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        {{-- Produk --}}

        <div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

            <div class="flex justify-between">

                <div>

                    <p class="text-slate-400">

                        Total Produk

                    </p>

                    <h2 class="mt-3 text-5xl font-bold text-cyan-300">

                        {{ $totalProduk }}

                    </h2>

                </div>

                <div class="text-5xl">

                    🍔

                </div>

            </div>

        </div>

        {{-- Kategori --}}

        <div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

            <div class="flex justify-between">

                <div>

                    <p class="text-slate-400">

                        Total Kategori

                    </p>

                    <h2 class="mt-3 text-5xl font-bold text-cyan-300">

                        {{ $totalKategori }}

                    </h2>

                </div>

                <div class="text-5xl">

                    📂

                </div>

            </div>

        </div>

        {{-- Transaksi --}}

        <div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

            <div class="flex justify-between">

                <div>

                    <p class="text-slate-400">

                        Total Transaksi

                    </p>

                    <h2 class="mt-3 text-5xl font-bold text-cyan-300">

                        {{ $totalTransaksi }}

                    </h2>

                </div>

                <div class="text-5xl">

                    🧾

                </div>

            </div>

        </div>

        {{-- Pendapatan --}}

        <div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

            <div class="flex justify-between">

                <div>

                    <p class="text-slate-400">

                        Total Pendapatan

                    </p>

                    <h2 class="mt-3 text-4xl font-bold text-green-400">

                        Rp {{ number_format($totalPendapatan,0,',','.') }}

                    </h2>

                </div>

                <div class="text-5xl">

                    💰

                </div>

            </div>

        </div>

    </div>

    {{-- BAGIAN 2 AKAN DIMULAI DARI SINI --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

{{-- Grafik Penjualan --}}

<div class="xl:col-span-2 rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

    <div class="flex items-center justify-between mb-6">

        <h2 class="text-2xl font-bold text-white">

            Grafik Penjualan

        </h2>

        <span class="text-cyan-400 font-semibold">

            Mingguan

        </span>

    </div>

    <div class="h-72">
        <canvas id="salesChart"></canvas>
    </div>

</div>

{{-- Produk Terlaris --}}

<div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

    <h2 class="text-2xl font-bold text-white mb-6">

        Produk Terlaris

    </h2>

    <div class="space-y-5">

        <div class="flex justify-between items-center">

            <span class="text-white">
                🥇 Ayam Geprek
            </span>

            <span class="text-cyan-400 font-bold">
                15
            </span>

        </div>

        <div class="flex justify-between items-center">

            <span class="text-white">
                🥈 Mie Ayam
            </span>

            <span class="text-cyan-400 font-bold">
                11
            </span>

        </div>

        <div class="flex justify-between items-center">

            <span class="text-white">
                🥉 Es Teh
            </span>

            <span class="text-cyan-400 font-bold">
                9
            </span>

        </div>

    </div>

</div>

</div>

{{-- Transaksi Terbaru --}}

<div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 backdrop-blur-xl">

<div class="flex items-center justify-between mb-6">

    <h2 class="text-2xl font-bold text-white">

        Transaksi Terbaru

    </h2>

</div>

<div class="overflow-x-auto">

    <table class="w-full">

        <thead>

            <tr class="border-b border-slate-700">

                <th class="py-3 text-left text-slate-400">

                    Invoice

                </th>

                <th class="py-3 text-left text-slate-400">

                    Tanggal

                </th>

                <th class="py-3 text-right text-slate-400">

                    Total

                </th>

            </tr>

        </thead>

        <tbody>

        @forelse($transaksiTerbaru as $trx)

            <tr class="border-b border-slate-800">

                <td class="py-4 text-white">

                    #{{ $trx->id }}

                </td>

                <td class="py-4 text-slate-400">

                    {{ $trx->created_at->format('d M Y H:i') }}

                </td>

                <td class="py-4 text-right font-bold text-cyan-300">

                    Rp {{ number_format($trx->total,0,',','.') }}

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="3" class="py-10 text-center text-slate-500">

                    Belum ada transaksi.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

</div>

{{-- BAGIAN 3 AKAN DIMULAI DARI SINI --}}
    {{-- Menu Cepat --}}

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <a href="{{ route('products.create') }}"
           class="rounded-3xl bg-cyan-600 hover:bg-cyan-500 transition p-6 text-center">

            <div class="text-5xl mb-3">
                🍔
            </div>

            <h3 class="text-xl font-bold text-white">
                Tambah Produk
            </h3>

        </a>

        <a href="{{ route('categories.create') }}"
           class="rounded-3xl bg-blue-600 hover:bg-blue-500 transition p-6 text-center">

            <div class="text-5xl mb-3">
                📂
            </div>

            <h3 class="text-xl font-bold text-white">
                Tambah Kategori
            </h3>

        </a>

        <a href="{{ route('pos.index') }}"
           class="rounded-3xl bg-green-600 hover:bg-green-500 transition p-6 text-center">

            <div class="text-5xl mb-3">
                🛒
            </div>

            <h3 class="text-xl font-bold text-white">
                Buka Kasir
            </h3>

        </a>

    </div>

    {{-- Footer --}}

    <div class="rounded-3xl bg-slate-900/70 border border-cyan-500/20 p-6 text-center">

        <p class="text-slate-400">

            © {{ date('Y') }} Nyam Nyum Cafe • Point Of Sale System

        </p>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx, {

    type: 'line',

    data: {

        labels: @json($labels),

        datasets: [{

            label: 'Penjualan',

            data: @json($data),

            borderColor: '#22d3ee',

            backgroundColor: 'rgba(34,211,238,.2)',

            fill: true,

            tension: 0.4

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                labels: {

                    color: 'white'

                }

            }

        },

        scales: {

            x: {

                ticks: {

                    color: '#CBD5E1'

                },

                grid: {

                    color: '#334155'

                }

            },

            y: {

                ticks: {

                    color: '#CBD5E1'

                },

                grid: {

                    color: '#334155'

                }

            }

        }

    }

});

</script>
@endsection
