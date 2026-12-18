<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FrontendPrice extends Model
{
    use HasFactory, \App\Models\Traits\BelongsToGarage;

    protected $fillable = ['tenant_id', 'name', 'min_price', 'max_price', 'body_type_ids', 'active', 'notes'];

    protected function casts(): array {
        return [
            'min_price' => 'decimal:2',
            'max_price' => 'decimal:2',
            'body_type_ids' => 'array',
            'active' => 'boolean',
        ];
    }

    public static function rules($id = null): array {
        return [
            'name' => ['required', 'string', 'max:255'],
            'min_price' => ['required', 'numeric'],
            'max_price' => ['required', 'numeric'],
            'body_type_ids' => ['nullable', 'array'],
            'active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ];
    }

    public static function sortable(): array {
        return ['id', 'name', 'min_price', 'max_price', 'active'];
    }

    public function getBodyTypesListAttribute(): array
    {
        if (empty($this->body_type_ids)) return [];
        return BodyType::whereIn('id', $this->body_type_ids)->get()->pluck('name', 'id')->toArray();
    }

    public function getResolvedNameAttribute(): string
    {
        $name = strtolower($this->name ?? '');

        if (str_contains($name, 'piccola') || str_contains($name, 'vog') || str_contains($name, 'small') || str_contains($name, 'hatchback')) {
            return __('front.small_car_title');
        }
        if (str_contains($name, 'media') || str_contains($name, 'mesm') || str_contains($name, 'medium') || str_contains($name, 'sedan')) {
            return __('front.medium_car_title');
        }
        if (str_contains($name, 'grande') || str_contains($name, 'madh') || str_contains($name, 'large') || str_contains($name, 'suv')) {
            return __('front.large_car_title');
        }

        return (string) $this->name;
    }

    public function getResolvedNotesAttribute(): string
    {
        $name = strtolower($this->name ?? '');

        if (str_contains($name, 'piccola') || str_contains($name, 'vog') || str_contains($name, 'small') || str_contains($name, 'hatchback')) {
            return __('front.small_car_desc');
        }
        if (str_contains($name, 'media') || str_contains($name, 'mesm') || str_contains($name, 'medium') || str_contains($name, 'sedan')) {
            return __('front.medium_car_desc');
        }
        if (str_contains($name, 'grande') || str_contains($name, 'madh') || str_contains($name, 'large') || str_contains($name, 'suv')) {
            return __('front.large_car_desc');
        }

        return (string) ($this->notes ?? '');
    }

    public function getResolvedImageAttribute(): string
    {
        $name = strtolower($this->name ?? '');

        if (str_contains($name, 'piccola') || str_contains($name, 'vog') || str_contains($name, 'small') || str_contains($name, 'hatchback')) {
            return asset('body_types/hatchback.webp');
        }
        if (str_contains($name, 'media') || str_contains($name, 'mesm') || str_contains($name, 'medium') || str_contains($name, 'sedan')) {
            return asset('body_types/sedan_reference.webp');
        }
        if (str_contains($name, 'grande') || str_contains($name, 'madh') || str_contains($name, 'large') || str_contains($name, 'suv')) {
            return asset('body_types/small_suv.webp');
        }

        return asset('body_types/sedan_reference.webp');
    }
}
