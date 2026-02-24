<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1F2937; }
        h2 { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid rgba(109, 40, 217, 0.20); padding: 6px 8px; text-align: left; }
        th { background: #EDE9FE; font-weight: 600; color: #4C1D95; }
        tr:nth-child(even) { background: #FFF7E6; }
    </style>
</head>
<body>
    <h2>{{ $title }}</h2>
    <table>
        <thead>
            <tr>
                @foreach($headings as $heading)
                    <th>{{ ucwords(str_replace('_', ' ', $heading)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($headings as $heading)
                        <td>{{ $row[$heading] ?? '' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($headings) }}">No data</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
