<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['code', 'ts', 'text'];

    protected function casts(): array
    {
        return ['ts' => 'datetime'];
    }
}
