<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SalesModel extends Model
{
    use HasFactory;
    public static function Sales($statusProses,$idSales, $idProduct, $barcode, $namaProduct, $qty, $idKategori, $kategori, $singkatanKategori, $idKemasan, $kemasan, $singkatanKemasan, $levelKemasan, $konversi, $stockAwal, $stockAkhir, $hargaBeli, $hargaJual, $idVoucher, $kodeVoucher, $rpVoucher, $rpCash, $kembalian, $tanggalSales, $state)
    {
        $x = DB::$state('EXEC Sales ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [$statusProses,$idSales, $idProduct, $barcode, $namaProduct, $qty, $idKategori, $kategori, $singkatanKategori, $idKemasan, $kemasan, $singkatanKemasan, $levelKemasan, $konversi, $stockAwal, $stockAkhir, $hargaBeli, $hargaJual, $idVoucher, $kodeVoucher, $rpVoucher, $rpCash, $kembalian, $tanggalSales]);
        return $x;
    }
}
