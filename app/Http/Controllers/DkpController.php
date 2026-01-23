<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TarifPemanfaatan; // Sesuaikan dengan model Anda
use App\Models\TarifPemanfaatanItem; // Sesuaikan dengan model Anda
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class DkpController extends Controller
{
    public function index() {
        return view('tarif.lia');
    }

    public function store(Request $request)
    {
        // 1. Validasi sesuai field di model Anda
        $validator = Validator::make($request->all(), [
            'kode_transaksi'    => 'required|unique:tarif_pemanfaatan,kode_transaksi',
            'nama_pembayar'     => 'required',
            'total_bayar'       => 'required|numeric',
            'items'             => 'required|array'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        DB::beginTransaction();
        try {
            // 2. Simpan Header (TarifPemanfaatan)
            $transaksi = TarifPemanfaatan::create([
                'kode_transaksi'    => $request->kode_transaksi,
                'nama_pembayar'     => $request->nama_pembayar,
                'identitas_pembayar'=> $request->identitas_pembayar ?? '-',
                'alamat_pembayar'   => $request->alamat_pembayar ?? '-',
                'total_bayar'       => $request->total_bayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status'            => 'PAID',
                'tanggal_bayar'     => now(),
            ]);

            // 3. Simpan Detail (TarifPemanfaatanItem)
            foreach ($request->items as $item) {
                TarifPemanfaatanItem::create([
                    'tarif_pemanfaatan_id' => $transaksi->id,
                    'uraian_layanan'       => $item['nama'],
                    'volume'               => $item['volume'],
                    'harga_satuan'         => $item['harga'],
                    'subtotal'             => $item['total'],
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Transaksi berhasil dicatat di server!']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }
}