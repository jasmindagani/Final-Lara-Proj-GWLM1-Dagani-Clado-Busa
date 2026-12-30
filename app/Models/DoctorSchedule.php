<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    use Auditable;

    public const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

    public $timestamps = false;
    protected $primaryKey = 'schedule_id';
    protected $fillable = ['doctor_id', 'day_of_week', 'start_time', 'end_time'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'doctor_id');
    }

    public function getLabelAttribute(): string
    {
        return self::DAYS[$this->day_of_week].' '.substr($this->start_time, 0, 5).'-'.substr($this->end_time, 0, 5);
    }
}
