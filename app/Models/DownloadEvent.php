<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DownloadEvent extends Model
{
    protected $table = 'download_events';

    protected $fillable = [
        'eventable_id',
        'eventable_type',
        'date',
        'count',
    ];
}
