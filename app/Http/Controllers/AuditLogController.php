<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'q'           => trim((string) $request->query('q')),
            'action'      => trim((string) $request->query('action')),
            'entity_type' => trim((string) $request->query('entity_type')),
            'user_id'     => trim((string) $request->query('user_id')),
            'from'        => trim((string) $request->query('from')),
            'to'          => trim((string) $request->query('to')),
        ];

        $logs = AuditLog::with('user')
            ->filter($filters)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'role']);
        $actions = AuditLog::ALLOWED_ACTIONS;
        $modules = AuditLog::ALLOWED_MODULES;

        $summary = [
            'total'   => AuditLog::count(),
            'today'   => AuditLog::whereDate('created_at', today())->count(),
            'exports' => AuditLog::where('action', 'export')->count(),
            'deletes' => AuditLog::where('action', 'delete')->count(),
        ];

        return view('audit-logs.index', compact('logs', 'users', 'actions', 'modules', 'filters', 'summary'));
    }
}
