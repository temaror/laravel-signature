<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12pt; color: #111; }
        h1 { font-size: 16pt; margin-bottom: 1em; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5em; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; vertical-align: top; }
        th { background: #f5f5f5; width: 28%; }
        .body-block { white-space: pre-wrap; word-wrap: break-word; }
    </style>
</head>
<body>
    <h1>Документ</h1>
    <table>
        <tr>
            <th>ФИО</th>
            <td>{{ $d['fio'] }}</td>
        </tr>
        <tr>
            <th>ИИН</th>
            <td>{{ $d['iin'] }}</td>
        </tr>
        <tr>
            <th>Дата</th>
            <td>{{ \Illuminate\Support\Carbon::parse($d['doc_date'])->format('d.m.Y') }}</td>
        </tr>
    </table>
    <p><strong>Текст</strong></p>
    <div class="body-block">{{ $d['body'] }}</div>

    @if (!empty($d['signature_cms'] ?? null))
        <p style="margin-top: 1.5em;"><strong>Электронная подпись (CMS, Base64)</strong></p>
        <p style="font-size: 8pt; font-family: DejaVu Sans Mono, monospace; word-break: break-all; line-height: 1.35;">{{ $d['signature_cms'] }}</p>
    @elseif (!empty($showNoSignatureLine ?? false))
        <p style="margin-top: 1.5em; color: #666;"><em>Подпись ЭЦП не сохранялась.</em></p>
    @endif
</body>
</html>
