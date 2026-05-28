<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Personal Information</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f5f1ea;
            --card: #ffffff;
            --ink: #1f1f1f;
            --muted: #6b6b6b;
            --accent: #1b6a4a;
            --border: #e0d9cf;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Space Grotesk", "Segoe UI", sans-serif;
            color: var(--ink);
            background: linear-gradient(120deg, #f5f1ea 0%, #efe7dd 100%);
        }

        .page {
            max-width: 920px;
            margin: 40px auto;
            padding: 0 16px 48px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        h1 {
            margin: 0 0 16px;
            font-size: 28px;
            letter-spacing: 0.2px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px 16px;
        }

        label {
            display: block;
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
        }

        .actions {
            margin-top: 14px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        button {
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            cursor: pointer;
        }

        .errors {
            margin-bottom: 16px;
            padding: 12px;
            border: 1px solid #e7c9c9;
            background: #fff3f3;
            border-radius: 8px;
            color: #7a1f1f;
        }

        .gallery {
            margin-top: 24px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 16px;
        }

        .tile {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
        }

        .tile img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .tile p {
            margin: 10px 0 0;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>Personal Information</h1>

            <form method="POST" action="{{ route('studentinfo.store') }}" enctype="multipart/form-data">
                @csrf

                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-grid">
                    <div>
                        <label for="name">Name</label>
                        <input id="name" name="name" type="text" required>
                    </div>

                    <div>
                        <label for="two_by_two_id">2x2 Id</label>
                        <input id="two_by_two_id" name="two_by_two_id" type="text" required>
                    </div>

                    <div>
                        <label for="birthdate">Birthdate</label>
                        <input id="birthdate" name="birthdate" type="date" required>
                    </div>

                    <div>
                        <label for="email_address">Email Address</label>
                        <input id="email_address" name="email_address" type="email" required>
                    </div>

                    <div>
                        <label for="image">2x2 ID</label>
                        <input id="image" name="image" type="file" accept="image/*" required>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit">Save</button>
                </div>
            </form>
        </div>

        @if (!empty($students) && $students->count())
            <div class="gallery">
                @foreach ($students as $student)
                    <div class="tile">
                        <img src="{{ asset('images/' . $student->image) }}" alt="{{ $student->name }}">
                        <p>{{ $student->name }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>