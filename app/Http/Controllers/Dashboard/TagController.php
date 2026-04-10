<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\SeoService;
use App\Traits\AuthorizationTrait;
use App\Traits\ControllerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TagController extends Controller
{
    use ControllerTrait, AuthorizationTrait;

    public function __construct(private SeoService $seoService)
    {
        $this->authorizeResource(Tag::class, 'tag');
    }

    public function index(Request $request): View
    {
        $models = Tag::withCount('posts')
                     ->filter($request->get('filters'))
                     ->search($request->get('search'))
                     ->orderBy('name')
                     ->paginate($request->get('per-page', 20))
                     ->appends('query', null)
                     ->withQueryString();

        return view('cms.tags.index', compact('models'));
    }

    public function form(?string $id = null): View
    {
        $model = empty($id) ? new Tag : $this->findModel(['id' => $id]);

        return view('cms.tags.form', compact('model'));
    }

    public function save(Request $request, ?string $id = null)
    {
        $model  = empty($id) ? new Tag : $this->findModel(['id' => $id]);
        $params = $request->all();

        if (empty($params['slug'])) {
            $params['slug'] = Str::slug($params['name'] ?? '');
        }

        $model->validator($params, $model->rules(empty($id) ? null : 'update'))->validate();
        $model->autoFill($params);
        $model->save();

        if ($request->has('seo')) {
            $this->seoService->save($model, $request->input('seo', []));
        }

        return redirect()->route('cms.tags.index')
                         ->with('success', 'Tag berhasil disimpan.');
    }

    public function delete(string $id, Request $request)
    {
        $model = $this->findModel(['id' => $id]);

        try {
            $model->deleteOrFail();
        } catch (\Throwable $e) {
            return redirect()->back()->with('warning', 'Tidak dapat menghapus tag ini.');
        }

        if ($request->ajax()) return;

        return redirect()->back()->with('success', 'Tag berhasil dihapus.');
    }
}
