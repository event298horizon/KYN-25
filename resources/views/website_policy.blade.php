@extends('layout.mainlayout')

@section('main')
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        .policyContainer {
            width: 80%;
            margin: 0 auto;
        }

        @media (max-width: 992px) {
            .policyContainer {
                width: 92%;
            }
        }

        @media (max-width: 768px) {
            .policyContainer {
                width: 95%;
            }
        }

        .policyContainer h1 {
            font-family: Lora, serif;
            font-size: clamp(3.8rem, 5vw, 5.2rem);
            color: var(--black);
            text-align: center;
            margin-bottom: 48px;
        }

        .policyDesc h1 strong,
        .policyDesc h2 strong,
        .policyDesc h3 strong,
        .policyDesc h4 strong,
        .policyDesc h5 strong,
        .policyDesc h6 strong {
            font-family: Lora, serif;
            font-size: clamp(1.5rem, 2vw, 2.6rem);
            color: var(--black);
            padding: 18px 0 !important;
        }

        .policyDesc p {
            font-family: Lora, serif;
            font-size: clamp(1.8rem, 1vw, 1.8rem);
            color: var(--black);
        }

        .policyDesc p strong,
        .policyDesc ul {
            font-family: Lora, serif;
            font-size: clamp(1.8rem, 1vw, 1.8rem);
            color: var(--black);
        }

        .policyDesc ul {
            font-family: Lora, serif;
            font-size: clamp(1.8rem, 1vw, 1.8rem);
            color: var(--black);
        }

        .policyDesc ul li strong {
            font-family: Lora, serif;
            font-size: clamp(1.8rem, 1vw, 1.8rem);
            color: var(--black);
        }
    </style>

    <div class="policyContainer py-5">
        <h1 class="">
            {{ $Policy->pageTitle }}
        </h1>

        <div class="policyDesc">
            {!! $Policy->pageDescription !!}
        </div>
    </div>
@endsection
