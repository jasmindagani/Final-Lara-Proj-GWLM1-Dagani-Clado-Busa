<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Prescription extends Model
{
    use Auditable, SoftDeletes;

    public $timestamps = false;
    protected $primaryKey = 'prescription_id';
    protected $fillable = ['medical_record_id', 'medication_name', 'dosage', 'instructions'];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class, 'medical_record_id', 'medical_record_id');
    }
}
