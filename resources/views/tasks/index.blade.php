<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List Management</title>

    <style>
        :root {
            --primary: #18754b;
            --primary-dark: #125b3a;
            --background: #f3f6f4;
            --surface: #ffffff;
            --text: #172b23;
            --muted: #617269;
            --border: #e0e8e3;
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

        button, input, select { font: inherit; }
        a { text-decoration: none; }
        form { margin: 0; }

        button:focus-visible, a:focus-visible,
        input:focus-visible, select:focus-visible {
            outline: 3px solid #8dccaa;
            outline-offset: 3px;
        }

        /* HEADER */
        .header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1500px;
            margin: auto;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .brand { display: flex; align-items: center; gap: 13px; }

        .brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #e5f4ea;
            color: var(--primary);
            display: grid;
            place-items: center;
            font-size: 23px;
            font-weight: 700;
            flex-shrink: 0;
        }

        h1 {
            margin: 0;
            color: var(--text);
            font-size: clamp(20px, 2.5vw, 27px);
            line-height: 1.2;
            letter-spacing: -0.6px;
        }

        h2 { margin: 0; font-size: 16px; font-weight: 650; }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 600;
            white-space: nowrap;
            transition: background .18s ease;
        }

        .primary-btn { color: white; background: var(--primary); }
        .primary-btn:hover { background: var(--primary-dark); }

        .container {
            max-width: 1500px;
            margin: auto;
            padding: 25px 35px 40px;
        }

        /* PENCARIAN & FILTER */
        .search-filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 25px;
        }

        .search-filter input, .search-filter select {
            min-height: 42px;
            padding: 10px 13px;
            border: 1px solid #d7e2da;
            border-radius: 9px;
            color: var(--text);
            background: var(--surface);
        }

        .search-filter input { width: min(300px, 100%); }
        .search-filter input::placeholder { color: #748479; }

        .reset-btn {
            border-color: var(--border);
            background: transparent;
            color: var(--muted);
        }

        .reset-btn:hover { background: #e8efe9; }

        /* LAYOUT: RINGKASAN KIRI, TABEL KANAN */
        .dashboard {
            display: grid;
            grid-template-columns: minmax(350px, 36%) minmax(0, 1fr);
            align-items: start;
            gap: 20px;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 3px 15px rgba(23, 43, 35, .035);
            min-width: 0;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 20px 16px;
        }

        .task-count, .description {
            color: var(--muted);
            font-size: 12px;
        }

        /* BINTANG PROGRESS + STATISTIK VERTIKAL */
        .summary-content {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
            align-items: center;
            gap: 16px;
            padding: 4px 18px 20px;
        }

        .progress-container { text-align: center; min-width: 0; }

        .star {
            position: relative;
            width: min(100%, 174px);
            aspect-ratio: 1;
            margin: 0 auto 14px;
            display: grid;
            place-items: center;
            isolation: isolate;
        }

        .star-shape {
            position: absolute;
            inset: 0;
            z-index: -1;
            background: #e1f0e5;
            overflow: hidden;
            clip-path: polygon(
                50% 0%, 64% 33%, 100% 38%, 74% 63%,
                80% 100%, 50% 82%, 20% 100%, 26% 63%,
                0% 38%, 36% 33%
            );
        }

        .progress-fill {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--progress);
            background: #65bd8a;
            transition: height .4s ease;
        }

        .progress-number {
            position: relative;
            top: 5px;
            color: #104c30;
            font-size: clamp(24px, 3vw, 37px);
            line-height: 1;
            font-weight: 750;
            letter-spacing: -1.5px;
            font-variant-numeric: tabular-nums;
        }

        .progress-title { font-weight: 650; font-size: 14px; }
        .progress-container .description { margin-top: 5px; }

        .stats { display: grid; gap: 10px; }

        .stat-card {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 69px;
            padding: 11px 10px;
            border: 1px solid var(--border);
            border-radius: 11px;
            min-width: 0;
        }

        .stat-icon {
            width: 35px;
            height: 35px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 9px;
            font-size: 19px;
            font-weight: 650;
            background: #edf2ee;
            color: #526a5c;
        }

        .stat-icon.success { background: #e5f5ea; color: #217449; }
        .stat-icon.waiting { background: #fff3dc; color: #936117; }
        .stat-icon.urgent { background: #fceae7; color: #b3433a; }

        .stat-label { font-size: 12px; color: var(--muted); }
        .stat-number {
            font-size: 24px;
            font-weight: 700;
            line-height: 1.12;
            margin-top: 3px;
            font-variant-numeric: tabular-nums;
        }

        /* TABEL TASK */
        .table-responsive { overflow-x: auto; }

        table {
            width: 100%;
            min-width: 550px;
            border-collapse: collapse;
            text-align: left;
        }

        thead { background: #f4f7f5; }

        th {
            color: #53655a;
            font-size: 12px;
            font-weight: 650;
            padding: 13px 11px;
            white-space: nowrap;
        }

        td {
            padding: 15px 11px;
            border-top: 1px solid #e9efeb;
            vertical-align: middle;
            font-size: 13px;
        }

        th:first-child, td:first-child { padding-left: 20px; }
        th:last-child, td:last-child { padding-right: 20px; }
        td.task-title { font-weight: 600; overflow-wrap: anywhere; }
        .deadline { color: var(--muted); white-space: nowrap; }
        tbody tr:hover { background: #f8fbf8; }

        /* BADGE PRIORITAS & STATUS */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 650;
            white-space: nowrap;
        }

        .badge::before {
            content: "";
            display: block;
            width: 6px;
            height: 6px;
            background: currentColor;
            border-radius: 50%;
        }

        .high { background: #fceae7; color: #ad3934; }
        .medium, .pending { background: #fff3dc; color: #8d5b13; }
        .low { background: #e8f1f7; color: #365f7a; }
        .completed { background: #e5f5ea; color: #216d45; }
        .neutral { background: #edf1ee; color: #52645a; }

        .action { display: flex; align-items: center; gap: 6px; }

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 10px;
            min-height: 34px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 7px;
            cursor: pointer;
            white-space: nowrap;
        }

        .edit-btn { color: var(--primary); }
        .edit-btn:hover { background: #e8f5eb; }
        .delete-btn { color: #b3433a; }
        .delete-btn:hover { background: #fceae7; }

        .empty-state {
            padding: 38px 15px;
            text-align: center;
            color: var(--muted);
        }

        .table-footer {
            border-top: 1px solid var(--border);
            padding: 13px 20px;
            color: var(--muted);
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .dashboard { grid-template-columns: 1fr; }
            .summary-content {
                grid-template-columns: minmax(135px, .65fr) minmax(0, 1fr);
            }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .star { width: min(130px, 100%); }
        }

        @media (max-width: 600px) {
            .header-inner, .container { padding: 18px 15px; }
            .header-inner { align-items: flex-start; }
            .search-filter { gap: 8px; }
            .search-filter input { width: 100%; }
            .search-filter select { flex: 1; min-width: 125px; }
            .dashboard { gap: 16px; }
            .summary-content {
                grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr);
                gap: 10px;
                padding: 0 12px 14px;
            }
            .stats { grid-template-columns: 1fr; gap: 7px; }
            .stat-card { min-height: 54px; padding: 8px; }
            .stat-icon { width: 29px; height: 29px; font-size: 16px; }
            .stat-label { font-size: 11px; }
            .stat-number { font-size: 20px; }
            .panel-header { padding: 15px 14px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>

<body>

    <header class="header">
        <div class="header-inner">

            <div class="brand">
                <div class="brand-icon" aria-hidden="true">✓</div>
                <h1>To Do List Management</h1>
            </div>

            <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span style="color:var(--muted); font-size:13px;">{{ auth()->user()->name }}</span>
                <a href="{{ route('tasks.create') }}" class="btn primary-btn">
                    <span aria-hidden="true">+</span> Tambah Task
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn reset-btn">Logout</button>
                </form>
            </div>

        </div>
    </header>

    <main class="container">

        @if (session('success'))
            <div style="margin-bottom:18px; padding:12px 14px; border-radius:9px; background:#e5f5ea; color:#216d45; border:1px solid #bfe3ca;">
                {{ session('success') }}
            </div>
        @endif

        {{-- PENCARIAN & FILTER --}}
        <form method="GET" action="{{ route('tasks.index') }}" class="search-filter">

            <input
                type="search"
                name="search"
                placeholder="Cari task..."
                aria-label="Cari task"
                value="{{ request('search') }}"
            >

            <select name="status" aria-label="Filter status">
                <option value="">Semua Status</option>
                <option value="Pending"
                    {{ request('status') == 'Pending' ? 'selected' : '' }}>
                    Pending
                </option>
                <option value="Completed"
                    {{ request('status') == 'Completed' ? 'selected' : '' }}>
                    Completed
                </option>
            </select>

            <button type="submit" class="btn primary-btn">Cari</button>

            <a href="{{ route('tasks.index') }}" class="btn reset-btn">
                Reset
            </a>

        </form>

        <div class="dashboard">

            {{-- BAGIAN KIRI: PROGRESS & STATISTIK --}}
            <section class="panel" aria-labelledby="summary-heading">

                <div class="panel-header">
                    <h2 id="summary-heading">Ringkasan Task</h2>
                </div>

                <div class="summary-content">

                    <div class="progress-container">
                        <div
                            class="star"
                            role="progressbar"
                            aria-label="Progress penyelesaian task"
                            aria-valuemin="0"
                            aria-valuemax="100"
                            aria-valuenow="{{ $progress }}"
                        >
                            <div class="star-shape" aria-hidden="true">
                                <div class="progress-fill"
                                     style="--progress: {{ $progress }}%;"></div>
                            </div>

                            <span class="progress-number" aria-hidden="true">
                                {{ $progress }}%
                            </span>
                        </div>

                        <div class="progress-title">Progress</div>
                        <div class="description">
                            {{ $completedTasks }} dari {{ $totalTasks }} task selesai
                        </div>
                    </div>

                    <div class="stats">

                        <div class="stat-card">
                            <div class="stat-icon" aria-hidden="true">☷</div>
                            <div>
                                <div class="stat-label">Total Task</div>
                                <div class="stat-number">{{ $totalTasks }}</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon success" aria-hidden="true">✓</div>
                            <div>
                                <div class="stat-label">Completed</div>
                                <div class="stat-number">{{ $completedTasks }}</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon waiting" aria-hidden="true">◷</div>
                            <div>
                                <div class="stat-label">Pending</div>
                                <div class="stat-number">{{ $pendingTasks }}</div>
                            </div>
                        </div>

                        <div class="stat-card">
                            <div class="stat-icon urgent" aria-hidden="true">!</div>
                            <div>
                                <div class="stat-label">High Priority</div>
                                <div class="stat-number">{{ $highPriorityTasks }}</div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            {{-- BAGIAN KANAN: TABEL DAFTAR TASK --}}
            <section class="panel" aria-labelledby="tasks-heading">

                <div class="panel-header">
                    <h2 id="tasks-heading">Daftar Task</h2>
                    <span class="task-count">{{ $tasks->count() }} task</span>
                </div>

                <div class="table-responsive">

                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Judul</th>
                                <th scope="col">Prioritas</th>
                                <th scope="col">Deadline</th>
                                <th scope="col">Status</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($tasks as $task)
                                @php
                                    $priorityClass = [
                                        'High' => 'high',
                                        'Medium' => 'medium',
                                        'Low' => 'low',
                                    ][$task->priority] ?? 'neutral';

                                    $statusClass = [
                                        'Completed' => 'completed',
                                        'Pending' => 'pending',
                                    ][$task->status] ?? 'neutral';
                                @endphp

                                <tr>
                                    <td class="task-title">{{ $task->title }}</td>

                                    <td>
                                        <span class="badge {{ $priorityClass }}">
                                            {{ $task->priority }}
                                        </span>
                                    </td>

                                    <td class="deadline">{{ $task->deadline }}</td>

                                    <td>
                                        <span class="badge {{ $statusClass }}">
                                            {{ $task->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="action">

                                            <a href="{{ route('tasks.edit', $task->id) }}"
                                               class="action-btn edit-btn">
                                                Edit
                                            </a>

                                            <form action="{{ route('tasks.toggle-status', $task->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="action-btn">
                                                    {{ $task->status === 'Completed' ? 'Buka lagi' : 'Selesai' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('tasks.destroy', $task->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus task ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete-btn">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        Tidak ada task yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <div class="table-footer">
                    Menampilkan {{ $tasks->count() }} dari {{ $totalTasks }} task
                </div>

            </section>
        </div>
    </main>

</body>
</html>
