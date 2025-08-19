<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VoucherModel;
use Yajra\DataTables\Facades\DataTables;

class VoucherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        return view('Menu.Master.Voucher.index', compact('username', 'tipeUser'));
    }

    public function viewDataTable(){
        return view('Menu.Master.Voucher.table');
    }

    public function settingUserDataTable(){
        $data = VoucherModel::masterVoucher('GetAll', '', '', 0, '', 'select');
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-voucher/edit/'.$dt->idVoucher.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-voucher/delete/'.$dt->idVoucher.'" method="post">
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

    public function dataTableView()
    {
        return view('Menu.Master.Voucher.table');
    }
    public function isidataTableView(Request $request)
    {
        $data = VoucherModel::masterVoucher('GetBySearch', '', $request->kodeVoucher, 0, '', 'select');
        // dd($request->kodeVoucher);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-voucher/edit/'.$dt->idVoucher.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-voucher/delete/'.$dt->idVoucher.'" method="post">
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


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Menu.Master.Voucher.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $state = "insert";
        $Kode = strtoupper($request->kodeVoucher);
        $rpVoucherInput = $request->rpVoucher;

        // Menghapus teks "Rp " dan titik dari rpVoucher
        $rpVoucher = preg_replace('/[^\d]/', '', $rpVoucherInput);
        $request->validate([
            'kodeVoucher' => 'required',
        ]);

        $dataCheck = VoucherModel::masterVoucher('Check', '', $Kode, 0, '', 'select');
        if(count($dataCheck) != 0){
            return response()->json([
                'errors' => [
                    'kodeVoucher' => 'Kode Voucher ' . $Kode . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else{
            // dd($rpVoucher);
            $data = VoucherModel::masterVoucher('Insert', '', $Kode, $rpVoucher, '', $state);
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
    public function edit(string $idVoucher)
    {
        $state = 'select';
        $data = VoucherModel::masterVoucher('GetById', $idVoucher, '', 0, '', $state);
        return view('Menu.Master.Voucher.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idVoucher)
    {
        $state = "update";
        $rpVoucherInput = $request->rpVoucher;

        // Menghapus teks "Rp " dan titik dari rpVoucher
        $rpVoucher = preg_replace('/[^\d]/', '', $rpVoucherInput);
        // dd($rpVoucher);
        $data = VoucherModel::masterVoucher('Update', $idVoucher, $request->kodeVoucher, $rpVoucher, '', $state);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idVoucher)
    {
        $data = VoucherModel::masterVoucher('Delete', $idVoucher, '', 0, '', 'delete');
        return redirect()->back();
    }
}
