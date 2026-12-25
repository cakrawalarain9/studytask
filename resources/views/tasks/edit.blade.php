<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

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
            background: #ffffff;
            border: 1px solid #e0e8e3;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(23, 43, 35, .04);
        }

        h1 {
            margin: 0 0 24px;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -.6px;
            line-height: 1.25;
        }

        form { margin: 0; }

        .field { margin-bottom: 18px; min-width: 0; }

        label {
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

        input, textarea, select {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            background: #ffffff;
            font: inherit;
            transition: border-color .18s, box-shadow .18s;
        }

        input::placeholder, textarea::placeholder { color: #87958c; }

        textarea {
            min-height: 100px;
            resize: vertical;
            line-height: 1.5;
        }

        input:hover, textarea:hover, select:hover { border-color: #a7b8ad; }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(24, 117, 75, .12);
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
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

        .save-btn {
            background: var(--primary);
            color: white;
        }

        .save-btn:hover { background: var(--primary-dark); }

        .cancel-btn {
            background: #ffffff;
            color: var(--muted);
            border-color: var(--border);
        }

        .cancel-btn:hover { background: #f2f6f3; }

        a:focus-visible, button:focus-visible {
            outline: 3px solid #8dccaa;
            outline-offset: 3px;
        }

        @media (max-width: 600px) {
            .container { margin: 20px auto; }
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

            <h1 id="page-title">Edit Task</h1>

            <form action="{{ route('tasks.update', $task->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="field">
                    <label for="title">Judul Task</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $task->title) }}"
                        placeholder="Masukkan judul task"
                        required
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
                        rows="3"
                        placeholder="Tambahkan detail task"
                    >{{ old('description', $task->description) }}</textarea>
                    @error('description')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field-grid">

                    <div class="field">
                        <label for="priority">Prioritas</label>
                        <select name="priority" id="priority" required>
                            @foreach(['Low', 'Medium', 'High'] as $priority)
                                <option value="{{ $priority }}"
                                    {{ old('priority', $task->priority) == $priority ? 'selected' : '' }}>
                                    {{ $priority }}
                                </option>
                            @endforeach
                        </select>
                        @error('priority')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="deadline">Deadline</label>
                        <input
                            type="date"
                            name="deadline"
                            id="deadline"
                            value="{{ old('deadline', substr((string) $task->deadline, 0, 10)) }}"
                            required
                        >
                        @error('deadline')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="status">Status</label>
                        <select name="status" id="status" required>
                            @foreach(['Pending', 'Progress', 'Completed'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $task->status) == $status ? 'selected' : '' }}>
                                    {{ ['Pending' => 'Belum Mulai', 'Progress' => 'Sedang Dikerjakan', 'Completed' => 'Selesai'][$status] }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="actions">
                    <a href="{{ route('tasks.index') }}" class="btn cancel-btn">
                        Batal
                    </a>
                    <button type="submit" class="btn save-btn">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>

    </main>

</body>
</html>
