<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PaymentReceipt extends Model {
    protected $fillable = ['studentadmit_id','receipt_no','batch','course','amount','payment_date','payment_method','reference','notes','created_by'];
    public function student(){ return $this->belongsTo(Studentadmit::class, 'studentadmit_id'); }
}
