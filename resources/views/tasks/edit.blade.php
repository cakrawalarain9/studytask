<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <style>
       body{
    background:#F8BBD0;
    font-family:Arial, sans-serif;
    padding:40px;
}

.card{
    max-width:700px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

h1{
    color:#0F172A;
    text-align:center;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:8px;
    color:#0F172A;
    font-weight:bold;
}

input,
textarea,
select{
    width:100%;
    padding:12px;
    border:2px solid #F472B6;
    border-radius:10px;
    margin-bottom:20px;
    box-sizing:border-box;
    font-size:15px;
}

textarea{
    height:120px;
}

.btn-update{
    width:100%;
    background:#0F172A;
    color:#F8BBD0;
    border:none;
    padding:14px;
    border-radius:10px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

.btn-update:hover{
    background:#1E293B;
}

.btn-back{
    display:inline-block;
    text-decoration:none;
    color:#0F172A;
    font-weight:bold;
    margin-bottom:20px;
}
    </style>
</head>

<body>

<div class="card">

    <a href="{{ route('tasks.index') }}" class="btn-back">
        ← Kembali
    </a>

    <h1>🌿 Edit Task</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul Task</label>
        <input
            type="text"
            name="title"
            value="{{ $task->title }}"
            required
        >

        <label>Deskripsi</label>
        <textarea name="description">{{ $task->description }}</textarea>

        <label>Prioritas</label>
        <select name="priority">

            <option value="Low"
                {{ $task->priority == 'Low' ? 'selected' : '' }}>
                Low
            </option>

            <option value="Medium"
                {{ $task->priority == 'Medium' ? 'selected' : '' }}>
                Medium
            </option>

            <option value="High"
                {{ $task->priority == 'High' ? 'selected' : '' }}>
                High
            </option>

        </select>

        <label>Deadline</label>
        <input
            type="date"
            name="deadline"
            value="{{ $task->deadline }}"
        >

        <label>Status</label>
        <select name="status">

            <option value="Pending"
                {{ $task->status == 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Completed"
                {{ $task->status == 'Completed' ? 'selected' : '' }}>
                Completed
            </option>

        </select>

        <button type="submit" class="btn-update">
            ✅ Update Task
        </button>

    </form>

</div>

</body>
</html>