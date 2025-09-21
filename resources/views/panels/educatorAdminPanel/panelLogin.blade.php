<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Educator Panel Login</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f7f9fc, #e3f2fd);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: #ffffff;
            border-radius: 15px;
            padding: 30px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
            position: relative;
            text-align: center;
        }

        .container::before,
        .container::after {
            content: '';
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            z-index: -1;
        }

        .container::before {
            top: -40px;
            right: -40px;
            background: rgba(255, 196, 0, 0.6);
            animation: float 6s infinite alternate;
        }

        .container::after {
            bottom: -40px;
            left: -40px;
            background: rgba(3, 218, 198, 0.6);
            animation: float 5s infinite alternate-reverse;
        }

        @keyframes float {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(15px);
            }
        }

        .svg-icon {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            fill: #f50057;
        }

        .panel-heading h3 {
            font-size: 24px;
            font-weight: 700;
            color: #333333;
        }

        .panel-subtitle {
            font-size: 14px;
            color: #666666;
            margin-bottom: 20px;
        }

        .input-field {
            border-radius: 25px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            border: 1px solid #cccccc;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }

        .input-field input {
            border: none;
            outline: none;
            width: 100%;
            padding: 5px 10px;
            background: transparent;
            color: #333;
        }

        .input-field span {
            margin-right: 10px;
            color: #888;
        }

        .input-field i {
            cursor: pointer;
            color: #888;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background-color: #6200ea;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            color: #ffffff;
            font-weight: 500;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #3700b3;
        }

        footer {
            margin-top: 15px;
            font-size: 12px;
            color: #666666;
        }

        footer a {
            color: #6200ea;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .container {
                padding: 20px;
            }

            .svg-icon {
                width: 80px;
                height: 80px;
            }

            .panel-heading h3 {
                font-size: 20px;
            }

            .btn-primary {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <svg class="svg-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path
                d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2zm0 18a8 8 0 1 1 8-8 8.01 8.01 0 0 1-8 8zm-1-11h2v6h-2zm0 8h2v2h-2z" />
        </svg>

        <div class="panel-heading">
            <h3>Educator Panel Login</h3>
            <p class="panel-subtitle">Welcome back! Manage your classes, assignments, and more</p>
        </div>

        <form action="{{ route('educator.panelLoginSubmit') }}" method="POST">
            @csrf
            <div class="form-group py-2">
                <div class="input-field">
                    <span class="far fa-user"></span>
                    <input type="text" placeholder="Email/Phone No" name="educatorCredentials" required>
                </div>
            </div>
            <div class="form-group py-1 pb-2">
                <div class="input-field">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Password" name="educatorPassword" autocomplete="off" required>
                    <i class="fas fa-eye" id="togglePassword"></i>
                </div>
            </div>
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <footer>
            <p>Forgot password? <a href="#">Click here</a></p>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                const passwordField = $('[name="educatorPassword"]');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>

</body>

</html>
