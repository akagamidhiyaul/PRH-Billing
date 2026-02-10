<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Room | PRH Bill</title>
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
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1e40af;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f9fafb;
        }

        .action a {
            margin-right: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .edit {
            color: #2563eb;
        }

        .delete {
            color: #dc2626;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #2563eb;
        }

        .success {
            background: #d1fae5;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            color: #065f46;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Data Room</h2>
    <small>PRH Room System</small>
</div>

<div class="container">

    <a href="{{ route('dashboard') }}" class="back">← Kembali ke Dashboard</a>

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="topbar">
        <h3>Daftar Room</h3>
        <a href="{{ route('room.create') }}" class="btn">+ Tambah Room</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Room Type</th>
                <th>Room Number</th>
                <th>Harga Weekday</th>
                <th>Harga Weekend</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rooms as $index => $room)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $room->room_type }}</td>
                <td>{{ $room->room_number }}</td>
                <td>Rp {{ number_format($room->price_weekday) }}</td>
                <td>Rp {{ number_format($room->price_weekend) }}</td>
                <td class="action">

                    <a href="{{ route('room.edit', $room->id) }}" class="edit">Edit</a>

                    <form action="{{ route('room.destroy', $room->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus room ini?')" style="border:none;background:none;color:#dc2626;font-weight:bold;cursor:pointer;">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center;">Belum ada data room</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
