<?php

use App\Http\Controllers\AdminPanelController\AdminPanelAuthPanelController;
use App\Http\Controllers\AdminPanelController\APBlogPanelController;
use App\Http\Controllers\AdminPanelController\APCoursePanelController;
use App\Http\Controllers\AdminPanelController\APDashboardPanelController;
use App\Http\Controllers\AdminPanelController\APLearnersController;
use App\Http\Controllers\AdminPanelController\APOrderPanelController;
use App\Http\Controllers\AdminPanelController\APProductKitController;
use App\Http\Controllers\AdminPanelController\APSettingController;
use App\Http\Controllers\AdminPanelController\MetaAndSchemaPanelController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/admin/login', function () {
    return redirect()->route('admin.panelLogin');
});

Route::get('/admin', function () {
    return redirect()->route('admin.panelLogin');
});

Route::get('/admin/login', [AdminPanelAuthPanelController::class, 'adminLogin'])->name('admin.panelLogin');
Route::post('/admin/login-submit', [AdminPanelAuthPanelController::class, 'adminLoginSubmit'])->name('admin.panelLoginSubmit');
Route::post('/admin/logout', [AdminPanelAuthPanelController::class, 'adminLogout'])->name('admin.panelLogout');


Route::prefix('admin/')->middleware([AdminMiddleware::class])->name('admin.')->group(function () {

    //Blog Panel Routes
    Route::get('blogs', [APBlogPanelController::class, 'adminBlogs'])->name('blogsPanel');
    Route::post('blogs/add', [APBlogPanelController::class, 'adminAddBlog'])->name('addBlogPanel');
    Route::get('blogs/fetch/{id}', [APBlogPanelController::class, 'adminFetchBlog'])->name('fetchBlogPanel');
    Route::post('blogs/update/{id}', [APBlogPanelController::class, 'adminUpdateBlog'])->name('updateBlogPanel');
    Route::post('blogs/status-update/{id}', [APBlogPanelController::class, 'adminUpdateBlogStatus'])->name('updateBlogStatusPanel');

    // Blog Category Routes
    Route::get('blogs/categories', [APBlogPanelController::class, 'adminBlogCategories'])->name('blogCategoriesPanel');
    Route::post('blogs/categories/add', [APBlogPanelController::class, 'adminAddBlogCategory'])->name('addBlogCategoryPanel');
    Route::get('blogs/categories/fetch/{id}', [APBlogPanelController::class, 'adminFetchBlogCategory'])->name('fetchBlogCategoryPanel');
    Route::post('blogs/categories/update/{id}', [APBlogPanelController::class, 'adminUpdateBlogCategory'])->name('updateBlogCategoryPanel');
    Route::post('blogs/categories/status-update/{id}', [APBlogPanelController::class, 'adminUpdateBlogCategoryStatus'])->name('updateBlogCategoryStatusPanel');

    // Website Banners Routes
    Route::get('banners', [APSettingController::class, 'adminBanners'])->name('bannersPanel');
    Route::post('banners/add', [APSettingController::class, 'adminAddBanner'])->name('addBannerPanel');
    Route::get('banners/fetch/{id}', [APSettingController::class, 'adminFetchBanner'])->name('fetchBannerPanel');
    Route::post('banners/update/{id}', [APSettingController::class, 'adminUpdateBanner'])->name('updateBannerPanel');
    Route::post('banners/status-update/{id}', [APSettingController::class, 'adminUpdateBannerStatus'])->name('updateBannerStatusPanel');

    // Product Category Routes
    Route::get('product-categories', [APSettingController::class, 'adminProductCategories'])->name('productCategoriesPanel');
    Route::post('product-categories/add', [APSettingController::class, 'adminAddProductCategory'])->name('addProductCategoryPanel');
    Route::get('product-categories/fetch/{id}', [APSettingController::class, 'adminFetchProductCategory'])->name('fetchProductCategoryPanel');
    Route::post('product-categories/update/{id}', [APSettingController::class, 'adminUpdateProductCategory'])->name('updateProductCategoryPanel');
    Route::post('product-categories/status-update/{id}', [APSettingController::class, 'adminUpdateProductCategoryStatus'])->name('updateProductCategoryStatusPanel');
    Route::post('product-categories/nav-toggle/{id}', [APSettingController::class, 'adminUpdateProductCategoryNavToggle'])->name('updateProductCategoryNavTogglePanel');

    // Product Sub-category Routes
    Route::get('product-subcategories', [APSettingController::class, 'adminProductSubCategories'])->name('productSubCategoriesPanel');
    Route::post('product-subcategories/add', [APSettingController::class, 'adminAddProductSubCategory'])->name('addProductSubCategoryPanel');
    Route::get('product-subcategories/fetch/{id}', [APSettingController::class, 'adminFetchProductSubCategory'])->name('fetchProductSubCategoryPanel');
    Route::post('product-subcategories/update/{id}', [APSettingController::class, 'adminUpdateProductSubCategory'])->name('updateProductSubCategoryPanel');
    Route::post('product-subcategories/status-update/{id}', [APSettingController::class, 'adminUpdateProductSubCategoryStatus'])->name('updateProductSubCategoryStatusPanel');
    Route::post('product-subcategories/nav-toggle/{id}', [APSettingController::class, 'adminUpdateProductSubCategoryNavToggle'])->name('updateProductSubCategoryNavTogglePanel');

    // Products Routes
    Route::get('products', [APSettingController::class, 'adminProducts'])->name('productsPanel');
    Route::post('products/fetch/sub-category/{id}', [APSettingController::class, 'adminFetchSubCategoryforProduct'])->name('adminFetchSubCategoryforProduct');
    Route::post('products/add', [APSettingController::class, 'adminAddProduct'])->name('addProductPanel');
    Route::get('products/fetch/{id}', [APSettingController::class, 'adminFetchProduct'])->name('fetchProductPanel');
    Route::post('products/update/{id}', [APSettingController::class, 'adminUpdateProduct'])->name('updateProductPanel');
    Route::post('products/status-update/{id}', [APSettingController::class, 'adminUpdateProductStatus'])->name('updateProductStatusPanel');
    Route::post('products/fetch/sub-category-course/{id}', [APSettingController::class, 'adminFetchSubCategoryforProductCourse'])->name('adminFetchSubCategoryforProductCourse');

    // Product Ingredients Routes
    Route::get('product-ingredients', [APSettingController::class, 'adminProductIngredients'])->name('productIngredientsPanel');
    Route::post('product-ingredients/add', [APSettingController::class, 'adminAddProductIngredient'])->name('addProductIngredientPanel');
    Route::get('product-ingredients/fetch/{id}', [APSettingController::class, 'adminFetchProductIngredient'])->name('fetchProductIngredientPanel');
    Route::post('product-ingredients/update/{id}', [APSettingController::class, 'adminUpdateProductIngredient'])->name('updateProductIngredientPanel');
    Route::post('product-ingredients/status-update/{id}', [APSettingController::class, 'adminUpdateProductIngredientStatus'])->name('updateProductIngredientStatusPanel');

    // Product Coupons Routes
    Route::get('product-coupons', [APSettingController::class, 'adminProductCoupons'])->name('productCouponsPanel');
    Route::post('product-coupons/add', [APSettingController::class, 'adminAddProductCoupon'])->name('addProductCouponPanel');
    Route::get('product-coupons/fetch/{id}', [APSettingController::class, 'adminFetchProductCoupon'])->name('fetchProductCouponPanel');
    Route::post('product-coupons/update/{id}', [APSettingController::class, 'adminUpdateProductCoupon'])->name('updateProductCouponPanel');
    Route::post('product-coupons/status-update/{id}', [APSettingController::class, 'adminUpdateProductCouponStatus'])->name('updateProductCouponStatusPanel');

    Route::get('product-stock-management', [APSettingController::class, 'adminProductStockManagement'])->name('productStockManagementPanel');
    Route::post('product-stock-management-update', [APSettingController::class, 'adminProductStockManagementUpdate'])->name('productStockManagementUpdatePanel');

    // Home Page Routes
    Route::get('home-page', [APSettingController::class, 'adminHomePage'])->name('homePage');
    Route::get('home-page/fetch', [APSettingController::class, 'adminFetchHomePage'])->name('fetchHomePage');
    Route::post('home-page/update', [APSettingController::class, 'adminUpdateHomePage'])->name('updateHomePage');

    // About Us Page Routes
    Route::get('about-us', [APSettingController::class, 'adminAboutUs'])->name('aboutUs');
    Route::get('about-us/fetch', [APSettingController::class, 'adminFetchAboutUs'])->name('fetchAboutUs');
    Route::post('about-us/update', [APSettingController::class, 'adminUpdateAboutUs'])->name('updateAboutUs');

    // Setting Page Routes
    Route::get('settings', [APSettingController::class, 'adminSettings'])->name('settings');
    Route::get('settings/fetch', [APSettingController::class, 'adminFetchSettings'])->name('fetchSettings');
    Route::post('settings/update', [APSettingController::class, 'adminUpdateSettings'])->name('updateSettings');

    // Youtube Video Routes
    Route::get('youtube-videos', [APSettingController::class, 'adminYoutubeVideos'])->name('youtubeVideosPanel');
    Route::post('youtube-videos/add', [APSettingController::class, 'adminAddYoutubeVideo'])->name('addYoutubeVideoPanel');
    Route::get('youtube-videos/fetch/{id}', [APSettingController::class, 'adminFetchYoutubeVideo'])->name('fetchYoutubeVideoPanel');
    Route::post('youtube-videos/update/{id}', [APSettingController::class, 'adminUpdateYoutubeVideo'])->name('updateYoutubeVideoPanel');
    Route::post('youtube-videos/status-update/{id}', [APSettingController::class, 'adminUpdateYoutubeVideoStatus'])->name('updateYoutubeVideoStatusPanel');

    // Website Pages Routes
    Route::get('pages', [APSettingController::class, 'adminPages'])->name('pagesPanel');
    Route::post('pages/add', [APSettingController::class, 'adminAddPage'])->name('addPagePanel');
    Route::get('pages/fetch/{id}', [APSettingController::class, 'adminFetchPage'])->name('fetchPagePanel');
    Route::post('pages/update/{id}', [APSettingController::class, 'adminUpdatePage'])->name('updatePagePanel');
    Route::post('pages/status-update/{id}', [APSettingController::class, 'adminUpdatePageStatus'])->name('updatePageStatusPanel');

    // Order Details Routes
    Route::get('product/orders-list', [APSettingController::class, 'adminProductKitOrdersNewList'])->name('productKitOrdersListNewPanel');
    Route::get('product/confirm-order-list', [APSettingController::class, 'adminProductKitConfirmOrdersList'])->name('productKitConfirmOrdersListPanel');
    Route::get('product/shipping-order-list', [APSettingController::class, 'adminProductKitShippingOrdersList'])->name('productKitShippingOrdersListPanel');
    Route::get('product/complete-order-list', [APSettingController::class, 'adminProductKitCompleteOrdersList'])->name('productKitCompleteOrdersListPanel');
    Route::get('product/cancel-order-list', [APSettingController::class, 'adminProductKitCancelOrdersList'])->name('productKitCancelOrdersListPanel');
    Route::get('product/orders-list/details/{id}', [APSettingController::class, 'adminProductKitOrdersListDetails'])->name('productKitOrdersListDetailsPanel');
    Route::post('product/update-status-order', [APSettingController::class, 'adminUpdateOrderStatus'])->name('updateOrderStatusPanel');

    // Review Routes
    Route::get('reviews', [APSettingController::class, 'adminReviews'])->name('reviewsPanel');
    Route::post('reviews/add', [APSettingController::class, 'adminAddReview'])->name('addReviewPanel');
    Route::get('reviews/fetch/{id}', [APSettingController::class, 'adminFetchReview'])->name('fetchReviewPanel');
    Route::post('reviews/update/{id}', [APSettingController::class, 'adminUpdateReview'])->name('updateReviewPanel');
    Route::post('reviews/status-update/{id}', [APSettingController::class, 'adminUpdateReviewStatus'])->name('updateReviewStatusPanel');

    // Meta Panel Route 
    Route::get('/meta-details', [MetaAndSchemaPanelController::class, 'metaDetailsPage'])->name('metaDetailsPage');
    Route::get('/meta-details-fetch', [MetaAndSchemaPanelController::class, 'fetchMetaDetails'])->name('fetchMetaDetails');
    Route::post('/meta-details-update', [MetaAndSchemaPanelController::class, 'updateMetaDetails'])->name('updateMetaDetails');

    // Subscribe Panel Route
    Route::get('/subscribers', [APSettingController::class, 'subscribersPage'])->name('subscribersPage');

    //Dashboard Routes 
    Route::get('dashboard', [APDashboardPanelController::class, 'adminDashboard'])->name('dashboardPanel');


    //Course Routes
    Route::get('courses', [APCoursePanelController::class, 'adminCourses'])->name('coursesPanel');
    Route::post('courses/fetch/sub-category/{id}', [APCoursePanelController::class, 'adminFetchSubCategoryforCourse'])->name('adminFetchSubCategoryforCourse');
    Route::post('courses/add', [APCoursePanelController::class, 'adminAddCourse'])->name('addCoursePanel');
    Route::get('courses/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourse'])->name('fetchCoursePanel');
    Route::post('courses/update/{id}', [APCoursePanelController::class, 'adminUpdateCourse'])->name('updateCoursePanel');
    Route::post('courses/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseStatus'])->name('updateCourseStatusPanel');


    //Courses Category Routes
    Route::get('courses/categories', [APCoursePanelController::class, 'adminCoursesCategories'])->name('coursesCategoriesPanel');
    Route::post('courses/categories/add', [APCoursePanelController::class, 'adminAddCourseCategory'])->name('addCourseCategoryPanel');
    Route::get('courses/categories/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourseCategory'])->name('fetchCourseCategoryPanel');
    Route::post('courses/categories/update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCategory'])->name('updateCourseCategoryPanel');
    Route::post('courses/categories/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCategoryStatus'])->name('updateCourseCategoryStatusPanel');


    //Courses SubCategory Routes
    Route::get('courses/subcategories', [APCoursePanelController::class, 'adminCoursesSubCategories'])->name('coursesSubCategoriesPanel');
    Route::post('courses/subcategories/add', [APCoursePanelController::class, 'adminAddCourseSubCategory'])->name('addCourseSubCategoryPanel');
    Route::get('courses/subcategories/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourseSubCategory'])->name('fetchCourseSubCategoryPanel');
    Route::post('courses/subcategories/update/{id}', [APCoursePanelController::class, 'adminUpdateCourseSubCategory'])->name('updateCourseSubCategoryPanel');
    Route::post('courses/subcategories/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseSubCategoryStatus'])->name('updateCourseSubCategoryStatusPanel');


    //Courses Curriculum Routes
    Route::get('courses/curriculums', [APCoursePanelController::class, 'adminCoursesCurriculums'])->name('coursesCurriculumsPanel');
    Route::post('courses/curriculums/add', [APCoursePanelController::class, 'adminAddCourseCurriculum'])->name('addCourseCurriculumPanel');
    Route::get('courses/curriculums/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourseCurriculum'])->name('fetchCourseCurriculumPanel');
    Route::post('courses/curriculums/update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCurriculum'])->name('updateCourseCurriculumPanel');
    Route::post('courses/curriculums/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCurriculumStatus'])->name('updateCourseCurriculumStatusPanel');


    // Courses Lectures Routes
    Route::get('courses/curriculums/lectures', [APCoursePanelController::class, 'adminCoursesCurriculumLectures'])->name('coursesCurriculumLecturesPanel');
    Route::post('courses/curriculums/lectures/add', [APCoursePanelController::class, 'adminAddCourseCurriculumLecture'])->name('addCourseCurriculumLecturePanel');
    Route::get('courses/curriculums/lectures/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourseCurriculumLecture'])->name('fetchCourseCurriculumLecturePanel');
    Route::post('courses/curriculums/lectures/update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCurriculumLecture'])->name('updateCourseCurriculumLecturePanel');
    Route::post('courses/curriculums/lectures/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseCurriculumLectureStatus'])->name('updateCourseCurriculumLectureStatusPanel');


    //Courses Faqs Routes
    Route::get('courses/faqs', [APCoursePanelController::class, 'adminCoursesFaqs'])->name('coursesFaqsPanel');
    Route::post('courses/faqs/add', [APCoursePanelController::class, 'adminAddCourseFaq'])->name('addCourseFaqPanel');
    Route::get('courses/faqs/fetch/{id}', [APCoursePanelController::class, 'adminFetchCourseFaq'])->name('fetchCourseFaqPanel');
    Route::post('courses/faqs/update/{id}', [APCoursePanelController::class, 'adminUpdateCourseFaq'])->name('updateCourseFaqPanel');
    Route::post('courses/faqs/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseFaqStatus'])->name('updateCourseFaqStatusPanel');


    // Course Reviews Routes
    Route::get('courses/reviews', [APCoursePanelController::class, 'adminCoursesReviews'])->name('coursesReviewsPanel');
    Route::post('courses/reviews/status-update/{id}', [APCoursePanelController::class, 'adminUpdateCourseReviewStatus'])->name('updateCourseReviewStatusPanel');


    // Course Enquiry Routes
    Route::get('courses/enquiries', [APCoursePanelController::class, 'adminCoursesEnquiries'])->name('coursesEnquiriesPanel');


    //Courses Order/Purchase Transactions Routes
    Route::get('courses/orders-list', [APOrderPanelController::class, 'adminCoursesOrdersList'])->name('coursesOrdersListPanel');


    // Manage Courses Session Routes
    Route::get('courses/manage-sessions', [APCoursePanelController::class, 'adminCoursesManageSessions'])->name('coursesManageSessionsPanel');
    Route::get('courses/manage-session/details/{id}', [APCoursePanelController::class, 'adminCoursesManageSessionDetails'])->name('coursesManageSessionDetailsPanel');
    Route::post('courses/manage-session/detail/addSection/{courseId}', [APCoursePanelController::class, 'adminCoursesManageSessionAddSection'])->name('coursesManageSessionAddSectionPanel');
    Route::post('course/manage-session/detail/deleteSection/{sectionId}', [APCoursePanelController::class, 'adminCoursesManageSessionDeleteSection'])->name('coursesManageSessionDeleteSectionPanel');
    Route::get('course/manage-session/fetch/{id}', [APCoursePanelController::class, 'adminCoursesManageSessionFetch'])->name('coursesManageSessionFetch');
    Route::post('course/manage-session/delete-course/{id}', [APCoursePanelController::class, 'adminCoursesManageSessionDeleteCourse'])->name('coursesManageSessionDeleteCourse');

    // Manage Course Session Section Content Upload Routes 
    Route::post('course/manage-session/detail/addFilesSection', [APCoursePanelController::class, 'adminCoursesManageSessionAddFilesSection'])->name('coursesManageSessionAddFilesSectionPanel');
    Route::post('course/manage-session/detail/addAssignmentSection', [APCoursePanelController::class, 'adminCoursesManageSessionAddAssignmentSection'])->name('coursesManageSessionAddAssignmentSectionPanel');




    // Product Kit Panel Routes
    Route::get('product-kits', [APProductKitController::class, 'adminProductKits'])->name('productKitsPanel');
    Route::post('product-kits/add', [APProductKitController::class, 'adminAddProductKit'])->name('addProductKitPanel');
    Route::get('product-kits/fetch/{id}', [APProductKitController::class, 'adminFetchProductKit'])->name('fetchProductKitPanel');
    Route::post('product-kits/update/{id}', [APProductKitController::class, 'adminUpdateProductKit'])->name('updateProductKitPanel');
    Route::post('product-kits/status-update/{id}', [APProductKitController::class, 'adminUpdateProductKitStatus'])->name('updateProductKitStatusPanel');


    // Product Kit Faqs Routes
    Route::get('product-kits/faqs', [APProductKitController::class, 'adminProductKitFaqs'])->name('productKitFaqsPanel');
    Route::post('product-kits/faqs/add', [APProductKitController::class, 'adminAddProductKitFaq'])->name('addProductKitFaqPanel');
    Route::get('product-kits/faqs/fetch/{id}', [APProductKitController::class, 'adminFetchProductKitFaq'])->name('fetchProductKitFaqPanel');
    Route::post('product-kits/faqs/update/{id}', [APProductKitController::class, 'adminUpdateProductKitFaq'])->name('updateProductKitFaqPanel');
    Route::post('product-kits/faqs/status-update/{id}', [APProductKitController::class, 'adminUpdateProductKitFaqStatus'])->name('updateProductKitFaqStatusPanel');


    // Product Kit Order Details Routes
    Route::get('product-kits/orders-list', [APProductKitController::class, 'adminProductKitOrdersList'])->name('productKitOrdersListPanel');
    Route::get('product-kits/orders-list/details/{id}', [APProductKitController::class, 'adminProductKitOrdersListDetails'])->name('productKitOrdersListDetailsPanel');


    // Product kit Coupons Routes
    Route::get('product-kits/coupons', [APProductKitController::class, 'adminProductKitCoupons'])->name('productKitCouponsPanel');
    Route::post('product-kits/coupons/add', [APProductKitController::class, 'adminAddProductKitCoupon'])->name('addProductKitCouponPanel');
    Route::get('product-kits/coupons/fetch/{id}', [APProductKitController::class, 'adminFetchProductKitCoupon'])->name('fetchProductKitCouponPanel');
    Route::post('product-kits/coupons/update/{id}', [APProductKitController::class, 'adminUpdateProductKitCoupon'])->name('updateProductKitCouponPanel');
    Route::post('product-kits/coupons/status-update/{id}', [APProductKitController::class, 'adminUpdateProductKitCouponStatus'])->name('updateProductKitCouponStatusPanel');


    // Product Kit Order purechase Transactions Routes
    Route::get('product-kits/purchase-transactions', [APProductKitController::class, 'adminProductKitPurchaseTransactions'])->name('productKitPurchaseTransactionsPanel');


    // Contact List Panel Routes
    Route::get('contact-list', [APDashboardPanelController::class, 'adminContactList'])->name('contactListPanel');

    // Sessions Panel Routes
    Route::get('sessions', [APDashboardPanelController::class, 'adminSessions'])->name('sessionsPanel');




    // Eductor Panel Routes
    Route::get('educators', [APDashboardPanelController::class, 'adminEducators'])->name('educatorsPanel');
    Route::post('educators/add', [APDashboardPanelController::class, 'adminAddEducator'])->name('addEducatorPanel');
    Route::get('educators/fetch/{id}', [APDashboardPanelController::class, 'adminFetchEducator'])->name('fetchEducatorPanel');
    Route::post('educators/update/{id}', [APDashboardPanelController::class, 'adminUpdateEducator'])->name('updateEducatorPanel');
    Route::post('educators/status-update/{id}', [APDashboardPanelController::class, 'adminUpdateEducatorStatus'])->name('updateEducatorStatusPanel');



    // Learners Panel Routes
    Route::get('learners', [APLearnersController::class, 'learnersPanel'])->name('learnersPanel');
});
