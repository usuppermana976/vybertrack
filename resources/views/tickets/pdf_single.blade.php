<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara Tiket #{{ $ticket->id }}</title>
    <style>
        body { font-family: sans-serif; color: #333; font-size: 14px; }
        
        .header { text-align: center; border-bottom: 3px double #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; }
        .header p { margin: 5px 0; font-size: 12px; color: #666; }

        .meta-box { border: 1px solid #000; padding: 15px; margin-bottom: 20px; background-color: #f0f0f0; }
        
        .row { margin-bottom: 10px; border-bottom: 1px dashed #ccc; padding-bottom: 5px; }
        .row:last-child { border-bottom: none; }
        
        .label { font-weight: bold; width: 180px; display: inline-block; }
        .value { display: inline-block; font-family: monospace; font-size: 14px; }

        .status-badge { padding: 3px 8px; color: white; border-radius: 3px; font-size: 12px; font-weight: bold; }
        
        .section-title { background-color: #333; color: white; padding: 5px 10px; font-weight: bold; margin-bottom: 10px; margin-top: 20px; }
        
        .description-box { border: 1px solid #ccc; padding: 15px; min-height: 100px; text-align: justify; }
        
        .evidence-img { max-width: 100%; max-height: 400px; border: 5px solid #eee; display: block; margin: 10px auto; }
        
        .footer { position: fixed; bottom: 30px; width: 100%; text-align: center; font-size: 10px; color: #999; }
        
        .ttd-table { width: 100%; margin-top: 50px; text-align: center; }
        .ttd-box { height: 80px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>BERITA ACARA PERBAIKAN</h1>
        <p>Sistem Manajemen Insiden & Bug - PT Vyberlabs Teknologi</p>
    </div>

    <div class="meta-box">
        <div class="row">
            <span class="label">ID TIKET:</span>
            <span class="value">#{{ $ticket->id }}</span>
        </div>
        <div class="row">
            <span class="label">PELAPOR:</span>
            <span class="value">{{ $ticket->user->name }} ({{ $ticket->user->email }})</span>
        </div>
        <div class="row">
            <span class="label">TANGGAL LAPOR:</span>
            <span class="value">{{ $ticket->created_at->format('d F Y, Pukul H:i') }} WIB</span>
        </div>
        <div class="row">
            <span class="label">STATUS TERAKHIR:</span>
            <span class="value" style="text-transform: uppercase; font-weight: bold;">
                {{ $ticket->status }}
            </span>
        </div>
        <div class="row">
            <span class="label">PRIORITAS:</span>
            <span class="value" style="text-transform: uppercase;">{{ $ticket->priority }}</span>
        </div>
    </div>

    <div class="section-title">DETAIL PERMASALAHAN</div>
    <div class="row">
        <span class="label">JUDUL ISU:</span>
        <span class="value" style="font-weight: bold;">{{ $ticket->title }}</span>
    </div>
    
    <p style="font-weight: bold; margin-bottom: 5px;">KRONOLOGI / DESKRIPSI:</p>
    <div class="description-box">
        {{ $ticket->description }}
    </div>

    @if($ticket->image)
        <div class="section-title">LAMPIRAN BUKTI (EVIDENCE)</div>
        <div style="text-align: center;">
            <img src="{{ public_path($ticket->image) }}" class="evidence-img">
        </div>
    @endif

    <table class="ttd-table">
        <tr>
            <td width="50%">
                Dilaporkan Oleh,<br>
                <div class="ttd-box"></div>
                <b>( {{ $ticket->user->name }} )</b>
            </td>
            <td width="50%">
                Mengetahui, IT Support<br>
                <div class="ttd-box"></div>
                <b>( Admin VyberTrack )</b>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dokumen ini dicetak otomatis dari sistem pada {{ now()->format('d/m/Y H:i:s') }}.
    </div>

</body>
</html>