<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable {
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
    const ROLES = ['bph' => 'BPH Inti', 'staf' => 'Staf'];
    function roleLabel() { return self::ROLES[$this->role] ?? $this->role; }
}
