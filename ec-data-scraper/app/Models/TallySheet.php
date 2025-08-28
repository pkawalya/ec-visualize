<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TallySheet extends Model
{
    protected $fillable = [
        'election_year',
        'election_type',
        'district_name',
        'district_code',
        'constituency',
        'pdf_url',
        'local_file_path',
        'downloaded',
        'metadata'
    ];

    protected $casts = [
        'downloaded' => 'boolean',
        'metadata' => 'array'
    ];
}
