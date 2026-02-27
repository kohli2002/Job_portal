<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'company_name', 'industry', 'size',
        'founded_year', 'website', 'description', 'logo',
        'location', 'status',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    /**
     * All applications across every job this company owns.
     */
    public function applications(): HasManyThrough
    {
        return $this->hasManyThrough(Application::class, Job::class);
    }

    // ─── Accessors ────────────────────────────────────────────────────────────
    public function getActiveJobsCountAttribute(): int
    {
        return $this->jobs()->where('status', 'open')->count();
    }

    public function getTotalApplicationsCountAttribute(): int
    {
        return $this->applications()->count();
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }
}
