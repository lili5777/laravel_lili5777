<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pasien extends Model
{
    use HasFactory;
    protected $fillable = ['nama_pasien', 'alamat', 'no_telp', 'rumah_sakit_id'];

    public function rumahSakit()
    {
        return $this->belongsTo(rumah_sakit::class);
    }
}
