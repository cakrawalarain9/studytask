<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Task</title>
    <style>
        :root {
            --primary: #18754b;
            --primary-dark: #125b3a;
            --background: #f3f6f4;
            --text: #172b23;
            --muted: #617269;
            --border: #dce5df;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
        }

        a { text-decoration: none; }

        .container {
            width: min(100% - 32px, 720px);
            margin: 34px auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            color: var(--muted);
            font-weight: 600;
        }

        .back-link:hover { color: var(--primary); }

        .card {
            padding: 28px 30px;
            background: #fff;
            border: 1px solid #e0e8e3;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(23, 43, 35, .04);
        }

        h1 {
            margin: 0;
            font-size: 25px;
            letter-spacing: -.6px;
            line-height: 1.25;
        }

        .subtitle {
            margin: 6px 0 24px;
            color: var(--muted);
        }

        .field { margin-bottom: 18px; min-width: 0; }

        label, legend {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .optional {
            margin-left: 4px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 400;
        }

        input[type="text"], input[type="date"], textarea {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            background: #fff;
            font: inherit;
            transition: border-color .18s, box-shadow .18s;
        }

        input::placeholder, textarea::placeholder { color: #87958c; }

        textarea {
            min-height: 110px;
            resize: vertical;
            line-height: 1.5;
        }

        input:hover, textarea:hover { border-color: #a7b8ad; }

        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(24, 117, 75, .12);
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        fieldset {
            margin: 0;
            padding: 0;
            border: 0;
        }

        .priority-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .priority-option {
            position: relative;
        }

        .priority-option input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .priority-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            margin: 0;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff;
            cursor: pointer;
        }

        .priority-option input:checked + label {
            border-color: var(--primary);
            background: #edf7f1;
            color: var(--primary-dark);
            box-shadow: 0 0 0 2px rgba(24, 117, 75, .10);
        }

        .field-error {
            margin-top: 5px;
            color: #b43c35;
            font-size: 12px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            border-top: 1px solid #e7ede8;
            padding-top: 19px;
            margin-top: 4px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            transition: background .18s;
        }

        .save-btn { background: var(--primary); color: #fff; }
        .save-btn:hover { background: var(--primary-dark); }

        .cancel-btn {
            background: #fff;
            color: var(--muted);
            border-color: var(--border);
        }

        .cancel-btn:hover { background: #f2f6f3; }

        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 3px solid #8dccaa;
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
            .container { width: min(100% - 24px, 720px); margin: 20px auto; }
            .card { padding: 21px 18px; }
            h1 { font-size: 23px; }
            .field-grid { grid-template-columns: 1fr; gap: 0; }
            .actions .btn { flex: 1; }
        }

        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>
    <main class="container">
        <a href="{{ route('tasks.index') }}" class="back-link">
            <span aria-hidden="true">←</span> Kembali ke daftar task
        </a>

        <section class="card" aria-labelledby="page-title">
            <h1 id="page-title">Tambah Task</h1>
            <p class="subtitle">Catat pekerjaan baru dan tentukan tenggatnya.</p>

            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="title">Judul Task</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Persiapkan laporan mingguan"
                        maxlength="255"
                        required
                        autofocus
                    >
                    @error('title')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="description">
                        Deskripsi <span class="optional">(opsional)</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="5000"
                        placeholder="Tambahkan detail, catatan, atau hasil yang diharapkan"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-grid">
                    <fieldset class="field">
                        <legend>Prioritas</legend>
                        <div class="priority-options">
                            @foreach(['Low' => 'Rendah', 'Medium' => 'Sedang', 'High' => 'Tinggi'] as $value => $label)
                                <div class="priority-option">
                                    <input
                                        type="radio"
                                        id="priority-{{ strtolower($value) }}"
                                        name="priority"
                                        value="{{ $value }}"
                                        {{ old('priority', 'Low') == $value ? 'checked' : '' }}
                                        required
                                    >
                                    <label for="priority-{{ strtolower($value) }}">{{ $label }}</label>
                                </div>
                            @endforeach
                        </div>
                        @error('priority')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </fieldset>

                    <div class="field">
                        <label for="deadline">Deadline</label>
                        <input
                            type="date"
                            name="deadline"
                            id="deadline"
                            value="{{ old('deadline') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                        @error('deadline')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('tasks.index') }}" class="btn cancel-btn">Batal</a>
                    <button type="submit" class="btn save-btn">Simpan Task</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
