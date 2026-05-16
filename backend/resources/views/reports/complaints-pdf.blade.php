<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Complaints report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .meta { margin-bottom: 16px; color: #444; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .muted { color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <h1>Complaints report</h1>
    <div class="meta">
        <div>Period: {{ $from->format('Y-m-d') }} — {{ $to->format('Y-m-d') }}</div>
        <div>Generated for: {{ $generatedFor }}</div>
    </div>

    <div class="muted">By status (in period)</div>
    <table>
        <thead>
            <tr><th>Status</th><th>Count</th></tr>
        </thead>
        <tbody>
            @forelse ($byStatus as $status => $count)
                <tr>
                    <td>{{ $status }}</td>
                    <td>{{ $count }}</td>
                </tr>
            @empty
                <tr><td colspan="2">No data</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="muted" style="margin-top: 20px;">Complaints</div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Client</th>
                <th>Agent</th>
                <th>Category</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($complaints as $c)
                <tr>
                    <td>{{ $c->id }}</td>
                    <td>{{ $c->title }}</td>
                    <td>{{ $c->status }}</td>
                    <td>{{ $c->client?->name }}</td>
                    <td>{{ $c->agent?->name ?? '—' }}</td>
                    <td>{{ $c->category?->name }}</td>
                    <td>{{ $c->created_at?->format('Y-m-d') }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No complaints in this period.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
