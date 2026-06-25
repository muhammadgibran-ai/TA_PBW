<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customer';
    protected $primaryKey = 'id_customer';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_customer', 'nama_customer'];

    public function nota()
    {
        return $this->hasMany(Nota::class, 'id_customer', 'id_customer');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_customer', 'id_customer');
    }
}
