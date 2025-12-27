<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bankcard extends Model
{
    use HasFactory;
    protected $fillable =[
      'UserId',
      'CardNumber',
      'Balance',
    ];
}
