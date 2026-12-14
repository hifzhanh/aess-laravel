<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The fields of a child that leave the server through the API.
 * MyKid numbers and next of kin are left out on purpose: an API should send only what its caller needs.
 */
class ChildResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'age_months' => $this->ageInMonths(),
            'profile_status' => $this->profile_status,
            'bppoku_status' => $this->bppoku_status,
            'latest_result' => $this->screeningResults->sortByDesc('screening_date')->first()
                ?->only('screening_date', 'total_score', 'risk_level'),
        ];
    }
}
