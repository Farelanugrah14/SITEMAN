<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteInformation extends Model
{
    protected $fillable = [
        'articles',
        'running_text',
        'speed',
    ];

    protected function casts(): array
    {
        return [
            'articles' => 'array',
        ];
    }
}
