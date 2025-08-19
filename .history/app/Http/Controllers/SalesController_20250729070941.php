<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesModel;
use App\Models\MasterProductModel;
use App\Models\VoucherModel;
use Yajra\DataTables\Facades\DataTables;

class SalesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $state = 'select';
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        $dataOfProduct = MasterProductModel::masterProduct('GetTopDataProduct', '', '', '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', $state);
        $data = SalesModel::Sales('GetData','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        foreach($data as $dt){
            $qty [] =$dt->qty;
            $TotalPerBarang [] =$dt->TotalPerBarang;
            $hargaJual [] =$dt->hargaJual;
        }
        if (count($data) != 0){
            $qty= array_sum($qty);
            $TotalPerBarang= array_sum($TotalPerBarang);
            $hargaJual= array_sum($hargaJual);
        }else{
            $qty=0;
            $TotalPerBarang=0;
            $hargaJual=0;
        };
        // dd($dataOfProduct);
        return view('Menu.Transaction.Sales.index', compact('dataOfProduct', 'qty','TotalPerBarang', 'hargaJual', 'username', 'tipeUser'));
    }

    public function viewDataTable(){
        return view('Menu.Transaction.Sales.table');
    }

    public function salesDataTable(){
        $data = SalesModel::Sales('GetData','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        return Datatables::of($data)
        ->addIndexColumn()
        ->addColumn('action', function ($dt) {
            $edit =
            '<form class="d-inline my-0" id="DestroyOfFormIdSales" action="/transaction-sales/delete/'.$dt->idSalesTemp.'" method="post">
                <input type="hidden" name="_token" value="' . csrf_token() . '">
                <input type="hidden" name="_method" value="delete">
                <input type="hidden" name="statusProses" value="delete">
                <input type="hidden" name="state" value="delete">
                <button type="submit" style="width:40px; height:40px; margin-left: 4px;" class="btn bg-gradient-danger"><i class="nav-icon fas fa-trash"></i></button>
            </form>';
            return $edit;
        })
        ->rawColumns(['action'])
        ->make(true);
    }

    public function loadDataTable(){
        $data = SalesModel::Sales('GetData','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        $qty = array_sum(array_column($data, 'qty'));
        $TotalPerBarang = array_sum(array_column($data, 'TotalPerBarang'));

        return response()->json([
            'qty' => $qty,
            'TotalPerBarang' => $TotalPerBarang
        ]);
    }


    public function checkOut(Request $request){
        // dd($request->all());
        $data = SalesModel::Sales("Insert",'', '', $request->barcode, $request->namaProduct, 1, '', $request->kategori, '', '', '', $request->singkatanKemasan, $request->levelKemasan, $request->konversi, $request->stockAwal, $request->stockAkhir, $request->hargaBeli, $request->hargaJual, '','', 0, 0, 0, '', 'insert');
        return redirect()->back();
    }

    public function searchProduct(Request $request){
        $data = MasterProductModel::masterProduct('GetDataProductForSearch', '', $request->barcode, '', '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '', 'select');
        return Datatables::of($data)
        ->addIndexColumn()
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = SalesModel::Sales('GetData','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        foreach($data as $dt){
            $TotalPerBarang [] =$dt->TotalPerBarang;
        }
        if (count($data) != 0){
            $TotalPerBarang= array_sum($TotalPerBarang);
        }else{
            $TotalPerBarang=0;
        };
        return view('Menu.Transaction.Sales.create', compact('TotalPerBarang'));
    }

    // public function findAndCheck(Request $request){
    //     $nomorTransaksi= $request->nomorTransaksi;
    //     $y='';
    //     $data = VoucherModel::masterVoucher('GetBySearch', '', $request->kodeVoucher, 0, '', 'select');
    //     foreach($data as $dt)
    //     $y .='<option value="'.$dt->kodeVoucher.'">'.$dt->kodeVoucher.'</option>';
    //     echo $y;
    //     // $cek = Sales::spMstValidasiToko('GetAktif',$this->kodeToko,0,'select');

    //     // dd($cek);
    // }

    public function findAndCheck(Request $request)
{
    $kodeVoucher = $request->kodeVoucher;
    $data = VoucherModel::masterVoucher('FindAndCheck', '', $kodeVoucher, 0, '', 'select');

    $options = '';
    $inputValue = '';
    $inputId = '';
    $inputKode = '';

    foreach($data as $dt) {
        $options .= '<option value="'.$dt->kodeVoucher.'">'.$dt->kodeVoucher.'</option>';
        $inputValue = $dt->rpVoucher; // Ambil nilai rpVoucher dari data
        $inputId = $dt->idVoucher;
        $inputKode = $dt->kodeVoucher;
    }

    // Mengembalikan data dalam format JSON
    return response()->json([
        'options' => $options,
        'inputValue' => $inputValue,
        'inputId' => $inputId,
        'inputKode' => $inputKode
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function payment(Request $request)
    {
        $state = "insert";
        $idVoucher = $request->idVoucher ? $request->idVoucher : 0;
        $kodeVoucher = $request->kodeVoucher ? $request->kodeVoucher : '';
        $rpVoucher = $request->rpVoucher ? $request->rpVoucher : 0;
        $rpCash = $request->rpCash ? $request->rpCash : 0;
        $kembalian = $request->kembalian ? $request->kembalian : 0;
        $data = SalesModel::Sales('PaymentCaraKedua','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, $idVoucher,$kodeVoucher, $rpVoucher, $rpCash, $kembalian, '', $state);
        return redirect()->back();
    }

    public function cetakStruk()
    {
        $dataNomorStruk = SalesModel::Sales('GetNomorStrukTerbaru','', '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        if (count($dataNomorStruk) != 0) {
            $nomorCetakStruk = $dataNomorStruk[0]->nomorStruk;
        } else {
            $nomorCetakStruk = '';
        }
        $data = SalesModel::Sales('GetDataStruk',$nomorCetakStruk, '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', 'select');
        foreach($data as $x){
            $tot []=$x->subTotal;
            $totAll=array_sum($tot);
        }
        $totalDiskon = !empty($data) ? $data[0]->rpVoucher : 0;
        $rpBayar = $totAll - $totalDiskon;
        $kembalian = !empty($data) ? $data[0]->kembalian : 0;
        $kodeVoucher = !empty($data) ? $data[0]->kodeVoucher : '';
        $rpCash = !empty($data) ? $data[0]->rpCash : 0;
        $tanggalStrukFormatted = !empty($data) ? $data[0]->tanggalStruk : '';

        if (!empty($tanggalStrukFormatted)) {
            $tanggalStruk = date('Y-m-d H:i', strtotime($tanggalStrukFormatted));
        } else {
            $tanggalStruk = '';
        }
        return view('Menu.Transaction.Sales.struk', compact('data', 'totAll', 'totalDiskon', 'rpBayar','kembalian', 'kodeVoucher', 'rpCash', 'nomorCetakStruk', 'tanggalStruk'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idSalesTemp)
    {
        $state = 'delete';
        $data = SalesModel::Sales('DeleteProduct',$idSalesTemp, '', '', '', 0, '', '', '', '', '', '', 0, 0, 0, 0, 0, 0, '','', 0, 0, 0, '', $state);
        return redirect()->back();
    }
}
