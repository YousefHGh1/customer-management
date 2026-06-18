<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('user')->latest();

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('model')) {
            $query->where('auditable_type', 'like', '%'.$request->input('model').'%');
        }

        $logs = $query->paginate(30)->withQueryString();

        return view('audit-logs.index', compact('logs'));
    }
}
