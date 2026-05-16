<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CaseRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'siswa' => $this->student->nama ?? null,
            'kelas' => $this->student->kelas ?? null,
            'kasus' => $this->kasus,
            'poin' => $this->poin,
            'status' => $this->status,
            'visit' => $this->visit,
            'date' => $this->date->format('Y-m-d'),
            'created_at' => $this->created_at,
        ];
    }
}
