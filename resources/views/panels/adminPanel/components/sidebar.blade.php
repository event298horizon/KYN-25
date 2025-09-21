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

        {{-- <li class="app-sidebar__heading">Menu</li>
        <li>
            <a href="{{ route('admin.dashboardPanel') }}"
        class="{{ request()->routeIs('admin.dashboardPanel') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-gauge-high leftIconStyle"></i>Dashboard
        </a>
        </li>

        <li
            class="{{ request()->routeIs(['admin.coursesCategoriesPanel', 'admin.coursesSubCategoriesPanel', 'admin.coursesPanel', 'admin.coursesCurriculumsPanel', 'admin.coursesCurriculumLecturesPanel', 'admin.coursesFaqsPanel', 'admin.coursesReviewsPanel', 'admin.coursesEnquiriesPanel', 'admin.coursesOrdersListPanel', 'admin.coursesManageSessionsPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fa-solid fa-bars-staggered leftIconStyle"></i>Manage Courses
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.coursesCategoriesPanel') }}"
                        class="{{ request()->routeIs('admin.coursesCategoriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Category
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesSubCategoriesPanel') }}"
                        class="{{ request()->routeIs('admin.coursesSubCategoriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Sub-Category
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesPanel') }}"
                        class="{{ request()->routeIs('admin.coursesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Courses
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesCurriculumsPanel') }}"
                        class="{{ request()->routeIs('admin.coursesCurriculumsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Courses Curriculum
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesCurriculumLecturesPanel') }}"
                        class="{{ request()->routeIs('admin.coursesCurriculumLecturesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Curriculum Lectures
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesFaqsPanel') }}"
                        class="{{ request()->routeIs('admin.coursesFaqsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Faqs
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesReviewsPanel') }}"
                        class="{{ request()->routeIs('admin.coursesReviewsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Courses Review
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesEnquiriesPanel') }}"
                        class="{{ request()->routeIs('admin.coursesEnquiriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Courses Enquiry
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesOrdersListPanel') }}"
                        class="{{ request()->routeIs('admin.coursesOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Courses Transaction
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.coursesManageSessionsPanel') }}"
                        class="{{ request()->routeIs('admin.coursesManageSessionsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Manage Courses Session
                    </a>
                </li>
            </ul>
        </li>

        <li
            class="{{ request()->routeIs(['admin.productKitsPanel', 'admin.productKitFaqsPanel', 'admin.productKitOrdersListPanel', 'admin.productKitCouponsPanel', 'admimn.productKitPurchaseTransactionsPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fa-solid fa-bars-staggered leftIconStyle"></i>Manage Products Kit
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.productKitsPanel') }}"
                        class="{{ request()->routeIs('productKitsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Kit
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productKitFaqsPanel') }}"
                        class="{{ request()->routeIs('productKitFaqsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Product Kit Faqs
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productKitCouponsPanel') }}"
                        class="{{ request()->routeIs('productKitCouponsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Manage Coupons
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productKitOrdersListPanel') }}"
                        class="{{ request()->routeIs('productKitOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Order Details
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.productKitPurchaseTransactionsPanel') }}"
                        class="{{ request()->routeIs('productKitPurchaseTransactionsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon"></i>Payment Transaction
                    </a>
                </li>
            </ul>
        </li> --}}

        <li>
            <a href="{{ route('admin.dashboardPanel') }}" style="margin-top: 15px;"
                class="{{ request()->routeIs('admin.dashboardPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-gauge-high leftIconStyle"></i>Dashboard
            </a>
        </li>

        <li
            class="{{ request()->routeIs(['admin.bannersPanel', 'admin.homePage', 'admin.aboutUs', 'admin.pagesPanel', 'admin.metaDetailsPage', 'admin.youtubeVideosPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fas fa-info-circle leftIconStyle"></i>Manage Pages
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.bannersPanel') }}"
                        class="{{ request()->routeIs('admin.bannersPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-images leftIconStyle"></i>Website Banner
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.youtubeVideosPanel') }}"
                        class="{{ request()->routeIs('admin.youtubeVideosPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-brands fa-youtube leftIconStyle"></i>Manage Youtube Video
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.homePage') }}"
                        class="{{ request()->routeIs('admin.homePage') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-home leftIconStyle"></i>Home Page Content
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.aboutUs') }}"
                        class="{{ request()->routeIs('admin.aboutUs') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-info-circle leftIconStyle"></i>About Page Content
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.pagesPanel') }}"
                        class="{{ request()->routeIs('admin.pagesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-file-alt leftIconStyle"></i>Manage Policy Pages
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.metaDetailsPage') }}"
                        class="{{ request()->routeIs('admin.metaDetailsPage') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-images leftIconStyle"></i>Meta Details
                    </a>
                </li>

            </ul>
        </li>

        <li
            class="{{ request()->routeIs(['admin.blogCategoriesPanel', 'admin.blogsPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fa-solid fa-blog leftIconStyle"></i>Manage Blogs
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.blogCategoriesPanel') }}"
                        class="{{ request()->routeIs('admin.blogCategoriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-list-check leftIconStyle"></i>Manage Blogs Category
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.blogsPanel') }}"
                        class="{{ request()->routeIs('admin.blogsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-blog leftIconStyle"></i>Manage Blogs
                    </a>
                </li>
            </ul>
        </li>

        <li
            class="{{ request()->routeIs(['admin.productCategoriesPanel', 'admin.productSubCategoriesPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fas fa-folder leftIconStyle"></i>Product Category
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.productCategoriesPanel') }}"
                        class="{{ request()->routeIs('admin.productCategoriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-folder leftIconStyle"></i>Product Category
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productSubCategoriesPanel') }}"
                        class="{{ request()->routeIs('admin.productSubCategoriesPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-bars-staggered leftIconStyle"></i>Product Sub-Category
                    </a>
                </li>
            </ul>
        </li>


        <li
            class="{{ request()->routeIs(['admin.productsPanel', 'admin.productIngredientsPanel', 'admin.productCouponsPanel', 'admin.reviewsPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fas fa-box leftIconStyle"></i>Manage Products
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>


                <li>
                    <a href="{{ route('admin.productsPanel') }}"
                        class="{{ request()->routeIs('admin.productsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-box leftIconStyle"></i>Products
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productIngredientsPanel') }}"
                        class="{{ request()->routeIs('admin.productIngredientsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-carrot leftIconStyle"></i>Product Ingredients
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productCouponsPanel') }}"
                        class="{{ request()->routeIs('admin.productCouponsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-money-bill leftIconStyle"></i>Product Coupons
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.reviewsPanel') }}"
                        class="{{ request()->routeIs('admin.reviewsPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fa-solid fa-money-bill leftIconStyle"></i>Product Reviews
                    </a>
                </li>


            </ul>
        </li>

        <li class="{{ request()->routeIs(['admin.productKitOrdersListNewPanel', 'admin.productKitCancelOrdersListPanel', 'admin.productKitCompleteOrdersListPanel', 'admin.productKitShippingOrdersListPanel', 'admin.productKitConfirmOrdersListPanel']) ? 'mm-active' : '' }} py-2">
            <a href="#">
                <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>Manage Order
                <i class="metismenu-state-icon fa-solid fa-chevron-down rightIconStyle"></i>
            </a>
            <ul>
                <li>
                    <a href="{{ route('admin.productKitOrdersListNewPanel') }}"
                        class="{{ request()->routeIs('admin.productKitOrdersListNewPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>New Order List
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productKitConfirmOrdersListPanel') }}"
                        class="{{ request()->routeIs('admin.productKitConfirmOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>Confirm Order List
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productKitShippingOrdersListPanel') }}"
                        class="{{ request()->routeIs('admin.productKitShippingOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>Shipping Order List
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productKitCompleteOrdersListPanel') }}"
                        class="{{ request()->routeIs('admin.productKitCompleteOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>Complete Order List
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.productKitCancelOrdersListPanel') }}"
                        class="{{ request()->routeIs('admin.productKitCancelOrdersListPanel') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon fas fa-shopping-cart leftIconStyle"></i>Cancel Order List
                    </a>
                </li>
            </ul>
        </li>


        <li>
            <a href="{{ route('admin.subscribersPage') }}"
                class="{{ request()->routeIs('admin.subscribersPage') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-bell leftIconStyle"></i>Subscribe
            </a>
        </li>

        <li>
            <a href="{{ route('admin.productStockManagementPanel') }}"
                class="{{ request()->routeIs('admin.productStockManagementPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-gear leftIconStyle"></i>Stock Management
            </a>
        </li>

        <li>
            <a href="{{ route('admin.settings') }}"
                class="{{ request()->routeIs('admin.settings') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-gear leftIconStyle"></i>Settings Lists
            </a>
        </li>

        {{-- <li>
            <a href="{{ route('admin.contactListPanel') }}"
        class="{{ request()->routeIs('admin.contactListPanel') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-blog leftIconStyle"></i>Manage Contact-Enquiry
        </a>
        </li> --}}

        {{-- <li>
            <a href="{{ route('admin.coursesOrdersListPanel') }}"
        class="{{ request()->routeIs('admin.coursesOrdersListPanel') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-m leftIconStyle"></i>Courses Purchase
        </a>
        </li> --}}

        {{-- <li>
            <a href="{{ route('admin.educatorsPanel') }}"
        class="{{ request()->routeIs('admin.educatorsPanel') ? 'mm-active' : '' }}">
        <i class="metismenu-icon fa-solid fa-m leftIconStyle"></i>Educators
        </a>
        </li>

        <li>
            <a href="{{ route('admin.learnersPanel') }}"
                class="{{ request()->routeIs('admin.learnersPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-m leftIconStyle"></i>Learners
            </a>
        </li>

        <li>
            <a href="{{ route('admin.sessionsPanel') }}"
                class="{{ request()->routeIs('admin.sessionsPanel') ? 'mm-active' : '' }}">
                <i class="metismenu-icon fa-solid fa-m leftIconStyle"></i> Manage Sessions
            </a>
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