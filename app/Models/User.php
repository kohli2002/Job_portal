<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
        'phone', 'category', 'resume', 'skills',
        'bio', 'avatar', 'location', 'linkedin', 'portfolio',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // ─── Role helpers ─────────────────────────────────────────────────────────
    public function isCandidate(): bool { return $this->role === 'candidate'; }
    public function isCompany(): bool   { return $this->role === 'company'; }
    public function isAdmin(): bool     { return $this->role === 'admin'; }

    // ─── Relationships ────────────────────────────────────────────────────────
    public function company()
    {
        return $this->hasOne(\App\Models\Company::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function savedJobs()
    {
        return $this->belongsToMany(Job::class, 'saved_jobs')->withTimestamps();
    }

    // ─── Profile Completion ───────────────────────────────────────────────────
    /**
     * Returns integer 0-100 representing profile completeness.
     * Fields checked: name, email, phone, category, resume, skills
     * Each field is worth an equal share (currently 6 fields → ~16.67% each).
     */
    public function profileCompletion(): int
    {
        $fields = [
            'name'     => $this->name,
            'email'    => $this->email,
            'phone'    => $this->phone,
            'category' => $this->category,
            'resume'   => $this->resume,
            'skills'   => $this->skills,
        ];

        $filled = collect($fields)->filter(fn($v) => ! empty($v))->count();

        return (int) round(($filled / count($fields)) * 100);
    }

    /**
     * Returns an array of missing profile fields as human-readable strings.
     */
    public function missingProfileFields(): array
    {
        $map = [
            'name'     => 'Add your full name',
            'phone'    => 'Add a phone number',
            'category' => 'Select your job category',
            'resume'   => 'Upload your resume / CV',
            'skills'   => 'Add your key skills',
        ];

        return collect($map)
            ->filter(fn($label, $field) => empty($this->{$field}))
            ->values()
            ->all();
    }
}
