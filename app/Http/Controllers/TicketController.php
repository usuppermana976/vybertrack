<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function index(Request $request) {
        // 1. Query Data Tabel
        $query = Ticket::with('user')->latest();
        
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $tickets = $query->paginate(10)->withQueryString();

        // 2. LOGIC STATISTIK (Dashboard Info)
        $userId = auth()->id();
        $stats = [];

        if ($userId === 1) {
            // STATISTIK ADMIN (Global / Semua Data)
            $stats['total'] = Ticket::count();
            $stats['pending'] = Ticket::where('status', 'open')->count();
            $stats['completed'] = Ticket::where('status', 'resolved')->count();
            $stats['label'] = "GLOBAL_DATA"; 
        } else {
            // STATISTIK KARYAWAN (Data Pribadi Saja)
            $stats['total'] = Ticket::where('user_id', $userId)->count();
            $stats['pending'] = Ticket::where('user_id', $userId)->where('status', 'open')->count();
            $stats['completed'] = Ticket::where('user_id', $userId)->where('status', 'resolved')->count();
            $stats['label'] = "MY_STATS"; 
        }

        return view('dashboard', compact('tickets', 'stats'));
    }

    public function create() { return view('tickets.create'); }

    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high,critical',
            'image' => 'nullable|image|max:2048',
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('evidence'), $filename);
            $imagePath = 'evidence/' . $filename;
        }
        Ticket::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'open',
            'image' => $imagePath,
        ]);
        return redirect()->route('dashboard')->with('success', 'Tiket berhasil dibuat!');
    }

    public function show(Ticket $ticket) { return view('tickets.show', compact('ticket')); }
    public function edit(Ticket $ticket) { return view('tickets.edit', compact('ticket')); }

    public function update(Request $request, Ticket $ticket)
    {
        // Validasi 'sometimes' agar fleksibel
        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'priority' => 'sometimes|required|in:low,medium,high,critical',
            'status' => 'sometimes|required|in:open,development,resolved,closed,rejected', 
            'image' => 'nullable|image|max:2048',
            'admin_note' => 'nullable|string',
        ]);

        $dataToUpdate = [];

        // Logic User Biasa
        if (auth()->id() !== 1) {
             $dataToUpdate = [
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
            ];
        }

        // Logic Admin (Bisa update Status ATAU Note terpisah)
        if (auth()->id() === 1) {
            if ($request->has('status')) $dataToUpdate['status'] = $request->status;
            if ($request->has('admin_note')) $dataToUpdate['admin_note'] = $request->admin_note;
        }

        if ($request->hasFile('image')) {
            if ($ticket->image && file_exists(public_path($ticket->image))) {
                unlink(public_path($ticket->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('evidence'), $filename);
            $ticket->image = 'evidence/' . $filename;
            $dataToUpdate['image'] = 'evidence/' . $filename;
        }

        $ticket->update($dataToUpdate);
        return redirect()->route('dashboard')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Ticket $ticket) {
        if (auth()->id() !== 1 && auth()->id() !== $ticket->user_id) { abort(403, 'Akses Ditolak'); }
        if ($ticket->image && file_exists(public_path($ticket->image))) unlink(public_path($ticket->image));
        $ticket->delete();
        return redirect()->route('dashboard')->with('success', 'Tiket dihapus!');
    }

    public function exportPdf() {
        $tickets = Ticket::with('user')->latest()->get();
        $pdf = Pdf::loadView('tickets.pdf', compact('tickets'));
        return $pdf->download('laporan-tiket.pdf');
    }

    public function exportOnePdf(Ticket $ticket) {
        $pdf = Pdf::loadView('tickets.pdf_single', compact('ticket'));
        return $pdf->download('laporan-tiket-'.$ticket->id.'.pdf');
    }
}