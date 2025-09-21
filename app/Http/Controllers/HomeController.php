<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Validator;
use Session;

class HomeController extends Controller
{

    private $productQuery;

    public function __construct()
    {
        $consumerId = Session::get('consumerId');
        $this->productQuery = DB::table('website_products as wp')
            ->leftJoin('productKit_cart', function ($join) use ($consumerId) {
                $join->on('wp.wp_id', '=', 'productKit_cart.cartProductId')
                    ->where('productKit_cart.cartConsumerId', $consumerId);
            })
            ->leftJoin('website_product_ingredients as wpi', function ($join) {
                $join->on(DB::raw("wp.wp_ingredient_id"), 'LIKE', DB::raw("CONCAT('%', wpi.wpi_id, '%')"))
                    ->whereNotNull('wp.wp_ingredient_id');
            })
            ->leftJoin('website_product_category', 'wp.wp_category_id', '=', 'website_product_category.wpc_id');
    }

    public function index()
    {
        $lang = Session::get('lang') ?? 'en';
        $consumerId = Session::get('consumerId');

        $productQuery = (clone $this->productQuery)
            ->leftJoin('website_product_reviews as wpr', function ($join)  use ($consumerId) {
                $join->on('wpr.wpr_product_id', '=', 'wp.wp_id')
                    ->where('wpr.wpr_review_type', 2);
            });


        $genderMapping = [
            '1' => 'menProducts',
            '2' => 'womenProducts',
            '3' => 'unisexProducts'
        ];

        if ($lang == 'en') {

            $HomePageBanner = DB::table('websiteBanners')
                ->select(
                    'wbanner_image as banner_image',
                    'wbanner_image_mobile as banner_mobile_image',
                    'wbanner_title as banner_title',
                    'wbanner_tagline as banner_tagline',
                    'wbanner_desc as banner_desc',
                    'wbanner_btn_text as banner_btn_text',
                    'wbanner_btn_url as banner_btn_url',
                )
                ->where('wbanner_status', 0)
                ->first();

            $home = DB::table('website_home_page')
                ->select(
                    'whp_sec1_heading as sec1_heading',
                    'whp_sec1_btn_text as sec1_btn_text',
                    'whp_sec2_heading as sec2_heading',
                    'whp_sec3_heading as sec3_heading',
                    'whp_sec3_image1 as sec3_image1',
                    'whp_sec3_title1 as sec3_title1',
                    'whp_sec3_desc1 as sec3_desc1',
                    'whp_sec3_image2 as sec3_image2',
                    'whp_sec3_title2 as sec3_title2',
                    'whp_sec3_desc2 as sec3_desc2',
                    'whp_sec3_image3 as sec3_image3',
                    'whp_sec3_title3 as sec3_title3',
                    'whp_sec3_desc3 as sec3_desc3',
                    'whp_sec4_image as sec4_image',
                    'whp_sec4_title as sec4_title',
                    'whp_sec4_desc as sec4_desc',
                    'whp_sec4_icon as sec4_icon',
                    'whp_sec4_icon_title as sec4_icon_title',
                    'whp_sec4_icon2 as sec4_icon2',
                    'whp_sec4_icon_title2 as sec4_icon_title2',
                    'whp_sec4_icon3 as sec4_icon3',
                    'whp_sec4_icon_title3 as sec4_icon_title3',
                    'whp_sec4_icon4 as sec4_icon4',
                    'whp_sec4_icon_title4 as sec4_icon_title4',
                    'whp_sec4_btn_text as sec4_btn_text',
                    'whp_sec4_btn_url as sec4_btn_url',
                    'whp_sec5_heading as sec5_heading',
                    'whp_sec5_desc as sec5_desc',
                    'whp_sec6_heading as sec6_heading',
                    'whp_sec6_btn_text as sec6_btn_text',
                    'whp_sec7_tagline as sec7_tagline',
                    'whp_sec8_heading as sec8_heading',
                    'whp_sec8_image as sec8_image',
                    'whp_sec8_desc as sec8_desc',
                    'whp_sec8_btn_text as sec8_btn_text',
                    'whp_sec8_btn_url as sec8_btn_url'
                )
                ->first();

            $ProductTopCategory = DB::table('website_product_category')
                ->select(
                    'wpc_image as product_image',
                    'wpc_name as product_name',
                )
                ->take(4)
                ->where('wpc_status', 0)
                ->get();

            $ingredients = DB::table('website_product_ingredients')
                ->select(
                    'wpi_product_id as product_id',
                    'wpi_image as image',
                    'wpi_name as name'
                )
                ->where('wpi_status', 0)
                ->take(5)
                ->get();

            $genders = DB::table('website_genders')
                ->select('wg_name as name')
                ->where('wg_status', 0)
                ->get();


            $products = [];

            foreach ($genderMapping as $genderId => $key) {
                $products[$key] = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images as product_image',
                        'wp_name as product_name',
                        'wp_short_desc as product_short_desc',
                        'wp_price as product_price',
                        'wp_offred_price as product_offred_price',
                        'wp_sku as product_sku',
                        'wp_stock_mgmt as stock_mgmt',
                        'wpi_id as ingredient_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'ingredient_image', wpi.wpi_image,
                                'ingredient_name', wpi.wpi_name
                            )
                        ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status'),
                        DB::raw('count(wpr.wpr_id) as reviews'),
                        DB::raw('avg(wpr_rating) as rating')
                    )
                    ->where('wp_status', 0)
                    ->where('wp_gender', $genderId)
                    ->groupBy('wp_id')
                    ->take(5)
                    ->get();
            }
            // dd($products);
        } else if ($lang == 'ar') {
            $HomePageBanner = DB::table('websiteBanners')
                ->select(
                    'wbanner_image_arabic as banner_image',
                    'wbanner_image_arabic_mobile as banner_mobile_image',
                    'wbanner_title_arabic as banner_title',
                    'wbanner_tagline_arabic as banner_tagline',
                    'wbanner_desc_arabic as banner_desc',
                    'wbanner_btn_text_arabic as banner_btn_text',
                    'wbanner_btn_url as banner_btn_url',
                )
                ->where('wbanner_status', 0)
                ->first();

            $home = DB::table('website_home_page')
                ->select(
                    'whp_sec1_heading_arabic as sec1_heading',
                    'whp_sec1_btn_text_arabic as sec1_btn_text',
                    'whp_sec2_heading_arabic as sec2_heading',
                    'whp_sec3_heading_arabic as sec3_heading',
                    'whp_sec3_image1 as sec3_image1',
                    'whp_sec3_title1_arabic as sec3_title1',
                    'whp_sec3_desc1_arabic as sec3_desc1',
                    'whp_sec3_image2 as sec3_image2',
                    'whp_sec3_title2_arabic as sec3_title2',
                    'whp_sec3_desc2_arabic as sec3_desc2',
                    'whp_sec3_image3 as sec3_image3',
                    'whp_sec3_title3_arabic as sec3_title3',
                    'whp_sec3_desc3_arabic as sec3_desc3',
                    'whp_sec4_image as sec4_image',
                    'whp_sec4_title_arabic as sec4_title',
                    'whp_sec4_desc_arabic as sec4_desc',
                    'whp_sec4_icon as sec4_icon',
                    'whp_sec4_icon_title_arabic as sec4_icon_title',
                    'whp_sec4_icon2 as sec4_icon2',
                    'whp_sec4_icon_title2_arabic as sec4_icon_title2',
                    'whp_sec4_icon3 as sec4_icon3',
                    'whp_sec4_icon_title3_arabic as sec4_icon_title3',
                    'whp_sec4_icon4 as sec4_icon4',
                    'whp_sec4_icon_title4_arabic as sec4_icon_title4',
                    'whp_sec4_btn_text_arabic as sec4_btn_text',
                    'whp_sec4_btn_url as sec4_btn_url',
                    'whp_sec5_heading_arabic as sec5_heading',
                    'whp_sec5_desc_arabic as sec5_desc',
                    'whp_sec6_heading_arabic as sec6_heading',
                    'whp_sec6_btn_text_arabic as sec6_btn_text',
                    'whp_sec7_tagline_arabic as sec7_tagline',
                    'whp_sec8_heading_arabic as sec8_heading',
                    'whp_sec8_image as sec8_image',
                    'whp_sec8_desc_arabic as sec8_desc',
                    'whp_sec8_btn_text_arabic as sec8_btn_text',
                    'whp_sec8_btn_url as sec8_btn_url'
                )
                ->first();

            $ProductTopCategory = DB::table('website_product_category')
                ->select(
                    'wpc_image_arabic as product_image',
                    'wpc_name_arabic as product_name',
                )
                ->take(4)
                ->where('wpc_status', 0)
                ->get();

            $genders = DB::table('website_genders')
                ->select('wg_name_arabic as name')
                ->where('wg_status', 0)
                ->get();

            $products = [];

            foreach ($genderMapping as $genderId => $key) {
                $products[$key] = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images_arabic as product_image',
                        'wp_name_arabic as product_name',
                        'wp_short_desc_arabic as product_short_desc',
                        'wp_price as product_price',
                        'wp_sku as product_sku',
                        'wp_offred_price as product_offred_price',
                        'wp_stock_mgmt as stock_mgmt',
                        'wpi_id as ingredient_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'ingredient_image', wpi.wpi_image_arabic,
                                'ingredient_name', wpi.wpi_name_arabic
                            )
                        ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status'),
                        DB::raw('count(wpr.wpr_id) as reviews'),
                        DB::raw('avg(wpr_rating) as rating')
                    )
                    ->where('wp_status', 0)
                    ->where('wp_gender', $genderId)
                    ->groupBy('wp_id')
                    ->take(5)
                    ->get();
            }

            $ingredients = DB::table('website_product_ingredients')
                ->select(
                    'wpi_product_id as product_id',
                    'wpi_image_arabic as image',
                    'wpi_name_arabic as name',
                )
                ->take(5)
                ->where('wpi_status', 0)
                ->get();
        }


        // dd($products);


        return view('home', compact('HomePageBanner', 'ProductTopCategory', 'home', 'ingredients', 'genders', 'products'));
    }

    public function collectionsCategory($category)
    {
        $lang = Session::get('lang') ?? 'en';
        $consumerId = Session::get('consumerId');
        $products = [];

        $productQuery = $this->productQuery;

        if ($lang == 'en') {

            if ($category == 'all-fragnance') {
                $products = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images as product_image',
                        'wp_name as product_name',
                        'wp_short_desc as product_short_desc',
                        'wp_price as product_price',
                        'wp_offred_price as product_offred_price',
                        'wp_sku as product_sku',
                        'wpi_id as ingredient_id',
                        'wp_stock_mgmt as stock_mgmt',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'ingredient_image', wpi.wpi_image,
                                'ingredient_name', wpi.wpi_name
                            )
                        ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                    )
                    ->where('wp.wp_status', 0)
                    ->groupBy('wp.wp_id')
                    ->get();
            } else {
                $products = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images as product_image',
                        'wp_name as product_name',
                        'wp_short_desc as product_short_desc',
                        'wp_price as product_price',
                        'wp_offred_price as product_offred_price',
                        'wp_sku as product_sku',
                        'wp_stock_mgmt as stock_mgmt',
                        'wpi_id as ingredient_id',
                        DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image,
                            'ingredient_name', wpi.wpi_name
                        )
                    ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                    )
                    ->where('wp.wp_status', 0)
                    ->where('website_product_category.wpc_sku', $category)
                    ->groupBy('wp.wp_id')
                    ->get();
            }
        } elseif ($lang == 'ar') {
            if ($category == 'all-fragnance') {
                $products = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images_arabic as product_image',
                        'wp_name_arabic as product_name',
                        'wp_short_desc_arabic as product_short_desc',
                        'wp_offred_price as product_offred_price',
                        'wp_price as product_price',
                        'wp_sku as product_sku',
                        'wp_stock_mgmt as stock_mgmt',
                        'wpi_id as ingredient_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'ingredient_image', wpi.wpi_image_arabic,
                                'ingredient_name', wpi.wpi_name_arabic
                            )
                        ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                    )
                    ->where('wp.wp_status', 0)
                    ->groupBy('wp.wp_id')
                    ->get();
            } else {
                $products = (clone $productQuery)
                    ->select(
                        'wp_id as product_id',
                        'wp_images_arabic as product_image',
                        'wp_name_arabic as product_name',
                        'wp_short_desc_arabic as product_short_desc',
                        'wp_offred_price as product_offred_price',
                        'wp_price as product_price',
                        'wp_sku as product_sku',
                        'wp_stock_mgmt as stock_mgmt',
                        'wpi_id as ingredient_id',
                        DB::raw("JSON_ARRAYAGG(
                            JSON_OBJECT(
                                'ingredient_image', wpi.wpi_image_arabic,
                                'ingredient_name', wpi.wpi_name_arabic
                            )
                        ) as ingredients"),
                        'website_product_category.wpc_sku as category_sku',
                        DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                    )
                    ->where('wp.wp_status', 0)
                    ->where('website_product_category.wpc_sku', $category)
                    ->groupBy('wp.wp_id')
                    ->get();
            }
        }

        if ($lang == 'en') {
            $SubCategoryList = DB::table('website_product_sub_category')
                ->select('wpsc_id', 'wpsc_name as sb_ctg_name', 'wpsc_status')
                ->where('wpsc_status', 0)
                ->get();
        } elseif ($lang == 'ar') {
            $SubCategoryList = DB::table('website_product_sub_category')
                ->select('wpsc_id', 'wpsc_name_arabic as sb_ctg_name', 'wpsc_status')
                ->where('wpsc_status', 0)
                ->get();
        }

        return view('collections_category', compact('products', 'SubCategoryList'));
    }

    public function filterProducts(Request $request)
    {

        // dd($request->all());
        // Validate the incoming request
        $request->validate([
            'filter' => 'nullable|string',
            'category' => 'nullable|string',
            'subCategory' => 'nullable|string',
        ]);

        $lang = Session::get('lang') ?? 'en';
        $consumerId = Session::get('consumerId');

        $filter = $request->filter;
        $category = $request->category;
        $subCategory = $request->subCategory;

        // dd($filter, $category);

        $productQuery = clone $this->productQuery;

        if ($category == "Women") {
            $productQuery->where('wp.wp_gender', 2);
        } elseif ($category == "Men") {
            $productQuery->where('wp.wp_gender', 1);
        } elseif ($category == "Unisex") {
            $productQuery->where('wp.wp_gender', 3);
        } elseif ($category == "All") {
            $productQuery->whereIn('wp.wp_gender', [1, 2, 3]);
        }

        // Apply filtering logic based on selected filter
        if ($filter == 'price_asc') {
            $productQuery->orderBy('wp.wp_offred_price', 'asc');
        } elseif ($filter == 'price_desc') {
            $productQuery->orderBy('wp.wp_offred_price', 'desc');
        } elseif ($filter == "Featured") {
            $productQuery->orderBy('wp.wp_id', 'desc');
        }

        // Apply filtering logic based on selected sub category
        if ($subCategory == "ALLSubCategory") {
            $productQuery->where('wp.wp_status', 0);
        } elseif ($subCategory != null) {
            $productQuery->where('wp.wp_status', 0)
                ->where('wp.wp_sub_category_id', $subCategory);
        }

        // Select relevant columns based on language
        if ($lang == 'en') {
            $products = $productQuery
                ->select(
                    'wp_id as product_id',
                    'wp_images as product_image',
                    'wp_name as product_name',
                    'wp_short_desc as product_short_desc',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_sku as product_sku',
                    'wp_stock_mgmt as stock_mgmt',
                    'wpi_id as ingredient_id',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image,
                            'ingredient_name', wpi.wpi_name
                        )
                    ) as ingredients"),
                    'website_product_category.wpc_sku as category_sku',
                    DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                )
                ->where('wp.wp_status', 0)
                ->groupBy('wp.wp_id')
                ->get();
        } else {
            $products = $productQuery
                ->select(
                    'wp_id as product_id',
                    'wp_images_arabic as product_image',
                    'wp_name_arabic as product_name',
                    'wp_short_desc_arabic as product_short_desc',
                    'wp_offred_price as product_offred_price',
                    'wp_price as product_price',
                    'wp_sku as product_sku',
                    'wp_stock_mgmt as stock_mgmt',
                    'wpi_id as ingredient_id',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image_arabic,
                            'ingredient_name', wpi.wpi_name_arabic
                        )
                    ) as ingredients"),
                    'website_product_category.wpc_sku as category_sku',
                    DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                )
                ->where('wp.wp_status', 0)
                ->groupBy('wp.wp_id')
                ->get();
        }

        $data = view('include.products.product_cards', compact('products'))->render();

        if ($data) {
            return response()->json(['status' => '200', 'message' => 'Products filtered successfully', 'data' => $data]);
        } else {
            return response()->json(['status' => '404', 'message' => 'No products found']);
        }
    }


    public function changeLanguage()
    {
        try {
            $lang = Session::get('lang') ?? 'en';
            if ($lang == 'en') {
                Session::put('lang', 'ar');
            } else {
                Session::put('lang', 'en');
            }
            return response()->json(['status' => '200', 'message' => 'Language changed successfully']);
        } catch (Exception $e) {
            return response()->json(['status' => '500', 'message' => 'Something went wrong']);
        }
    }


    public function productDetail($category, $product)
    {
        $lang = Session::get('lang') ?? 'en';
        $consumerId = Session::get('consumerId');

        $productQuery = $this->productQuery;


        if ($lang == 'en') {

            $product = (clone $productQuery)
                ->leftJoin('website_product_coupon', function ($join)  use ($consumerId) {
                    $join->on('wp.wp_coupon_id', '=', 'website_product_coupon.wpc_coupon_id')
                        ->where('website_product_coupon.wpc_coupon_status', 0);
                })
                ->select(
                    'wp_id as product_id',
                    'wp_name as product_name',
                    'wp_short_desc as product_short_desc',
                    'wp_images as product_image',
                    'wp_images2 as product_image2',
                    'wp_images3 as product_image3',
                    'wp_images4 as product_image4',
                    'wp_images5 as product_image5',
                    'wp_tagline as product_tagline',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_desc1_image as desc1_image',
                    'wp_desc1_title as desc1_title',
                    'wp_desc2_image as desc2_image',
                    'wp_desc2_title as desc2_title',
                    'wp_stock_mgmt as stock_mgmt',
                    'wp_sku as product_sku',
                    'wpi_id as ingredient_id',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image,
                            'ingredient_name', wpi.wpi_name
                        )
                    ) as ingredients"),
                    'wp_meta_title as meta_title',
                    'wp_meta_desc as meta_desc',
                    'wp_meta_keyword as meta_keyword',
                    'website_product_category.wpc_sku as category_sku',
                    'website_product_coupon.wpc_coupon_name as coupon_name',
                    'wpc_coupon_discount_amt as coupon_amount',
                    'productKit_cart.cartProductQuantity as quantity',
                    'productKit_cart.cartId',
                    DB::raw(
                        'IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status',
                    )
                )
                ->where('wp.wp_sku', $product)
                ->where('wp_status', 0)
                ->first();

            $recommendation = (clone $productQuery)
                ->select(
                    'wp_id as product_id',
                    'wp_images as product_image',
                    'wp_name as product_name',
                    'wp_images2 as product_image2',
                    'wp_images3 as product_image3',
                    'wp_images4 as product_image4',
                    'wp_images5 as product_image5',
                    'wp_short_desc as product_short_desc',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_sku as product_sku',
                    'wp_stock_mgmt as stock_mgmt',
                    'wpi_id as ingredient_id',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image,
                            'ingredient_name', wpi.wpi_name
                        )
                    ) as ingredients"),
                    'website_product_category.wpc_sku as category_sku',
                    DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                )
                ->where('wp_status', 0)
                ->where('website_product_category.wpc_sku', $category)
                ->groupBy('wp_id')
                ->take(5)
                ->get();
        } else if ($lang == 'ar') {
            $product = (clone $productQuery)
                ->leftJoin('website_product_coupon', 'wp.wp_coupon_id', '=', 'website_product_coupon.wpc_coupon_id')
                ->select(
                    'wp_id as product_id',
                    'wp_name_arabic as product_name',
                    'wp_short_desc_arabic as product_short_desc',
                    'wp_images_arabic as product_image',
                    'wp_images2 as product_image2',
                    'wp_images3 as product_image3',
                    'wp_images4 as product_image4',
                    'wp_images5 as product_image5',
                    'wp_tagline_arabic as product_tagline',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_desc1_image_arabic as desc1_image',
                    'wp_desc1_title as desc1_title',
                    'wp_desc2_image_arabic as desc2_image',
                    'wp_desc2_title as desc2_title',
                    'wp_stock_mgmt as stock_mgmt',
                    'wp_sku as product_sku',
                    'wpi_id as ingredient_id',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image_arabic,
                            'ingredient_name', wpi.wpi_name_arabic
                        )
                    ) as ingredients"),
                    'wp_meta_title as meta_title',
                    'wp_meta_desc as meta_desc',
                    'wp_meta_keyword as meta_keyword',
                    'website_product_category.wpc_sku as category_sku',
                    'website_product_coupon.wpc_coupon_name_arabic as coupon_name',
                    'wpc_coupon_discount_amt as coupon_amount',
                    'productKit_cart.cartProductQuantity as quantity',
                    'productKit_cart.cartId',
                    DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                )
                ->where('wp.wp_sku', $product)
                ->where('wp_status', 0)
                ->first();

            $recommendation = (clone $productQuery)
                ->select(
                    'wp_id as product_id',
                    'wp_images_arabic as product_image',
                    'wp_images2 as product_image2',
                    'wp_images3 as product_image3',
                    'wp_images4 as product_image4',
                    'wp_images5 as product_image5',
                    'wp_name_arabic as product_name',
                    'wp_short_desc_arabic as product_short_desc',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_sku as product_sku',
                    'wpi_id as ingredient_id',
                    'wp_stock_mgmt as stock_mgmt',
                    DB::raw("JSON_ARRAYAGG(
                        JSON_OBJECT(
                            'ingredient_image', wpi.wpi_image_arabic,
                            'ingredient_name', wpi.wpi_name_arabic
                        )
                    ) as ingredients"),
                    'website_product_category.wpc_sku as category_sku',
                    DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status')
                )
                ->where('wp_status', 0)
                ->where('website_product_category.wpc_sku', $category)
                ->groupBy('wp_id')
                ->take(5)
                ->get();
        }

        if ($product == null) {
            abort(404);
        }

        // $GetProductType = $product->wp_product_type;

        // dd($GetProductType);

        // if ($GetProductType == 1) {
        //     return view('product_detail', compact('product', 'recommendation'));
        // } elseif ($GetProductType == 2) {
        //     return view('singleProduct', compact('product', 'recommendation'));
        // }

        return view('product_detail', compact('product', 'recommendation'));
    }





















    public function welcome()
    {
        $blogCategory = DB::table('blogsCategory')
            ->select('blogsCategory_id', 'blogsCategory_name')
            ->where('blogsCategory_status', 0)
            ->get();
        return view('welcome', compact('blogCategory'));
    }

    public function school()
    {
        $trendingCategory = DB::table('categories')
            ->leftJoin('courses', function ($join) {
                $join->on('categories.category_id', '=', 'courses.course_category_id')
                    ->where('courses.course_status', '=', 0);
            })
            ->select(
                'category_image',
                'category_sku',
                'category_name',
                'category_meta_title',
                'category_tag',
                'category_id',
                'category_sku',
                DB::raw('COUNT(courses.course_id) AS course_count')
            )
            ->where('category_tag', 'Trending')
            ->groupBy('categories.category_id', 'categories.category_name')
            ->get();

        // read files that content images and create an array of those image resources
        $schoolIcons = [];
        $path = public_path('assets/images/school/icons');
        $files = scandir($path);
        foreach ($files as $file) {
            if (is_file($path . '/' . $file)) {
                $schoolIcons[] = (object)[
                    'url' => 'assets/images/school/icons/' . $file,
                    'name' => pathinfo($file, PATHINFO_FILENAME)
                ];
            }
        }

        return view('school', compact('trendingCategory', 'schoolIcons'));
    }

    public function contactDetail(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'message' => 'required'
        ]);
    }

    public function store($storeSku)
    {
        $consumerId = Session::get('consumerId');
        $store = DB::table('productKit')
            ->leftJoin('productKit_cart', function ($join)  use ($consumerId) {
                $join->on('productKit.productKit_id', '=', 'productKit_cart.cartProductId')
                    ->where('productKit_cart.cartConsumerId', $consumerId);
            })
            ->select('productKit.*', DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status'), 'productKit_cart.cartId', 'productKit_cart.cartProductQuantity as quantity')
            ->groupBy('productKit.productKit_id')
            ->where('productKit_Sku', $storeSku)
            ->first();

        if (!$store) {
            abort(404);
        }

        $storeFaq = DB::table('productKit_faqs')
            ->where('prodKit_faq_productKit_id', $store->productKit_id)
            ->where('prodKit_faqs_status', 0)
            ->get();

        // dd($store);
        // $similarStore = [];
        return view('course_kit', compact('store', 'storeFaq'));
    }


    public function allCourses(Request $request)
    {
        $categories = DB::table('categories')
            ->leftJoin('courses', function ($join) {
                $join->on('courses.course_category_id', '=', 'categories.category_id')
                    ->where('courses.course_status', 0);
            })
            ->select('categories.category_id', 'categories.category_name', DB::raw('COUNT(courses.course_id) as course_count'))
            ->where('categories.category_status', 0)
            ->groupBy('categories.category_id', 'categories.category_name')
            ->get();

        $courses = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
            ->leftJoin('courses_reviews', 'courses.course_id', '=', 'courses_reviews.course_review_pId')
            ->select(
                'course_id',
                'course_image',
                'course_name',
                'course_tag',
                'course_short_description',
                'course_sku',
                'course_duration',
                'course_level_type',
                'courses_reviews.course_review_rating',
                'categories.category_sku'
            )
            ->where('course_status', 0)
            ->groupBy('course_id')
            ->orderBy('course_id', 'DESC')
            ->paginate(6);


        // dd($courses);

        return view('all_courses', compact('categories', 'courses'));
    }

    public function filterCourse(Request $request)
    {
        // make a filter by category, price level (eg. all, free, paid) , skill level (eg. beginner, Intermediate, Advanced), language (eg. English, Hindi)
        try {
            $category = $request->category;
            $priceLevel = $request->priceLevel;
            $skillLevel = $request->skillLevel;
            $language = $request->language;
            $search = $request->search;

            $query = DB::table('courses')
                ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                ->leftJoin('courses_reviews', 'courses.course_id', '=', 'courses_reviews.course_review_pId')
                ->select(
                    'course_id',
                    'course_image',
                    'course_name',
                    'course_tag',
                    'course_sku',
                    'course_duration',
                    'course_level_type',
                    'course_languages',
                    'categories.category_id',
                    'categories.category_name',
                    'categories.category_sku',
                    'sub_category.sub_category_id',
                    'sub_category.sub_category_name',
                    'courses_reviews.course_review_rating',
                )
                ->where('course_status', 0)
                ->groupBy('course_id')
                ->orderBy('course_id', 'DESC');

            if ($search) {
                $query->where('course_name', 'like', '%' . $search . '%');
            }

            if ($category) {
                $query->whereIn('courses.course_category_id', $category);
            }

            if ($priceLevel) {
                if ($priceLevel == 'free') {
                    $query->where('course_price', 0);
                } elseif ($priceLevel == 'paid') {
                    $query->where('course_price', '>', 0);
                }
            }

            if ($skillLevel) {
                $query->whereIn('course_level_type', $skillLevel);
            }

            if ($language) {
                $query->whereIn('course_languages', $language);
            }

            $route = route('AllCourses');
            $courses = $query->paginate(6)->withPath($route);


            if ($courses->isEmpty()) {
                return response()->json(['message' => 'No courses found', 'status' => '404']);
            }

            $firstItem = $courses->firstItem();
            $lastItem = $courses->lastItem();
            $total = $courses->total();

            $data = view('include.courses.course_cards', compact('courses'))->render();

            $counts = (object)[
                'firstItem' => $firstItem,
                'lastItem' => $lastItem,
                'total' => $total
            ];

            return response()->json(['message' => 'Success', 'status' => '200', 'data' => $data, 'counts' => $counts], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }

    public function getCategory()
    {
        try {
            $categories = DB::table('categories')
                ->select('category_id', 'category_name', 'category_image')
                ->where('category_status', 0)
                ->get();

            if ($categories->isEmpty()) {
                return response()->json(['message' => 'No categories found', 'status' => '404']);
            }

            return response()->json(['message' => 'Categories found', 'status' => '200', 'data' => $categories], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }


    public function getCourseForProductCard(Request $request)
    {
        try {

            $courses = DB::table('courses')
                ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                ->select(
                    'course_id',
                    'course_image',
                    'course_name',
                    'course_tag',
                    'course_sku',
                    'course_duration',
                    'course_level_type',
                    'categories.category_id',
                    'categories.category_name',
                    'categories.category_sku',
                    'sub_category.sub_category_id',
                    'sub_category.sub_category_name'
                )
                ->where('courses.course_category_id', $request->categoryId)
                ->where('course_status', 0)
                ->get();

            // dd($courses);

            $data = view('include.products.product_cards', compact('courses'))->render();
            if ($courses->isEmpty()) {
                return response()->json(['message' => 'No courses found', 'status' => '404']);
            } else {
                return response()->json(['message' => 'Courses found', 'status' => '200', 'data' => $data, 'courses' => $courses], 200);
            }
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }

    public function getCourses(Request $request)
    {
        // add try catch and empty data handling
        try {
            $courses = DB::table('courses')
                ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                ->select('course_id', 'course_image', 'course_name', 'course_sku', 'course_meta_title', 'categories.category_id', 'categories.category_name', 'categories.category_sku', 'sub_category.sub_category_id', 'sub_category.sub_category_name')
                ->orderByDesc('course_subcategory_id')
                ->where('course_category_id', $request->input('categoryId'))
                ->where('course_status', 0)
                ->get();

            if ($courses->isEmpty()) {
                return response()->json(['message' => 'No courses found', 'status' => '404']);
            }
            $coursesBySubcategory = [];

            $coursesBySubcategory['category_name'] = $courses[0]->category_name;
            foreach ($courses as $course) {
                $subcategory = $course->sub_category_name ?? 'More on ' . $course->category_name;
                if (!isset($coursesBySubcategory[$subcategory])) {
                    $coursesBySubcategory[$subcategory] = [];
                }
                $coursesBySubcategory[$subcategory][] = $course;
            }



            return response()->json(['message' => 'Courses found', 'status' => '200', 'data' => $coursesBySubcategory], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }

    public function getSubCategoryList(Request $request)
    {
        try {
            $categoryId = $request->categoryId;

            // category name
            $subCategoryList = DB::table('sub_category')
                ->leftJoin('categories', 'sub_category.sub_category_cid', '=', 'categories.category_id')
                ->where('sub_category_cid', $categoryId)
                ->select('sub_category.sub_category_id', 'sub_category.sub_category_cid', 'sub_category.sub_category_name', 'sub_category.sub_category_sku', 'categories.category_name')
                ->where('sub_category_status', 0)
                ->get();


            $customSubCategory = DB::table('courses')
                ->leftJoin('sub_category', function ($join) {
                    $join->on('courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                        ->whereNull('courses.course_subcategory_id');
                })
                ->where('courses.course_category_id', $categoryId)
                ->where('courses.course_status', 0)
                ->select('sub_category.sub_category_id', 'sub_category.sub_category_cid', 'sub_category.sub_category_name', 'sub_category.sub_category_sku')
                ->groupBy('sub_category.sub_category_id', 'sub_category.sub_category_cid', 'sub_category.sub_category_name', 'sub_category.sub_category_sku')
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($customSubCategory && $subCategoryList->isNotEmpty()) {
                $subCategoryList->push([
                    'sub_category_id' => 0,
                    'sub_category_cid' => $categoryId,
                    'sub_category_name' => 'More on ' . $subCategoryList[0]->category_name,
                    'sub_category_sku' => 'more-on-' . $subCategoryList[0]->category_name
                ]);
            }

            if ($subCategoryList->isEmpty()) {
                return response()->json(['message' => 'No Sub Category found', 'status' => '404']);
            }
            return response()->json(['message' => 'Sub Category found', 'status' => '200', 'data' => $subCategoryList], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }

    public function getCoursesBySubCategory(Request $request)
    {
        try {

            $subCategory = $request->subCategoryId;
            $categoryId = $request->categoryId;

            if ($subCategory == 0) {
                $courses = DB::table('courses')
                    ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                    ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                    ->select('course_id', 'course_image', 'course_name', 'sub_category.sub_category_id', 'sub_category.sub_category_name', 'course_sku', 'course_meta_title', 'categories.category_sku')
                    ->orderByDesc('course_id')
                    ->where('course_category_id', $categoryId)
                    ->whereNull('course_subcategory_id')
                    ->where('course_status', 0)
                    ->get();
            } else {
                $courses = DB::table('courses')
                    ->leftJoin('sub_category', 'courses.course_subcategory_id', '=', 'sub_category.sub_category_id')
                    ->leftJoin('categories', 'courses.course_category_id', '=', 'categories.category_id')
                    ->select('course_id', 'course_image', 'course_name', 'sub_category.sub_category_id', 'sub_category.sub_category_name', 'course_sku', 'course_meta_title', 'categories.category_sku')
                    ->orderByDesc('course_id')
                    ->where('courses.course_subcategory_id', $subCategory)
                    ->where('course_status', 0)
                    ->get();
            }

            if ($courses->isEmpty()) {
                return response()->json(['message' => 'No courses found', 'status' => '404']);
            }


            return response()->json(['message' => 'Courses found', 'status' => '200', 'data' => $courses], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => 'Something went wrong', 'status' => '500'], 500);
        }
    }

    public function userLogin(Request $request)
    {
        try {
            // validation
            $validator = Validator::make($request->all(), [
                'consumer_email' => 'required|email|max:255',
                'consumer_password' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors()
                ], 422);
            }
            $condition = [
                'consumer_email' => $request->consumer_email,
                'consumer_password' => $request->consumer_password
            ];

            $credential = DB::table('consumer')->where($condition)->first();

            if ($credential == null) {
                return response()->json(['status' => '400', 'message' => 'Invalid credentials']);
            }
            Session::put('consumerId', $credential->consumer_id);
            return response()->json(['status' => '200', 'message' => 'Success']);
        } catch (Exception $e) {
            return response()->json(['status' => '500', 'message' => 'Something went wrong']);
        }
    }
    public function userSignup(Request $request)
    {
        try {
            // validation
            $validator = Validator::make($request->all(), [
                'consumer_name' => 'required',
                'consumer_password' => 'required|min:6',
                'consumer_phone_no' => 'required|min:10|unique:consumer,consumer_phone_no',
                'consumer_email' => 'required|email|max:255|unique:consumer,consumer_email',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => '400',
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors()->first()
                ]);
            }
            $data['consumer_name'] = $request->consumer_name;
            $data['consumer_password'] = $request->consumer_password;
            $data['consumer_email'] = $request->consumer_email;
            $data['consumer_phone_no'] = $request->consumer_phone_no;

            $consumerId = DB::table('consumer')->insertGetId($data);
            Session::put('consumerId', $consumerId);
            return response()->json(['status' => '200', 'message' => 'Success']);
        } catch (Exception $e) {
            return response()->json(['status' => '500', 'message' => 'Something went wrong']);
        }
    }

    public function login()
    {
        return view('login');
    }

    public function orderConfirm()
    {
        // last session user checkout detaill
        $consumerId = Session::get('consumerId');

        if ($consumerId == null) {
            return redirect()->route('Login');
        }
        $orderDetail = DB::table('productKit_checkout_details')
            ->select(
                'pk_checkout_id',
                'pcd_first_name as consumer_name',
                'pcd_last_name',
                'pcd_email as consumer_email',
                'pcd_phone_no as consumer_phone_no',
                'pcd_address_line1',
                'pcd_shipping_type',
                'pcd_shipping_type',
                'pcd_shipping_amount',
                'pcd_final_order_price as total',
                'pcd_createdAt as orders',
                'pcd_createdAt as orders',
                'pcd_product_details as orders',
                'pcd_createdAt'
            )
            ->where('pcd_user_id', $consumerId)
            ->orderBy('pk_checkout_id', 'DESC')
            ->first();

        $orderDetail->orders = json_decode($orderDetail->orders, true);
        $subtotal = 0;
        foreach ($orderDetail->orders as $order) {
            $subtotal += $order['cartOfferPrice'] * $order['cartProductQuantity'];
        }
        $orderDetail->subtotal = $subtotal;
        // dd($orderDetail);

        return view('order_confirm', compact('orderDetail'));
    }

    public function subscribeForm(Request $request)
    {

        $SubscribeData['wsu_email'] = $request->wsu_email;
        $SubscribeData['wsu_created'] = time();

        $subscribe = DB::table('website_subscribe_user')->insert($SubscribeData);

        if ($subscribe) {
            return redirect()->back()->with('success', 'Subscribed successfully');
        } else {
            return redirect()->back()->with('error', 'Something went wrong');
        }
    }
}
