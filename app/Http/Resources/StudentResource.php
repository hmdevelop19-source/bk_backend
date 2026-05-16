<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'nis' => $this->nis,
            'kelas' => $this->kelas,
            'jk' => $this->jk,
            'status' => $this->status,
            'hp' => $this->hp,
            'alamat' => $this->alamat,
            'konseling' => $this->sessions_count ?? $this->sessions()->count(),
            'sessions' => CounselingSessionResource::collection($this->whenLoaded('sessions')),
            'records' => CaseRecordResource::collection($this->whenLoaded('records')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
