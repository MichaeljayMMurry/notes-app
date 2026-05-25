<!DOCTYPE html>
<html>
<head>
    <title>Notes App</title>
    <style>
        .success-box {
    background-color: #28a745;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-family: Arial, sans-serif;
    font-size: 14px;
    box-shadow: 0px 5px 20px rgba(0,0,0,0.4);
    animation: fadeIn 0.4s ease;
}

/* smooth entrance */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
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

        /* 🔥 MAIN LAYOUT */
.main-container {
    display: flex;
    align-items: center;
    padding: 40px;
    gap: 40px;
}

/* LEFT SIDE */
.left-content {
    flex: 1;
    max-width: 600px;
}

/* RIGHT SIDE */
.right-content {
    flex: 1;
    display: flex;
    justify-content: center; /* center inside its area */
}

/* 🖼️ IMAGE */
.halo-img {
    width: 100%;
    max-width: 500px; /* control size here */
    border-radius: 20px;
    box-shadow: 0px 15px 40px rgba(0,0,0,0.6);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
}

/* 🔥 HOVER (FIXED — no breaking transform) */
.halo-img:hover {
    transform: scale(1.05) translateY(-10px);
    box-shadow: 0px 25px 60px rgba(0,0,0,0.8);
}

        h1 {
            font-size: 60px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -2px;
            text-shadow: 4px 4px 10px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }

        .add-btn {
            display: inline-block;
            margin-bottom: 30px;
            padding: 12px 28px;
            background-color: #e8c12a;
            color: #1a1a1a;
            text-decoration: none;
            font-weight: 900;
            font-size: 16px;
            text-transform: uppercase;
            border-radius: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(232, 193, 42, 0.4);
        }

        .add-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(232, 193, 42, 0.6);
        }

        .notes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        .note-card {
            background-color: #2a2a2a;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .note-card:hover {
            transform: translateY(-8px);
            box-shadow: 0px 20px 50px rgba(0,0,0,0.6);
        }

        .note-card h3 {
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #e8c12a;
            margin-bottom: 10px;
        }

        .note-card p {
            font-family: Arial, sans-serif;
            font-size: 15px;
            color: #cccccc;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-actions {
            display: flex;
            gap: 10px;
        }

        .edit-btn {
            padding: 8px 20px;
            background-color: #4a90e2;
            color: white;
            text-decoration: none;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            border-radius: 6px;
            transition: transform 0.2s ease;
        }

        .edit-btn:hover {
            transform: translateY(-3px);
        }

        .delete-btn {
            padding: 8px 20px;
            background-color: #e24a4a;
            color: white;
            border: none;
            font-weight: 900;
            font-size: 13px;
            text-transform: uppercase;
            border-radius: 6px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .delete-btn:hover {
            transform: translateY(-3px);
        }

        .empty-msg {
            font-family: Arial, sans-serif;
            font-size: 18px;
            color: #888;
            margin-top: 20px;
        }

        /* 📱 RESPONSIVE (important) */
        @media (max-width: 900px) {
            .main-container {
                flex-direction: column;
                align-items: center;
            }

            .left-content, .right-content {
                width: 100%;
            }

            .right-content {
                margin-top: 30px;
            }
        }
    </style>
</head>
<body>

<div class="main-container">

    <!-- LEFT SIDE (UNCHANGED FUNCTIONALITY) -->
    <div class="left-content">
        @if(session('success'))
    <div class="success-box">
        ✔ {{ session('success') }}
    </div>
@endif
<div style="display:flex; justify-content:flex-end; margin-bottom:20px;">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="
            background:#ff4d4d;
            color:white;
            padding:8px 16px;
            border:none;
            border-radius:8px;
            font-weight:bold;
            cursor:pointer;
        ">
            Logout
        </button>
    </form>
</div>
        <h1>My Notes</h1>
        <a href="{{ route('notes.create') }}" class="add-btn">+ Add New Note</a>

        @if($notes->isEmpty())
            <p class="empty-msg">No notes yet. Create your first one!</p>
        @else
            <div class="notes-grid">
                @foreach ($notes as $note)
                    <div class="note-card">
                        <h3>{{ $note->title }}</h3>
                        <p>{{ $note->content }}</p>

                        <div class="card-actions">
                            <a href="{{ route('notes.edit', $note->id) }}" class="edit-btn">Edit</a>

                            <form action="{{ route('notes.destroy', $note->id) }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this note?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- RIGHT SIDE IMAGE -->
    <div class="right-content">
        <img src="{{ asset('images/masterchief2.jpg') }}" class="halo-img" alt="Master Chief">
    </div>

</div>

</body>
</html>