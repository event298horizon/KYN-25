<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProductKitController;

Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/changeLanguage', [HomeController::class, 'changeLanguage'])->name('ChangeLanguage');

Route::get('/stripe-checkout', [CheckoutController::class, 'stripeCheckout'])->name('StripeCheckout');
Route::post('stripe', [CheckoutController::class, 'processPayment'])->name('stripe.payment');

Route::post('stripe/checkout', [CheckoutController::class, 'stripecheckouts'])->name('stripe.checkout');
Route::get('stripe/success', [CheckoutController::class, 'success'])->name('stripe.success');
Route::get('stripe/cancel', [CheckoutController::class, 'cancel'])->name('stripe.cancel');
Route::get('api/check-usps', [CheckoutController::class, 'checkUspsActivation'])->name('stripe.checkUspsActivation');
Route::get('api/check-basic-api', [CheckoutController::class, 'checkUspsBasic'])->name('stripe.checkUspsBasic');
// Route::post('/stripe/webhook', [CheckoutController::class, 'handleWebhook']);
Route::get('/removeFromCart/{cartId}', [CartController::class, 'removeFromCart'])->name('RemoveFromCart');


Route::get('/collections/{category}', [HomeController::class, 'collectionsCategory'])->name('CollectionsCategory');
Route::post('/filter-products', [HomeController::class, 'filterProducts'])->name('FilterProducts');
Route::get('/collections/{category}/products/{product}', [HomeController::class, 'productDetail'])->name('ProductDetail');


Route::get('/pages/{policy}', [CheckoutController::class, 'policy'])->name('Policy');


Route::any('/saveBillingAddress', [CheckoutController::class, 'saveBillingAddress'])->name('SaveBillingAddress');
Route::post('/updateCartInvoice', [CheckoutController::class, 'updateCartInvoice'])->name('UpdateCartInvoice');
Route::post('/emptyCart', [CartController::class, 'emptyCart'])->name('EmptyCart');

Route::post('/remove-product-cart/{productId}', [CheckoutController::class, 'removeProductCart'])->name('RemoveProductCart');

Route::post('/calculate-shipping', [CheckoutController::class, 'calculateShipping'])->name('calculate.shipping');

Route::post('/subscribe-form', [HomeController::class, 'subscribeForm'])->name('SubscribeForm');

Route::get('/thankyou', function () {
    return view('thank_you');
})->name('Thankyou');



Route::get('/cart', [CartController::class, 'cart'])->name('Cart');
Route::post('/addToCart', [CartController::class, 'addToCart'])->name('AddToCart');
Route::post('/updateCart', [CartController::class, 'updateCart'])->name('UpdateCart');
Route::post('/updateQty/{cartId}', [CartController::class, 'updateQty'])->name('UpdateQty');


Route::get('/about', function () {
    return view('about');
})->name('About');

Route::get('/single-product', function () {
    return view('singleProduct');
})->name('Single');


Route::get('/blogs', [BlogController::class, 'blogs'])->name('Blogs');
Route::get('/blog/{blogSku}', [BlogController::class, 'blogDetails'])->name('BlogDetails');









// ****** Naivo Tech ***********
// Route::get('', [HomeController::class, 'welcome'])->name('welcome');
Route::get('/school', [HomeController::class, 'school'])->name('School');

Route::get('/all-courses', [HomeController::class, 'allCourses'])->name('AllCourses');
Route::post('/filter-course', [HomeController::class, 'filterCourse'])->name('FilterCourse');
Route::post('/get-courses-for-product-card', [HomeController::class, 'getCourseForProductCard'])->name('GetCourseForProductCard');

Route::get('/store/{storeSku}', [HomeController::class, 'store'])->name('Store');
Route::get('/login', [HomeController::class, 'login'])->name('Login');
Route::get('/signup', [HomeController::class, 'signup'])->name('Signup');
Route::get('/order-confirm', [HomeController::class, 'orderConfirm'])->name('OrderConfirm');

Route::post('/contact-detail', [HomeController::class, 'contactDetail'])->name('ContactDetail');
Route::post('/get-category', [HomeController::class, 'getCategory'])->name('GetCategory');
Route::post('/get-courses', [HomeController::class, 'getCourses'])->name('GetCourses');
Route::post('/get-sub-category', [HomeController::class, 'getSubCategoryList'])->name('GetSubCategoryList');
Route::post('/get-sub-category-courses', [HomeController::class, 'getCoursesBySubCategory'])->name('GetCoursesBySubCategory');
Route::post('/userLogin', [HomeController::class, 'userLogin'])->name('UserLogin');
Route::post('/userSignup', [HomeController::class, 'userSignup'])->name('UserSignup');


// Checkout
Route::get('/checkout', [CheckoutController::class, 'checkout'])->name('Checkout');
Route::post('/checkout-payment-response', [CheckoutController::class, 'checkoutRazorpayResponse'])->name('razorpay.checkout');
Route::post('/shipment', [CheckoutController::class, 'shipment'])->name('Shipment');


// about page, contact us page route

Route::get('/contact', function () {
    return view('contact');
})->name('Contact');


Route::post('/get-blogs/{id}', [BlogController::class, 'getBlogsByCategoryId'])->name('GetBlogsByCategoryId');

// Course Controller
Route::get('/{category}/{courseSku}', [CourseController::class, 'courseDetail'])
    ->where('category', '^(?!admin|educator|school|student).*')
    ->where('courseSku', '^[a-zA-Z0-9-]+$')
    ->name('CourseDetail');

Route::post('/course-enquiry', [CourseController::class, 'courseEnquiry'])->name('CourseEnquiry');
Route::post('/course/review', [CourseController::class, 'courseReview'])->name('CourseReview');


// Razor pay payment gateway
Route::post('/payment/create-order', [CourseController::class, 'createOrder'])->name('razorpay.order');
Route::post('/payment/success', [CourseController::class, 'handleSuccess'])->name('razorpay.success');
Route::post('/payment-response-store', [CourseController::class, 'storeRazorpayResponse'])->name('razorpayDetailsStore');

Route::get('/all-products', [ProductKitController::class, 'allProducts'])->name('AllProducts');
