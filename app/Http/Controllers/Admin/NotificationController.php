<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of notifications for the current viewer.
     */
    public function index(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        $isAdmin = $currentUser instanceof User && $currentUser->isAdmin();
        $query = Notification::with('user')->forUser($currentUser);

        $status = $request->get('status', $request->get('filter', 'all'));
        $filter = $status;

        if ($status === 'unread') {
            $query->unread($currentUser);
        } elseif ($status === 'read') {
            $query->read($currentUser);
        } elseif ($status === 'admin_read') {
            $query->where(function ($q) {
                $q->whereNotNull('read->superadmin')
                    ->orWhereNotNull('read->admin');
            });
        } elseif ($status === 'user_read') {
            $query->whereNotNull('read->user');
        } elseif ($status === 'inquiries') {
            $query->whereIn('type', ['inquiry', 'reply']);
        } elseif ($status === 'users') {
            $query->whereIn('type', ['user', 'auth']);
        } elseif ($status === 'system') {
            $query->whereIn('type', ['system', 'maintenance', 'settings']);
        } elseif ($status === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($status === 'mine' && $isAdmin) {
            $query->where('user_id', $currentUser->id);
        } elseif (in_array($status, ['project', 'blog', 'service', 'skill', 'pricing', 'testimonial', 'faq', 'resume', 'content', 'settings', 'system', 'auth', 'inquiry'], true)) {
            $query->where('type', $status);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($isAdmin && $request->filled('user_id')) {
            if ($request->get('user_id') === 'system') {
                $query->whereNull('user_id');
            } else {
                $query->where('user_id', $request->get('user_id'));
            }
        }

        $perPage = (int) $request->get('per_page', 20);
        if (! in_array($perPage, [10, 20, 50, 100], true)) {
            $perPage = 20;
        }

        $notifications = $query->latest()->paginate($perPage)->withQueryString();

        $baseQuery = Notification::forUser($currentUser);
        $totalCount = (clone $baseQuery)->count();
        $unreadCount = (clone $baseQuery)->unread($currentUser)->count();
        $readCount = (clone $baseQuery)->read($currentUser)->count();
        $todayCount = (clone $baseQuery)->whereDate('created_at', today())->count();

        $adminReadCount = 0;
        $superadminReadCount = 0;
        $adminOnlyReadCount = 0;
        $userReadCount = 0;

        if ($isAdmin) {
            foreach ((clone $baseQuery)->whereNotNull('read')->select('read')->cursor() as $row) {
                $reads = is_array($row->read) ? $row->read : [];
                $hasSuperadmin = ! empty($reads['superadmin']) && is_array($reads['superadmin']);
                $hasAdmin = ! empty($reads['admin']) && is_array($reads['admin']);
                $hasUser = ! empty($reads['user']) && is_array($reads['user']);

                if ($hasSuperadmin) {
                    $superadminReadCount++;
                }
                if ($hasAdmin) {
                    $adminOnlyReadCount++;
                }
                if ($hasSuperadmin || $hasAdmin) {
                    $adminReadCount++;
                }
                if ($hasUser) {
                    $userReadCount++;
                }
            }
        }

        $users = $isAdmin ? User::orderBy('name')->get(['id', 'name', 'email', 'role']) : collect();

        return view('admin.notifications.index', compact(
            'notifications',
            'filter',
            'status',
            'totalCount',
            'unreadCount',
            'readCount',
            'todayCount',
            'adminReadCount',
            'superadminReadCount',
            'adminOnlyReadCount',
            'userReadCount',
            'perPage',
            'users'
        ));
    }

    /**
     * Return unread count and latest notifications for live topbar badge and dropdown.
     */
    public function unreadCount()
    {
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        if (! $currentUser instanceof User) {
            return response()->json(['unread_count' => 0, 'latest' => []]);
        }

        $baseQuery = Notification::forUser($currentUser);
        $unreadCount = (clone $baseQuery)->unread($currentUser)->count();
        $latest = (clone $baseQuery)->with('user')->latest()->take(10)->get()->map(function (Notification $item) use ($currentUser) {
            return [
                'id' => $item->id,
                'title' => $item->title,
                'message' => $item->message,
                'type' => $item->type,
                'icon' => $item->icon,
                'color' => $item->color,
                'is_read' => $item->isReadBy($currentUser),
                'read_entry' => $item->readEntryFor($currentUser),
                'action_url' => $item->action_url,
                'user_name' => $item->user ? $item->user->name : 'System',
                'user_avatar' => $item->user && $item->user->avatar ? asset($item->user->avatar) : null,
                'time_ago' => $item->created_at->diffForHumans(),
                'data' => $item->data,
                'view_url' => route('admin.notifications.show', $item),
            ];
        });

        return response()->json([
            'unread_count' => $unreadCount,
            'latest' => $latest,
        ]);
    }

    /**
     * View notification details and record this viewer's read receipt in JSON.
     */
    public function show(Request $request, Notification $notification)
    {
        $currentUser = $this->authorizeAccess($notification);

        if (! $notification->isReadBy($currentUser)) {
            $notification->markAsRead($currentUser, Notification::detectMacAddress($request->ip()));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'notification' => [
                    'id' => $notification->id,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'icon' => $notification->icon,
                    'color' => $notification->color,
                    'is_read' => $notification->isReadBy($currentUser),
                    'read_at' => $notification->readAtFor($currentUser)?->toIso8601String(),
                    'read_entry' => $notification->readEntryFor($currentUser),
                    'read_receipts' => $currentUser->isAdmin() ? $notification->readReceiptsByRole() : null,
                    'action_url' => $notification->action_url,
                    'created_at' => $notification->created_at->format('M d, Y h:i A'),
                    'user_name' => $notification->user ? $notification->user->name : 'System Notification',
                    'user_email' => $notification->user ? $notification->user->email : null,
                    'user_role' => $notification->user ? $notification->user->role : null,
                ],
            ]);
        }

        if ($notification->action_url) {
            return redirect($notification->action_url);
        }

        return redirect()->route('admin.notifications.index');
    }

    /**
     * Toggle read / unread status independently for the current viewer.
     */
    public function toggleRead(Request $request, Notification $notification)
    {
        $currentUser = $this->authorizeAccess($notification);

        if ($notification->isReadBy($currentUser)) {
            $notification->markAsUnread($currentUser);
            $status = 'unread';
        } else {
            $notification->markAsRead($currentUser, Notification::detectMacAddress($request->ip()));
            $status = 'read';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_read' => $notification->isReadBy($currentUser),
                'status' => $status,
                'read_entry' => $notification->readEntryFor($currentUser),
                'message' => "Notification marked as {$status} for your account.",
            ]);
        }

        flash()->success("Notification marked as {$status} for your account.");

        return back();
    }

    /**
     * Mark all unread notifications as read independently for the current viewer.
     */
    public function markAllRead(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        if (! $currentUser instanceof User) {
            abort(401);
        }

        $mac = Notification::detectMacAddress($request->ip());
        Notification::forUser($currentUser)
            ->unread($currentUser)
            ->chunkById(100, function ($items) use ($currentUser, $mac) {
                foreach ($items as $item) {
                    $item->markAsRead($currentUser, $mac);
                }
            });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read for your account.',
            ]);
        }

        flash()->success('All notifications marked as read for your account.');

        return back();
    }

    /**
     * Delete a single notification.
     */
    public function destroy(Request $request, Notification $notification)
    {
        $this->authorizeAccess($notification);

        $notification->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification deleted.',
            ]);
        }

        flash()->delete('Notification deleted successfully.');

        return back();
    }

    /**
     * Bulk actions (mark read, mark unread, delete selected).
     */
    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $ids = $request->input('ids', []);

        if (empty($ids) || ! is_array($ids)) {
            flash()->warning('Please select at least one notification.');

            return back();
        }

        /** @var User|null $currentUser */
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        if (! $currentUser instanceof User) {
            abort(401);
        }

        $mac = Notification::detectMacAddress($request->ip());
        $query = Notification::forUser($currentUser)->whereIn('id', $ids);

        if ($action === 'mark_read') {
            $query->chunkById(100, function ($items) use ($currentUser, $mac) {
                foreach ($items as $item) {
                    $item->markAsRead($currentUser, $mac);
                }
            });
            $msg = 'Selected notifications marked as read for your account.';
            $status = 'success';
        } elseif ($action === 'mark_unread') {
            $query->chunkById(100, function ($items) use ($currentUser) {
                foreach ($items as $item) {
                    $item->markAsUnread($currentUser);
                }
            });
            $msg = 'Selected notifications marked as unread for your account.';
            $status = 'info';
        } elseif ($action === 'delete') {
            $query->delete();
            $msg = 'Selected notifications deleted.';
            $status = 'delete';
        } else {
            flash()->danger('Invalid action.');

            return back();
        }

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $msg]);
        }

        flash()->$status($msg);

        return back();
    }

    /**
     * Clear all notifications that the current viewer has already read.
     */
    public function clearRead(Request $request)
    {
        /** @var User|null $currentUser */
        $currentUser = Auth::user() ?? Auth::guard('admin')->user();
        if (! $currentUser instanceof User) {
            abort(401);
        }

        Notification::forUser($currentUser)->read($currentUser)->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'All read notifications cleared.',
            ]);
        }

        flash()->info('All read notifications have been cleared.');

        return back();
    }

    /**
     * Authorize access to a notification and return the authenticated user.
     */
    private function authorizeAccess(Notification $notification): User
    {
        /** @var User|null $user */
        $user = Auth::user() ?? Auth::guard('admin')->user();
        if (! $user instanceof User) {
            abort(401);
        }

        if ($user->isAdmin()) {
            return $user;
        }

        $isBroadcast = data_get($notification->data, 'audience') === 'all';
        if ((int) $notification->user_id !== (int) $user->id && ! $isBroadcast) {
            abort(403, 'Unauthorized access to this notification.');
        }

        return $user;
    }
}
