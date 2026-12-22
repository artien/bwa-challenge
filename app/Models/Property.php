<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['owner_id', 'name', 'city', 'total_units'])]
class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    /**
     * @return HasMany<RentReport, $this>
     */
    public function rentReports(): HasMany
    {
        return $this->hasMany(RentReport::class);
    }

    /**
     * Pemilik hanya melihat propertinya sendiri; staf melihat semuanya.
     *
     * @param  Builder<Property>  $query
     */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->when($user->isOwner(), fn (Builder $query) => $query->where('owner_id', $user->id));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['owner_id' => 'integer', 'total_units' => 'integer'];
    }
}
