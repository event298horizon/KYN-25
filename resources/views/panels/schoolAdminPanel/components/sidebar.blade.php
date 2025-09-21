<style>
    .leftIconStyle {
        font-size: 20px !important;
    }

    .rightIconStyle {
        font-size: 12px !important;
    }

    .mm-active>a {
        background-color: #f8f9fa;
        /* Highlight active menu */
        font-weight: bold;
    }

    .mm-active>ul {
        display: block;
        /* Ensure submenus are visible for active menus */
    }
</style>

<div class="app-sidebar__inner">
    <ul class="vertical-nav-menu">
        <li class="app-sidebar__heading">Menu</li>
        <li>
            <a href="{{ route('school.dashboardPanel') }}"
                class="{{ request()->routeIs('school.dashboardPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-gauge-high leftIconStyle"></i>Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('school.coursesManageSessionsPanel') }}"
                class="{{ request()->routeIs('school.coursesManageSessionsPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-layer-group leftIconStyle"></i>Group Courses
            </a>
        </li>

        <li>
            <a href="{{ route('school.coursesManageSessionsStudentsListPanel') }}"
                class="{{ request()->routeIs('school.coursesManageSessionsStudentsListPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-layer-group leftIconStyle"></i>Students
            </a>
        </li>

        <li>
            <a href="{{ route('school.coursesManageSessionsEducatorsListPanel') }}"
                class="{{ request()->routeIs('school.coursesManageSessionsEducatorsListPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-layer-group leftIconStyle"></i>Educator
            </a>
        </li>


        {{-- <li
            class="{{ request()->routeIs(['school.coursesManageSessionsPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fa-solid fa-bars-staggered leftIconStyle"></i>Manage Courses
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
 
               
            </ul>
        </li> --}}


        {{-- <li>
            <a href="{{ route('admin.metaDetailsPage') }}"
        class="{{ request()->routeIs('admin.metaDetailsPage') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-m leftIconStyle"></i>Meta Details
        </a>
        </li>

        <li>
            <a href="{{ route('admin.schemaDetailsPage') }}"
                class="{{ request()->routeIs('admin.schemaDetailsPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-scroll leftIconStyle"></i>Schema Details
            </a>
        </li>

        <li>
            <a href="{{ route('admin.adminUsersPage') }}"
                class="{{ request()->routeIs('admin.adminUsersPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-user-tie leftIconStyle"></i>Admin Users
            </a>
        </li>

        <li>
            <a href="{{ route('admin.contactUsDataPage') }}"
                class="{{ request()->routeIs('admin.contactUsDataPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-address-book leftIconStyle"></i>Contact Form
            </a>
        </li>

        <li>
            <a href="{{ route('admin.upCommingEventPage') }}"
                class="{{ request()->routeIs('admin.upCommingEventPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-calendar-days leftIconStyle"></i>Up Comming Event Data
            </a>
        </li>

        <li>
            <a href="{{ route('admin.photoGalleryPage') }}"
                class="{{ request()->routeIs('admin.photoGalleryPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-images leftIconStyle"></i>Photo Gallery
            </a>
        </li>

        <li>
            <a href="{{ route('admin.sliderPage') }}"
                class="{{ request()->routeIs('admin.sliderPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-sliders leftIconStyle"></i>Events Slider
            </a>
        </li>

        <li>
            <a href="{{ route('admin.homePage') }}"
                class="{{ request()->routeIs('admin.homePage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-house leftIconStyle"></i>Home Page Data
            </a>
        </li>

        <li>
            <a href="{{ route('admin.aboutPage') }}"
                class="{{ request()->routeIs('admin.aboutPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-a leftIconStyle"></i>About Page Data
            </a>
        </li>

        <li>
            <a href="{{ route('admin.settingsPanelPage') }}"
                class="{{ request()->routeIs('admin.settingsPanelPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-gear leftIconStyle"></i>Settings
            </a>
        </li>

        <li>
            <a href="{{ route('admin.blogPanelPage') }}"
                class="{{ request()->routeIs('admin.blogPanelPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-blog leftIconStyle"></i>Blogs
            </a>
        </li>

        <li>
            <a href="{{ route('admin.workedWithArtistsPage') }}"
                class="{{ request()->routeIs('admin.workedWithArtistsPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-child leftIconStyle"></i>Worked With Artists
            </a>
        </li> --}}

        {{-- <li class="{{ request()->routeIs(['categoryLevel1', 'admin.categoryLevel2', 'admin.categoryLevel3', 'admin.categoryLevel4', 'admin.categoryLevel5']) ? 'mm-active' : '' }} py-2">
        <a href="#">
            <i class="metismenu-icon fa-solid fa-bars-staggered leftIconStyle"></i>Category Levels
            <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
        </a>
        <ul>
            <li>
                <a href="{{ route('categoryLevel1') }}"
                    class="{{ request()->routeIs('categoryLevel1') ? 'mm-active' : '' }}">
                    <i class="metismenu-icon"></i>Category Level 1
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categoryLevel2') }}"
                    class="{{ request()->routeIs('admin.categoryLevel2') ? 'mm-active' : '' }}">
                    <i class="metismenu-icon"></i>Category Level 2
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categoryLevel3') }}"
                    class="{{ request()->routeIs('admin.categoryLevel3') ? 'mm-active' : '' }}">
                    <i class="metismenu-icon"></i>Category Level 3
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categoryLevel4') }}"
                    class="{{ request()->routeIs('admin.categoryLevel4') ? 'mm-active' : '' }}">
                    <i class="metismenu-icon"></i>Category Level 4
                </a>
            </li>
            <li>
                <a href="{{ route('admin.categoryLevel5') }}"
                    class="{{ request()->routeIs('admin.categoryLevel5') ? 'mm-active' : '' }}">
                    <i class="metismenu-icon"></i>Category Level 5
                </a>
            </li>
        </ul>
        </li>

        <li class="{{ request()->routeIs(['admin.products', 'admin.productImages', 'admin.productIncluded', 'admin.productPleaseNotes', 'admin.productFaqs']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fa-solid fa-store leftIconStyle"></i>Manage Products
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.products') }}"
                        class="{{ request()->routeIs('admin.products') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Details
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productImages') }}"
                        class="{{ request()->routeIs('admin.productImages') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Images
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productIncluded') }}"
                        class="{{ request()->routeIs('admin.productIncluded') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Included
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productPleaseNotes') }}"
                        class="{{ request()->routeIs('admin.productPleaseNotes') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Please Note
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productFaqs') }}"
                        class="{{ request()->routeIs('admin.productFaqs') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Faqs
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productRating') }}"
                        class="{{ request()->routeIs('admin.productRating') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Rating
                    </a>
                </li>
            </ul>
        </li>

        <li>
            <a href="{{ route('admin.consumerOrders') }}"
                class="{{ request()->routeIs('admin.consumerOrders') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-chart-line leftIconStyle"></i>Consumer Order Details
            </a>
        </li>

        <li>
            <a href="{{ route('admin.banners') }}"
                class="{{ request()->routeIs('admin.banners') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-chart-line leftIconStyle"></i>Banners
            </a>
        </li>

        <li>
            <a href="{{ route('admin.productCoupons') }}"
                class="{{ request()->routeIs('admin.productCoupons') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-chart-line leftIconStyle"></i>Coupons
            </a>
        </li> --}}

        {{-- <li>
            <a href="{{ route('admin.customerOrderProducts') }}"
        class="{{ request()->routeIs('admin.customerOrderProducts') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-chart-line leftIconStyle"></i>Consumer Order Product
        </a>
        </li> --}}


        {{-- <li class="app-sidebar__heading">Manage Users</li>
        <li>
            <a href="{{ route('admin.consumerDetails') }}"
        class="">
        <i class="metismenu-icon fa-solid fa-user leftIconStyle"></i>Consumers
        </a>
        </li>
        <li>
            <a href="{{ route('admin.adminUsers') }}"
                class="">
                <i class="metismenu-icon fa-solid fa-user-lock leftIconStyle"></i>Admins
            </a>
        </li> --}}
    </ul>
</div>
