<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
        'gender',
        'date_of_birth',
        'address',
        'phone',
        'patient_id',
        'assigned_doctor_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
    ];

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            if (($user->type ?? null) === 'patient' && empty($user->patient_id)) {
                $user->patient_id = app(\App\Services\PatientIdGenerator::class)->generate();
            }
        });
    }

    /**
     * Doctor has many assigned patients
     */
    public function assignedPatients(): HasMany
    {
        return $this->hasMany(User::class, 'assigned_doctor_id')->where('type', 'patient');
    }

    /**
     * Patient belongs to a doctor
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_doctor_id');
    }

    public function medical_records(): HasMany
    {
        return $this->hasMany(\App\Models\MedicalRecord::class, 'patient_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(\App\Models\Prescription::class, 'patient_id');
    }

    public function createdMedicalRecords(): HasMany
    {
        return $this->hasMany(\App\Models\MedicalRecord::class, 'doctor_id');
    }
    public function isPatient(){
        return $this->type == 'patient';
    }
}
