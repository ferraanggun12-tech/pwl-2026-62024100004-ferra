<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DoctorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'doctor_code'    => $this->doctor_code,
            'name'           => $this->name,
            'specialization' => $this->specialization,
            'phone'          => $this->phone,
            'is_active'      => (bool) $this->is_active,
            'poli' => [
                'id'   => $this->poli?->id,
                'name' => $this->poli?->name,
            ],
        ];
    }
}