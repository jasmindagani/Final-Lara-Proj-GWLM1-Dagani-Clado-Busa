<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use Auditable, SoftDeletes;

    public $timestamps = false;
    protected $primaryKey = 'medical_record_id';
    protected $fillable = ['appointment_id', 'author_doctor_id', 'diagnosis', 'treatment', 'notes'];

    public function appointment()
    {
        return $this->belongsTo(Appointment::class, 'appointment_id', 'appointment_id');
    }

    public function author()
    {
        return $this->belongsTo(Doctor::class, 'author_doctor_id', 'doctor_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'medical_record_id', 'medical_record_id');
    }
}
