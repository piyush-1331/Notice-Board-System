@extends('layouts.app')

@section('header', isset($notice) ? 'Edit Notice' : 'Post New Notice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow border-0 rounded-4 overflow-hidden mb-5">
            <div class="card-body p-4 p-md-5">
                <form action="{{ isset($notice) ? route('notices.update', $notice) : route('notices.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($notice))
                        @method('PUT')
                    @endif

                    <!-- Title -->
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold text-muted text-uppercase small px-1">Notice Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $notice->title ?? '') }}" required
                               class="form-control form-control-lg bg-light border-0 rounded-3 fw-semibold @error('title') is-invalid @enderror"
                               placeholder="e.g. End Semester Exam Schedule 2024">
                        @error('title') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        <!-- Category -->
                        <div class="col-md-6">
                            <label for="category_id" class="form-label fw-bold text-muted text-uppercase small px-1">Category</label>
                            <select name="category_id" id="category_id" required
                                    class="form-select form-select-lg bg-light border-0 rounded-3 fw-semibold">
                                <option value="">Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $notice->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Expiry Date -->
                        <div class="col-md-6">
                            <label for="expires_at" class="form-label fw-bold text-muted text-uppercase small px-1">Expiry Date (Optional)</label>
                            <input type="date" name="expires_at" id="expires_at" value="{{ old('expires_at', isset($notice) && $notice->expires_at ? $notice->expires_at->format('Y-m-d') : '') }}"
                                   class="form-control form-control-lg bg-light border-0 rounded-3 fw-semibold">
                            <div class="form-text small fw-bold text-muted text-uppercase mt-2 ps-1 italic" style="font-size: 0.7rem;">Will be hidden after this date</div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="mb-4">
                        <label for="body" class="form-label fw-bold text-muted text-uppercase small px-1">Notice Content</label>
                        <textarea name="body" id="body" rows="8" required
                                  class="form-control bg-light border-0 rounded-3 fw-medium @error('body') is-invalid @enderror"
                                  placeholder="Provide all relevant details here...">{{ old('body', $notice->body ?? '') }}</textarea>
                        @error('body') <div class="invalid-feedback fw-bold">{{ $message }}</div> @enderror
                    </div>

                    <!-- Attachments -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted text-uppercase small px-1">Attachments</label>
                        <div class="p-4 p-md-5 bg-light border border-2 border-dashed rounded-4 text-center">
                            <div class="p-3 bg-white d-inline-block rounded-circle shadow-sm mb-3">
                                <svg class="text-primary" width="32" height="32" fill="currentColor" viewBox="0 0 16 16"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 1.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 2.707V11.5a.5.5 0 0 1-1 0V2.707L5.354 4.854a.5.5 0 1 1-.708-.708l3-3z"/></svg>
                            </div>
                            <p class="mb-1 fw-bold">Drop files here or click to upload</p>
                            <p class="small text-muted mb-3">PDF, JPG, PNG up to 10MB each</p>
                            <input type="file" name="attachments[]" multiple class="btn btn-white btn-sm shadow-sm">
                        </div>
                        @if(isset($notice) && $notice->attachments->count() > 0)
                            <div class="d-flex flex-wrap gap-2 mt-3">
                                @foreach($notice->attachments as $attachment)
                                    <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-3 p-2 d-flex align-items-center gap-2">
                                        <span class="text-truncate" style="max-width: 150px;">{{ $attachment->original_name }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Admin Options -->
                    @if(auth()->user()->isAdmin())
                        <div class="p-4 bg-warning-subtle rounded-4 border border-warning-subtle mb-4">
                            <h4 class="small fw-bold text-warning-emphasis text-uppercase tracking-widest mb-3 ps-1">Admin Controls</h4>
                            <div class="form-check form-switch ps-5 py-1">
                                <input class="form-check-input" type="checkbox" name="is_pinned" id="is_pinned" value="1" {{ old('is_pinned', $notice->is_pinned ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-warning-emphasis ms-2" for="is_pinned">Pin this notice to top of board</label>
                            </div>
                        </div>
                    @endif

                    <!-- Submit -->
                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 rounded-4 fw-bold shadow-sm text-uppercase tracking-wider">
                            {{ isset($notice) ? 'Apply Updates' : 'Publish Notice' }}
                        </button>
                        <div class="text-center mt-4">
                            <a href="{{ url()->previous() }}" class="text-muted text-decoration-none small fw-bold text-uppercase tracking-widest hover-dark">Cancel and Go Back</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-dark:hover { color: var(--bs-dark) !important; }
</style>
@endsection
