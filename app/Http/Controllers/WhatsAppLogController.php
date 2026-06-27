<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppLog;
use Illuminate\Http\Request;

class WhatsAppLogController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'all');

        $query = WhatsAppLog::where('user_id', auth()->id())
            ->with('order')
            ->latest();

        if ($type !== 'all') {
            $query->where('recipient_type', $type);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('whatsapp.logs', compact('logs', 'type'));
    }
}
