<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Resmi Laporan TEFA</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5; }
        .page { max-width: 800px; margin: 0 auto; padding: 32px; }
        h1 { color: #14583f; text-align: center; margin-bottom: 4px; }
        .subtitle { text-align: center; color: #64748b; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #cbd5e1; padding: 10px 12px; text-align: left; }
        th { background: #ecfdf5; width: 48%; }
        .footer { margin-top: 48px; text-align: right; }
    </style>
</head>
<body>
<div class="page">
    <h1>LAPORAN TEACHING FACTORY</h1>
    <p class="subtitle">Dokumen Ringkasan Resmi Operasional TEFA</p>
    <p><strong>Periode:</strong>
        {{ $dateFrom ? \Carbon\Carbon::parse($dateFrom)->format('d-m-Y') : 'Awal data' }}
        s.d.
        {{ $dateTo ? \Carbon\Carbon::parse($dateTo)->format('d-m-Y') : 'Tanggal unduh' }}
    </p>
    <table>
        <tr><th>Total Pesanan</th><td>{{ number_format($totalOrders, 0, ',', '.') }}</td></tr>
        <tr><th>Pesanan Dibayar</th><td>{{ number_format($paidOrders, 0, ',', '.') }}</td></tr>
        <tr><th>Total Pendapatan</th><td>Rp {{ number_format($revenue, 0, ',', '.') }}</td></tr>
        <tr><th>Jumlah Produksi</th><td>{{ number_format($totalProductions, 0, ',', '.') }}</td></tr>
        <tr><th>Total Kuantitas Produksi</th><td>{{ number_format($productionQuantity, 0, ',', '.') }}</td></tr>
        <tr><th>QC Lulus</th><td>{{ number_format($qcPassed, 0, ',', '.') }}</td></tr>
        <tr><th>QC Revisi</th><td>{{ number_format($qcRevision, 0, ',', '.') }}</td></tr>
        <tr><th>QC Pending</th><td>{{ number_format($qcPending, 0, ',', '.') }}</td></tr>
    </table>
    <div class="footer">
        <p>Dokumen dibuat secara otomatis oleh Sistem TEFA.</p>
        <p>{{ $generatedAt->locale('id')->translatedFormat('d F Y, H:i') }}</p>
    </div>
</div>
</body>
</html>
