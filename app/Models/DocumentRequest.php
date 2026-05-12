<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    protected $fillable = ['user_id', 'document_type', 'status', 'paypal_order_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}