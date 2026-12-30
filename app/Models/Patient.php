<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use Auditable, SoftDeletes;

    public $timestamps = false;
    protected $primaryKey = 'patient_id';
    protected $fillable = ['first_name', 'last_name', 'date_of_birth', 'gender', 'phone', 'photo_path'];
    protected $casts = ['date_of_birth' => 'date'];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id', 'patient_id');
    }
}
