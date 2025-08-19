<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MasterCategoryModel extends Model
{
    use HasFactory;
    public static function masterKategori($statusProses, $idKategori, $kategori, $singkatanKategori, $state)
    {
        $x = DB::$state('EXEC masterKategori ?, ?, ?, ?', [$statusProses, $idKategori, $kategori, $singkatanKategori]);
        return $x;
    }
}
