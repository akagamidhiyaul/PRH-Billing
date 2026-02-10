<style>
    @media print {
        body {
            font-family: monospace;
            margin-top: 120px; /* turun dari kop */
        }
    }
    </style>
    
    Nama Kasir : {{ $booking->cashier_name }}
    Kamar      : {{ $booking->room_type }} - {{ $booking->room_number }}
    
    Check In   : {{ $booking->check_in }}
    Check Out  : {{ $booking->check_out }}
    Malam      : {{ $booking->nights }}
    
    Subtotal   : Rp {{ number_format($booking->subtotal) }}
    Diskon {{ $booking->discount_percent }}% :
    Rp {{ number_format($booking->discount_amount) }}
    
    PPN 21%    : Rp {{ number_format($booking->tax) }}
    --------------------------------
    TOTAL      : Rp {{ number_format($booking->total) }}
    