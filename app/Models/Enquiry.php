<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'project_type',
        'place',
        'size',
        'message',
        'agreement',
    ];

    protected function casts(): array
    {
        return [
            'agreement' => 'boolean',
        ];
    }
}
