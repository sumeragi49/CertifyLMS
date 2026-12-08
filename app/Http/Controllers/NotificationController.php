<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Notification\IndexRequest;
use App\Models\InfoNotification;
use App\Models\User;
use App\UseCases\Notification\IndexAction;
use App\UseCases\Notification\ReadAction;
use App\UseCases\Notification\ReadAllAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(IndexRequest $request, IndexAction $action): View
    {
        $this->authorize('viewAny', InfoNotification::class);

        $validated = $request->validated();

        $result = $action($request->user(), $validated);

        $validated['tab'] = $request->input('tab');

        return view('notifications.index', [
            'notifications' => $result['notifications'],
            'unreadCount' => $result['unreadCount'],
            'tabs' => $result['tabs'],
            'tab' => $validated['tab'] ?? 'all',
        ]);
    }

    public function show(InfoNotification $notification): View
    {
        $this->authorize('view', $notification);

        return view('notifications.show', [
            'notification' => $notification,
        ]);
    }

    public function read(User $user, InfoNotification $notification, ReadAction $action): RedirectResponse
    {
        $this->authorize('read', $notification);

        try {
            $action($notification);

            return redirect($notification->data['url'] ?? route('notifications.show', $notification->id))
                ->with('success', '一つの通知を既読状態にしました。');
        } catch (\Exception $e) {
            return redirect($notification->data['url'] ?? route('notifications.show', $notification->id))
                ->with('error', 'この通知はすでに既読になっています。');
        }
    }

    public function readAll(User $user, InfoNotification $notifications, ReadAllAction $action): RedirectResponse
    {
        $this->authorize('allRead', InfoNotification::class);

        $action($notifications);

        return redirect()
            ->route('notifications.index')
            ->with('success', '未読の全ての通知を既読状態にしました。');
    }
}
