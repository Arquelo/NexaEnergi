<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TEMP — Enviar correo cotización</title>
    <style>
        :root {
            --bg: #0f172a;
            --card: #1e293b;
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --ok: #4ade80;
            --err: #f87171;
            --border: #334155;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, sans-serif;
            background: radial-gradient(circle at top, #1e3a5f, var(--bg));
            color: var(--text);
            display: grid;
            place-items: center;
            padding: 1.5rem;
        }
        .card {
            width: min(440px, 100%);
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 20px 50px rgba(0,0,0,.35);
        }
        h1 { margin: 0 0 .35rem; font-size: 1.25rem; }
        p { margin: 0 0 1.25rem; color: var(--muted); font-size: .9rem; line-height: 1.45; }
        label { display: block; font-size: .85rem; margin-bottom: .4rem; color: var(--muted); }
        input[type="number"] {
            width: 100%;
            padding: .75rem .9rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #0b1220;
            color: var(--text);
            font-size: 1rem;
            margin-bottom: 1rem;
        }
        button {
            width: 100%;
            border: 0;
            border-radius: 10px;
            padding: .85rem 1rem;
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover { filter: brightness(1.08); }
        .msg {
            margin-bottom: 1rem;
            padding: .75rem .9rem;
            border-radius: 10px;
            font-size: .88rem;
            line-height: 1.4;
            word-break: break-word;
        }
        .msg.ok { background: rgba(74, 222, 128, .12); color: var(--ok); border: 1px solid rgba(74,222,128,.35); }
        .msg.err { background: rgba(248, 113, 113, .12); color: var(--err); border: 1px solid rgba(248,113,113,.35); }
        .badge {
            display: inline-block;
            font-size: .7rem;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: .5rem;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Ruta temporal</div>
        <h1>Enviar cotización por correo</h1>
        <p>Ingresa el ID de la cotización. Se asegura el PDF en disco y se envía al correo registrado en esa cotización.</p>

        @if (session('temp_mail_ok'))
            <div class="msg ok">{{ session('temp_mail_ok') }}</div>
        @endif

        @if (session('temp_mail_error'))
            <div class="msg err">{{ session('temp_mail_error') }}</div>
        @endif

        @if ($errors->any())
            <div class="msg err">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('temp.enviar-correo-cotizacion') }}">
            @csrf
            <label for="cotizacion_id">ID de cotización</label>
            <input
                id="cotizacion_id"
                name="cotizacion_id"
                type="number"
                min="1"
                step="1"
                required
                value="{{ old('cotizacion_id') }}"
                placeholder="Ej. 1"
            >
            <button type="submit">Generar PDF (si falta) y enviar correo</button>
        </form>
    </div>
</body>
</html>
