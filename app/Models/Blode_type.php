<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blode_type extends Model
{
    protected $fillable = ['name'];

    //relacion uno a muchos
    public function plantillas()
    {
        return $this->hasMany(Plantilla::class);
    }
}
