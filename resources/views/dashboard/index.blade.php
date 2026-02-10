<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | PRH Bill</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
        }

        .header {
            background: #1f2937;
            color: white;
            padding: 15px 25px;
        }

        .header h2 {
            margin: 0;
        }

        .nav {
            margin-top: 10px;
            display: flex;
            gap: 15px;
            list-style: none;
            padding: 0;
        }

        .nav a {
            color: #d1d5db;
            text-decoration: none;
            font-weight: bold;
        }

        .nav a.active,
        .nav a:hover {
            color: white;
        }

        .dropdown {
            position: relative;
        }

        .dropdown-menu {
    display: none;
    position: absolute;
    background: white;
    color: black;
    padding: 10px 0;
    border-radius: 6px;
    top: 25px;
    min-width: 150px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
}

.dropdown-menu.show {
    display: block;
}


        .dropdown-menu a {
            display: block;
            padding: 8px 15px;
            color: black;
        }

        .dropdown-menu a:hover {
            background: #f3f4f6;
        }

        .container {
            padding: 30px;
        }

        .footer {
            margin-top: 40px;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>PRH BILLING SYSTEM</h2>
        <small>Hotel Billing & Print System</small>

        <ul class="nav">

            <li>
                <a class="{{ Route::is('billing.create') ? 'active' : '' }}" href="{{ route('billing.create') }}">
                    Billing & Booking
                </a>
            </li>

            <li class="dropdown">
                <a class="{{ Route::is('room.*') ? 'active' : '' }}" href="#">
                    Kamar ▼
                </a>

                <div class="dropdown-menu">
                    <a href="{{ route('room.index') }}">Data Kamar</a>
                    <a href="{{ route('room.create') }}">Tambah Kamar</a>
                </div>
            </li>

        </ul>
    </div>

    <div class="container">
        <h3>Selamat Datang 👋</h3>
        <p>Sistem Billing & Print siap digunakan.</p>

        <div class="footer">
            © {{ date('Y') }} PRH Bill – Internal Office System
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdown = document.querySelector(".dropdown > a");
            const menu = document.querySelector(".dropdown-menu");
    
            dropdown.addEventListener("click", function (e) {
                e.preventDefault();
                menu.classList.toggle("show");
            });
    
            // klik di luar → tutup dropdown
            document.addEventListener("click", function (e) {
                if (!dropdown.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.remove("show");
                }
            });
        });
    </script>
    

</body>
</html>
