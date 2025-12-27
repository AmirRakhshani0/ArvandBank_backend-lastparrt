<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class loans extends Model
{
    use HasFactory;
    protected $fillable = [
        'UserId',
        'LoneType',
        'TotalAmount',
        'PaidAmount',
        'DueDate',
        'RemainingInstallments',
        'ProgressPercent',
        'CreateAt',
        'UpdateAt',
    ];
}
