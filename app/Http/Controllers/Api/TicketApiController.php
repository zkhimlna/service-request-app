<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketApiController extends Controller
{
    public function getPendingTickets()
    {
        $tickets = Ticket::where('status', 'pending')->get();
        return response()->json([
            'status' => 'success',
            'data'   => $tickets
        ]);
    }

    public function notifyStatus(Request $request, int $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Tiket tidak ditemukan'
            ], 404);
        }

        // Ambil status dari request body, default ke 'process' jika kosong
        $newStatus = $request->input('status', 'process');
        
        // Update dan Simpan ke Database
        $ticket->status = $newStatus;
        $ticket->save(); 

        return response()->json([
            'status'  => 'success',
            'message' => 'Status tiket berhasil diperbarui',
            'data'    => $ticket
        ]);
    }
    public function getProcessTickets()
{
    $tickets = Ticket::where('status', 'process')->get();

    return response()->json([
        'status'  => 'success',
        'message' => 'Data tiket process berhasil diambil.',
        'data'    => $tickets
    ]);
}
}