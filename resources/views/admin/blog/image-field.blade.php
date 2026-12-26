<div data-blog-image-field>
    <img src="{{ $image['url'] }}" alt="" width="760" height="504" class="d-block w-100 h-auto rounded mb-3" data-blog-image>
    <label for="blog-image" class="form-label">{{ __('blog.upload_image') }}</label>
    <input type="file" id="blog-image" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" aria-describedby="blog-image-hint">
    <p class="form-text mb-0" id="blog-image-hint">{{ __('media.limit') }}</p>
    @if ($canRemove)
        <label class="form-check mt-2">
            <input type="checkbox" class="form-check-input" name="remove_image" value="1" @checked(old('remove_image'))> {{ __('blog.restore_default') }}
        </label>
    @endif
</div>
