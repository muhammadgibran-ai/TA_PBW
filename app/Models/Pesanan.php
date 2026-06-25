<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    public $timestamps = false;

    protected $fillable = [
        'id_user', 'id_customer', 'id_nota', 'tanggal_pesanan',
        'status', 'catatan', 'bukti_pembayaran', 'admin_hidden', 'total',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_customer');
    }

    public function nota()
    {
        return $this->belongsTo(Nota::class, 'id_nota', 'id_nota');
    }

    public function details()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public static function cancelExpiredOrders()
    {
        $expiredOrders = self::where('status', 'Menunggu Pembayaran')
            ->where('tanggal_pesanan', '<', now()->subMinutes(15))
            ->get();

        foreach ($expiredOrders as $pesanan) {
            \Illuminate\Support\Facades\DB::transaction(function () use ($pesanan) {
                $pesanan->update(['status' => 'Dibatalkan']);
                
                foreach ($pesanan->details as $detail) {
                    if ($detail->barang) {
                        $detail->barang->increment('stok_barang', $detail->banyaknya);
                    }
                }
            });
        }
    }
}

