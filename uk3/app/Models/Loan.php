<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model {
    protected $guarded = [];
    protected $casts = ['borrowed_at' => 'datetime', 'returned_at' => 'datetime', 'planned_return_date' => 'date'];
    function item() { return $this->belongsTo(Item::class); }
    function user() { return $this->belongsTo(User::class); }
    function finisher() { return $this->belongsTo(User::class, 'returned_by'); }
}
