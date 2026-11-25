<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
    const ROLES = ['operasional' => 'Operasional', 'menengah' => 'Menengah', 'bph' => 'BPH Inti'];
    function roleLabel() { return self::ROLES[$this->role] ?? $this->role; }
}
