<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
        'role',
        'profile_photo',
        'date_of_birth',
        'blood_group',
        'insurance_info',
        'latitude',
        'longitude',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'date_of_birth'     => 'date',
            'latitude'          => 'float',
            'longitude'         => 'float',
        ];
    }

    public function getNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function isRole(string $role): bool
    {
        return $this->role === $role;
    }

    // Patient relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function providedAppointments()
    {
        return $this->hasMany(Appointment::class, 'provider_id');
    }

    public function savedAddresses()
    {
        return $this->hasMany(SavedAddress::class, 'user_id');
    }

    public function serviceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'requester_id');
    }

    public function assignedServiceRequests()
    {
        return $this->hasMany(ServiceRequest::class, 'provider_id');
    }

    public function labBookings()
    {
        return $this->hasMany(LabBooking::class, 'patient_id');
    }

    public function medicineRequests()
    {
        return $this->hasMany(MedicineRequest::class, 'patient_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'patient_id');
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class, 'user_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'reviewer_id');
    }

    // Provider profiles
    public function doctorProfile()
    {
        return $this->hasOne(Doctor::class, 'user_id');
    }

    public function nurseProfile()
    {
        return $this->hasOne(Nurse::class, 'user_id');
    }

    public function therapistProfile()
    {
        return $this->hasOne(Therapist::class, 'user_id');
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class, 'patient_id');
    }
}
