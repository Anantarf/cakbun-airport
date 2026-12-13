<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $logo
 * @property string|null $routes
 * @property bool $is_active
 * @property int $sort_order
 * @property-read string|null $logo_url
 */
class Airline extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'routes',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Airline $airline): void {
            if (empty($airline->slug) && filled($airline->name)) {
                $airline->slug = Str::slug($airline->name);
            } elseif (filled($airline->slug)) {
                $airline->slug = Str::slug($airline->slug);
            }
        });

        static::updating(function (Airline $airline): void {
            $oldLogo = $airline->getOriginal('logo');
            if ($airline->isDirty('logo') && $oldLogo && ! static::isStaticPath($oldLogo)) {
                MediaStorage::disk()->delete($oldLogo);
            }
        });

        static::deleted(function (Airline $airline): void {
            if ($airline->logo && ! static::isStaticPath($airline->logo)) {
                MediaStorage::disk()->delete($airline->logo);
            }
        });
    }

    public static function isStaticPath(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        return str_starts_with($path, 'images/') || str_contains($path, 'legacy');
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->logo) {
                    return null;
                }

                if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
                    return $this->logo;
                }

                if (str_starts_with($this->logo, 'images/')) {
                    return asset($this->logo);
                }

                return MediaStorage::disk()->url($this->logo);
            }
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
