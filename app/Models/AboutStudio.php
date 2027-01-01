<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutStudio extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'text_1',
        'text_2',
    ];
}
