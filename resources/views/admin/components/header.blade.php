
<div class="top_nav">
    <div class="nav_menu">
        <nav>
            <div class="col-md-3">
                <div class="nav toggle">
                    <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
            <div class="col-md-5 ">
                <div class="school-name">Vilab Co</div>
            </div>
            <div class="col-md-4">
                <ul class="nav navbar-nav navbar-right">
                    <li class="">
                        <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown"
                            aria-expanded="false">

                            <span class="fa fa-angle-down"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-usermenu pull-right">
                            <li><a href=""> Profile</a></li>
                            <li>
                                <a href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fa fa-sign-out pull-right"></i> Logout
                                </a>
                            </li>
                            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST"
                                style="display: none;">
                                @csrf
                            </form>
                        </ul>
                    </li>

                    <style>
                        #menu1 {
                            height: 60vh;
                            overflow: scroll;
                            width: 250px;
                            background-color: transparent;
                            border: none;
                        }

                        #menu1::-webkit-scrollbar {
                            width: 0px;
                            display: none;
                        }

                        .flex-container {
                            display: flex;
                            align-items: stretch;
                        }
                    </style>

                    {{-- <button style="display: none" id="notification-tone"></button> --}}

                    <li role="presentation" class="dropdown">
                        <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown"
                            aria-expanded="false">
                            <i class="fa fa-envelope-o"></i>
                            <span class="badge bg-green">{{ $diff ?? '' }}</span>
                        </a>
                        <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
                            <li>
                                <div class="text-center">
                                    <a href="">
                                        <strong>Mark as all read</strong>
                                        <i class="fa fa-angle-right"></i>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-globe"></i> Web</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</div>