<!DOCTYPE html>
<html>
<head>
    <title>Edit Note</title>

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
        }

        /* 🔥 LAYOUT */
        .main-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px;
            gap: 40px;
        }

        .form-container {
            width: 50%;
        }

        .image-container {
            width: 50%;
            display: flex;
            justify-content: center;
        }

        /* 🖼️ IMAGE */
        .halo-img {
            width: 100%;
            max-width: 450px;
            border-radius: 20px;
            box-shadow: 0px 20px 60px rgba(0,0,0,0.7);
            transition: transform 0.4s ease;
        }

        .halo-img:hover {
            transform: scale(1.05) translateY(-10px);
        }

        /* 🔥 TITLE */
        h1 {
            font-size: 50px;
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        /* 🔥 FORM */
        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: #aaa;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
            font-size: 14px;
            font-family: Arial, sans-serif;
        }

        textarea {
            resize: none;
        }

        /* 🔥 BUTTONS */
        .btn-group {
            display: flex;
            gap: 10px;
        }

        .update-btn {
            padding: 10px 24px;
            background-color: #e8c12a;
            color: #1a1a1a;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .update-btn:hover {
            transform: translateY(-3px);
        }

        .cancel-btn {
            padding: 10px 24px;
            background-color: #444;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
        }

        .cancel-btn:hover {
            background-color: #666;
        }

        /* 📱 RESPONSIVE */
        @media (max-width: 900px) {
            .main-container {
                flex-direction: column;
                padding: 30px;
            }

            .form-container,
            .image-container {
                width: 100%;
            }
        }
    </style>

</head>
<body>

<div class="main-container">

    <!-- LEFT: FORM -->
    <div class="form-container">
        <h1>Edit Note</h1>

        <form action="{{ route('notes.update', $note->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Title:</label>
            <input type="text" name="title" value="{{ $note->title }}" required>

            <label>Content:</label>
            <textarea name="content" rows="5">{{ $note->content }}</textarea>

            <div class="btn-group">
                <button type="submit" class="update-btn">Update</button>
                <a href="{{ route('notes.index') }}" class="cancel-btn">Cancel</a>
            </div>
        </form>
    </div>

    <!-- RIGHT: IMAGE -->
    <div class="image-container">
        <img src="{{ asset('images/masterchief2.jpg') }}" class="halo-img">
    </div>

</div>

</body>
</html>