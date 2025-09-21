<div class="col-md-3 left_col">
    <div class="left_col scroll-view">
        <div class="navbar nav_title" style="border: 0;">
            <a href="{{ Route('admin.dashboard') }}" class="site_title_">
                {{-- <span>Global School</span> --}}
                <img class="logo" src="{{ asset('assets/images/naivologo.png') }}" width="100" alt="logo">
            </a>
        </div>
        <div class="clearfix"></div>
        <!-- sidebar menu -->

        <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
            <div class="menu_section">
                <ul class="nav side-menu">
                    <li class=""><a href="javascript:void(0);"><i class="fa fa-pie-chart" aria-hidden="true"></i>
                            Dashboard <span class="fa fa-chevron-down"></span></a>
                        <ul class="nav child_menu" style="display: none;">
                            <li><a href="{{ Route('admin.categories') }}">Categories</a></li>
                            <li><a href="{{ Route('admin.subCategory') }}">Sub Category</a></li>
                            <li><a href="{{ Route('admin.courses') }}">Courses</a></li>
                            <li><a href="{{ Route('admin.courseCurriculum') }}">Curriculum</a></li>
                        </ul>
                    </li>

                    {{-- <li>
                        <a href=""><i class="fa fa-users" aria-hidden="true"></i> Consumer</a>
                    </li>
                    <li>
                        <a href=""><i class="fa fa-paper-plane" aria-hidden="true"></i> Enquiry List</a>
                    </li> --}}

                </ul>
            </div>
        </div>
        <!-- /sidebar menu -->
    </div>
</div>
