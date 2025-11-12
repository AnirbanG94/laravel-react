<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Support\Facades\DB;

class Orders extends Model
{
    //order_master

    use HasFactory;

    protected $table = 'order_master';

    protected $fillable = ['order_date', 'order_amount'];

    public static function getTotalAmountPerDay()
    {
        return self::select(
            'order_date',
            DB::raw('SUM(order_amount) as total_amount')
        )
            ->groupBy('order_date')
            ->orderBy('order_date', 'desc')
            ->get();
    }
}
