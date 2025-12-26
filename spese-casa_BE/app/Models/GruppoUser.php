<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GruppoUser extends Model
{
    protected $table = 'gruppi_users';
    protected $primaryKey = 'id_gruppi_users';
    protected $fillable = ['id_gruppi', 'id_users'];

    public function gruppo() {
        return $this->belongsTo(Gruppo::class, 'id_gruppi', 'id_gruppi');
    }
    public function user() {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}
