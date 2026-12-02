@method('PUT')
<div class="row g-3 mb-4">
    <div class="col-12">
        <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" class="form-control form-control-lg" placeholder="Enter blog title" value="{{ old('title', $model->title) }}" required>
        <span id="title_error" class="text-danger error">{{ $errors->first('title') }}</span>
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold">Description</label>
        <textarea id="description" name="description" class="form-control" rows="6" placeholder="Write the blog content">{{ old('description', $model->description) }}</textarea>
        <span id="description_error" class="text-danger error">{{ $errors->first('description') }}</span>
    </div>

    <div class="col-12 col-md-6">
        <label for="attachments" class="form-label fw-semibold">Blog Images</label>
        <input type="file" id="attachments" name="attachments[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple>
        <span class="form-text">Upload images to replace the current blog image.</span>
        <span id="attachments_error" class="text-danger error">{{ $errors->first('attachments') ?: $errors->first('attachments.0') }}</span>
        <div id="blog-image-preview" class="mt-3" style="{{ $model->attachment?->path ? '' : 'display: none;' }}">
            <label class="form-label fw-semibold">Image Preview</label>
            <div id="blog-image-preview-list" class="d-flex flex-wrap gap-2">
                @if ($model->attachment?->path)
                    <img src="{{ asset('storage/' . $model->attachment->path) }}" alt="Current blog image" class="img-thumbnail" style="max-width: 180px; max-height: 140px; object-fit: cover;">
                @endif
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6">
        <label for="status_id" class="form-label fw-semibold">Status</label>
        <select id="status_id" name="status_id" class="form-select">
            @foreach ($statuses as $status)
                <option value="{{ $status->ulid }}" @selected(old('status_id', $model->status?->ulid) == $status->ulid)>{{ ucfirst($status->name) }}</option>
            @endforeach
        </select>
        <span id="status_id_error" class="text-danger error">{{ $errors->first('status_id') }}</span>
    </div>
</div>

<script>
    $('#status_id').select2({ dropdownParent: $('#status_id').parent(), width: '100%' });
</script>
