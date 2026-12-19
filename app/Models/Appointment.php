<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointment';

    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';
    public $timestamps = true;

    protected $fillable = [
        'companyId','companyyearId','branchId','leadId','registrationNo','visitDate','visitTime',
        'appointmentDateTime','complaint','createdBy','createdType','delete'
    ];

    protected $casts = [
        'delete' => 'boolean',
    ];

    public function complaints()
    {
        return $this->hasMany(AppointmentComplaint::class, 'appointmentId');
    }
    
}
