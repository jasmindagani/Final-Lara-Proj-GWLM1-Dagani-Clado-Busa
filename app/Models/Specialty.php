<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    use Auditable;

    public $timestamps = false;
    protected $primaryKey = 'specialty_id';
    protected $fillable = ['name'];

    public function doctors()
    {
        return $this->hasMany(Doctor::class, 'specialty_id', 'specialty_id');
    }
}
