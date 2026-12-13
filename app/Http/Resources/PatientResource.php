<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                    => $this->id,
            'medical_record_number' => $this->medical_record_number,
            'name'                  => $this->name,
            'gender'                => $this->gender,
            'birth_date'            => $this->birth_date,
            'phone'                 => $this->phone,
        ];
    }
}