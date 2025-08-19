<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\AuthModel;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

    class AuthController extends Controller
{
    public function index()
    {
        return view('Auth.Login');
    }

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');
        $role = 'user'; // Hardcoded role

        // Call stored procedure for login
        $result = AuthModel::masterUser('Login', '', $username, $password, '', '', '', '', '', '', 1, '', 'select');
        if (!empty($result) && count($result) > 0) {
            $isActive = $result[0]->isActive ;
            if($isActive == 0){
                return redirect()->back()->with('message', 'User Was InActive!!!')->with('message_type','error');
            }else{
                // $user = $result[0]; // Get the first result if there are multiple results
                foreach ($result as $user)


                // Check if user role matches
                // if ($user->role !== $role) {
                //     return redirect()->back()->with('message', 'Invalid role');
                // }

                // Create a new session
                // Session::put('authData', [
                //     'username' => $user->username,
                //     'role'     => $user->role ?? 'default_role',
                // ]);
                $request->session()->put('authData', [
                    "username" =>  $user->username,
                    "role"     =>  $role,
                    "tipeUser" =>  $user->tipeUser,
                    // "password" => $request->password,
                    //  "kodeToko" => $x->kodeToko,
                    //  "menuUser" => $menu,
                    //  "idGroup" => $x->idGroup,

                ]);
                // Retrieve user data from session
                //  $user = Session::get('authData', []);

                //  // Pass it to the view
                // return view('Main', compact('user'));
                // dd($user);

                // Debug session data
                // /Log::debug('Session data after login:', Session::all());
                Log::debug('Session data after login:', Session::all());

                // Redirect to dashboard
                if($user->tipeUser == "Owner"){
                    return redirect()->route('dashboard')->with('message', 'Login Success!!');
                }else if($user->tipeUser == "Administrator"){
                    return redirect()->route('settingUsers')->with('message', 'Login Success!!');
                }else if($user->tipeUser == "Administrator"){
                    return redirect()->route('settingUsers')->with('message', 'Login Success!!');
                }
            }
        } else {
            // Login failed
            return redirect()->back()->with('message', 'Invalid username or password')->with('message_type','error');
        }
    }

    public function logout(Request $request)
    {
        // Clear the session data
        Session::forget('authData');

        // Optionally, invalidate the session completely
        // Session::flush();

        // Redirect to the login page
        return redirect()->route('login');
    }


    // public function login(Request $request)
    // {
    //     // Validasi input
    //     $request->validate([
    //         'username' => 'required|string',
    //         'password' => 'required|string',
    //     ]);

    //     $username = $request->input('username');
    //     $password = $request->input('password');
    //     $role = 'user'; // Hardcoded role

    //     // Call stored procedure for login
    //     $result = AuthModel::masterUser('Login', '', $username, $password, '', '', '', '', '', '', 1, $role, 'select');
    //     // dd($result);

    //     if (!empty($result) && count($result) > 0) {
    //         // Assuming the result contains user data
    //         $user = $result[0]; // Get the first result if there are multiple results

    //         // Create a new session
    //         Session::put('authData', [
    //             'username' => $user->username,
    //             'role'     => $user->role,
    //             // You can add other fields if needed
    //         ]);

    //         // Redirect to dashboard or any other route
    //         return redirect()->route('dashboard'); // Ganti dengan route tujuan Anda
    //     } else {
    //         // Login failed
    //         return redirect()->back()->with('message', 'Invalid username or password');
    //     }
    // }

    public function indexRegister(){
        return view('Auth.Register');
    }

    public function storeRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|regex:/^\S*$/u', // Cek keunikan username di tabel users
            'password' => 'required|min:3',
            'full_name' => 'required|string',
            'email' => 'required|email|regex:/^\S*$/u|unique:users,email',
            'phone_number' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            // Cek jika username sudah ada dan validasi gagal
            if ($validator->errors()->has('username')) {
                return redirect()->back()->withErrors($validator)->withInput()->with('message', 'invalid format.')->with('message_type', 'error');
            }
            if ($validator->errors()->has('email')) {
                return redirect()->back()->withErrors($validator)->withInput()->with('message', 'Email already taken.')->with('message_type', 'error');
            }
        }
        $existingUser = AuthModel::masterUser('Check', '', $request->username, '', '', '', '', '', '', '', 1, '', 'select');

        if (count($existingUser)!=0) {
            return redirect()->back()->withInput()->with('message', 'Username already taken.')->with('message_type', 'error');
        }

        // return redirect()->back()->withErrors($validator)->withInput();
        // dd($existingUser);

        $state = 'insert';
        $role = 'user';
        $data = AuthModel::masterUser('Register', '', $request->username, $request->password, $request->full_name, $request->email, '', '', $request->phone_number, $request->address, 1, $role, $state);

        // Set pesan sukses di session
        return redirect('/login')->with('message', 'Registration successful!')->with('message_type', 'success');
    }
}
