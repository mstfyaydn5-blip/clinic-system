<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'appointment_date',
        'appointment_time',
        'reason',
        'status',
        'notes',
    ];

    /**
     * Patient
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Medical record (one appointment = one record)
     */
    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class)->withDefault();
    }

    /**
     * Payment (optional)
     */
    public function payment()
    {
        return $this->hasOne(Payment::class)->withDefault();
    }
}