<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Room | PRH Bill</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 15px 25px;
        }

        .container {
            padding: 30px;
            max-width: 720px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #d1d5db;
            border-radius: 4px;
        }

        .btn {
            margin-top: 25px;
            padding: 12px;
            width: 100%;
            background: #2563eb;
            color: white;
            border: none;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }

        .btn:hover {
            background: #1e40af;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Input Room</h2>
    <small>PRH Room System</small>
</div>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">← Kembali ke Dashboard</a>

    <div class="card">

        <form method="POST" action="{{ route('room.store') }}">
            @csrf

            <!-- Nama Room Type -->
            <label>Nama Room Type</label>
            <input type="text" name="room_type" required>

            {{-- <!-- Prefix (opsional) -->
            <label>Prefix Nomor (opsional)</label>
            <input type="text" name="prefix" placeholder="Contoh: 1 → jadi 101,102,103"> --}}

            <!-- Jumlah Room -->
            <label>Jumlah Room</label>
            <input type="number" name="total_room" min="1" required>

            <!-- Harga -->
            <label>Harga Weekday</label>
            <input type="number" name="price_weekday" required>

            <label>Harga Weekend</label>
            <input type="number" name="price_weekend" required>

            <button type="submit" class="btn">
                💾 Simpan & Generate Room
            </button>
        </form>

    </div>
</div>

</body>
</html>
