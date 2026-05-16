<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CounselingSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'siswa' => $this->student->nama ?? null,
            'kelas' => $this->student->kelas ?? null,
            'tanggal' => $this->tanggal->format('Y-m-d'),
            'topik' => $this->topik,
            'jenis' => $this->jenis,
            'status' => $this->status,
            'durasi' => $this->durasi,
            'signature' => $this->signature,
            'created_at' => $this->created_at,
        ];
    }
}
