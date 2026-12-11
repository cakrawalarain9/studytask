<!DOCTYPE html>
<html>
<head>
    <title>Tambah Task</title>

    <style>
        body{
            background:#0F172A;
            font-family:Arial, sans-serif;
            color:white;
            padding:40px;
        }

        .card{
            background:#1E293B;
            max-width:600px;
            margin:auto;
            padding:30px;
            border-radius:15px;
        }

        h1{
            color:#F472B6;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:12px;
            margin-top:5px;
            margin-bottom:15px;
            border-radius:8px;
            border:none;
        }

        button{
            background:#F472B6;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            cursor:pointer;
        }

        button:hover{
            opacity:0.9;
        }
    </style>
</head>
<body>

<div class="card">

<h1>Tambah Task</h1>

<form action="{{ route('tasks.store') }}" method="POST">
    @csrf

    <input
        type="text"
        name="title"
        placeholder="Judul Task"
        required
    >

    <textarea
        name="description"
        placeholder="Deskripsi"
    ></textarea>

    <select name="priority">
        <option value="Low">Low</option>
        <option value="Medium">Medium</option>
        <option value="High">High</option>
    </select>

    <input
        type="date"
        name="deadline"
        required
    >

    <button type="submit">
        Simpan Task
    </button>

</form>

</div>

</body>
</html>