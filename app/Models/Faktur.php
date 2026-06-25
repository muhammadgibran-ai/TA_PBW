<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faktur extends Model
{
    protected $table = 'faktur';
    protected $primaryKey = 'id_faktur';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_faktur', 'no_faktur', 'tanggal_faktur', 'total', 'id_supplier', 'id_petugas'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function details()
    {
        return $this->hasMany(DetailFaktur::class, 'id_faktur', 'id_faktur');
    }

    public function recalculateTotal()
    {
        $this->total = $this->details()->sum('jumlah');
        $this->save();
    }
}
