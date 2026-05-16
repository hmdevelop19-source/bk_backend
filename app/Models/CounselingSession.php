<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounselingSession extends Model
{
    protected $fillable = [
        'student_id',
        'tanggal',
        'topik',
        'jenis',
        'status',
        'durasi',
        'signature'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'signature' => 'boolean'
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
