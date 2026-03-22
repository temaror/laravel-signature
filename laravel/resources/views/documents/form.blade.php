<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Документ — PDF и подпись</title>
    <style>
        :root { --bg: #f4f6f8; --card: #fff; --border: #e2e8f0; --accent: #2563eb; --text: #0f172a; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 24px; line-height: 1.5; }
        .wrap { max-width: 640px; margin: 0 auto; }
        .nav-top { margin-bottom: 16px; }
        .nav-top a { color: var(--accent); text-decoration: none; font-weight: 500; font-size: 0.95rem; }
        .nav-top a:hover { text-decoration: underline; }
        h1 { font-size: 1.35rem; margin: 0 0 8px; font-weight: 600; }
        p.lead { margin: 0 0 24px; color: #64748b; font-size: 0.95rem; }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
        label { display: block; font-weight: 500; font-size: 0.875rem; margin-bottom: 6px; }
        input[type="text"], input[type="date"], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 1rem;
        }
        textarea { min-height: 140px; resize: vertical; }
        .field { margin-bottom: 18px; }
        .err { color: #b91c1c; font-size: 0.8rem; margin-top: 4px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
        button, .btn {
            cursor: pointer; border: none; border-radius: 8px; padding: 10px 18px; font-size: 0.95rem; font-weight: 500;
        }
        .btn-primary { background: var(--accent); color: #fff; }
        .btn-secondary { background: #e2e8f0; color: #1e293b; }
        .btn:disabled { opacity: 0.55; cursor: not-allowed; }
        .nca { margin-top: 28px; padding-top: 20px; border-top: 1px dashed var(--border); }
        .nca h2 { font-size: 1rem; margin: 0 0 8px; }
        .nca .hint { font-size: 0.85rem; color: #64748b; margin-bottom: 12px; }
        #signStatus { font-size: 0.875rem; margin-top: 10px; color: #334155; }
        #signatureOut {
            width: 100%; min-height: 100px; font-family: ui-monospace, monospace; font-size: 0.75rem;
            margin-top: 10px; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: #f8fafc;
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="nav-top">
        <a href="{{ route('documents.index') }}">Сохранённые документы →</a>
    </div>
    <h1>Анкета документа</h1>
    <p class="lead">Заполните поля, при необходимости получите ЭЦП через NCALayer. Сохранение в базу — с подписью или без (пустое поле подписи).</p>

    <div class="card">
        <form id="docForm" method="post" action="{{ route('document.pdf') }}">
            @csrf
            <div class="field">
                <label for="fio">ФИО</label>
                <input type="text" id="fio" name="fio" value="{{ old('fio') }}" required maxlength="255" autocomplete="name">
                @error('fio')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="iin">ИИН (12 цифр)</label>
                <input type="text" id="iin" name="iin" value="{{ old('iin') }}" required pattern="\d{12}" inputmode="numeric" maxlength="12" autocomplete="off">
                @error('iin')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="doc_date">Дата</label>
                <input type="date" id="doc_date" name="doc_date" value="{{ old('doc_date') }}" required>
                @error('doc_date')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="body">Текст</label>
                <textarea id="body" name="body" required maxlength="10000">{{ old('body') }}</textarea>
                @error('body')<div class="err">{{ $message }}</div>@enderror
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary" formaction="{{ route('document.pdf') }}" formmethod="post">Скачать PDF</button>
                <button type="submit" class="btn btn-secondary" formaction="{{ route('documents.store') }}" formmethod="post">Сохранить в базу</button>
            </div>
        </form>

        <div class="nca">
            <h2>Подпись через NCALayer (CMS)</h2>
            <p class="hint">Установите <a href="https://pki.gov.kz/ncalayer/" target="_blank" rel="noopener">NCALayer</a>, запустите его и нажмите кнопку ниже. Будет сформирован тот же PDF, что и на сервере, в Base64 и открыто окно выбора ключа для подписи.</p>
            <div class="actions">
                <button type="button" class="btn btn-secondary" id="btnSign">Подписать PDF (NCALayer)</button>
            </div>
            <div id="signStatus"></div>
            <label for="signatureOut" style="margin-top:12px">Подпись (Base64 CMS) — подставляется из NCALayer; для сохранения «без ЭЦП» оставьте пустым:</label>
            <textarea id="signatureOut" name="signature_cms" form="docForm" readonly placeholder="После успешного подписания здесь появится CMS…">{{ old('signature_cms') }}</textarea>
            @error('signature_cms')<div class="err" style="margin-top:8px">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/ncalayer-js-client@1.5.10/ncalayer-client.js"></script>
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const form = document.getElementById('docForm');
    const btnSign = document.getElementById('btnSign');
    const signStatus = document.getElementById('signStatus');
    const signatureOut = document.getElementById('signatureOut');

    function collectPayload() {
        const fd = new FormData(form);
        const body = new URLSearchParams();
        body.append('_token', fd.get('_token'));
        body.append('fio', fd.get('fio'));
        body.append('iin', fd.get('iin'));
        body.append('doc_date', fd.get('doc_date'));
        body.append('body', fd.get('body'));
        return body;
    }

    btnSign.addEventListener('click', async function () {
        if (!form.reportValidity()) return;
        signStatus.textContent = 'Запрос PDF для подписи…';
        signatureOut.value = '';
        btnSign.disabled = true;
        try {
            const res = await fetch(@json(route('document.pdf.base64')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: collectPayload(),
            });
            if (!res.ok) {
                const err = await res.json().catch(function () { return {}; });
                let msg = err.message || ('HTTP ' + res.status);
                if (err.errors) {
                    const first = Object.values(err.errors)[0];
                    if (Array.isArray(first) && first[0]) msg = first[0];
                }
                throw new Error(msg);
            }
            const data = await res.json();
            if (!data.base64) throw new Error('Пустой ответ сервера');

            if (typeof NCALayerClient === 'undefined') {
                throw new Error('Библиотека NCALayer не загружена');
            }
            const client = new NCALayerClient();
            signStatus.textContent = 'Подключение к NCALayer…';
            await client.connect();
            signStatus.textContent = 'Выберите ключ и подпишите документ в окне NCALayer…';
            const sig = await client.basicsSignCMS(
                NCALayerClient.basicsStorageAll,
                data.base64,
                NCALayerClient.basicsCMSParamsDetached,
                NCALayerClient.basicsSignerSignAny,
            );
            signatureOut.value = sig;
            signStatus.textContent = 'Подпись получена.';
        } catch (e) {
            console.error(e);
            signStatus.textContent = 'Ошибка: ' + (e.message || e);
        } finally {
            btnSign.disabled = false;
        }
    });
})();
</script>
</body>
</html>
