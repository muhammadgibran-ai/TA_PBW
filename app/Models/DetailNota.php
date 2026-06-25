<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailNota extends Model
{
    protected $table = 'detail_nota';
    public $timestamps = false;

    protected $fillable = ['id_nota', 'id_barang', 'jumlah', 'banyaknya'];

    public function nota()
    {
        return $this->belongsTo(Nota::class, 'id_nota', 'id_nota');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }
}
