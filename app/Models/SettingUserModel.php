<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SettingUserModel extends Model
{
    use HasFactory;
    public static function masterUser($statusProses, $userId, $userName, $password, $fullName, $email, $createAt, $lastLogin, $phoneNumber, $address, $isActive, $role, $state)
    {
        $x = DB::$state('EXEC masterUser ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?', [$statusProses, $userId, $userName, $password, $fullName, $email, $createAt, $lastLogin, $phoneNumber, $address, $isActive, $role]);
        return $x;
    }
}
