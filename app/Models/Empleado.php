<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Empleado extends Model
{   
    public function permisos()
    {
        return $this->belongsToMany(Permiso::class, 'empleado_permiso');
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
    public function puesto()
    {
        return $this->belongsTo(Puesto::class);
    }

    use hasFactory;
    
}
