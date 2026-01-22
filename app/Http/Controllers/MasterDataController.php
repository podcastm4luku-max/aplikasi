<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;   // Model untuk Schema 1
use App\Models\Transaction; // Model untuk Schema 2
use Carbon\Carbon;

class MasterDataController extends Controller
{
    public function index()
    {
        // Hitung statistik sederhana untuk Widget
        $penjualan = Penjualan::all();
        $transaksi = Transaction::all();

        $stats = [
            'total_income' => $penjualan->where('status', 'paid')->sum('total_bayar') + 
                              $transaksi->where('status', 'paid')->sum('total_amount'),
            'total_trx'    => $penjualan->count() + $transaksi->count(),
            'total_items'  => $penjualan->count(), // Asumsi volume per transaksi
            'last_update'  => Carbon::now()->format('d M Y H:i'),
            'status'       => 'Online'
        ];

        return view('portal.database', compact('stats'));
    }

    public function getAllData()
    {
        // --- 1. DATA PENJUALAN (Schema Bahasa Indonesia) ---
        // Kolom: kode_invoice, nama_pembayar, no_hp, alamat, metode_pembayaran, total_bayar, status
        $dataPenjualan = Penjualan::all()->sortByDesc('created_at')->values()->map(function($item) {
            return [
                'type'      => 'sales', // Penanda tipe data
                'id'        => $item->kode_invoice,
                'date'      => Carbon::parse($item->created_at)->format('d M Y'),
                'name'      => $item->nama_pembayar,
                'phone'     => $item->no_hp ?? '-',
                'address'   => $item->alamat, // Data Alamat
                'method'    => $item->metode_pembayaran,
                'total'     => (int) $item->total_bayar,
                'status'    => $item->status
            ];
        });

        // --- 2. DATA TRANSAKSI (Schema Bahasa Inggris) ---
        // Kolom: invoice_code, customer_name, customer_phone, customer_address, payment_method, total_amount, status
        $dataTransaksi = Transaction::all()->sortByDesc('created_at')->values()->map(function($item) {
            return [
                'type'      => 'trx', // Penanda tipe data
                'id'        => $item->invoice_code,
                'date'      => Carbon::parse($item->created_at)->format('d M Y'),
                'name'      => $item->customer_name,
                'phone'     => $item->customer_phone,
                'address'   => $item->customer_address, // Data Alamat
                'method'    => $item->payment_method,
                'total'     => (int) $item->total_amount,
                'status'    => $item->status // pending, paid, failed
            ];
        });

        return response()->json([
            'meta' => ['status' => 'success'],
            'data' => [
                'penjualan' => $dataPenjualan,
                'transaksi' => $dataTransaksi
            ]
        ]);
    }
}