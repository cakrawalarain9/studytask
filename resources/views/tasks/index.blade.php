<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>

    <style>
        body{
            background:#0F172A;
            font-family:Arial, sans-serif;
            margin:0;
            padding:40px;
            color:white;
        }

        .container{
            max-width:1200px;
            margin:auto;

        }

        h1{
            color:#F472B6;
        }

        .btn{
            background:#F472B6;
            color:white;
            text-decoration:none;
            padding:10px 20px;
            border-radius:8px;
            display:inline-block;
            margin-bottom:20px;
        }

        .search-filter{
            margin:20px 0;
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .search-filter input{
            padding:10px;
            width:250px;
            border:none;
            border-radius:8px;
        }

        .search-filter select{
            padding:10px;
            border:none;
            border-radius:8px;
        }

        .filter-btn{
            background:#F472B6;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:8px;
            cursor:pointer;
        }

        .reset-btn{
            background:#64748B;
            color:white;
            text-decoration:none;
            padding:10px 15px;
            border-radius:8px;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:15px;
            margin:25px 0;
        }

        .card{
            background:#F472B6;
            color:white;
            padding:20px;
            border-radius:15px;
            text-align:center;
        }

        .card h3{
            margin:0;
            font-size:16px;
        }

        .card h1{
            margin-top:10px;
            color:white;
        }

        .progress-container{
            background:white;
            border-radius:15px;
            padding:20px;
            margin-bottom:25px;
        }

        .progress-title{
            color:#0F172A;
            font-weight:bold;
            margin-bottom:10px;
        }

        .progress-bar{
            height:25px;
            background:#ddd;
            border-radius:20px;
            overflow:hidden;
        }

        .progress-fill{
            height:100%;
            background:#22C55E;
            text-align:center;
            color:white;
            line-height:25px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            color:black;
        }

        th{
            background:#F472B6;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border:1px solid #ddd;
        }

        tr:nth-child(even){
            background:#f5f5f5;
        }

        .pending{
            color:red;
            font-weight:bold;
        }

        .completed{
            color:green;
            font-weight:bold;
        }

        .edit-btn{
            background:#0EA5E9;
            color:white;
            text-decoration:none;
            padding:8px 12px;
            border-radius:5px;
            margin-right:5px;
        }

        .delete-btn{
            background:#EF4444;
            color:white;
            border:none;
            padding:8px 12px;
            border-radius:5px;
            cursor:pointer;
        }

        .action{
            display:flex;
            gap:5px;
            align-items:center;
        }

        form{
            margin:0;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>📋 To Do List Management</h1>

    <a href="{{ route('tasks.create') }}" class="btn">
        + Tambah Task
    </a>

    <form method="GET" class="search-filter">

        <input
            type="text"
            name="search"
            placeholder="🔍 Cari task..."
            value="{{ request('search') }}"
        >

        <select name="status">

            <option value="">
                Semua Status
            </option>

            <option value="Pending"
                {{ request('status') == 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Completed"
                {{ request('status') == 'Completed' ? 'selected' : '' }}>
                Completed
            </option>

        </select>

        <button type="submit" class="filter-btn">
            Cari
        </button>

        <a href="{{ route('tasks.index') }}" class="reset-btn">
            Reset
        </a>

    </form>

    <div class="stats">

        <div class="card">
            <h3>📋 Total Task</h3>
            <h1>{{ $totalTasks }}</h1>
        </div>

        <div class="card">
            <h3>✅ Completed</h3>
            <h1>{{ $completedTasks }}</h1>
        </div>

        <div class="card">
            <h3>⏳ Pending</h3>
            <h1>{{ $pendingTasks }}</h1>
        </div>

        <div class="card">
            <h3>🔥 High Priority</h3>
            <h1>{{ $highPriorityTasks }}</h1>
        </div>

    </div>

    <div class="progress-container">

        <div class="progress-title">
            Progress Penyelesaian Task
        </div>

        <div class="progress-bar">

            <div class="progress-fill"
                 style="width: {{ $progress }}%;">

                {{ $progress }}%

            </div>

        </div>

    </div>

    <table>
        <tr>
            <th>Judul</th>
            <th>Prioritas</th>
            <th>Deadline</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->title }}</td>
            <td>{{ $task->priority }}</td>
            <td>{{ $task->deadline }}</td>
            <td class="{{ $task->status == 'Completed' ? 'completed' : 'pending' }}">
                {{ $task->status }}
            </td>

            <td>
                <div class="action">

                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="edit-btn">
                        Edit
                    </a>

                    <form action="{{ route('tasks.destroy', $task->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="delete-btn"
                                onclick="return confirm('Yakin ingin menghapus task ini?')">
                            Hapus
                        </button>

                    </form>

                </div>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>