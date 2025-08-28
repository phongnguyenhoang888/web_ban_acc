<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
 
    use HasFactory;
  protected $table = 'lich_su_mua'; // <-- sửa ở đây
    // Các cột có thể gán hàng loạt
    protected $fillable = [
        'user_id',
        'product_id',
         'account_name',
        'payment_method',
        'price',
        'account_password',
    ];
    //
     // Nếu muốn, bạn có thể định nghĩa quan hệ:
    /*
    public function user() {
        return $this->belongsTo(User::class);
    }
*/
    public function product() {
        return $this->belongsTo(Product::class);
    }
    
}
