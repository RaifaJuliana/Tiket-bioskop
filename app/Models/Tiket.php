<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tikets';
    protected $fillable = [
        'nama', 'email', 'nomor_telepon', 'nomor_tiket', 'sudah_checkin'
    ];
    //
}
