<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable; // برای احراز هویت الزامی است
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class userprofile extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $table = 'userprofiles'; // اطمینان از نام جدول

protected $fillable = [
    'UserCode',
    'username',
    'password',
    'phone', 
    'address',
    'email',
    'image_url',
];
    protected $hidden = [
        'password', // جلوگیری از نمایش پسورد در پاسخ‌های API
    ];

    protected $casts = [
        'password' => 'hashed', // لاراول به صورت خودکار فیلد را هش می‌کند
    ];
}
