<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CongTy extends Model
{
    protected $table = 'tochuc___cong_ty';

    protected $fillable = [
        'ten_cong_ty',
        'ten_viet_tat',
    ];
}
