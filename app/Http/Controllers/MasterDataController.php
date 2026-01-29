<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Transaction;
use App\Models\Retribution;
use App\Models\TarifPemanfaatan;
use Carbon\Carbon;

class MasterDataController extends Controller
{
    public function index()
    {
        // Hitung statistik untuk 4 Tabel
        $stats = [
            'total_income' => Penjualan::where('status', 'paid')->sum('total_bayar') + 
                              Transaction::where('status', 'paid')->sum('total_amount') +
                              Retribution::where('status', 'paid')->sum('total_amount') +
                              TarifPemanfaatan::where('status', 'PAID')->sum('total_bayar'),
            'total_trx'    => Penjualan::count() + Transaction::count() + Retribution::count() + TarifPemanfaatan::count(),
            'total_items'  => Penjualan::count() + TarifPemanfaatan::count(),
            'last_update'  => Carbon::now()->format('d M Y H:i'),
            'status'       => 'Online'
        ];
        return view('portal.database', compact('stats'));
    }

    public function getAllData()
    {
        return response()->json([
            'data' => [
                'retributions' => Retribution::all()->map(fn($i) => ['id'=>$i->invoice_code, 'name'=>$i->payer_name, 'total'=>$i->total_amount, 'status'=>$i->status, 'date'=>$i->created_at->format('d M Y')]),
                'transactions' => Transaction::all()->map(fn($i) => ['id'=>$i->invoice_code, 'name'=>$i->customer_name, 'total'=>$i->total_amount, 'status'=>$i->status, 'date'=>$i->created_at->format('d M Y')]),
                'penjualan'    => Penjualan::all()->map(fn($i) => ['id'=>$i->kode_invoice, 'name'=>$i->nama_pembayar, 'total'=>$i->total_bayar, 'status'=>$i->status, 'date'=>$i->created_at->format('d M Y')]),
                'pemanfaatan'  => TarifPemanfaatan::all()->map(fn($i) => ['id'=>$i->kode_transaksi, 'name'=>$i->nama_pembayar, 'total'=>$i->total_bayar, 'status'=>$i->status, 'date'=>$i->created_at->format('d M Y')]),
            ]
        ]);
    }
}