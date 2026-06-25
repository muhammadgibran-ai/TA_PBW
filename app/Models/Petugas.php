<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Petugas extends Model
{
    protected $table = 'petugas';
    protected $primaryKey = 'id_petugas';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_petugas', 'nama_petugas'];

    public function nota()
    {
        return $this->hasMany(Nota::class, 'id_petugas', 'id_petugas');
    }
}
