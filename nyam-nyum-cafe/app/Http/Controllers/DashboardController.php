<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();

        $totalKategori = Category::count();

        $totalTransaksi = Transaction::count();

        $totalPendapatan = Transaction::sum('total');

        $transaksiTerbaru = Transaction::latest()
            ->take(5)
            ->get();

        // Data grafik 7 hari terakhir
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {

            $date = Carbon::now()->subDays($i);

            $labels[] = $date->format('d M');

            $data[] = Transaction::whereDate('created_at', $date)
                ->sum('total');
        }

        return view('dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalTransaksi',
            'totalPendapatan',
            'transaksiTerbaru',
            'labels',
            'data'
        ));
    }
}