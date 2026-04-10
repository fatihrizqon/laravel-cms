<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use App\Traits\AuthorizationTrait;
use App\Traits\ControllerTrait;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    use ControllerTrait, AuthorizationTrait;

    public function __construct(private MediaService $mediaService)
    {
        $this->authorizeResource(Media::class, 'media');
    }

    public function index(Request $request): View
    {
        $models = Media::with('uploader')
                       ->filter($request->get('filters'))
                       ->search($request->get('search'))
                       ->latest()
                       ->paginate($request->get('per-page', 24))
                       ->appends('query', null)
                       ->withQueryString();

        $mimeGroups = [
            'image' => 'Gambar',
            'video' => 'Video',
            'audio' => 'Audio',
            'application/pdf' => 'PDF',
        ];

        return view('cms.media.index', compact('models', 'mimeGroups'));
    }

    public function form(?string $id = null): View
    {
        $model = empty($id) ? new Media : $this->findModel(['id' => $id]);

        return view('cms.media.form', compact('model'));
    }

    /**
     * Handle upload (store) or update alt/caption.
     */
    public function save(Request $request, ?string $id = null)
    {
        if (empty($id)) {
            // Upload new file
            $request->validate([
                'file'     => ['required', 'file', 'max:10240'],
                'alt_text' => ['nullable', 'string', 'max:255'],
                'caption'  => ['nullable', 'string', 'max:500'],
            ]);

            $media = $this->mediaService->upload(
                $request->file('file'),
                $request->only('alt_text', 'caption')
            );
        } else {
            $media = $this->findModel(['id' => $id]);
            $media->update($request->only('alt_text', 'caption', 'name'));
        }

        if ($request->ajax()) {
            return response()->json([
                'id'   => $media->id,
                'url'  => $media->url,
                'name' => $media->name,
            ]);
        }

        return redirect()->route('cms.media.index')
                         ->with('success', 'Media berhasil disimpan.');
    }

    public function delete(string $id, Request $request)
    {
        $model = $this->findModel(['id' => $id]);

        try {
            $this->mediaService->delete($model);
        } catch (\Throwable $e) {
            return redirect()->back()->with('warning', 'Tidak dapat menghapus file ini.');
        }

        if ($request->ajax()) return;

        return redirect()->back()->with('success', 'Media berhasil dihapus.');
    }

    /**
     * AJAX endpoint: return paginated media list for the media picker in post form.
     */
    public function picker(Request $request)
    {
        $media = Media::where('mime_type', 'like', 'image/%')
                      ->search($request->get('search'))
                      ->latest()
                      ->paginate(20);

        return response()->json($media);
    }
}
