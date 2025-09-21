@extends('layout.mainlayout')
@section('main')
    <title>Thank You for Your Purchase!</title>
    <style>
        .thankyou-container {
            text-align: center;
            padding: 20px;
            animation: fadeIn 1s ease-in-out;
        }

        .thankyou-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 490px;
            margin: 0 auto;
            transform: translateY(0);
            animation: slideUp 0.8s ease-in-out;
        }

        /* Checkmark Animation */
        .checkmark-animation {
            margin-bottom: 30px;
        }

        .checkmark {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4bb71b;
            stroke-miterlimit: 10;
            margin: 0 auto;
            animation: fill 0.4s ease-in-out 0.4s forwards, scale 0.3s ease-in-out 0.9s both;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4bb71b;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {

            0%,
            100% {
                transform: none;
            }

            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0 0 0 60px rgba(75, 183, 27, 0.1);
            }
        }

        /* Typography */
        .thankyou-title {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
            animation: fadeIn 1s ease-in-out 0.5s forwards;
            opacity: 0;
        }

        .thankyou-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
            animation: fadeIn 1s ease-in-out 0.7s forwards;
            opacity: 0;
        }

        /* Button Styles */
        .continue-shopping-btn {
            background-color: #4bb71b;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            animation: fadeIn 1s ease-in-out 0.9s forwards;
            opacity: 0;
        }

        .continue-shopping-btn:hover {
            background-color: #3a9a15;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(75, 183, 27, 0.3);
        }

        /* Keyframes for Animations */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideUp {
            0% {
                transform: translateY(50px);
                opacity: 0;
            }

            100% {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>

    @php
        $OrderId = session()->get('OrderIdThanku');
    @endphp

    <div class="thankyou-container">
        <div class="thankyou-container">
            <div class="thankyou-card">
                <div class="checkmark-animation">
                    <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                        <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
                        <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8" />
                    </svg>
                </div>
                <h1 class="thankyou-title mainTitle">Thank You!</h1>
                <p class="thankyou-message secondaryTitle2">Your order has been successfully placed.</p>
                @if ($OrderId != null)
                    <p class="thankyou-message secondaryTitle2">Your Order ID : #{{ $OrderId }}</p>
                @endif
                <p class="thankyou-message secondaryTitle2">For More Information: <a
                        href="mailto:info@luxbysandy.com">info@luxbysandy.com</a></p>
                <a class="continue-shopping-btn primaryText text-white text-decoration-none" href="/">Go To Home</a>
            </div>
        </div>
    </div>
@endsection
