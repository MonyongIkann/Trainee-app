<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Pendataan Tugas Trainee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }

        body {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .form-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 2.5rem;
            max-width: 600px;
            width: 100%;
        }

        .form-container h1 {
            color: var(--primary);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .form-group label {
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            padding: 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-top: 1.5rem;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-reset {
            background: #6c757d;
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 0.5rem;
        }

        .btn-reset:hover {
            background: #5a6268;
        }

        .back-link {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            position: absolute;
            top: 2rem;
            left: 2rem;
        }

        .back-link:hover {
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <a href="{{ route('dashboard') }}" class="back-link">← Kembali</a>

    <div class="form-container">
        <h1>✏️ Edit Task</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tasks.update', $task->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
                <label for="trainee_id">Nama Trainee</label>
                <input type="text" class="form-control" value="{{ $task->trainee->name }}" disabled>
            </div>

            <div class="form-group mb-3">
                <label for="task">Tugas</label>
                <input type="text" name="task" id="task" class="form-control" value="{{ $task->task }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="desc">Deskripsi Tugas</label>
                <textarea name="desc" id="desc" class="form-control" rows="4" required>{{ $task->desc }}</textarea>
            </div>

            <div class="form-group mb-3">
                <label for="start_date">Tanggal Start</label>
                <input type="datetime-local" name="start_date" id="start_date" class="form-control" value="{{ $task->start_date->format('Y-m-d\TH:i') }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="deadline">Deadline</label>
                <input type="datetime-local" name="deadline" id="deadline" class="form-control" value="{{ $task->deadline->format('Y-m-d\TH:i') }}" required>
            </div>

            <button type="submit" class="btn-submit">💾 Update Task</button>
            <button type="reset" class="btn-reset">🔄 Reset ke Data Awal</button>
        </form>
    </div>
</body>
</html>
