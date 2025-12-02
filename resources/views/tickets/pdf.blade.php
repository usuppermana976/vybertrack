<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Tiket</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 20px; color: #333; text-transform: uppercase; }
        .header p { margin: 5px 0; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background-color: #2c3e50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        
        .badge { padding: 3px 6px; border-radius: 3px; color: white; font-size: 10px; font-weight: bold; }
        .open { background-color: #dc2626; }
        .dev { background-color: #d97706; }
        .resolved { background-color: #16a34a; }
        .closed { background-color: #4b5563; }
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Aktivitas VyberTrack</h1>
        <p>Dicetak pada: {{ now()->format('d F Y, H:i') }} | Oleh: {{ Auth::user()->name }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">ID</th>
                <th width="30%">Judul Masalah</th>
                <th width="20%">Pelapor</th>
                <th width="15%">Status</th>
                <th width="10%">Prioritas</th>
                <th width="20%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $ticket)
            <tr>
                <td>#{{ $ticket->id }}</td>
                <td>{{ $ticket->title }}</td>
                <td>{{ $ticket->user->name }}</td>
                <td>
                    @if($ticket->status == 'open') <span class="badge open">OPEN</span>
                    @elseif($ticket->status == 'development') <span class="badge dev">DEV</span>
                    @elseif($ticket->status == 'resolved') <span class="badge resolved">FIXED</span>
                    @else <span class="badge closed">CLOSED</span>
                    @endif
                </td>
                <td>{{ strtoupper($ticket->priority) }}</td>
                <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dokumen rahasia internal PT Vyberlabs. Dilarang menyebarluaskan tanpa izin.
    </div>
</body>
</html>