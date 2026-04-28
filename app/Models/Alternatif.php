<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternatif extends Model
{
    use HasFactory;

    protected $table = 'alternatif';
    protected $fillable = ['kode_alternatif', 'nama_alternatif'];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function hasil()
    {
        return $this->hasOne(Hasil::class);
    }
}
