<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','cust','telp','alamat'];

    public function member()
    {
        return $this->hasOne(Member::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
