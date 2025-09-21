@extends('layout.mainLayout')
@section('main')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Reddit+Sans:ital,wght@0,200..900;1,200..900&display=swap');

        html,
        body {
            font-family: "Reddit Sans", serif;
            height: 100% !important;
        }



        .login-section {
            text-align: center;
            max-width: 500px;
            width: 100%;
            margin: auto;
            margin-top: 4rem;
        }

        .login-section h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .login-section p {
            margin-bottom: 20px;
            color: #666;
        }

        .login-form input {
            padding: 10px;
            /* margin-bottom: 10px; */
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }




        .login-links a {
            color: #000;
            text-decoration: none;
            font-size: 14px;
        }

        .signup-prompt {
            margin-top: 30px;
        }

        .signup-prompt p {
            margin-bottom: 5px;
            color: #666;
        }

        .signup-prompt a {
            color: #000;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        #otp-container input {
            width: 3rem;
            height: 3rem;
            text-align: center;
            flex-grow: 4;
        }

        .eyeButton {
            border: none;
            padding: 5px;
        }

        .wrapper {
            height: 110vh;
            background: #FDEEEC;

        }

        .midLinks {
            font-size: 12px;
        }

        .midLinks a {
            color: #FF3F6C;
            text-decoration: none;
            font-weight: bold;
        }

        .submitButton {
            cursor: pointer;
            background-color: #ff3f6c;
            text-align: center;
            padding: 12px;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            line-height: 16px;
            width: 94%;
            border-radius: none;
            padding-top: 10px;
            padding-bottom: 10px;
            margin-top: 15px;
            margin-bottom: 15px;
            border: none;
        }

        @media (max-width: 768px) {
            .wrapper {
                height: 100vh;
            }

            .card {
                width: auto;
            }

            .loginImg img {
                width: 100%;
            }

        }
    </style>

    <section class="bg-light">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="wrapper d-flex w-100 align-items-center justify-content-center">
            <div class="m-3">
                <div class="card card-info" width="18rem">
                    <form id="sendConsumer" method="POST" autocomplete="off"
                        class="login-form d-flex flex-column gap-4 bg-light rounded shadow-sm">
                        @csrf
                        <div class="card-img-top loginImg mx-auto text-center">
                            <img src="https://via.placeholder.com/400x160" alt="Banner" width="400" height="160"
                                class="mx-auto">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">
                                <span style="font-weight: bold;">Create an account </span>
                            </h5>

                            <div class="form-group row ">
                                <label for="name" class="col-sm-12 col-form-label">Name</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none" name="name" id="name"
                                        placeholder="Enter Your Full Name" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="email" class="col-sm-12 col-form-label">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none" name="email" id="email"
                                        placeholder="Enter Your Email" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="mobile" class="col-sm-12 col-form-label">Mobile Number</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none" name="mobile" id="mobile"
                                        placeholder="Enter Your Mobile Number" oninput="this.value = this.value.slice(0,10)"
                                        required>
                                </div>
                            </div>
                            <div class="form-group row mb-2 ">
                                <label for="mobile" class="col-sm-12 col-form-label">Password</label>
                                <div class="col-sm-12">
                                    <input type="password" class="form-control shadow-none" name="password" id="password"
                                        placeholder="Enter Your Password" required>
                                </div>
                            </div>
                            <div class="midLinks">
                                By continuing, I agree to the <a href="#">Terms of Use</a> & <a href="#">Privacy
                                    Policy</a>
                            </div>
                            <button type="button" id="submitConsumer" class="submitButton mx-auto">Continue</button>
                            <div class="midLinks">
                                Already have an account? <a href="{{ route('login') }}">Login</a>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
    </section>
    {{-- @dd(session('source')) --}}

    <script>
        $(document).ready(function() {
            $('#submitConsumer').click(function() {
                // Clear previous validation messages
                $('.form-group').find('.error').remove();

                // Collect form data
                let formData = {
                    name: $('#name').val(),
                    email: $('#email').val(),
                    mobile: $('#mobile').val(),
                    password: $('#password').val(),
                    _token: $('input[name="_token"]').val(),
                };

                // Validate fields
                let hasError = false;
                if (formData.name === '') {
                    $('#name').after('<small class="error text-danger">Name is required.</small>');
                    hasError = true;
                }
                if (formData.email === '') {
                    $('#email').after('<small class="error text-danger">Email is required.</small>');
                    hasError = true;
                } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
                    $('#email').after('<small class="error text-danger">Enter a valid email.</small>');
                    hasError = true;
                }
                if (formData.mobile === '') {
                    $('#mobile').after(
                        '<small class="error text-danger">Mobile Number is required.</small>');
                    hasError = true;
                } else if (!/^\d{10}$/.test(formData.mobile)) {
                    $('#mobile').after(
                        '<small class="error text-danger">Enter a valid 10-digit mobile number.</small>'
                    );
                    hasError = true;
                }
                if (formData.password === '') {
                    $('#password').after('<small class="error text-danger">Password is required.</small>');
                    hasError = true;
                } else if (formData.password.length < 6) {
                    $('#password').after(
                        '<small class="error text-danger">Password must be at least 6 characters.</small>'
                    );
                    hasError = true;
                }

                if (hasError) return;

                // Send AJAX request
                $.ajax({
                    url: '/register-consumer',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            alert('Account created successfully! Redirecting to login page...');
                            @if (session('source'))
                                window.location.href =
                                "{{ route('SignIn', session('source')) }}";
                            @else
                                window.location.href = "{{ route('SignIn') }}";
                            @endif
                        } else {
                            alert('Failed to create account. Please try again.');
                        }
                    },
                    error: function(xhr) {
                        alert('An error occurred. Please try again.');
                    },
                });
            });
        });
    </script>

    {{-- FOR SEE PASSWORD --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#toggleSignInPassword').on('click', function() {
            var passwordField = $('#password');
            var type = passwordField.attr('type') === 'password' ? 'text' : 'password';

            passwordField.attr('type', type);

            $(this).toggleClass('fa-eye fa-eye-slash');
        });

        $('#toggleForgetPassword').on('click', function() {
            var passwordField = $('#new_password');
            var type = passwordField.attr('type') === 'password' ? 'text' : 'password';

            passwordField.attr('type', type);

            $(this).toggleClass('fa-eye fa-eye-slash');
        });
    </script>
@endsection
