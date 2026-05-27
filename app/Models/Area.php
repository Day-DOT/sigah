<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'area_permiso');
    }

        use hasFactory;
}
