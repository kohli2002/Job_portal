<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_id',
        'user_id',
        'cover_letter',
        'resume',
        'status',
        'company_notes',
    ];

    // ─── Status constants ─────────────────────────────────────────────────────
    const STATUS_PENDING     = 'pending';
    const STATUS_SHORTLISTED = 'shortlisted';
    const STATUS_INTERVIEWED = 'interviewed';
    const STATUS_HIRED       = 'hired';
    const STATUS_REJECTED    = 'rejected';

    public static array $statuses = [
        self::STATUS_PENDING     => 'Pending',
        self::STATUS_SHORTLISTED => 'Shortlisted',
        self::STATUS_INTERVIEWED => 'Interviewed',
        self::STATUS_HIRED       => 'Hired',
        self::STATUS_REJECTED    => 'Rejected',
    ];

    // ─── CSS badge classes per status ────────────────────────────────────────
    public static array $statusBadge = [
        'pending'     => 'badge-pending',
        'shortlisted' => 'badge-shortlisted',
        'interviewed' => 'badge-interviewed',
        'hired'       => 'badge-approved',
        'rejected'    => 'badge-closed',
    ];

    // ─── Relationships ────────────────────────────────────────────────────────
    public function job(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function candidate(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────
    public function getBadgeClassAttribute(): string
    {
        return self::$statusBadge[$this->status] ?? 'badge-pending';
    }

    public function getStatusLabelAttribute(): string
    {
        return self::$statuses[$this->status] ?? ucfirst($this->status);
    }

    public function hasResume(): bool
    {
        return ! empty($this->resume);
    }

    // ─── Scopes ───────────────────────────────────────────────────────────────
    public function scopeForCompany($query, int $companyId)
    {
        return $query->whereHas('job', fn($q) => $q->where('company_id', $companyId));
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
