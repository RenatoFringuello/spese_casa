<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Spesa extends Model
{
    protected $table = 'spese';
    protected $primaryKey = 'id_spese';
    protected $fillable = ['id_articoli', 'id_users', 'id_gruppi_users', 'num_quantita', 'imp_prezzo', 'data_riferimento'];

    public function articolo() {
        return $this->belongsTo(Articolo::class);
    }
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function gruppo() {
        return $this->belongsTo(GruppoUser::class);
    }
}
