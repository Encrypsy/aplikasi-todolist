<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Todolist</title>
</head>
<body>
    <h1>Todolist Beranda</h1>
    <form action="{{ route('buatTask') }}" method="POST">
        @csrf
        <input type="text" name="task" placeholder="Masukkan task">
        <button type="submit">
            Kirim
        </button>
    </form>

    <br>
    <hr>
    <br>

    <ul>
        @foreach ($data as $task)
            <li>
                {{ $task->task }}
            </li>
            <form action="{{ route('hapusTask', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">
                    Selesai
                </button>
            </form>
        @endforeach
    </ul>
</body>
</html>