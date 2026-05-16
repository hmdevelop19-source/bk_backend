<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'class' => $this->class_name,
            'topic' => $this->topic,
            'time' => $this->time,
            'status' => $this->status,
            'attended' => $this->attended,
            'total' => $this->total,
        ];
    }
}
