@extends('admin.layout')

@section('title', $tool->exists ? 'Edit Tool' : 'Create Tool')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $tool->exists ? 'Edit: ' . $tool->name : 'Create New Tool' }}</h5>
        <a href="{{ route('admin.tools.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $tool->exists ? route('admin.tools.update', $tool->id) : route('admin.tools.store') }}">
            @csrf
            @if($tool->exists) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tool Name *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $tool->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Slug (URL) *</label>
                    <input type="text" name="slug" class="form-control" value="{{ old('slug', $tool->slug) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category *</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $tool->category ?? 'PDF Tools') }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Primary Keyword *</label>
                    <input type="text" name="primary_keyword" class="form-control" value="{{ old('primary_keyword', $tool->primary_keyword) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Secondary Keyword</label>
                    <input type="text" name="secondary_keyword" class="form-control" value="{{ old('secondary_keyword', $tool->secondary_keyword) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Meta Title *</label>
                    <input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $tool->meta_title) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">H1 Title (Include Primary Keyword + Free & Without Sign-In) *</label>
                    <input type="text" name="h1_title" class="form-control" value="{{ old('h1_title', $tool->h1_title) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">H2 Subtitle (Secondary Keyword)</label>
                    <input type="text" name="h2_subtitle" class="form-control" value="{{ old('h2_subtitle', $tool->h2_subtitle) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $tool->sort_order ?? 0) }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', $tool->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active</label>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Meta Description (Include Free & Without Sign-In) *</label>
                    <textarea name="meta_description" rows="2" class="form-control" required>{{ old('meta_description', $tool->meta_description) }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label">AEO Paragraph (Direct Answer for Search/AI)</label>
                    <textarea name="aeo_paragraph" rows="2" class="form-control">{{ old('aeo_paragraph', $tool->aeo_paragraph) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Featured Image Path</label>
                    <input type="text" name="featured_image" class="form-control" value="{{ old('featured_image', $tool->featured_image) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Featured Image Alt Text</label>
                    <input type="text" name="featured_image_alt" class="form-control" value="{{ old('featured_image_alt', $tool->featured_image_alt) }}">
                </div>

                <div class="col-12">
                    <label class="form-label">Conversion Steps (JSON)</label>
                    <textarea name="conversion_steps_json" rows="4" class="form-control font-monospace small">{{ old('conversion_steps_json', json_encode($tool->conversion_steps ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">FAQs (JSON - Min 5 Q&As)</label>
                    <textarea name="faqs_json" rows="4" class="form-control font-monospace small">{{ old('faqs_json', json_encode($tool->faqs ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Outbound Links (JSON - Semantic SEO)</label>
                    <textarea name="outbound_links_json" rows="3" class="form-control font-monospace small">{{ old('outbound_links_json', json_encode($tool->outbound_links ?? [], JSON_PRETTY_PRINT)) }}</textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Save Tool</button>
            </div>
        </form>
    </div>
</div>
@endsection
