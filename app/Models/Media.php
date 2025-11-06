<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'tenant_id',
        'user_id',
        'file_name',
        'original_name',
        'file_path',
        'file_extension',
        'mime_type',
        'file_size',
        'alt_text',
        'description',
        'caption',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFileType(): string
    {
        $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        $documentTypes = ['pdf', 'doc', 'docx', 'txt', 'rtf'];
        $videoTypes = ['mp4', 'mpeg', 'mov', 'avi', 'wmv'];
        $audioTypes = ['mp3', 'wav', 'ogg', 'flac'];

        $extension = strtolower($this->file_extension);

        if (in_array($extension, $imageTypes)) {
            return 'image';
        } elseif (in_array($extension, $documentTypes)) {
            return 'document';
        } elseif (in_array($extension, $videoTypes)) {
            return 'video';
        } elseif (in_array($extension, $audioTypes)) {
            return 'audio';
        }

        return 'file';
    }
}
