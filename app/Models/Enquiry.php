<?php

namespace App\Models;

use App\Enums\ProjectTypesEnum;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $guarded = [
        'id',
    ];

    protected function casts(): array
    {
        return [
            'project_type' => ProjectTypesEnum::class,
        ];
    }
}
