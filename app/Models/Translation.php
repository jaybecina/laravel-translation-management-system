<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Translation extends Model
{
    use HasFactory;
    // ...existing code...
    protected $fillable = [
        'key',
        'locale',
        'value',
        'context'
    ];
}
