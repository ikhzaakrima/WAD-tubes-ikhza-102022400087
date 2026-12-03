<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'kode_campaign',
        'judul_campaign',
        'kategori',
        'target_dana',
        'deskripsi',
        'status',
    ];
}