<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasok extends Model
{
    use HasFactory;

    protected $table = 'pemasok';
    protected $fillable = ['nama', 'asal_daerah', 'no_telp'];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'pemasok_id');
    }
}
