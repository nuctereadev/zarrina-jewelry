<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\VercelRuntime;
use Illuminate\Http\Request;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $search = trim((string) $request->query('q'));

        $items = $model::query()
            ->when($search !== '', fn ($query) => $query->where($config['title_field'], 'like', '%'.$search.'%'))
            ->orderBy($config['order'] ?? 'id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.resources.index', compact('config', 'resource', 'items', 'search'));
    }

    public function create(string $resource)
    {
        return view('admin.resources.form', [
            'config' => $this->config($resource),
            'resource' => $resource,
            'item' => null,
            'images' => $this->images(),
        ]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);
        $model = $config['model'];
        $item = $model::create($this->payload($request, $config));
        $this->syncRelations($request, $item, $config);

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' اضافه شد.');
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        if (isset($config['fields']['products']) && method_exists($item, 'products')) {
            $item->load('products');
        }

        return view('admin.resources.form', [
            'config' => $config,
            'resource' => $resource,
            'item' => $item,
            'images' => $this->images(),
        ]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);
        $item->update($this->payload($request, $config));
        $this->syncRelations($request, $item, $config);

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' ذخیره شد.');
    }

    public function destroy(string $resource, int $id)
    {
        $config = $this->config($resource);
        $item = $config['model']::findOrFail($id);

        if (isset($config['fields']['products']) && method_exists($item, 'products')) {
            $item->products()->detach();
        }

        $item->delete();

        return redirect()->route('admin.resources.index', $resource)
            ->with('status', $config['singular'].' حذف شد.');
    }

    private function config(string $resource): array
    {
        $config = config('admin.resources.'.$resource);
        abort_if($config === null, 404);

        return $config;
    }

    private function payload(Request $request, array $config): array
    {
        $request->validate($this->rules($config));
        $data = [];
        $images = $this->images();

        foreach ($config['fields'] as $key => $field) {
            $type = $field['type'];

            if (in_array($type, ['relation_many', 'list'], true)) {
                continue;
            }

            if ($type === 'image') {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
                    $name = $key.'-'.uniqid().'.'.$ext;

                    if (VercelRuntime::isVercel() || ! is_writable(public_path('images'))) {
                        $uploadDir = VercelRuntime::tmpRoot().'/uploads';
                        if (! is_dir($uploadDir)) {
                            @mkdir($uploadDir, 0777, true);
                        }
                        $file->move($uploadDir, $name);
                    } else {
                        $file->move(public_path('images'), $name);
                    }

                    $data[$key] = $name;
                } elseif (in_array($request->input($key.'_pick'), $images, true)) {
                    $data[$key] = $request->input($key.'_pick');
                }
                continue;
            }

            if ($type === 'relation') {
                $data[$key] = $request->filled($key) ? (int) $request->input($key) : null;
                continue;
            }

            if ($type === 'select' && trim((string) $request->input($key)) === '') {
                continue;
            }

            if ($key === 'rating' && trim((string) $request->input($key)) === '') {
                continue;
            }

            if ($type === 'list') {
                $raw = en_num((string) $request->input($key));
                $values = array_values(array_filter(array_map('trim', preg_split('/[,\n،]+/u', $raw)), fn ($v) => $v !== ''));
                $data[$key] = $values === [] ? null : $values;
                continue;
            }

            $data[$key] = match ($type) {
                'bool' => $request->boolean($key),
                'number' => (int) $request->input($key, 0),
                'money' => (int) preg_replace('/\D/', '', en_num((string) $request->input($key))),
                default => $request->input($key),
            };
        }

        return $data;
    }

    private function syncRelations(Request $request, $item, array $config): void
    {
        foreach ($config['fields'] as $key => $field) {
            if ($field['type'] !== 'relation_many' || empty($field['relation'])) {
                continue;
            }

            $ids = array_map('intval', array_filter((array) $request->input($key, []), fn ($v) => $v !== '' && $v !== null));
            $order = 1;
            $sync = [];
            foreach ($ids as $id) {
                $sync[$id] = ['sort_order' => $order++];
            }

            $item->{$field['relation']}()->sync($sync);
        }
    }

    private function rules(array $config): array
    {
        $rules = [];
        foreach ($config['fields'] as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'bool' => ['boolean'],
                'number' => ['nullable', 'integer'],
                'relation' => ['nullable', 'integer'],
                'relation_many' => ['nullable', 'array'],
                'list' => ['nullable', 'string', 'max:2000'],
                'money' => ['nullable', 'string', 'max:30'],
                'image' => ['nullable', 'image', 'max:4096'],
                'select' => ['nullable', 'string', 'in:'.implode(',', array_keys($field['options']))],
                default => array_filter([
                    ! empty($field['required']) ? 'required' : 'nullable',
                    'string',
                    'max:5000',
                ]),
            };

            if ($field['type'] === 'image') {
                $rules[$key.'_pick'] = ['nullable', 'string', 'max:160'];
            }
            if ($field['type'] === 'relation_many') {
                $rules[$key.'.*'] = ['integer'];
            }
        }

        return $rules;
    }

    /**
     * Image files available for the picker: bundled images plus temporary uploads.
     */
    private function images(): array
    {
        $dirs = [public_path('images'), VercelRuntime::tmpRoot().'/uploads'];
        $names = [];

        foreach ($dirs as $dir) {
            if (! is_dir($dir)) {
                continue;
            }
            foreach (scandir($dir) ?: [] as $file) {
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $names[] = $file;
                }
            }
        }

        $names = array_values(array_unique($names));
        sort($names);

        return $names;
    }
}
