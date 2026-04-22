@extends('layouts.app')

@section('header', 'Notice Details')

@section('actions')
    @can('update', $notice)
        <a href="{{ route('notices.edit', $notice) }}" class="btn btn-white border shadow-sm fw-bold d-flex align-items-center gap-2">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/></svg>
            <span>Edit</span>
        </a>
    @endcan
    
    @can('delete', $notice)
        <form action="{{ route('notices.destroy', $notice) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this notice?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger border-0 fw-bold d-flex align-items-center gap-2">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/><path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/></svg>
                <span>Delete</span>
            </button>
        </form>
    @endcan
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-lg border-0 rounded-5 overflow-hidden position-relative mb-5">
            <!-- Floating Badge -->
            <div class="position-absolute top-0 end-0 px-4 py-2 fw-bold small text-uppercase text-white shadow" style="background-color: {{ $notice->category->color }}; border-bottom-left-radius: 1.5rem; z-index: 10;">
                {{ $notice->category->name }}
            </div>

            <div class="card-body p-4 p-md-5 mt-3">
                <div class="mb-4">
                    @if($notice->is_pinned)
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill small fw-bold text-uppercase mb-3" style="font-size: 0.7rem;">
                            <svg width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path d="M4.146.146A.5.5 0 0 1 4.5 0h7a.5.5 0 0 1 .5.5c0 .68-.342 1.174-.646 1.479-.126.125-.25.224-.354.298v4.431l.078.048c.203.127.476.314.751.555C12.36 7.775 13 8.527 13 9.5a.5.5 0 0 1-.5.5h-4v4.5c0 .276-.224 1.5-1.5 1.5s-1.5-1.224-1.5-1.5V10h-4a.5.5 0 0 1-.5-.5c0-.973.64-1.725 1.17-2.189A5.921 5.921 0 0 1 4 6.757V2.323a2.301 2.301 0 0 1-.354-.298C3.342 1.726 3 1.231 3 .5a.5.5 0 0 1 .146-.354zm1.58 3.321c-.023.014-.047.028-.07.043L5 3.967v2.01c0 .52-.302 1.01-.71 1.358-.331.282-.787.625-1.175.915H12.885c-.388-.29-.844-.633-1.175-.915-.408-.347-.71-.837-.71-1.358v-2.01l-.656-.457a.943.943 0 0 1-.07-.043C10.146 3.054 10 2.826 10 2.5V1h-4v1.5c0 .326-.146.554-.274.671z"/></svg>
                            <span>Important / Pinned</span>
                        </div>
                    @endif

                    <h1 class="display-5 fw-bold text-dark mb-4">{{ $notice->title }}</h1>

                    <div class="d-flex flex-wrap align-items-center gap-3 gap-md-4 py-3 border-top border-bottom">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-light rounded-circle text-muted fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                {{ substr($notice->user->name, 0, 1) }}
                            </div>
                            <span class="fw-bold text-dark small">{{ $notice->user->name }}</span>
                            <span class="badge bg-light text-muted fw-bold border" style="font-size: 0.65rem;">{{ $notice->user->department ?? 'General' }}</span>
                        </div>
                        <div class="text-muted d-none d-md-block" style="font-size: 0.5rem;">&bull;</div>
                        <div class="d-flex align-items-center gap-2 text-muted small fw-semibold">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/></svg>
                            <span>{{ $notice->published_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="notice-body lead text-dark-emphasis mb-5" style="white-space: pre-line; line-height: 1.8;">
                    {!! nl2br(e($notice->body)) !!}
                </div>

                @if($notice->attachments->count() > 0)
                    <div class="mt-5 pt-5 border-top border-2 border-dashed border-light-subtle">
                        <h3 class="h5 fw-bold text-dark mb-4 d-flex align-items-center gap-2">
                            <svg class="text-primary" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M4.5 3a2.5 2.5 0 0 1 5 0v9a1.5 1.5 0 0 1-3 0V5a.5.5 0 0 1 1 0v7a.5.5 0 0 0 1 0V3a1.5 1.5 0 1 0-3 0v9a2.5 2.5 0 0 0 5 0V5a.5.5 0 0 1 1 0v7a3.5 3.5 0 1 1-7 0V3z"/></svg>
                            <span>Attachments ({{ $notice->attachments->count() }})</span>
                        </h3>
                        
                        <div class="row g-3">
                            @foreach($notice->attachments as $attachment)
                                <div class="col-sm-6">
                                    <a href="{{ route('attachments.download', $attachment) }}" class="card h-100 border-light-subtle bg-light-subtle text-decoration-none p-3 hover-shadow transition-all group">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-white p-2 rounded-3 shadow-sm text-primary">
                                                @if($attachment->isPdf())
                                                    <svg width="24" height="24" fill="currentColor" class="text-danger" viewBox="0 0 16 16"><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/><path d="M4.603 14.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.68 7.68 0 0 1 1.487-.64c.21-.751.441-1.487.655-2.152.204-.63.435-1.315.6-1.933-.204-.63-.443-1.325-.503-1.933 0-.348.061-.655.21-.823.15-.15.42-.21.6-.21a.813.813 0 0 1 .438.106c.21.106.315.315.348.555.033.405-.12.855-.375 1.32-.27.525-.645 1.11-1.05 1.635l-.012.016c.315.825.66 1.62.99 2.31.255.51.525 1.005.795 1.44l.015.023c.39-.12.795-.21 1.2-.21.6 0 1.17.15 1.5.405.21.15.315.405.348.66.033.255-.06.51-.24.705a.844.844 0 0 1-.6.285.814.814 0 0 1-.585-.24c-.285-.21-.555-.51-.765-.897a13.31 13.31 0 0 1-.84-1.995 7.421 7.421 0 0 1-1.74.45c-.21.525-.45.975-.675 1.395-.15.285-.3.51-.435.72a2.33 2.33 0 0 1-1.035.885.814.814 0 0 1-.54.106zM9.546 4.3c.06-.06.09-.15.06-.24a.2.2 0 0 1-.03-.06c-.033-.105-.15-.195-.315-.195-.12 0-.21.06-.27.15-.06.09-.12.21-.12.36 0 .345.06.735.15 1.11.15-.375.36-.84.525-1.125zM6.671 10.155c.195-.39.405-.825.585-1.245l.012-.016c-.36.42-.72.84-1.065 1.2.21.03.42.045.585.06zM11.968 11.85c-.06-.03-.12-.03-.18-.03a1.44 1.44 0 0 0-.585.12c.165.255.33.435.54.555.06.045.15.06.21.06.09 0 .15-.045.18-.12.033-.06.045-.255.033-.525a.315.315 0 0 1-.198-.06zM4.603 13.08c.03.045.09.12.18.12.15 0 .345-.15.54-.42a2.43 2.43 0 0 0 .33-.645 1.32 1.32 0 0 0-.66.24c-.195.15-.345.405-.39.705z"/></svg>
                                                @elseif($attachment->isImage())
                                                    <svg width="24" height="24" fill="currentColor" class="text-success" viewBox="0 0 16 16"><path d="M6.002 5.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/><path d="M2.002 1a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-12zm12 1a1 1 0 0 1 1 1v6.5l-3.777-1.947a.5.5 0 0 0-.577.093l-3.71 3.71-2.66-1.772a.5.5 0 0 0-.63.062L1.002 12V3a1 1 0 0 1 1-1h12z"/></svg>
                                                @else
                                                    <svg width="24" height="24" fill="currentColor" class="text-secondary" viewBox="0 0 16 16"><path d="M14 4.5V14a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2a2 2 0 0 1 2-2h5.5L14 4.5zm-3 0A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1h8a1 1 0 0 0 1-1V4.5h-2z"/></svg>
                                                @endif
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden">
                                                <div class="text-dark fw-bold small text-truncate">{{ $attachment->original_name }}</div>
                                                <div class="text-muted fw-bold" style="font-size: 0.65rem;">{{ strtoupper(number_format($attachment->size / 1024, 0)) }} KB</div>
                                            </div>
                                            <div class="text-primary opacity-0 group-hover-opacity-100 transition-all">
                                                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M.5 9.9a.5.5 0 0 1 .5.5v2.5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-2.5a.5.5 0 0 1 1 0v2.5a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2v-2.5a.5.5 0 0 1 .5-.5z"/><path d="M7.646 11.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 10.293V1.5a.5.5 0 0 0-1 0v8.793L5.354 8.146a.5.5 0 1 0-.708.708l3 3z"/></svg>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center px-4 mb-5">
            <a href="{{ route('notices.index') }}" class="btn btn-link text-muted text-decoration-none fw-bold small p-0 d-flex align-items-center gap-2 hover-primary">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z"/></svg>
                <span>Notice Board</span>
            </a>
            <div class="text-muted small fw-bold text-uppercase tracking-widest opacity-25" style="font-size: 0.6rem;">End of Notice</div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1) !important; transform: translateY(-2px); }
    .group-hover-opacity-100 { opacity: 0; }
    .group:hover .group-hover-opacity-100 { opacity: 1; transform: translateY(2px); }
    .hover-primary:hover { color: var(--bs-primary) !important; }
</style>
@endsection
