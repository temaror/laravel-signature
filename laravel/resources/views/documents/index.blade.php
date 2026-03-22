<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Сохранённые документы</title>
    <style>
        :root { --bg: #f4f6f8; --card: #fff; --border: #e2e8f0; --accent: #2563eb; --text: #0f172a; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 24px; line-height: 1.5; }
        .wrap { max-width: 960px; margin: 0 auto; }
        h1 { font-size: 1.35rem; margin: 0 0 16px; font-weight: 600; }
        .top { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-bottom: 20px; }
        a.link { color: var(--accent); text-decoration: none; font-weight: 500; }
        a.link:hover { text-decoration: underline; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { padding: 10px 12px; text-align: left; border-bottom: 1px solid var(--border); }
        th { background: #f8fafc; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: .02em; color: #64748b; }
        tr:last-child td { border-bottom: none; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 0.75rem; font-weight: 500; }
        .badge-yes { background: #dcfce7; color: #166534; }
        .badge-no { background: #f1f5f9; color: #64748b; }
        .btn { display: inline-block; padding: 6px 12px; border-radius: 8px; background: var(--accent); color: #fff; text-decoration: none; font-size: 0.85rem; font-weight: 500; }
        .btn:hover { filter: brightness(1.05); }
        .flash { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 0.9rem; }
        .muted { color: #64748b; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1 style="margin:0; flex:1">Сохранённые документы</h1>
        <a class="link" href="{{ route('home') }}">← Новая анкета</a>
    </div>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    <div class="card">
        @if ($documents->isEmpty())
            <p style="padding: 24px; margin: 0; color: #64748b;">Записей пока нет. Заполните форму на главной и нажмите «Сохранить в базу».</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ФИО</th>
                        <th>ИИН</th>
                        <th>Дата</th>
                        <th>ЭЦП</th>
                        <th>Создан</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($documents as $doc)
                        <tr>
                            <td>{{ $doc->id }}</td>
                            <td>{{ $doc->fio }}</td>
                            <td>{{ $doc->iin }}</td>
                            <td>{{ $doc->doc_date->format('d.m.Y') }}</td>
                            <td>
                                @if ($doc->hasSignature())
                                    <span class="badge badge-yes">есть</span>
                                @else
                                    <span class="badge badge-no">нет</span>
                                @endif
                            </td>
                            <td class="muted">{{ $doc->created_at->format('d.m.Y H:i') }}</td>
                            <td><a class="btn" href="{{ route('documents.export.pdf', $doc) }}">PDF</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($documents->hasPages())
                <div style="padding: 12px 16px; border-top: 1px solid var(--border);" class="muted">
                    {{ $documents->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
</body>
</html>
