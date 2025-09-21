@extends('layout.mainlayout')
@section('main')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Reddit+Sans:ital,wght@0,200..900;1,200..900&display=swap');

        html,
        body {
            font-family: "Reddit Sans", serif;
            height: 100% !important;
        }

        .otp-input {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            text-align: center;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s;
        }

        .otp-input:focus {
            border-color: #007bff;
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


        .error-message {
            color: red;
            font-size: 12px;
            margin-top: 4px;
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
            height: 90vh;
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
            text-align: center;
            padding: 12px;
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            line-height: 16px;
            width: 100%;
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
       

        <div class="wrapper d-flex w-100 align-items-center justify-content-center">
            <div class="m-3">
                <div class="card card-info ">
                    <form id="loginForm" method="POST" autocomplete="off"
                        class="login-form d-flex flex-column gap-4 bg-light rounded shadow-sm">
                        @csrf
                        <div class="card-img-top loginImg mx-auto text-center">
                            <img src="https://new.vilab.co.in/assets/images/featured.png" alt="Banner" width="400" 
                                class="mx-auto">
                        </div>
                        <div class="card-body secondaryText">
                            <h5 class="card-title">
                                <span style="font-weight: bold;">Login</span> or <span
                                    style="font-weight: bold;">Signup</span>
                            </h5>
                            <!-- Mobile Number Input -->
                            <div class="form-group row  ">
                                <label for="mobile" class="col-sm-12 col-form-label primaryText1">Email</label>
                                <div class="col-sm-12">
                                    <input type="email" class="form-control shadow-none secondaryText" name="consumer_email" id="email"
                                        placeholder="Enter Your Email" required>
                                </div>
                            </div>
                            <div class="form-group row mb-2 ">
                                <label for="mobile" class="col-sm-12 col-form-label primaryText1">Password</label>
                                <div class="col-sm-12">
                                    <input type="password" class="form-control shadow-none secondaryText" name="consumer_password" id="password"
                                        placeholder="Enter Your Password" required>
                                </div>
                            </div>
                            <div class="midLinks">
                                By continuing, I agree to the <a href="#">Terms of Use</a> & <a href="#">Privacy
                                    Policy</a>
                            </div>
                            <button type="submit" class="mx-auto submitButton primary_action_btn rounded">Continue</button>
                            <div class="midLinks">
                                Don't have an account? <a href="">Sign Up</a>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
    </section>
    {{-- @dd(session('source')) --}}
    <script>
        $(document).on('submit', '#loginForm', function(e) {
            e.preventDefault();
            // Clear previous error messages
            $('.error-message').remove();

            let formData = $(this).serialize();

            $.ajax({
                url: "{{ route('UserLogin') }}", // Replace with your route name or URL
                type: 'POST',
                data: formData,
                headers:{
                    'X-CSRF-Token': "{{ csrf_token() }}", 
                },
                success: function(response) {
                    if (response.status == '200') {
                        // Show success message and redirect
                        console.log('Successfully logged in')
                        $('<p class="success-message">' + response.message + '</p>').insertAfter(
                            '.submitButton');
                        window.location.href = '/'; // Redirect to dashboard
                    } else {
                        // Show error message below the button
                        $('<p class="error-message" style="color: red;">' + response.message + '</p>')
                            .insertAfter('.submitButton');
                    }
                },
                error: function(xhr) {
                    // Handle validation errors
                    let errors = xhr.responseJSON.errors;
                    if (errors) {
                        for (let field in errors) {
                            // Show each validation error below its corresponding input field
                            $('#' + field).after('<p class="error-message" style="color: red;">' +
                                errors[field][0] + '</p>');
                        }
                    } else {
                        // General error message
                        $('<p class="error-message" style="color: red;">An error occurred. Please try again.</p>')
                            .insertAfter('.submitButton');
                    }
                }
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
