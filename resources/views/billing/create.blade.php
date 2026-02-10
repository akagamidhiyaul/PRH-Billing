<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Billing | PRH Bill</title>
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
            max-width: 700px;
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
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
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
    <h2>Input Billing</h2>
    <small>PRH Billing System</small>
</div>

<div class="container">
    <a href="{{ route('dashboard') }}" class="back">← Kembali ke Dashboard</a>

    <div class="card">
        <form method="POST" action="{{ route('billing.store') }}">
            @csrf

            <!-- Nama Kasir -->
            <label>Nama Kasir</label>
            <input type="text" name="cashier_name" required>

            <!-- Pilih Kamar -->
            <label>Pilih Kamar</label>
            <select name="room_id" id="room_number" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}">
                        {{ $room->room_type }} - {{ $room->room_number }}
                    </option>
                @endforeach
            </select>

            <!-- Check In -->
            <label>Tanggal Check In</label>
            <input type="date" id="check_in" name="check_in" required>

            <!-- Check Out -->
            <label>Tanggal Check Out</label>
            <input type="date" id="check_out" name="check_out" required>

            <!-- Diskon -->
            <label>Diskon (%)</label>
            <input type="number" id="discount_percent" name="discount_percent" value="0" min="0" max="100">

            <!-- Submit -->
            <button type="submit" class="btn">
                💾 Simpan & Cetak Billing
            </button>

        </form>
        <hr>

<h4>Preview Billing</h4>

<p>Lama Menginap: <span id="nights">0</span> malam</p>
<p>Subtotal: Rp <span id="subtotal">0</span></p>
<p>Diskon: Rp <span id="discount">0</span></p>
<p>Pajak (21%): Rp <span id="tax">0</span></p>

<h3>Total: Rp <span id="total">0</span></h3>

    </div>
</div>

<script>
    const fields = ['room_number', 'check_in', 'check_out', 'discount_percent'];
    
    fields.forEach(id => {
        document.getElementById(id).addEventListener('change', calculate);
    });
    
    function calculate() {
        let room = document.getElementById('room_number').value;
        let checkIn = document.getElementById('check_in').value;
        let checkOut = document.getElementById('check_out').value;
        let discount = document.getElementById('discount_percent').value;
    
        if (!room || !checkIn || !checkOut) return;
    
        fetch('/ajax/calculate-total', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                room_id: room,
                check_in: checkIn,
                check_out: checkOut,
                discount_percent: discount
            })
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('nights').innerText = data.nights;
            document.getElementById('subtotal').innerText = data.subtotal;
            document.getElementById('discount').innerText = data.discount;
            document.getElementById('tax').innerText = data.tax;
            document.getElementById('total').innerText = data.total;
        });
    }
    </script>
    
        

</body>
</html>
