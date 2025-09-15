<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    public function penumpang()
    {
        return $this->belongsTo(Penumpang::class);
    }

    public function tiket()
    {
        return $this->belongsTo(Tiket::class);
    }
}
