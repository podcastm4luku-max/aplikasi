<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class PenjualanController extends Controller
{
    public function index()
    {
        // Ganti 'welcome' jika nama file blade Anda berbeda
        return view('penjualan.show'); 
    }

    // Menyimpan Data ke Database
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'kode_invoice' => 'required|unique:penjualan,kode_invoice',
            'nama_pembayar' => 'required|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'required|string',
            'metode_pembayaran' => 'required|string',
            'total_bayar' => 'required|numeric',
            'items' => 'required|array|min:1', // Array keranjang belanja
            'items.*.nama' => 'required|string',
            'items.*.volume' => 'required|integer|min:1',
            'items.*.harga' => 'required|numeric',
            'items.*.total' => 'required|numeric',
        ]);

        // 2. Gunakan DB Transaction (Agar jika detail gagal, header tidak tersimpan)
        try {
            DB::beginTransaction();

            // A. Simpan ke Tabel Induk (penjualan)
            $penjualan = Penjualan::create([
                'kode_invoice' => $request->kode_invoice,
                'nama_pembayar' => $request->nama_pembayar,
                'no_hp' => $request->no_hp,
                'alamat' => $request->alamat,
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_bayar' => $request->total_bayar,
                'status' => 'paid', // Asumsi langsung lunas karena e-Retribusi
            ]);

            // B. Simpan ke Tabel Child (penjualan_details)
            foreach ($request->items as $item) {
                PenjualanDetail::create([
                    'penjualan_id' => $penjualan->id,
                    'item_name' => $item['nama'],
                    'volume' => $item['volume'],
                    'price' => $item['harga'],
                    'subtotal' => $item['total'],
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan ke tabel Penjualan',
                'data' => $penjualan
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
