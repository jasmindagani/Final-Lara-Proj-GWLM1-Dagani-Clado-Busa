<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use Auditable;

    public const STATUSES = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
    public const ACTIVE = ['Pending', 'Confirmed']; // still going to happen
    public const PURPOSES = ['Consultation', 'Follow-up check-up', 'Laboratory results review', 'Vaccination', 'Other'];

    public $timestamps = false;
    protected $primaryKey = 'appointment_id';
    protected $fillable = ['patient_id', 'doctor_id', 'scheduled_at', 'status', 'purpose'];
    protected $casts = ['scheduled_at' => 'datetime'];

    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'patient_id')->withTrashed();
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'appointment_id', 'appointment_id');
    }
}
