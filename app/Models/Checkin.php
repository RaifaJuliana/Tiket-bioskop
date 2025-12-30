<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checkin extends Model
{
    protected $table = 'checkins';
    protected $fillable = [
        'tiket_id', 'pengguna_id', 'waktu_checkin'
    ];
    //
}
