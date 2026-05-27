<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permiso extends Model
{
    public function empleados()
    {
        return $this->belongsToMany(Empleado::class, 'empleado_permiso');
    }
    public function areas()
    {
        return $this->belongsToMany(Area::class, 'area_permiso');
    }
    use hasFactory;
}
