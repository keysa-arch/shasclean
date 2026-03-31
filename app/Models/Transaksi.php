<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis'; 
    protected $fillable = ['customer_id','service_id','berat','total_bayar','status','tanggal',
    ];

    // RELASI KE CUSTOMER
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // RELASI KE SERVICE
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
