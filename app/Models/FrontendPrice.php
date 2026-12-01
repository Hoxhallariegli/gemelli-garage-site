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
}
