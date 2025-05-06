<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\ModelStatus\HasStatuses;

abstract class BaseModel extends Model implements HasMedia
{
    use HasFactory, HasStatuses, InteractsWithMedia;

    protected $appends = [
        'status',
    ];

    protected function status(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status
        );
    }
}
