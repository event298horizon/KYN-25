@extends('admin.layouts.panel_layout')

@section('main')
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <style>
        .text-top {
            padding-top: .5rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        #selectFilter {
            height: max-content !important;
            padding: .25rem !important;
            border: 0;
            cursor: pointer;
        }

        .stats-count-inner {
            padding: 0;
            background: #fff;
            border: 1px solid #DCDCDD;
            margin-bottom: 1rem;
        }

        .stats-count-inner .table {
            margin-bottom: 0;
        }


        .count_bottom table td,
        .count_top {
            padding-left: .8rem !important;
            padding-right: 1.3rem !important;
        }

        .count_right {
            text-align: end !important;
        }

        .count_top {
            color: black;
            font-weight: bold;
            font-size: 12px !important;
        }

        .tile_count .tile_stats_count {
            padding: 0 5px 0 10px;
            text-align: center;
            position: relative;
        }

        #customDateRange {
            opacity: 0;
            transition: opacity 0.3s ease;
            transform: translateY(100%);
            font-size: 12px;
        }

        #selectFilter {
            padding: 10px !important;
        }

        .filterForm .flatpickr-input {
            height: 34.5px;
        }
    </style>

    <!-- top tiles -->
    <div class="row tile_count">


        <div class="col-md-3 col-sm-4 col-xs-12 tile_stats_count">
            <div class="stats-count-inner">
                <div class="text-top">
                    <div>
                        <span class="count_top"> Consumers <strong>100</strong></span>
                    </div>

                </div>
                <span class="count_bottom">
                    <table class="table ">
                        <tbody>
                            <tr>
                                <td>
                                    <a href="#">
                                        <div>New Consumer</div>
                                    </a>
                                </td>
                                <td class="count_right">
                                    <a href="#">
                                        <div>40</div>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <a href="#">
                                        <div>Active Consumer</div>
                                    </a>
                                </td>
                                <td class="count_right"> <a href="#">
                                        <div>20</div>
                                    </a></td>
                            </tr>
                            <tr>
                                <td><a href="#">
                                        <div>Blocked Consumer</div>
                                    </a></td>
                                <td class="count_right"> <a href="#">
                                        <div>5</div>
                                    </a></td>
                            </tr>

                            <tr>
                                <td><a href="#">
                                        <div>Unverified Consumer</div>
                                    </a></td>
                                <td class="count_right"> <a href="#">
                                        <div>0</div>
                                    </a></td>
                            </tr>

                        </tbody>
                    </table>
                </span>
            </div>
        </div>

    </div>

    <script src="{{ asset('assets/admin_assets/assets/vendors/chart/js/highcharts.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/vendors/chart/js/highcharts-3d.js') }}"></script>
    <script src="{{ asset('assets/admin_assets/assets/vendors/chart/js/modules/exporting.js') }}"></script>
@endsection
