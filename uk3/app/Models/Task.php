<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Task extends Model {
    protected $guarded = [];
    protected $casts = ['start_date' => 'date', 'due_date' => 'date'];
    const STATUS = ['todo' => 'To Do', 'progress' => 'In Progress', 'done' => 'Completed'];
    function pic() { return $this->belongsTo(User::class, 'pic_id'); }
}
