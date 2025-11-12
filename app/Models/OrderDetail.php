<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class OrderDetail extends Model
{
    protected $table = 'order_details';

    // If you want mass assignment for other fields
    protected $fillable = ['order_id', 'product_name', 'quantity', 'price'];

    /**
     * Insert order detail using stored procedure
     */
    public static function insertViaProcedure($orderId, $productName, $quantity, $price)
    {
        // Call the stored procedure
        DB::statement('CALL insert_order_detail(?, ?, ?, ?)', [
            $orderId,
            $productName,
            $quantity,
            $price
        ]);
    }
}
