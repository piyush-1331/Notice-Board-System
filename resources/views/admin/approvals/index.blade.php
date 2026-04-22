@extends('layouts.app')

@section('header', 'Pending Approvals')

@section('content')
<div class="space-y-8">
    @forelse($pending as $notice)
        <div class="bg-white rounded-[32px] p-8 border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-8 group hover:shadow-xl hover:shadow-amber-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex-1 space-y-4">
                <div class="flex items-center space-x-3">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter" style="background-color: {{ $notice->category->color }}20; color: {{ $notice->category->color }}">
                        {{ $notice->category->name }}
                    </span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        Submitted {{ $notice->created_at->diffForHumans() }} by {{ $notice->user->name }}
                    </span>
                </div>
                
                <h3 class="text-xl font-extrabold text-slate-800">
                    {{ $notice->title }}
                </h3>
                
                <p class="text-sm text-slate-500 line-clamp-2 leading-relaxed max-w-2xl">
                    {{ strip_tags($notice->body) }}
                </p>
                
                @if($notice->attachments->count() > 0)
                    <div class="flex items-center space-x-2 text-xs font-bold text-indigo-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        <span>{{ $notice->attachments->count() }} Files Attached</span>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-6 md:pt-0 border-t md:border-t-0 border-slate-50">
                <a href="{{ route('notices.show', $notice) }}" class="btn bg-slate-100 text-slate-600 font-bold px-6 hover:bg-slate-200 transition-all flex items-center justify-center">
                    Review Details
                </a>
                
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="btn bg-rose-50 text-rose-600 font-bold px-6 hover:bg-rose-100 transition-all flex items-center justify-center w-full">
                        Reject
                    </button>
                    
                    <!-- Popover rejection form (Simple implementation) -->
                    <form action="{{ route('admin.approvals.update', $notice) }}" method="POST" class="mt-4 md:absolute md:right-0 md:top-full md:mt-2 md:w-80 bg-white p-6 rounded-2xl border border-slate-100 shadow-2xl z-50">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="reject">
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-3">Rejection Reason</p>
                        <textarea name="rejection_reason" required placeholder="Explain why this notice was rejected..." class="w-full p-4 bg-slate-50 border border-slate-100 rounded-xl text-xs font-medium focus:outline-none focus:ring-2 focus:ring-rose-500/20 mb-3" rows="3"></textarea>
                        <button type="submit" class="w-full py-3 bg-rose-600 text-white rounded-xl text-xs font-extrabold uppercase tracking-widest hover:bg-rose-700 transition-colors shadow-lg shadow-rose-200">
                            Confirm Rejection
                        </button>
                    </form>
                </div>

                <form action="{{ route('admin.approvals.update', $notice) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="btn bg-emerald-600 text-white font-bold px-8 shadow-xl shadow-emerald-100 hover:bg-emerald-700 hover:shadow-emerald-200 hover:-translate-y-0.5 transition-all w-full">
                        Approve & Publish
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="py-32 flex flex-col items-center justify-center text-center">
            <div class="w-24 h-24 bg-indigo-50 text-indigo-200 rounded-[32px] flex items-center justify-center mb-8 rotate-12 group hover:rotate-0 transition-transform duration-500">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-2xl font-extrabold text-slate-800">Queue is Clear!</h3>
            <p class="text-slate-500 mt-2 max-w-sm font-medium">No notices are currently pending approval. Great job!</p>
        </div>
    @endforelse

    <div class="mt-12">
        {{ $pending->links() }}
    </div>
</div>
@endsection
