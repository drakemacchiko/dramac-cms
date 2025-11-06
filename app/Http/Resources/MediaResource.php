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
            'file_name' => $this->file_name,
            'original_name' => $this->original_name,
            'file_extension' => $this->file_extension,
            'mime_type' => $this->mime_type,
            'file_size' => $this->file_size,
            'file_type' => $this->getFileType(),
            'alt_text' => $this->alt_text,
            'description' => $this->description,
            'caption' => $this->caption,
            'url' => asset('storage/' . $this->file_path),
            'thumbnail_url' => $this->getFileType() === 'image' 
                ? asset('storage/' . $this->file_path) 
                : $this->getDefaultThumbnail(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
            'author' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
        ];
    }

    private function getDefaultThumbnail(): string
    {
        return match($this->getFileType()) {
            'document' => asset('images/icons/document.svg'),
            'video' => asset('images/icons/video.svg'),
            'audio' => asset('images/icons/audio.svg'),
            default => asset('images/icons/file.svg'),
        };
    }
}