<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FilePlace extends Model
{
    protected $table = 'file_places';

    protected $fillable = ['file_name', 'folder', 'rule', 'right_place'];

    protected $casts = ['right_place' => 'boolean'];
}
