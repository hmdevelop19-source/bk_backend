<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseRecord extends Model
{
    protected $fillable = [
        'student_id',
        'kasus',
        'poin',
        'status',
        'visit',
        'date'
    ];

    protected $casts = [
        'visit' => 'boolean',
        'date' => 'date'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
