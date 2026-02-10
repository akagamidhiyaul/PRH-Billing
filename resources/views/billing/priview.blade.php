<!DOCTYPE html>
<html>
<head>
    <title>Preview Bill</title>

    <style>
        body {
            font-family: "Courier New", monospace;
            background: #eee;
        }

        .paper {
            width: 320px;
            background: white;
            padding: 10px;
            margin: 30px auto;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }

        .line {
            border-top: 1px dashed black;
            margin: 5px 0;
        }

        .btn-print {
            display: block;
            width: 100%;
            padding: 10px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 10px;
            font-size: 16px;
        }
    </style>
</head>

<body>

<div class="paper">

    <center>
        <b>HOTEL PUNCAK RAYA</b><br>
        BILLING PREVIEW
    </center>

    <div class="line"></div>

    Kasir : {{ $bill->cashier_name }} <br>
    Tanggal : {{ $bill->created_at->format('d-m-Y H:i') }} <br>

    <div class="line"></div>

    Kamar : {{ $bill->room->room_type }} <br>
    No Kamar : {{ $bill->room->room_number }} <br>

    Check In  : {{ $bill->check_in }} <br>
    Check Out : {{ $bill->check_out }} <br>
    Lama Inap : {{ $bill->nights }} malam <br>

    Qty Kamar : {{ $bill->qty }} <br>

    <div class="line"></div>

    Subtotal : Rp {{ number_format($bill->subtotal) }} <br>
    Diskon   : Rp {{ number_format($bill->discount_amount) }} <br>
    Pajak 21%: Rp {{ number_format($bill->tax) }} <br>

    <div class="line"></div>

    <b>Total : Rp {{ number_format($bill->total) }}</b>

    <br><br>

    <button class="btn-print" onclick="printBill()">PRINT</button>

</div>

<script>
function printBill() {
    window.open("{{ route('billing.print', $bill->id) }}", "_blank");
}
</script>

</body>
</html>
