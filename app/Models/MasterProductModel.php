<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MasterProductModel extends Model
{
    use HasFactory;
    public static function masterProduct($statusProses, $idProduct, $barcode, $namaProduct, $idKategori, $kategori, $singkatanKategori, $idKemasan, $kemasan, $singkatanKemasan, $levelKemasan, $konversi, $stockAwal, $stockAkhir, $hargaBeli, $hargaJual, $images, $state)
    {
        $x = DB::$state('EXEC masterProduct ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [$statusProses, $idProduct, $barcode, $namaProduct, $idKategori, $kategori, $singkatanKategori, $idKemasan, $kemasan, $singkatanKemasan, $levelKemasan, $konversi, $stockAwal, $stockAkhir, $hargaBeli, $hargaJual, $images]);
        return $x;
    }
} 