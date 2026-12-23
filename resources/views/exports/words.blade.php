<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BookVocab Word Summary</title>
    <style>
        body { font: 14px/1.45 Arial, sans-serif; color: #222; margin: 32px; }
        h1 { margin-bottom: 4px; }
        .summary { margin: 12px 0 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 7px; text-align: left; vertical-align: top; }
        th { background: #eee; }
        .actions { margin-bottom: 20px; }
        @media print { .actions { display: none; } body { margin: 12mm; } }
    </style>
</head>
<body>
    <div class="actions"><button type="button" onclick="window.print()">Print / Save as PDF</button></div>
    <h1>BookVocab Word Summary</h1>
    <div class="summary">Total: {{ $summary['total'] }} | New: {{ $summary['new'] }} | Remembered: {{ $summary['known'] }} | Need practice: {{ $summary['need_practice'] }}</div>
    <table>
        <thead><tr><th>Word</th><th>Meaning</th><th>Definition</th><th>Part of speech</th><th>Book</th><th>Memory status</th></tr></thead>
        <tbody>
        @forelse ($vocabularies as $vocabulary)
            <tr>
                <td>{{ $vocabulary->word }}</td>
                <td>{{ $vocabulary->meaning }}</td>
                <td>{{ $vocabulary->definition }}</td>
                <td>{{ $vocabulary->part_of_speech ?: '—' }}</td>
                <td>{{ $vocabulary->book?->title ?: '—' }}</td>
                <td>{{ match ($vocabulary->latestReview?->result) { 'known' => 'Remembered', 'need_practice' => 'Need practice', default => 'New' } }}</td>
            </tr>
        @empty
            <tr><td colspan="6">No words have been inscribed.</td></tr>
        @endforelse
        </tbody>
    </table>
</body>
</html>
