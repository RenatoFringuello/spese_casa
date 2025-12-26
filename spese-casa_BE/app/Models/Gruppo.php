<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gruppo extends Model
{
    protected $table = 'gruppi';
    protected $primaryKey = 'id_gruppi';
    protected $fillable = ['den_gruppo'];

    public function countUsers() {
        $users = $this->users()->count();
        return $users;
    }
    public function createdAt(bool $flag_time=false) {
        return ($flag_time) ?$this?->created_at :$this?->created_at?->format('d/m/Y');
    }

    // relations
    public function users() {
        return $this->belongsToMany(User::class, 'gruppi_users', 'id_gruppi', 'id_users');
    }
}
