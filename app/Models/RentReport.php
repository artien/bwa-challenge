<?php

namespace App\Models;

use App\Enums\ReportStatus;
use App\Support\Format;
use Database\Factories\RentReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['property_id', 'user_id', 'period_month', 'occupied_units', 'rent_collected', 'rent_outstanding', 'status', 'notes'])]
class RentReport extends Model
{
    /** @use HasFactory<RentReportFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Property, $this>
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Admin yang pertama kali mencatat laporan.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Staf melihat semua laporan. Pemilik hanya melihat laporan final propertinya.
     *
     * @param  Builder<RentReport>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->when($user->isOwner(), fn (Builder $query) => $query
            ->where('status', ReportStatus::Final)
            ->whereRelation('property', 'owner_id', $user->id));
    }

    public function isDraft(): bool
    {
        return $this->status === ReportStatus::Draft;
    }

    public function monthLabel(): string
    {
        return Format::month($this->period_month);
    }

    public function occupancyPercent(): int
    {
        return Format::percent($this->occupied_units, $this->property->total_units);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'property_id' => 'integer',
            'occupied_units' => 'integer',
            'rent_collected' => 'integer',
            'rent_outstanding' => 'integer',
            'status' => ReportStatus::class,
        ];
    }
}
