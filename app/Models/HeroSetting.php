<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSetting extends Model
{
    protected $fillable = ['video_url', 'poster_url', 'enabled', 'height'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'height' => 'integer'];
    }
}
