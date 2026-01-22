<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RetribusiController extends Controller
{
   public function index()
    {
        return view('retribusi.index');
    }

    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'invoice_code' => 'required|unique:transactions,invoice_code',
            'payer_name' => 'required',
            'payer_phone' => 'required',
            'payer_address' => 'required',
            'payment_method' => 'required',
            'total_amount' => 'required|numeric',
            'security_hash' => 'required',
            'items' => 'required|array'
        ]);

        try {
            DB::beginTransaction();

            // 1. Simpan Transaksi Utama
            $transaction = Transaction::create([
                'invoice_code' => $request->invoice_code,
                'payer_name' => $request->payer_name,
                'payer_phone' => $request->payer_phone,
                'payer_address' => $request->payer_address,
                'payment_method' => $request->payment_method,
                'total_amount' => $request->total_amount,
                'security_hash' => $request->security_hash,
                'status' => 'PAID'
            ]);

            // 2. Simpan Item Keranjang
            foreach ($request->items as $item) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_name' => $item['nama'],
                    'volume' => $item['volume'],
                    'price_per_unit' => $item['harga'],
                    'subtotal' => $item['total'],
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data berhasil disimpan dan diverifikasi server.',
                'data' => $transaction
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}
