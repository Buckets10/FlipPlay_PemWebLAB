<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'title' => $this->title,
        'genre' => $this->genre,
        'year' => $this->year,
        'type' => $this->type,
        'additional_info' => $this->type === 'Anime'
            ? $this->episode_count . ' episode'
            : $this->season_count . ' season',
        'users' => UserResource::collection($this->whenLoaded('users')),
    ];
}
}
