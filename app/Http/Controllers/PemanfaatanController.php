<?php

namespace App\Http\Controllers;

use App\Models\Retribution; // Perbaikan Typo
use App\Models\RetributionItem; // Perbaikan Typo
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PemanfaatanController extends Controller
{
    public function index()
    {
        // Menampilkan view tanpa mengubah logika frontend
        return view('pemanfaatan.lihat');
    }
   public function store(Request $request)
    {
        // 1. Validasi (Sesuaikan key dengan yang dikirim JS)
       $request->validate([
        'invoice_code' => 'required|unique:retributions,invoice_code',
        'payer_name'   => 'required',
        'total_amount' => 'required|numeric',
        'items'        => 'required|array'
    ]);

    try {
        DB::beginTransaction();

        // 2. Simpan Header (Tabel retributions)
        $transaksi = Retribution::create([
            'invoice_code'     => $request->invoice_code,
            'payer_name'       => $request->payer_name,
            'payer_id_number'  => $request->payer_id_number,
            'payer_address'    => $request->payer_address,
            'total_amount'     => $request->total_amount,
            'payment_method'   => $request->payment_method,
            'status'           => 'PAID', // Langsung lunas
        ]);

        // 3. Simpan Detail (Tabel retribution_items)
        foreach ($request->items as $item) {
            RetributionItem::create([
                'retribution_id' => $transaksi->id,
                'service_name'   => $item['nama'],   // Sesuai migration: service_name
                'volume'         => $item['volume'],
                'price'          => $item['harga'],  // Sesuai migration: price
                'subtotal'       => $item['total'],  // Sesuai migration: subtotal
            ]);
        }

        DB::commit();
        return response()->json(['status' => 'success', 'message' => 'Data berhasil disimpan ke database!']);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
}
