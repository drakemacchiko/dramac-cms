<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('throttle:uploads')->only(['store']);
    }

    /**
     * Display a listing of media files.
     */
    public function index(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $query = Media::where('tenant_id', $tenant->id);

        // Filter by file type
        if ($request->has('type')) {
            $type = $request->type;
            $query->where(function ($q) use ($type) {
                switch ($type) {
                    case 'image':
                        $q->whereIn('file_extension', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg']);
                        break;
                    case 'document':
                        $q->whereIn('file_extension', ['pdf', 'doc', 'docx', 'txt', 'rtf']);
                        break;
                    case 'video':
                        $q->whereIn('file_extension', ['mp4', 'mpeg', 'mov', 'avi', 'wmv']);
                        break;
                    case 'audio':
                        $q->whereIn('file_extension', ['mp3', 'wav', 'ogg', 'flac']);
                        break;
                }
            });
        }

        // Search functionality
        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('file_name', 'like', "%{$searchTerm}%")
                  ->orWhere('alt_text', 'like', "%{$searchTerm}%")
                  ->orWhere('description', 'like', "%{$searchTerm}%");
            });
        }

        $media = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 20));

        return MediaResource::collection($media);
    }

    /**
     * Store a newly uploaded media file.
     */
    public function store(Request $request)
    {
        $tenant = $request->get('tenant');
        
        $request->validate([
            'file' => 'required|file|max:51200', // 50MB max
            'alt_text' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'caption' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileName = pathinfo($originalName, PATHINFO_FILENAME);
        
        // Store file
        $path = $file->store('media', 'public');

        $media = Media::create([
            'tenant_id' => $tenant->id,
            'user_id' => auth()->id(),
            'file_name' => $request->get('file_name', $fileName),
            'original_name' => $originalName,
            'file_path' => $path,
            'file_extension' => strtolower($extension),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'alt_text' => $request->alt_text,
            'description' => $request->description,
            'caption' => $request->caption,
        ]);

        return new MediaResource($media);
    }

    /**
     * Display the specified media file.
     */
    public function show(Request $request, Media $media)
    {
        $tenant = $request->get('tenant');
        
        // Ensure media belongs to tenant
        if ($media->tenant_id !== $tenant->id) {
            abort(404);
        }

        return new MediaResource($media);
    }

    /**
     * Update the specified media file.
     */
    public function update(Request $request, Media $media)
    {
        $tenant = $request->get('tenant');
        
        // Ensure media belongs to tenant
        if ($media->tenant_id !== $tenant->id) {
            abort(404);
        }

        $request->validate([
            'file_name' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'caption' => 'nullable|string|max:255',
        ]);

        $media->update([
            'file_name' => $request->file_name,
            'alt_text' => $request->alt_text,
            'description' => $request->description,
            'caption' => $request->caption,
        ]);

        return new MediaResource($media);
    }

    /**
     * Remove the specified media file.
     */
    public function destroy(Request $request, Media $media)
    {
        $tenant = $request->get('tenant');
        
        // Ensure media belongs to tenant
        if ($media->tenant_id !== $tenant->id) {
            abort(404);
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($media->file_path)) {
            Storage::disk('public')->delete($media->file_path);
        }

        $media->delete();

        return response()->json(['message' => 'Media file deleted successfully']);
    }
}