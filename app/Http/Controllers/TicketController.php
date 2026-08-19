<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::latest()->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'     => 'required|string|max:100',
            'phone_number'      => 'required|numeric', // Validasi angka
            'issue_description' => 'required|string|min:10', // Minimal 10 karakter
        ]);

        Ticket::create([
            'customer_name'     => $request->customer_name,
            'phone_number'      => $request->phone_number,
            'issue_description' => $request->issue_description,
            'status'            => 'pending',
        ]);

        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dibuat!');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:pending,process,completed',
        ]);

        $ticket->update(['status' => $request->status]);

        return redirect()->route('tickets.index')->with('success', 'Status tiket berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Tiket berhasil dihapus!');
    }
}