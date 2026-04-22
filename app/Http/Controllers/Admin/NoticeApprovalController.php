<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApproveNoticeRequest;
use App\Models\Notice;
use App\Services\NoticeService;

class NoticeApprovalController extends Controller
{
    public function __construct(private NoticeService $service)
    {
        // Middleware handled in routes/web.php
    }

    public function index()
    {
        $pending = Notice::where('status', 'pending')
            ->with(['user', 'category'])
            ->latest()
            ->paginate(20);

        return view('admin.approvals.index', compact('pending'));
    }

    public function update(ApproveNoticeRequest $request, Notice $notice)
    {
        $this->authorize('approve', Notice::class);

        if ($request->action === 'approve') {
            $this->service->approve($notice, $request->user());
            $message = 'Notice approved and published.';
        } else {
            $this->service->reject($notice, $request->rejection_reason);
            $message = 'Notice rejected.';
        }

        return back()->with('success', $message);
    }
}
