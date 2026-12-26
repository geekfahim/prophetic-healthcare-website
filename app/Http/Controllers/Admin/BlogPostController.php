<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PageController;
use App\Models\BlogPost;
use App\Models\MediaAsset;
use App\Models\WebsiteSetting;
use App\Services\RasterImage;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BlogPostController extends Controller
{
    private const IMAGE_RULES = ['nullable', 'file', 'mimes:jpeg,jpg,png,webp', 'max:5120', 'dimensions:max_width=4096,max_height=4096'];

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->limit(120, '')->toString());
        $status = $request->string('status')->toString();
        $posts = Schema::hasTable('blog_posts')
            ? BlogPost::matching($search, 'draft')
                ->when($status === 'published', fn ($query) => $query->live())
                ->when($status === 'draft', fn ($query) => $query->whereNull('published_at'))
                ->latest('updated_at')->latest('id')->paginate(20)->withQueryString()
            : null;

        return view('admin.blog.index', compact('posts', 'search', 'status'));
    }

    public function create(): View
    {
        abort_unless(Schema::hasTable('blog_posts'), 503);

        return $this->form(new BlogPost);
    }

    public function edit(BlogPost $post): View
    {
        return $this->form($post);
    }

    private function form(BlogPost $post): View
    {
        $defaultImage = WebsiteSetting::current()['blog']['image_id'];

        return view('admin.blog.form', compact('post', 'defaultImage'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('blog_posts'), 503);

        return $this->save($request, new BlogPost);
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        return $this->save($request, $post);
    }

    private function save(Request $request, BlogPost $post): RedirectResponse
    {
        $publish = $request->input('action') === 'publish';
        $rules = [
            'action' => ['required', Rule::in(['draft', 'publish'])],
            'slug' => ['required', 'string', 'max:150', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', Rule::unique('blog_posts', 'slug')->ignore($post->id)],
            'image' => self::IMAGE_RULES,
            'remove_image' => ['nullable', 'boolean'],
            'revision' => ['required', 'integer', 'min:0'],
            'source_url' => ['nullable', 'url:http,https', 'max:2048'],
            'indexable' => ['required', 'boolean'],
        ];
        foreach (['title' => 160, 'excerpt' => 350, 'body' => 40000, 'category' => 80, 'image_alt' => 160, 'seo_title' => 160, 'seo_description' => 320] as $field => $limit) {
            $rules[$field] = ['nullable', 'array:bn,en'];
            $rules[$field.'.bn'] = ['nullable', 'string', 'max:'.$limit];
            $rules[$field.'.en'] = ['nullable', 'string', 'max:'.$limit];
        }
        $rules['title.bn'][0] = 'required';
        if ($publish) {
            foreach (['excerpt', 'body'] as $field) {
                $rules[$field.'.bn'][0] = 'required';
            }
        }
        $data = $request->validate($rules);
        $this->withImage($data['image'] ?? null, $data['title']['bn'], function (?string $id) use ($data, $post, $publish) {
            $record = $post->exists ? BlogPost::whereKey($post->id)->lockForUpdate()->firstOrFail() : $post;
            abort_if((int) $record->revision !== (int) $data['revision'], 409, __('cms.conflict'));
            if ($record->published !== null && $record->slug !== $data['slug']) {
                throw ValidationException::withMessages(['slug' => __('blog.slug_locked')]);
            }

            $draft = collect($data)->only(['title', 'excerpt', 'body', 'category', 'image_alt', 'source_url', 'seo_title', 'seo_description', 'indexable'])->all();
            $draft['image_id'] = $id ?? (empty($data['remove_image']) ? ($record->draft['image_id'] ?? null) : null);
            $record->fill(['slug' => $data['slug'], 'draft' => $draft, 'revision' => (int) $record->revision + 1]);
            if ($publish) {
                $record->published = $draft;
                $record->published_at ??= now();
            }
            $record->save();
            $post->setRawAttributes($record->getAttributes(), true);
        });

        return to_route('admin.blog.edit', $post)->with('status', __($publish ? 'cms.publish_done' : 'cms.draft_done'));
    }

    public function unpublish(Request $request, BlogPost $post): RedirectResponse
    {
        $request->validate(['revision' => ['required', 'integer', 'min:0']]);
        $updated = BlogPost::whereKey($post->id)->where('revision', $request->integer('revision'))
            ->update(['published_at' => null, 'revision' => $request->integer('revision') + 1]);
        abort_unless($updated, 409, __('cms.conflict'));

        return to_route('admin.blog.edit', $post)->with('status', __('blog.unpublished_notice'));
    }

    public function preview(BlogPost $post, string $language, PageController $pages): View
    {
        return $pages->blogArticle($post, $language, preview: true);
    }

    public function imageSettings(): View
    {
        $defaultImage = WebsiteSetting::current()['blog']['image_id'];

        return view('admin.blog.settings', ['image' => BlogPost::image(null, $defaultImage, app()->getLocale()), 'defaultImage' => $defaultImage]);
    }

    public function updateImageSettings(Request $request): RedirectResponse
    {
        abort_unless(Schema::hasTable('website_settings'), 503);
        $data = $request->validate(['image' => self::IMAGE_RULES, 'remove_image' => ['nullable', 'boolean']]);
        if (empty($data['image']) && empty($data['remove_image'])) {
            return to_route('admin.blog.settings');
        }

        $this->withImage($data['image'] ?? null, __('blog.default_image'), function (?string $id) {
            WebsiteSetting::updateOrCreate(['section' => 'blog'], ['content' => ['image_id' => $id]]);
        });

        return to_route('admin.blog.settings')->with('status', __('settings.saved'));
    }

    private function withImage(?UploadedFile $file, string $label, Closure $save): void
    {
        $id = $file ? (string) Str::uuid() : null;
        if ($file) {
            $bytes = RasterImage::jpeg($file);
            if ($bytes === null) {
                throw ValidationException::withMessages(['image' => __('media.invalid')]);
            }
            if (! Storage::disk('local')->put(MediaAsset::path($id), $bytes)) {
                throw ValidationException::withMessages(['image' => __('media.write_failed')]);
            }
        }

        try {
            DB::transaction(function () use ($save, $label, $id) {
                if ($id) {
                    MediaAsset::create(['id' => $id, 'label' => $label]);
                }
                $save($id);
            });
        } catch (Throwable $exception) {
            if ($id) {
                Storage::disk('local')->delete(MediaAsset::path($id));
            }
            throw $exception;
        }
    }
}
