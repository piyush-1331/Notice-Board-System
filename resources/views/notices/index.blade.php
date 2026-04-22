@extends('layouts.app')

@section('header', 'Notice Board')

@section('actions')
    @can('create', App\Models\Notice::class)
        <a href="{{ route('notices.create') }}" class="btn btn-primary btn-lg shadow-sm d-flex align-items-center gap-2">
            <svg class="bi" width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4z"/></svg>
            <span>Post Notice</span>
        </a>
    @endcan
@endsection

@section('content')
<div class="container-fluid p-0">
    <!-- Categories -->
    <div class="d-flex align-items-center gap-2 overflow-auto pb-4 mb-4 no-scrollbar flex-nowrap">
        @php $currentRoute = request()->routeIs('notices.mine') ? 'notices.mine' : 'notices.index'; @endphp
        <a href="{{ route($currentRoute) }}" class="btn btn-sm rounded-pill px-4 fw-bold {{ !request('category') ? 'btn-primary' : 'btn-outline-secondary' }}">
            All Notices
        </a>
        @foreach($categories as $category)
            <a href="{{ route($currentRoute, ['category' => $category->slug]) }}" 
               class="btn btn-sm rounded-pill px-4 fw-bold {{ request('category') == $category->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <!-- Pinned Notices -->
    @if($notices->onFirstPage() && $notices->where('is_pinned', true)->count() > 0)
        <div class="row g-4 mb-5">
            @foreach($notices->where('is_pinned', true) as $notice)
                <div class="col-lg-6">
                    <div class="card h-100 border-warning-subtle shadow-sm overflow-hidden text-decoration-none" onclick="window.location='{{ route('notices.show', $notice) }}'" style="cursor: pointer;">
                        <div class="position-absolute top-0 end-0 px-3 py-1 bg-warning text-dark small fw-bold text-uppercase" style="border-bottom-left-radius: 1rem;">
                            Pinned
                        </div>
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-3">
                                <span class="badge rounded-pill text-white fw-bold small text-uppercase" style="background-color: {{ $notice->category->color }}">
                                    {{ $notice->category->name }}
                                </span>
                            </div>
                            <h2 class="card-title h3 fw-bold mb-3">
                                <a href="{{ route('notices.show', $notice) }}" class="text-dark text-decoration-none hover-primary">{{ $notice->title }}</a>
                            </h2>
                            <p class="card-text text-muted mb-4 line-clamp-3">
                                {{ strip_tags($notice->body) }}
                            </p>
                            <div class="d-flex align-items-center justify-content-between pt-4 border-top">
                                <div class="small fw-bold text-muted text-uppercase">
                                    {{ $notice->user->name }} &bull; {{ $notice->published_at->format('M d, Y') }}
                                </div>
                                <a href="{{ route('notices.show', $notice) }}" class="fw-bold text-primary text-decoration-none">Read More &rarr;</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Regular Notices Grid -->
    <div class="row g-4">
        @forelse($notices->where('is_pinned', false) as $notice)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm border-0 group transition-all" onclick="window.location='{{ route('notices.show', $notice) }}'" style="cursor: pointer;">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <span class="badge rounded-pill small fw-bold text-uppercase" style="background-color: {{ $notice->category->color }}20; color: {{ $notice->category->color }}">
                                {{ $notice->category->name }}
                            </span>
                        </div>
                        <h3 class="card-title h5 fw-bold mb-3">
                            <a href="{{ route('notices.show', $notice) }}" class="text-dark text-decoration-none group-hover-primary">{{ $notice->title }}</a>
                        </h3>
                        <p class="card-text text-muted small line-clamp-3 mb-4">
                            {{ strip_tags($notice->body) }}
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-top-0 p-4 pt-0 d-flex align-items-center justify-content-between">
                        <div class="small fw-bold text-muted text-uppercase opacity-75">
                            {{ $notice->published_at->diffForHumans() }}
                        </div>
                        <div class="text-primary opacity-0 icon-hover">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/></svg>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-muted mb-4" style="width: 80px; height: 80px;">
                    <svg width="40" height="40" fill="currentColor" viewBox="0 0 16 16"><path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752a.5.5 0 0 1 .75 0c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.828zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/></svg>
                </div>
                <h3 class="fw-bold">No notice have</h3>
                <p class="text-muted text-center">Check back later or try a different category.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $notices->links() }}
    </div>
</div>

<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .hover-primary:hover { color: var(--bs-primary) !important; }
    .group:hover .icon-hover { opacity: 1 !important; transform: translateX(5px); transition: all 0.3s; }
    .group-hover-primary:hover { color: var(--bs-primary) !important; }
</style>
@endsection
