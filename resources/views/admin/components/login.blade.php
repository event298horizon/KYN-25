<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin Panel Login</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap5/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0B0B0B;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 25px;
            border-radius: 15px;
            background-color: #1A1A1A;
            box-shadow: 0px 8px 15px rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .panel-heading h3 {
            font-size: 28px;
            font-weight: 700;
            color: #FFFFFF;
        }

        .panel-subtitle {
            font-size: 14px;
            color: #CCCCCC;
            margin-bottom: 20px;
        }

        .input-field {
            border-radius: 25px;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            border: 1px solid #333333;
            margin-bottom: 15px;
            background-color: #1F1F1F;
            color: #FFFFFF;
        }

        .input-field input {
            border: none;
            outline: none;
            width: 100%;
            padding: 5px 10px;
            background: transparent;
            color: #FFFFFF;
        }

        .input-field span {
            margin-right: 10px;
            color: #FFFFFF;
        }

        .input-field i {
            cursor: pointer;
            color: #FFFFFF;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background-color: #FBAF00;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            color: #FFFFFF;
            font-weight: 500;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #E59400;
        }

        footer {
            margin-top: 15px;
            font-size: 12px;
            color: #CCCCCC;
        }

        footer a {
            color: #FBAF00;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* SVG Animation */
        .svg-icon {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            fill: #FBAF00;
            animation: bounce 2s infinite;
        }

        .input-field input:focus {
            background-color: transparent !important;
            color: #FFFFFF;
            /* Ensures text is visible */
            outline: none;
            border: 1px solid #FBAF00;
            /* Highlight border on focus */
        }

        .input-field input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 0 #0b0b0b00 inset !important;
            /* Set autofill background */
            -webkit-text-fill-color: #FFFFFF !important;
            /* Text color for autofill */
            background-color: transparent !important;
            /* Transparent background */
            transition: background-color 5000s ease-in-out 0s;
            /* Smooth transition */
        }

        .input-field input:-internal-autofill-selected {
            appearance: menulist-button;
            background-image: none !important;
            background-color: transparent !important;
            color: #FFFFFF !important;
            /* Matches input text color */
        }

        .input-field input::placeholder {
            color: #CCCCCC;
            /* Lighter color for placeholders */
            opacity: 1;
            /* Ensure it's visible */
        }

        .input-field input:focus::placeholder {
            color: transparent;
            /* Hide placeholder on focus */
        }


        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <svg class="svg-icon" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M32 0a32 32 0 1032 32A32.037 32.037 0 0032 0zm0 58a26 26 0 1126-26 26.03 26.03 0 01-26 26zm-2-39.667A2 2 0 0132 16a2 2 0 012 2v14.667a2 2 0 01-4 0zm2 28.667a3.333 3.333 0 113.333-3.333A3.333 3.333 0 0132 47z" />
        </svg>

        <div class="panel-heading">
            <h3>Admin Panel Login</h3>
            <p class="panel-subtitle">Manage domains, programs, consumers and more.</p>
        </div>

        <form action="{{ route('admin.login') }}" method="POST">
            @csrf
            <div class="form-group py-2">
                <div class="input-field">
                    <span class="far fa-user"></span>
                    <input type="text" placeholder="Email" name="adminEmail" id="adminEmail" required>
                </div>
            </div>
            <div class="form-group py-1 pb-2">
                <div class="input-field">
                    <span class="fas fa-lock"></span>
                    <input type="password" placeholder="Enter your Password" name="adminPassword" id="adminPassword"
                        autocomplete="off" required>
                    <i class="fas fa-eye" id="togglePassword"></i>
                </div>
                <!-- Error Message -->
                @if (session('message'))
                    <div class="alert alert-success">
                        {{ session('message') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <footer>
            <p>Forgot password? <a href="#">click here</a></p>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/bootstrap5/bootstrap.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('#togglePassword').on('click', function() {
                const passwordField = $('#adminPassword');
                const type = passwordField.attr('type') === 'password' ? 'text' : 'password';
                passwordField.attr('type', type);
                $(this).toggleClass('fa-eye fa-eye-slash');
            });
        });
    </script>

</body>

</html>
