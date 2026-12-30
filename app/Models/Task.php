<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Атрибуты, которые можно массово назначать.
     */
    protected $fillable = [
        'title',
        'description',
        'is_done',
    ];

    /**
     * Типы кастинга для типовых значений.
     */
    protected $casts = [
        'is_done' => 'boolean',
    ];
}
