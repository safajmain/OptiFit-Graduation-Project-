<?php

namespace App\Models;

use App\Services\GymImageStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GymImage extends Model
{
    protected $table = 'gym_images';

    protected $primaryKey = 'image_id';

    public $timestamps = false;

    protected $fillable = [
        'gym_id',
        'image_path',
    ];

    public function gym(): BelongsTo
    {
        return $this->belongsTo(Gym::class, 'gym_id', 'gym_id');
    }

    public function getUrlAttribute(): string
    {
        return app(GymImageStorage::class)->url($this->image_path);
    }

    public function getRouteKeyName(): string
    {
        return 'image_id';
    }
}
