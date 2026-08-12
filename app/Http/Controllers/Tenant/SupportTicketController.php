<?php

namespace App\Http\Controllers\Tenant;

use App\Models\SupportTicket;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SupportTicketController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::where('tenant_id', auth()->user()->tenant->id)
            ->latest()
            ->get();

        return view('tenant.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tenant.tickets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
        ]);

        SupportTicket::create([
            'tenant_id' => auth()->user()->tenant->id,
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
        ]);

        return redirect()->route('tenant.tickets.index')->with('success', 'Support ticket created successfully.');
    }

    public function show(SupportTicket $ticket)
    {
        if ($ticket->tenant_id !== auth()->user()->tenant->id) {
            abort(403);
        }

        return view('tenant.tickets.show', compact('ticket'));
    }
}
