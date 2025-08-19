<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterUOMModel;
use Yajra\DataTables\Facades\DataTables;

class MasterUOMController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        return view('Menu.Master.UOM.index', compact('username', 'tipeUser'));
    }

    public function viewDataTable(){
        return view('Menu.Master.UOM.table');
    }

    public function masterUomDataTable(){
        $data = MasterUOMModel::masterKemasan('GetDataAll', '', '', '', 'select');
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-uom/edit/'.$dt->idKemasan.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-uom/delete/'.$dt->idKemasan.'" method="post">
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
        return view('Menu.Master.UOM.table');
    }
    public function isidataTableView(Request $request)
    {
        $data = MasterUOMModel::masterKemasan('GetDataBySearch', '', $request->namaKemasan, '', 'select');
        // dd($request->all());
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-uom/edit/'.$dt->idKemasan.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-uom/delete/'.$dt->idKemasan.'" method="post">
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
        return view('Menu.Master.UOM.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $state = 'insert';
        $kemasan = strtoupper($request->namaKemasan);
        $singkatan = strtoupper($request->singkatanKemasan);

        $request->validate([
            'namaKemasan' => 'required',
            'singkatanKemasan' => 'required',
        ]);

        $dataCheckKemasan = MasterUOMModel::masterKemasan('CheckKemasan', '', $kemasan, '', 'select');
        $dataCheckSingkatanKemasan = MasterUOMModel::masterKemasan('CheckSingkatan', '', '', $singkatan, 'select');
        if(count($dataCheckKemasan) != 0){
            return response()->json([
                'errors' => [
                    'namaKemasan' => 'Nama Kemasan ' . $kemasan . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else if(count($dataCheckSingkatanKemasan) != 0){
            return response()->json([
                'errors' => [
                    'singkatanKemasan' => 'Singkatan Kemasan ' . $singkatan . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else{
            $data = MasterUOMModel::masterKemasan('Insert', '', $kemasan, $singkatan, $state);
            return response()->json(['success' => 'Data berhasil disimpan.']);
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
    public function edit(string $idKemasan)
    {
        $state = 'select';
        $data = MasterUOMModel::masterKemasan('GetDataById', $idKemasan, '', '', $state);
        return view('Menu.Master.UOM.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idKemasan)
    {
        $state = 'update';
        $kemasan = strtoupper($request->namaKemasan);
        $singkatan = strtoupper($request->singkatanKemasan);
        $data = MasterUOMModel::masterKemasan('Update', $idKemasan, $kemasan, $singkatan, $state);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idKemasan)
    {
        $state = 'delete';
        $data = MasterUOMModel::masterKemasan('Delete', $idKemasan, '', '', $state);
        return redirect()->back();
    }
}
