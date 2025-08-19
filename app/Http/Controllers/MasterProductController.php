<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterProductModel;
use App\Models\MasterCategoryModel;
use App\Models\MasterUOMModel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class MasterProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        return view('Menu.Master.Product.index', compact('username', 'tipeUser'));
    }

    public function viewDataTable()
    {
        return view('Menu.Master.Product.table');
    }

    public function productUserDataTable()
    {
        $data = MasterProductModel::masterProduct('GetDataAllProduct', '', '', '', '', '', '', '', '', '', 1, 0, 0, 0, 0, 0, '', 'select');
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-product/edit/'.$dt->idProduct.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit .= '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-product/delete/'.$dt->idProduct.'" method="post">
                            <input type="hidden" name="_token" value="' . csrf_token() . '">
                            <input type="hidden" name="_method" value="delete">
                            <button type="submit" style="width:40px; height:40px; margin-left: 4px;" class="btn bg-gradient-danger"><i class="nav-icon fas fa-trash"></i></button>
                          </form>';
                return $edit;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function dataTableView()
    {
        return view('Menu.Master.Product.table');
    }

    public function isidataTableView(Request $request)
    {
        $data = MasterProductModel::masterProduct('GetDataSearch','', $request->product, '', '', '', '', '', '', '', 1, 0, 0, 0, 0, 0, '', 'select');
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-product/edit/'.$dt->idProduct.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit .= '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-product/delete/'.$dt->idProduct.'" method="post">
                            <input type="hidden" name="_token" value="' . csrf_token() . '">
                            <input type="hidden" name="_method" value="delete">
                            <button type="submit" style="width:40px; height:40px; margin-left: 4px;" class="btn bg-gradient-danger"><i class="nav-icon fas fa-trash"></i></button>
                          </form>';
                return $edit;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = MasterCategoryModel::masterKategori('GetDataAll', '', '', '', 'select');
        $datauom = MasterUOMModel::masterKemasan('GetDataAll', '', '', '', 'select');
        return view('Menu.Master.Product.create',compact('data','datauom'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $state = "insert";
        $barcode = strtoupper($request->barcode);
        $rpVoucherInput = $request->rpVoucher;
        $stockAkhirInput = $request->stockAkhir;
        $hargaBeliInput = $request->hargaBeli;
        $hargaJualInput = $request->hargaJual;

        // Menghapus teks "Rp " dan titik dari rpVoucher
        $stockAkhir = preg_replace('/[^\d]/', '', $stockAkhirInput);
        $hargaBeli = preg_replace('/[^\d]/', '', $hargaBeliInput);
        $hargaJual = preg_replace('/[^\d]/', '', $hargaJualInput);

        $request->validate([
            'barcode' => 'required',
        ]);

        $dataCheck = MasterProductModel::masterProduct('Check', '', $barcode, '', '', '', '', '', '', '', 1, 0, 0, 0, 0, 0, '', 'select');
        if(count($dataCheck) != 0){
            return response()->json([
                'errors' => [
                    'barcode' => 'Barcode ' . $barcode . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else{
            // dd($rpVoucher);
            $data = MasterProductModel::masterProduct('Insert','',$barcode,$request->namaProduct,'',$request->namaKategori,'','','',$request->singkatanKemasan,1,1,0,$stockAkhir,$hargaBeli,$hargaJual,'', $state);
            return redirect()->back();
        }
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
    public function edit(string $idProduct)
    {
        $state = 'select';
        $dataKategori = MasterCategoryModel::masterKategori('GetDataAll', '', '', '', 'select');
        $datauom = MasterUOMModel::masterKemasan('GetDataAll', '', '', '', 'select');
        $data = MasterProductModel::masterProduct('GetDataById', $idProduct, '', '', '', '', '', '', '', '', 1, '', 0, 0, 0, 0, '', $state);
        return view('Menu.Master.Product.edit', compact('data', 'dataKategori', 'datauom'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idProduct)
    {
        {
            $state = "update";
            $barcode = strtoupper($request->barcode);
            $stockAkhirInput = $request->stockAkhir;
            $hargaBeliInput = $request->hargaBeli;
            $hargaJualInput = $request->hargaJual;

            // Menghapus teks "Rp " dan titik dari rpVoucher
            $stockAkhir = preg_replace('/[^\d]/', '', $stockAkhirInput);
            $hargaBeli = preg_replace('/[^\d]/', '', $hargaBeliInput);
            $hargaJual = preg_replace('/[^\d]/', '', $hargaJualInput);

            $data = MasterProductModel::masterProduct('Update',$idProduct,$barcode,$request->namaProduct,'',$request->namaKategori,'','','',$request->singkatanKemasan,1,1,0,$stockAkhir,$hargaBeli,$hargaJual,'', $state);
            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idProduct)
    {
        $state = 'delete';
        $data = MasterProductModel::masterProduct('Delete', $idProduct, '', '', '', '', '', '', '', '', 1, '', 0, 0, 0, 0, '', $state);
        return redirect()->back();
    }
}
