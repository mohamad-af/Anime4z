<?php

namespace App\Models;

use Database\Factories\DailyAnalyticFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'date',
    'page_views',
    'unique_visitors',
    'watches',
])]
class DailyAnalytic extends Model
{
    /** @use HasFactory<DailyAnalyticFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'page_views' => 'integer',
            'unique_visitors' => 'integer',
            'watches' => 'integer',
        ];
    }
}
