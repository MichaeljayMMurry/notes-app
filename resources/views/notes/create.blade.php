<!DOCTYPE html>
<html>
<head>
    <title>Create Note</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #1a1a1a;
            font-family: 'Arial Black', sans-serif;
            color: white;
            min-height: 100vh;
            padding: 40px;
        }

        h1 {
            font-size: 60px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -2px;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.5);
            margin-bottom: 30px;
        }

        /* 🔥 ERROR BOX */
        .error-box {
            background-color: #e24a4a;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.4);
            font-family: Arial, sans-serif;
        }

        .error-box ul {
            list-style: none;
        }

        .error-box li {
            margin-bottom: 5px;
        }

        form {
            background-color: #2a2a2a;
            padding: 30px;
            border-radius: 16px;
            max-width: 600px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.4);
        }

        label {
            display: block;
            font-size: 14px;
            text-transform: uppercase;
            color: #e8c12a;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            background-color: #1a1a1a;
            border: 2px solid #444;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-family: Arial, sans-serif;
            margin-bottom: 20px;
            outline: none;
            transition: border 0.2s ease;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #e8c12a;
        }

        textarea {
            resize: vertical;
            height: 150px;
        }

        .btn-row {
            display: flex;
            gap: 12px;
        }

        .submit-btn {
            padding: 12px 28px;
            background-color: #e8c12a;
            color: #1a1a1a;
            border: none;
            font-weight: 900;
            font-size: 15px;
            text-transform: uppercase;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(232, 193, 42, 0.4);
        }

        .submit-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(232, 193, 42, 0.6);
        }

        .cancel-btn {
            padding: 12px 28px;
            background-color: #444;
            color: white;
            text-decoration: none;
            font-weight: 900;
            font-size: 15px;
            text-transform: uppercase;
            border-radius: 8px;
            transition: transform 0.2s ease;
        }

        .cancel-btn:hover {
            transform: translateY(-4px);
        }
    </style>
</head>
<body>

    <h1>Create Note</h1>

    <!-- 🔥 VALIDATION ERRORS -->
    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('notes.store') }}" method="POST">
        @csrf

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter title...">

        <label>Content</label>
        <textarea name="content" placeholder="Enter content...">{{ old('content') }}</textarea>

        <div class="btn-row">
            <button type="submit" class="submit-btn">Save Note</button>
            <a href="{{ route('notes.index') }}" class="cancel-btn">Cancel</a>
        </div>
    </form>

</body>
</html>