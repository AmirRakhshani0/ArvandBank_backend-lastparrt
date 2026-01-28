<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bankcard extends Model
{
    use HasFactory;

    protected $table = 'bankcards';

    // فیلد user_id حتماً باید اینجا باشد تا اجازه ذخیره داده شود
    protected $fillable = [
        'number', 
        'balance', 
        'bank', 
        'color', 
        'cvv2', 
        'expiry', 
        'user_id'
    ];

    // رابطه با کاربر (اختیاری اما مفید)
    public function user()
    {
        return $this->belongsTo(Userprofile::class, 'user_id');
    }
}