<?php
namespace App\Http\Controllers;

use App\Http\Requests\{StoreNoticeRequest, UpdateNoticeRequest};
use App\Models\{Category, Notice};
use App\Services\NoticeService;
use Illuminate\Support\Facades\Gate;

class NoticeController extends Controller
{
    public function __construct(private NoticeService $service)
    {
        // Middleware handled in routes/web.php
    }

    public function index()
    {
        $query = Notice::published()
            ->with(['user', 'category', 'attachments'])
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at');

        if (request('category')) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', request('category'));
            });
        }

        $notices = $query->paginate(15);

        $categories = Category::withCount(['notices' => fn($q) => $q->published()])->get();

        return view('notices.index', compact('notices', 'categories'));
    }

    public function show(Notice $notice)
    {
        // Students can only see published, non-expired notices
        if (auth()->user()->isStudent()) {
            abort_unless($notice->status === 'published' && !$notice->isExpired(), 403);
        }

        return view('notices.show', ['notice' => $notice->load(['user', 'category', 'attachments'])]);
    }

    public function create()
    {
        Gate::authorize('create', Notice::class);
        return view('notices.create', ['categories' => Category::all()]);
    }

    public function store(StoreNoticeRequest $request)
    {
        $notice = $this->service->create($request->validated(), $request->user());
        return redirect()->route('notices.show', $notice)
                         ->with('success', 'Notice submitted successfully.');
    }

    public function edit(Notice $notice)
    {
        Gate::authorize('update', $notice);
        return view('notices.create', [
            'notice'     => $notice->load('attachments'),
            'categories' => Category::all(),
        ]);
    }

    public function update(UpdateNoticeRequest $request, Notice $notice)
    {
        Gate::authorize('update', $notice);
        $notice->update($request->validated());
        $this->service->handleAttachments($notice, $request->file('attachments', []));
        return redirect()->route('notices.show', $notice)->with('success', 'Notice updated.');
    }

    /**
     * Display a listing of the user's own notices.
     */
    public function myNotices()
    {
        $query = auth()->user()->notices()
            ->with(['category', 'attachments'])
            ->latest();

        if (request('category')) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', request('category'));
            });
        }

        $notices = $query->paginate(15);

        $categories = Category::withCount(['notices' => fn($q) => $q->published()])->get();

        return view('notices.index', compact('notices', 'categories'));
    }

    public function destroy(Notice $notice)
    {
        Gate::authorize('delete', $notice);
        $notice->delete();
        return redirect()->route('notices.index')->with('success', 'Notice deleted.');
    }
}
