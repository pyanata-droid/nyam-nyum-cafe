@extends('layouts.admin')

@section('title','Riwayat')

@section('content')

<div class="space-y-6">

    <div class="flex justify-between items-center">

        <div>

            <h1 class="text-3xl font-bold text-white">

                Riwayat Transaksi

            </h1>

            <p class="text-slate-400">

                Semua transaksi yang pernah dilakukan.

            </p>

        </div>

    </div>

    <div class="overflow-hidden rounded-3xl bg-slate-900/70 border border-cyan-500/20">

        <table class="w-full">

            <thead class="bg-slate-800">

                <tr>

                <th class="px-5 py-4 text-left text-slate-300">ID</th>

                <th class="px-5 py-4 text-left text-slate-300">Tanggal</th>

                <th class="px-5 py-4 text-left text-slate-300">Total</th>

                <th class="px-5 py-4 text-center text-slate-300">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($transactions as $trx)

                <tr class="border-t border-slate-700">

                    <td class="px-5 py-4 text-white">

                        #{{ $trx->id }}

                    </td>

                    <td class="px-5 py-4 text-slate-300">

                        {{ $trx->created_at->format('d M Y H:i') }}

                    </td>

                    <td class="px-5 py-4 text-cyan-300 font-bold">

                        Rp {{ number_format($trx->total,0,',','.') }}

                    </td>

                    <td class="px-5 py-4 text-center">

                        <a href="{{ route('transactions.receipt', $trx) }}"
                        target="_blank"
                        class="rounded-lg bg-green-600 px-4 py-2 text-white hover:bg-green-500 transition">

                            🖨 Cetak

                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4"
                        class="text-center py-20 text-slate-500">

                        Belum ada transaksi.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection