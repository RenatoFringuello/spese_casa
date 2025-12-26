<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\ArticoloController;

class Articolo extends Model
{
    protected $table = 'articoli';
    protected $primaryKey = 'id_articoli';
    protected $fillable = ['den_articolo', 'den_brand', 'num_capacita', 'cod_unita'];
    
    // computed
    public function createdAt(bool $flag_time=false) {
        return ($flag_time) ?$this?->created_at :$this?->created_at?->format('d/m/Y');
    }

    // relations
    public function spese() {
        return $this->hasMany(Spesa::class);
    }
}
