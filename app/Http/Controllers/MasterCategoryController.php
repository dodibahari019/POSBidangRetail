<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MasterCategoryModel;
use Yajra\DataTables\Facades\DataTables;

class MasterCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        return view('Menu.Master.Category.index', compact('username', 'tipeUser'));
    }

    public function viewDataTable(){
        return view('Menu.Master.Category.table');
    }

    public function masterCategoryDataTable(){
        $data = MasterCategoryModel::masterKategori('GetDataAll', '', '', '', 'select');
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-category/edit/'.$dt->idKategori.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-category/delete/'.$dt->idKategori.'" method="post">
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
        return view('Menu.Master.Category.table');
    }
    public function isidataTableView(Request $request)
    {
        $data = MasterCategoryModel::masterKategori('GetDataBySearch', '', $request->namaCategory, '', 'select');
        // dd($data);
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/master-category/edit/'.$dt->idKategori.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/master-category/delete/'.$dt->idKategori.'" method="post">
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
        return view('Menu.Master.Category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $state = 'insert';
        $category = strtoupper($request->namaCategory);
        $request->validate([
            'namaCategory' => 'required',
        ]);

        $dataCheck = MasterCategoryModel::masterKategori('Check', '', $category, '', 'select');
        if(count($dataCheck) != 0){
            return response()->json([
                'errors' => [
                    'namaCategory' => 'Kategori ' . $category . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else{
            $data = MasterCategoryModel::masterKategori('Insert', '', $category, '', $state);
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
    public function edit(string $idKategori)
    {
        $state = "select";
        $data = MasterCategoryModel::masterKategori('GetDataById', $idKategori, '', '', $state);
        return view('Menu.Master.Category.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $idKategori)
    {
        $state = "update";
        $category = strtoupper($request->namaCategory);
        $data = MasterCategoryModel::masterKategori("Update", $idKategori, $category, '', $state);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $idKategori)
    {
        $state = "delete";
        $data = MasterCategoryModel::masterKategori("Delete", $idKategori, '', '', $state);
        return redirect()->back();
    }
}
