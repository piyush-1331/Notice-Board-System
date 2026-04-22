@extends('layouts.app')

@section('header', 'Admin Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex flex-column justify-content-between h-100">
                    <div>
                        <p class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Total Notices</p>
                        <h3 class="display-6 fw-bold text-dark mb-0">{{ $stats['total_notices'] }}</h3>
                    </div>
                    <div class="mt-4 d-flex align-items-center text-success small fw-bold">
                        <svg class="me-1" width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M14 7H8V1h1v5h5v1z"/><path fill-rule="evenodd" d="M14 7V1H8v1h5v5h1z"/><path d="m4.854 14.854 10-10A.5.5 0 0 0 14.5 4h-10a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .854.354z"/></svg>
                        <span>+{{ $stats['published_today'] }} Today</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4 hover-warning transition-all">
                <div class="d-flex flex-column justify-content-between h-100">
                    <div>
                        <p class="text-warning fw-bold text-uppercase small tracking-wider mb-2">Pending Approval</p>
                        <h3 class="display-6 fw-bold text-dark mb-0">{{ $stats['pending_notices'] }}</h3>
                    </div>
                    <a href="{{ route('admin.approvals.index') }}" class="mt-4 text-primary text-decoration-none small fw-bold d-flex align-items-center gap-1 action-arrow">
                        Action Required <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <p class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Active Users</p>
                <h3 class="display-6 fw-bold text-dark mb-0">{{ $stats['total_users'] }}</h3>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                <p class="text-muted fw-bold text-uppercase small tracking-wider mb-2">Categories</p>
                <h3 class="display-6 fw-bold text-dark mb-0">{{ $stats['total_categories'] }}</h3>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Submissions -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h3 class="h5 fw-bold text-dark mb-0">Recent Notices</h3>
                    <a href="{{ route('notices.index') }}" class="text-muted text-decoration-none small fw-bold text-uppercase tracking-wider hover-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    @foreach($recent_notices as $notice)
                        <div class="px-4 py-3 border-bottom last-border-0 hover-light transition-all d-flex align-items-center justify-content-between group">
                            <div class="flex-grow-1 overflow-hidden pe-3">
                                <h4 class="small fw-bold text-dark text-truncate mb-1 group-hover-primary-text">{{ $notice->title }}</h4>
                                <div class="d-flex align-items-center gap-2 small fw-bold text-muted text-uppercase" style="font-size: 0.65rem;">
                                    <span>{{ $notice->user->name }}</span>
                                    <span>&bull;</span>
                                    <span class="badge bg-light text-muted border py-1">{{ $notice->status }}</span>
                                </div>
                            </div>
                            <a href="{{ route('notices.show', $notice) }}" class="btn btn-light btn-sm rounded-3 text-muted group-hover-primary-bg transition-all">
                                <svg width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z"/></svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Users -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
                    <h3 class="h5 fw-bold text-dark mb-0">Recent New Users</h3>
                    <a href="{{ route('admin.users.index') }}" class="text-muted text-decoration-none small fw-bold text-uppercase tracking-wider hover-primary">Manage</a>
                </div>
                <div class="card-body p-0">
                    @foreach($recent_users as $user)
                        <div class="px-4 py-3 border-bottom last-border-0 hover-light transition-all d-flex align-items-center gap-3">
                            <div class="bg-light rounded-circle fw-bold text-muted d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; font-size: 0.75rem;">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h4 class="small fw-bold text-dark mb-0">{{ $user->name }}</h4>
                                <p class="small text-muted fw-bold text-uppercase tracking-wider mb-0" style="font-size: 0.6rem;">{{ $user->role }}</p>
                            </div>
                            <div class="small fw-bold text-muted text-uppercase flex-shrink-0" style="font-size: 0.6rem;">
                                {{ $user->created_at->diffForHumans() }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-warning:hover { border-color: var(--bs-warning) !important; }
    .action-arrow:hover svg { transform: translateX(3px); transition: transform 0.2s; }
    .last-border-0:last-child { border-bottom: 0 !important; }
    .hover-light:hover { background-color: #f8fafc; }
    .hover-primary:hover { color: var(--bs-primary) !important; }
    .group:hover .group-hover-primary-text { color: var(--bs-primary) !important; }
    .group:hover .group-hover-primary-bg { background-color: var(--bs-primary-bg-subtle) !important; color: var(--bs-primary) !important; }
</style>
@endsection
