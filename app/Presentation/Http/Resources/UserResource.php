<?php

declare(strict_types=1);

namespace App\Presentation\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'email' => $this->resource->email,
            'email_verified_at' => $this->resource->emailVerifiedAt?->format('Y-m-d\TH:i:s\Z'),
            'created_at' => $this->resource->createdAt->format('Y-m-d\TH:i:s\Z'),
            'updated_at' => $this->resource->updatedAt->format('Y-m-d\TH:i:s\Z'),
        ];
    }
}
