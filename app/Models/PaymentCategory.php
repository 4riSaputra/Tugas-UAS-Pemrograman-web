<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentCategory extends Model
{
    use HasFactory;

    // Tambahkan 'price' ke dalam sini
    protected $fillable = [
        'name',
        'price',
    ];

    // Relasi ke transaksi (biarkan jika sudah ada)
    public function cashTransactions()
    {
        return $this->hasMany(CashTransaction::class, 'payment_category_id');
    }
}
