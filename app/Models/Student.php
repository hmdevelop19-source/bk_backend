<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'nama',
        'nis',
        'kelas',
        'jk',
        'status',
        'hp',
        'alamat'
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(CounselingSession::class);
    }

    public function records(): HasMany
    {
        return $this->hasMany(CaseRecord::class);
    }
}
