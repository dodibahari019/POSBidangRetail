<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SettingUserModel;
use Yajra\DataTables\Facades\DataTables;

class SettingUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        return view('Menu.Setting.User.index', compact('username', 'tipeUser'));
    }

    public function viewDataTable(){
        return view('Menu.Setting.User.table');
    }

    public function settingUserDataTable(){
        $data = SettingUserModel::masterUser('GetDataAll', '', '', '', '', '', '', '', '', '', 1, '', 'select');
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/seting user/edit/'.$dt->userId.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/setting-user/delete/'.$dt->userId.'" method="post">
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
        return view('Menu.Setting.User.table');
    }
    public function isidataTableView(Request $request)
    {
        $data = SettingUserModel::masterUser('GetDataBySearch', '', $request->userName, '', '', '', '', '', '', '', 1, '', 'select');
        return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('action', function ($dt) {
                $edit = '<button type="button" action="/seting user/edit/'.$dt->userId.'" style="width:40px; height:40px; margin-right: 4px;" class="btn bg-gradient-warning modal-crud" id="data-edit-form-btn" title="Data | Edit Form"><i class="nav-icon fas fa-edit"></i></button>';
                $edit = $edit .
                '<form class="d-inline my-0" id="DestroyOfFormId" action="/setting-user/delete/'.$dt->userId.'" method="post">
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
        $listOfTipeUser = SettingUserModel::masterUser('GetUsers', '', '', '', '', '', '', '', '', '', 1, '', 'select');
        return view('Menu.Setting.User.create', compact('listOfTipeUser'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $state = 'insert';
        $request->validate([
            'userName' => 'required',
        ]);

        $dataCheck = SettingUserModel::masterUser('Check', '', $request->userName, '', '', '', '', '', '', '', 0, '', 'select');
        if(count($dataCheck) != 0){
            return response()->json([
                'errors' => [
                    'userName' => 'Username ' . $request->userName . ' telah digunakan, silahkan ganti yang lain.'
                ]
            ], 422);
        }else{
            $data = SettingUserModel::masterUser('Register', '', $request->userName, $request->password, $request->fullName, $request->email, '', '', $request->phoneNumber, $request->address, $request->status, $request->jabatan, $state);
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
    public function edit(string $userId)
    {
        $state = 'select';
        $listOfTipeUser = SettingUserModel::masterUser('GetUsers', '', '', '', '', '', '', '', '', '', 1, '', 'select');
        $data = SettingUserModel::masterUser('GetDataById', $userId, '', '', '', '', '', '', '', '', 1, '', $state);
        return view('Menu.Setting.User.edit', compact('data', 'listOfTipeUser'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $userId)
    {
        $state = 'update';
        $data = SettingUserModel::masterUser('UpdateData', $userId, $request->userName, $request->password, $request->fullName, $request->email, '', '', $request->phoneNumber, $request->address, $request->status, $request->jabatan, $state);
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $userId)
    {
        $sp = 'Delete';
        $state = 'delete';
        $data = SettingUserModel::masterUser('DeleteData', $userId, '', '', '', '', '', '', '', '', 1,'','delete');
        return redirect()->back();
    }
}
