<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\SeoService;
use App\Traits\AuthorizationTrait;
use App\Traits\ControllerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use ControllerTrait, AuthorizationTrait;

    public function __construct(private SeoService $seoService)
    {
        $this->authorizeResource(Category::class, 'category');
    }

    public function index(Request $request): View
    {
        $models = Category::with('parent')
                          ->filter($request->get('filters'))
                          ->search($request->get('search'))
                          ->orderBy('sort_order')
                          ->orderBy('name')
                          ->paginate($request->get('per-page', 20))
                          ->appends('query', null)
                          ->withQueryString();

        return view('cms.categories.index', compact('models'));
    }

    public function form(?string $id = null): View
    {
        $model   = empty($id) ? new Category : $this->findModel(['id' => $id]);
        $parents = Category::when(! empty($id), fn ($q) => $q->where('id', '!=', $id))
                           ->whereNull('parent_id')
                           ->orderBy('name')
                           ->get();

        return view('cms.categories.form', compact('model', 'parents'));
    }

    public function save(Request $request, ?string $id = null)
    {
        $model  = empty($id) ? new Category : $this->findModel(['id' => $id]);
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

        return redirect()->route('cms.categories.index')
                         ->with('success', 'Kategori berhasil disimpan.');
    }

    public function delete(string $id, Request $request)
    {
        $model = $this->findModel(['id' => $id]);

        try {
            $model->deleteOrFail();
        } catch (\Throwable $e) {
            return redirect()->back()->with('warning', 'Tidak dapat menghapus, kategori masih digunakan.');
        }

        if ($request->ajax()) return;

        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }
}
