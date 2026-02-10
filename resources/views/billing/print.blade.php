<!DOCTYPE html>
<html>
<head>
    <title>Print Bill</title>

    <style>
        body {
            font-family: "Courier New", monospace;
            font-size: 14px;
            margin: 0;
        }

        .paper {
            width: 300px;
            margin-left: 10px;
            margin-top: 120px; /* ⬅️ JARAK DARI KOP (ATUR DI SINI) */
        }

        .line {
            border-top: 1px dashed black;
            margin: 5px 0;
        }

        @media print {
            @page {
                size: auto;
                margin: 0;
            }
        }
    </style>
</head>

<body onload="window.print()">

<div class="paper">

    <center>
        <b>HOTEL PUNCAK RAYA</b><br>
        BILLING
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

    <center>Terima Kasih</center>

</div>

</body>
</html>
