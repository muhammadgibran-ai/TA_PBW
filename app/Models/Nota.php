<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nota extends Model
{
    protected $table = 'nota';
    protected $primaryKey = 'id_nota';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_nota', 'tanggal_nota', 'total', 'id_petugas', 'id_customer'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'id_petugas', 'id_petugas');
    }

    public function details()
    {
        return $this->hasMany(DetailNota::class, 'id_nota', 'id_nota');
    }

    public function recalculateTotal()
    {
        $this->total = $this->details()->sum('jumlah');
        $this->save();
    }
}
