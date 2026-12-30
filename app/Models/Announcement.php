<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['message', 'enabled', 'duration'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'duration' => 'integer'];
    }
}
