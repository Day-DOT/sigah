<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class puesto extends Model
{
    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }
    use hasFactory;
}
