<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id_barang', 'nama_barang', 'stok_barang', 'satuan', 'harga_beli', 'harga_satuan', 'gambar_barang', 'is_hidden',
    ];

    protected $casts = [
        'is_hidden' => 'boolean',
    ];

    public function detailNota()
    {
        return $this->hasMany(DetailNota::class, 'id_barang', 'id_barang');
    }

    public function detailFaktur()
    {
        return $this->hasMany(DetailFaktur::class, 'id_barang', 'id_barang');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_barang', 'id_barang');
    }
}
