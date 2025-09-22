<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'muscles',
        'equipment',
    ];

    public function muscles()
    {
        return $this->belongsToMany(\App\Models\Muscle::class);
    }
}
