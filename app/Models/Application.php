<?php

namespace App\Models;
use App\Enum\ApplicationStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Application extends Model
{
    use HasFactory;

protected $fillable = [
    'program_id', 'reference_no', 'first_name', 'middle_name', 'last_name',
    'birth_date', 'sex', 'contact_number', 'address',
    'last_school_attended', 'general_average',
    'submitted_at', 'reviewed_at', 'reviewed_by'
];

public function casts(): array
{
    return [
        'birth_date' => 'date',
        'general_average' => 'decimal:2',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'status' => ApplicationStatus::class,
    ];
}

public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class)->withTrashed();
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isDraft(): bool
    {
        return $this->status === ApplicationStatus::Draft;
    }

    public function markSubmitted(): void
    {
        $this->status = ApplicationStatus::Submitted;
        $this->submitted_at = now();
        $this->save();
    }

    public function markReviewed( ApplicationStatus $status, ?string $remarks, User $reviewer): void {
        $this->status = $status;
        $this->remarks = $remarks;
        $this->reviewed_at = now();
        $this->reviewed_by = $reviewer->id;
        $this->save();
    }



    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class);
    }
}
