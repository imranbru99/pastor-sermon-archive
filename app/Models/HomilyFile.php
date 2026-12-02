<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomilyFile extends Model
{
    protected $table = 'homily_files';

    protected $fillable = ['sermon_title', 'preached_on', 'scripture', 'series_name', 'file_name', 'guest', 'abstract'];

    protected $casts = ['preached_on' => 'date', 'guest' => 'boolean'];
}
