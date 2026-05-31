<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Akademik</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;

            /* MERAH UNTAG */
            background-image:
                linear-gradient(
                    rgba(185, 28, 28, 0.55),
                    rgba(153, 27, 27, 0.55)
                ),
                url("{{ asset('images/untag.png') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 390px;
            padding: 2rem 1.75rem;
            border-radius: 16px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.25);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(25px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            text-align: center;
            margin-bottom: 1rem;
        }

        .logo img {
            width: 95px;
            height: auto;
        }

        h1 {
            text-align: center;
            font-size: 1.6rem;
            font-weight: 600;
            color: #111827;
        }

        .subtitle {
            text-align: center;
            font-size: .9rem;
            color: #6b7280;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
            position: relative;
        }

        .form-group i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        input {
            width: 100%;
            padding: .75rem .75rem .75rem 2.75rem;
            border-radius: 10px;
            border: 1.8px solid #e5e7eb;
            font-size: .9rem;
            transition: .3s;
        }

        input:focus {
            outline: none;
            border-color: #b91c1c;
            box-shadow: 0 0 0 3px rgba(185,28,28,.3);
        }

        button {
            width: 100%;
            margin-top: .75rem;
            padding: .8rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #b91c1c, #dc2626);
            color: #ffffff;
            font-weight: 600;
            font-size: .95rem;
            cursor: pointer;
            transition: .3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: .5rem;
        }

        button:hover {
            background: linear-gradient(135deg, #991b1b, #b91c1c);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(185,28,28,.45);
        }

        .alert {
            padding: .75rem .9rem;
            border-radius: 10px;
            font-size: .85rem;
            margin-bottom: 1rem;
        }

        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>

<body>

<div class="login-card">
    <div class="logo">
        <img src="{{ asset('images/untag.png') }}" alt="Logo UNTAG">
    </div>

    <h1>Sistem Akademik</h1>
    <p class="subtitle">Universitas 17 Agustus 1945</p>

    <div id="error-container"></div>

    <form id="login-form" method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="form-group">
            <i class="fas fa-user"></i>
            <input type="text" name="identifier" placeholder="Email atau NIM" required autofocus>
        </div>

        <div class="form-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" id="submit-btn">
            <i class="fas fa-right-to-bracket"></i> Masuk
        </button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $('#login-form').on('submit', function (e) {
        e.preventDefault();

        const btn = $('#submit-btn');
        const errorBox = $('#error-container');

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
        errorBox.html('');

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = res.redirect_url;
                });
            },
            error: function (xhr) {
                btn.prop('disabled', false).html('<i class="fas fa-right-to-bracket"></i> Masuk');

                let msg = 'Login gagal';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }

                errorBox.html(`<div class="alert alert-danger">${msg}</div>`);
            }
        });
    });
</script>

</body>
</html>
