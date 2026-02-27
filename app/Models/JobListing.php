<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JobListing extends Model
{
    protected $table = 'job_listings';

    protected $fillable = [
        'company_id','title','description','requirements','benefits',
        'category','type','location','experience','skills',
        'salary_min','salary_max','vacancies','deadline','status',
    ];

    protected $casts = [
        'salary_min' => 'integer',
        'salary_max' => 'integer',
        'vacancies'  => 'integer',
        'deadline'   => 'date',
    ];

    // Relationships
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'saved_jobs')->withTimestamps();
    }

    // Accessor
    public function getSalaryRangeAttribute(): string
    {
        if ($this->salary_min && $this->salary_max) {
            return '$'.number_format($this->salary_min/1000).'K – $'
                 .number_format($this->salary_max/1000).'K';
        }
        return 'Competitive';
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status','open');
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title','like',"%{$term}%")
              ->orWhere('description','like',"%{$term}%")
              ->orWhere('skills','like',"%{$term}%");
        });
    }

    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id',$companyId);
    }
}