<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\SettingUserModel;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $username = session('authData')['username'];
        $tipeUser = session('authData')['tipeUser'];
        $data = SettingUserModel::masterUser('GetDataByUsername', '', $username, '', '', '', '', '', '', '', 1, '', 'select');
        if (count($data) != 0) {
            $email = $data[0]->email;
            $full_name = $data[0]->full_name;
            $address = $data[0]->address;
            $phone_number = $data[0]->phone_number;
        } else {
            $email = '';
            $full_name = '';
            $address = '';
            $phone_number = '';
        }
        return view('Menu.Profile', compact('username', 'tipeUser', 'data', 'email', 'full_name', 'address', 'phone_number'));
    }
}
