<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    // Menampilkan halaman View
    public function index()
    {
        // Ganti 'welcome' sesuai nama file blade anda (misal: 'parkir.coba')
        return view('transaksi.data'); 
    }

   public function store(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'invoice_code' => 'required',
            'total_amount' => 'required',
            'items'        => 'required|array'
        ]);

        DB::beginTransaction();
        try {
            // 2. Simpan Header Transaksi
            // Perhatikan: Saya menggunakan nama variabel '$transaction' agar cocok dengan loop di bawah
            $transaction = Transaction::create([
                'invoice_code'      => $request->invoice_code,
                'customer_name'     => $request->customer_name ?? 'Guest',
                'customer_phone'    => $request->customer_phone ?? '-',
                'customer_address'  => $request->customer_address ?? '-',
                'payment_method'    => $request->payment_method ?? 'Cash',
                'total_amount'      => $request->total_amount,
                'security_hash'     => $request->security_hash,
                'status'            => 'paid'
            ]);

            // 3. Simpan Detail Item
            foreach ($request->items as $item) {
                TransactionDetail::create([
                    // Pastikan variabel ini ($transaction) sama dengan yang didefinisikan di poin no 2
                    'transaction_id' => $transaction->id, 
                    'item_name'      => $item['nama'],
                    'volume'         => $item['volume'],
                    'price'          => $item['harga'],
                    'subtotal'       => $item['total']
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Data tersimpan!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error', 
                'message' => $e->getMessage() . ' di baris ' . $e->getLine()
            ], 500);
        }
    }
}