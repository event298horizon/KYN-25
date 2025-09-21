<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;
use Illuminate\Support\Facades\Http;

class APSettingController extends Controller
{
    public function adminBanners()
    {

        $WebsiteBannerList = DB::table('websiteBanners')->orderBy('wbanner_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.websiteBannerAdmin', compact('WebsiteBannerList'));
    }

    public function adminProductStockManagement()
    {
        $ProductStockList = DB::table('website_products')->orderBy('wp_id', 'desc')->get();

        return view('panels.adminPanel.panelPages.websiteProductStockMgmt', compact('ProductStockList'));
    }

    public function adminProductStockManagementUpdate(Request $request)
    {
        $data['wp_stock_mgmt'] = $request->wp_stock_mgmt;

        $update = DB::table('website_products')->where('wp_id', $request->product_id)->update($data);

        if ($update) {
            return response()->json([
                'status' => 201,
                'success' => 'Product Stock Updated Successfully',
                'updated_stock' => $request->wp_stock_mgmt // Send updated value
            ]);
        } else {
            return response()->json([
                'status' => 401,
                'error' => 'Something Went Wrong'
            ]);
        }
    }


    public function adminAddBanner(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wbanner_image' => 'required',
            'wbanner_image_arabic' => 'required',
            'wbanner_tagline' => 'required',
            'wbanner_tagline_arabic' => 'required',
            'wbanner_title' => 'required',
            'wbanner_title_arabic' => 'required',
            'wbanner_desc' => 'required',
            'wbanner_desc_arabic' => 'required',
            'wbanner_btn_text' => 'required',
            'wbanner_btn_text_arabic' => 'required',
            'wbanner_btn_url' => 'required'
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $BannerData['wbanner_tagline'] = $request->wbanner_tagline;
        $BannerData['wbanner_tagline_arabic'] = $request->wbanner_tagline_arabic;
        $BannerData['wbanner_title'] = $request->wbanner_title;
        $BannerData['wbanner_title_arabic'] = $request->wbanner_title_arabic;
        $BannerData['wbanner_desc'] = $request->wbanner_desc;
        $BannerData['wbanner_desc_arabic'] = $request->wbanner_desc_arabic;
        $BannerData['wbanner_btn_text'] = $request->wbanner_btn_text;
        $BannerData['wbanner_btn_text_arabic'] = $request->wbanner_btn_text_arabic;
        $BannerData['wbanner_btn_url'] = $request->wbanner_btn_url;
        $BannerData['wbanner_createdAt'] = time();

        if ($request->hasFile('wbanner_image')) {
            $image = $request->file('wbanner_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerData['wbanner_image'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_arabic')) {
            $image = $request->file('wbanner_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerData['wbanner_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_mobile')) {
            $image = $request->file('wbanner_image_mobile');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerData['wbanner_image_mobile'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_arabic_mobile')) {
            $image = $request->file('wbanner_image_arabic_mobile');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerData['wbanner_image_arabic_mobile'] = $imageName;
        }

        $SubmitBannerData = DB::table('websiteBanners')->insert($BannerData);

        if ($SubmitBannerData) {
            return redirect()->back()->with('success', 'Banner Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchBanner($id)
    {

        try {
            $FetchBanner = DB::table('websiteBanners')->where('wbanner_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchBanner]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateBanner(Request $request, $id)
    {

        $BannerDataUpdate['wbanner_tagline'] = $request->wbanner_tagline;
        $BannerDataUpdate['wbanner_tagline_arabic'] = $request->wbanner_tagline_arabic;
        $BannerDataUpdate['wbanner_title'] = $request->wbanner_title;
        $BannerDataUpdate['wbanner_title_arabic'] = $request->wbanner_title_arabic;
        $BannerDataUpdate['wbanner_desc'] = $request->wbanner_desc;
        $BannerDataUpdate['wbanner_desc_arabic'] = $request->wbanner_desc_arabic;
        $BannerDataUpdate['wbanner_btn_text'] = $request->wbanner_btn_text;
        $BannerDataUpdate['wbanner_btn_text_arabic'] = $request->wbanner_btn_text_arabic;
        $BannerDataUpdate['wbanner_btn_url'] = $request->wbanner_btn_url;
        $BannerDataUpdate['wbanner_createdAt'] = time();

        if ($request->hasFile('wbanner_image')) {
            $image = $request->file('wbanner_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerDataUpdate['wbanner_image'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_arabic')) {
            $image = $request->file('wbanner_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerDataUpdate['wbanner_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_mobile')) {
            $image = $request->file('wbanner_image_mobile');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerDataUpdate['wbanner_image_mobile'] = $imageName;
        }

        if ($request->hasFile('wbanner_image_arabic_mobile')) {
            $image = $request->file('wbanner_image_arabic_mobile');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/WebsiteBanners/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/WebsiteBanners'), $image->getClientOriginalName());
            $BannerDataUpdate['wbanner_image_arabic_mobile'] = $imageName;
        }


        $UpdateBannerData = DB::table('websiteBanners')->where('wbanner_id', $id)->update($BannerDataUpdate);

        if ($UpdateBannerData) {
            return redirect()->back()->with('success', 'Banner Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateBannerStatus(Request $request, $id)
    {

        $BannerStatus['wbanner_status'] = $request->productStatus;

        $UpdateBannerStatus = DB::table('websiteBanners')->where('wbanner_id', $id)->update($BannerStatus);

        if ($UpdateBannerStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductCategories()
    {

        $ProductCategoryList = DB::table('website_product_category')->orderBy('wpc_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.websiteProductCategory', compact('ProductCategoryList'));
    }

    public function adminAddProductCategory(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wpc_name' => 'required',
            'wpc_name_arabic' => 'required',
            'wpc_desc' => 'required',
            'wpc_desc_arabic' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $ProductCategoryData['wpc_name'] = $request->wpc_name;
        $ProductCategoryData['wpc_name_arabic'] = $request->wpc_name_arabic;
        $ProductCategoryData['wpc_desc'] = $request->wpc_desc;
        $ProductCategoryData['wpc_desc_arabic'] = $request->wpc_desc_arabic;
        $ProductCategoryData['wpc_createdAt'] = time();

        $slug = str_replace(' ', '-', $request->input('wpc_name'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductCategoryData['wpc_sku'] = $sku;

        if ($request->hasFile('wpc_image')) {
            $image = $request->file('wpc_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductCategoryImages'), $image->getClientOriginalName());
            $ProductCategoryData['wpc_image'] = $imageName;
        }

        if ($request->hasFile('wpc_image_arabic')) {
            $image = $request->file('wpc_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductCategoryImages'), $image->getClientOriginalName());
            $ProductCategoryData['wpc_image_arabic'] = $imageName;
        }

        $SubmitProductCategoryData = DB::table('website_product_category')->insert($ProductCategoryData);

        if ($SubmitProductCategoryData) {
            return redirect()->back()->with('success', 'Product Category Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductCategory($id)
    {

        try {
            $FetchProductCategory = DB::table('website_product_category')->where('wpc_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchProductCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductCategory(Request $request, $id)
    {

        $ProductCategoryDataUpdate['wpc_name'] = $request->wpc_name;
        $ProductCategoryDataUpdate['wpc_name_arabic'] = $request->wpc_name_arabic;
        $ProductCategoryDataUpdate['wpc_desc'] = $request->wpc_desc;
        $ProductCategoryDataUpdate['wpc_desc_arabic'] = $request->wpc_desc_arabic;
        $ProductCategoryDataUpdate['wpc_createdAt'] = time();

        $slug = str_replace(' ', '-', $request->input('wpc_name'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductCategoryDataUpdate['wpc_sku'] = $sku;

        if ($request->hasFile('wpc_image')) {
            $image = $request->file('wpc_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductCategoryImages'), $image->getClientOriginalName());
            $ProductCategoryDataUpdate['wpc_image'] = $imageName;
        }

        if ($request->hasFile('wpc_image_arabic')) {
            $image = $request->file('wpc_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductCategoryImages'), $image->getClientOriginalName());
            $ProductCategoryDataUpdate['wpc_image_arabic'] = $imageName;
        }

        $UpdateProductCategoryData = DB::table('website_product_category')->where('wpc_id', $id)->update($ProductCategoryDataUpdate);

        if ($UpdateProductCategoryData) {
            return redirect()->back()->with('success', 'Product Category Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductCategoryStatus(Request $request, $id)
    {

        $ProductCategoryStatus['wpc_status'] = $request->productStatus;

        $UpdateProductCategoryStatus = DB::table('website_product_category')->where('wpc_id', $id)->update($ProductCategoryStatus);

        if ($UpdateProductCategoryStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminUpdateProductCategoryNavToggle($id, Request $request)
    {
        $ProductCategoryStatus['wpc_nav_status'] = $request->status;

        $UpdateProductCategoryStatus = DB::table('website_product_category')->where('wpc_id', $id)->update($ProductCategoryStatus);

        if ($UpdateProductCategoryStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductSubCategories()
    {

        $ProductSubCategoryList = DB::table('website_product_sub_category')
            ->leftJoin('website_product_category', 'website_product_sub_category.wpsc_category_id', '=', 'website_product_category.wpc_id')
            ->orderBy('wpsc_id', 'desc')->get();
        $categoryList = DB::table('website_product_category')->orderBy('wpc_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.webisteProductSubCategory', compact('ProductSubCategoryList', 'categoryList'));
    }

    public function adminAddProductSubCategory(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wpsc_category_id' => 'required',
            'wpsc_sku' => 'required',
            'wpsc_name' => 'required',
            'wpsc_desc' => 'required',
            'wpsc_name_arabic' => 'required',
            'wpsc_desc_arabic' => 'required'
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $ProductSubCategoryData['wpsc_category_id'] = $request->wpsc_category_id;
        $ProductSubCategoryData['wpsc_sku'] = $request->wpsc_sku;

        $slug = str_replace(' ', '-', $request->input('wpsc_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductSubCategoryData['wpsc_sku'] = $sku;


        $ProductSubCategoryData['wpsc_name'] = $request->wpsc_name;
        $ProductSubCategoryData['wpsc_desc'] = $request->wpsc_desc;
        $ProductSubCategoryData['wpsc_name_arabic'] = $request->wpsc_name_arabic;
        $ProductSubCategoryData['wpsc_desc_arabic'] = $request->wpsc_desc_arabic;
        $ProductSubCategoryData['wpsc_created_at'] = time();

        if ($request->hasFile('wpsc_image')) {
            $image = $request->file('wpsc_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductSubCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductSubCategoryImages'), $image->getClientOriginalName());
            $ProductSubCategoryData['wpsc_image'] = $imageName;
        }

        if ($request->hasFile('wpsc_image_arabic')) {
            $image = $request->file('wpsc_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductSubCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductSubCategoryImages'), $image->getClientOriginalName());
            $ProductSubCategoryData['wpsc_image_arabic'] = $imageName;
        }

        $SubmitProductSubCategoryData = DB::table('website_product_sub_category')->insert($ProductSubCategoryData);

        if ($SubmitProductSubCategoryData) {
            return redirect()->back()->with('success', 'Product Sub Category Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductSubCategory($id)
    {

        try {
            $FetchProductSubCategory = DB::table('website_product_sub_category')->where('wpsc_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchProductSubCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductSubCategory(Request $request, $id)
    {

        $ProductSubCategoryDataUpdate['wpsc_category_id'] = $request->wpsc_category_id;

        $slug = str_replace(' ', '-', $request->input('wpsc_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductSubCategoryDataUpdate['wpsc_sku'] = $sku;


        $ProductSubCategoryDataUpdate['wpsc_name'] = $request->wpsc_name;
        $ProductSubCategoryDataUpdate['wpsc_desc'] = $request->wpsc_desc;
        $ProductSubCategoryDataUpdate['wpsc_name_arabic'] = $request->wpsc_name_arabic;
        $ProductSubCategoryDataUpdate['wpsc_desc_arabic'] = $request->wpsc_desc_arabic;
        $ProductSubCategoryDataUpdate['wpsc_updated_at'] = time();

        if ($request->hasFile('wpsc_image')) {
            $image = $request->file('wpsc_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductSubCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductSubCategoryImages'), $image->getClientOriginalName());
            $ProductSubCategoryDataUpdate['wpsc_image'] = $imageName;
        }

        if ($request->hasFile('wpsc_image_arabic')) {
            $image = $request->file('wpsc_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductSubCategoryImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductSubCategoryImages'), $image->getClientOriginalName());
            $ProductSubCategoryDataUpdate['wpsc_image_arabic'] = $imageName;
        }

        $UpdateProductSubCategoryData = DB::table('website_product_sub_category')->where('wpsc_id', $id)->update($ProductSubCategoryDataUpdate);

        if ($UpdateProductSubCategoryData) {
            return redirect()->back()->with('success', 'Product Sub Category Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductSubCategoryStatus(Request $request, $id)
    {
        // dd($request->all());
        $ProductSubCategoryStatus['wpsc_status'] = $request->productStatus;

        $UpdateProductSubCategoryStatus = DB::table('website_product_sub_category')->where('wpsc_id', $id)->update($ProductSubCategoryStatus);

        if ($UpdateProductSubCategoryStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminUpdateProductSubCategoryNavToggle($id, Request $request)
    {
        $ProductSubCategoryStatus['wpsc_mobile_nav_status'] = $request->status;

        $UpdateProductSubCategoryStatus = DB::table('website_product_sub_category')->where('wpsc_id', $id)->update($ProductSubCategoryStatus);

        if ($UpdateProductSubCategoryStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }


    public function adminProducts()
    {

        $ProductList = DB::table('website_products')
            ->leftJoin('website_product_category', 'website_products.wp_category_id', '=', 'website_product_category.wpc_id')
            ->leftJoin('website_product_sub_category', 'website_products.wp_sub_category_id', '=', 'website_product_sub_category.wpsc_id')
            ->orderBy('wp_id', 'desc')->get();

        $categoryList = DB::table('website_product_category')->orderBy('wpc_id', 'desc')->get();

        $CouponList = DB::table('website_product_coupon')->orderBy('wpc_coupon_id', 'desc')->get();

        $IngredientList = DB::table('website_product_ingredients')->orderBy('wpi_id', 'desc')->get();

        $SelectGender = DB::table('website_genders')->get();

        // $subCategoryList = DB::table('website_product_sub_category')->orderBy('wpsc_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.websiteProducts', compact('ProductList', 'categoryList', 'CouponList', 'IngredientList', 'SelectGender'));
    }

    public function adminFetchSubCategoryforProduct($id)
    {
        // dd($id);
        $SubCategoryList = DB::table('website_product_sub_category')->where('wpsc_category_id', $id)->get();
        return response()->json(['status' => 201, 'data' => $SubCategoryList]);
    }

    public function adminAddProduct(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wp_category_id' => 'required',
            'wp_sub_category_id' => 'required',
            'wp_name' => 'required',
            'wp_name_arabic' => 'required',
            'wp_short_desc' => 'required',
            'wp_short_desc_arabic' => 'required',
            'wp_price' => 'required',
            'wp_images' => 'required',
            'wp_images_arabic' => 'required',
            'wp_tagline' => 'required',
            'wp_tagline_arabic' => 'required',
            'wp_desc1_image' => 'required',
            'wp_desc1_image_arabic' => 'required',
            'wp_desc1_title' => 'required',
            'wp_desc1_title_arabic' => 'required',
            'wp_desc1_desc' => 'required',
            'wp_desc1_desc_arabic' => 'required',
            'wp_meta_title' => 'required',
            'wp_meta_desc' => 'required',
            'wp_meta_keyword' => 'required',
            'wp_sku' => 'required',
            'wp_mass' => 'required',
            'wp_weight' => 'required',
            'wp_unit' => 'required',
            'wp_height' => 'required',
            'wp_lenght' => 'required',
            'wp_width' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $ProductData['wp_mass'] = $request->wp_mass;
        $ProductData['wp_weight'] = $request->wp_weight;
        $ProductData['wp_unit'] = $request->wp_unit;
        $ProductData['wp_height'] = $request->wp_height;
        $ProductData['wp_lenght'] = $request->wp_lenght;
        $ProductData['wp_width'] = $request->wp_width;

        $ProductData['wp_category_id'] = $request->wp_category_id;
        $ProductData['wp_sub_category_id'] = $request->wp_sub_category_id;
        $ProductData['wp_name'] = $request->wp_name;
        $ProductData['wp_name_arabic'] = $request->wp_name_arabic;
        $ProductData['wp_short_desc'] = $request->wp_short_desc;
        $ProductData['wp_short_desc_arabic'] = $request->wp_short_desc_arabic;
        $ProductData['wp_price'] = $request->wp_price;
        $ProductData['wp_offred_price'] = $request->wp_offred_price;
        $ProductData['wp_tagline'] = $request->wp_tagline;
        $ProductData['wp_tagline_arabic'] = $request->wp_tagline_arabic;
        $ProductData['wp_product_type'] = $request->wp_product_type;

        $ProductData['wp_coupon_id'] = $request->wp_coupon_id ? $request->wp_coupon_id : 0;
        // $ProductData['wp_ingredient_id'] = $request->wp_ingredient_id; is comming in array

        // if ($request->wp_ingredient_id) {
        $ProductData['wp_ingredient_id'] = json_encode($request->wp_ingredient_id) ? json_encode($request->wp_ingredient_id) : 0;
        // }

        // dd($ProductData['wp_ingredient_id']);

        // $ProductData['wp_review_id'] = $request->wp_review_id;
        $ProductData['wp_desc1_title'] = $request->wp_desc1_title;
        $ProductData['wp_desc1_title_arabic'] = $request->wp_desc1_title_arabic;
        $ProductData['wp_desc1_desc'] = $request->wp_desc1_desc;
        $ProductData['wp_desc1_desc_arabic'] = $request->wp_desc1_desc_arabic;


        $ProductData['wp_desc2_title'] = $request->wp_desc2_title;
        $ProductData['wp_desc2_title_arabic'] = $request->wp_desc2_title_arabic;
        $ProductData['wp_desc2_desc'] = $request->wp_desc2_desc;
        $ProductData['wp_desc2_desc_arabic'] = $request->wp_desc2_desc_arabic;


        $ProductData['wp_meta_title'] = $request->wp_meta_title;
        $ProductData['wp_meta_desc'] = $request->wp_meta_desc;
        $ProductData['wp_meta_keyword'] = $request->wp_meta_keyword;
        $ProductData['wp_gender'] = $request->wp_gender;
        $ProductData['wp_createdAt'] = time();

        $slug = str_replace(' ', '-', $request->input('wp_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductData['wp_sku'] = $sku;

        if ($request->hasFile('wp_images')) {
            $image = $request->file('wp_images');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images'] = $imageName;
        }

        if ($request->hasFile('wp_images2')) {
            $image = $request->file('wp_images2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images2'] = $imageName;
        }

        if ($request->hasFile('wp_images3')) {
            $image = $request->file('wp_images3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images3'] = $imageName;
        }

        if ($request->hasFile('wp_images4')) {
            $image = $request->file('wp_images4');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images4'] = $imageName;
        }

        if ($request->hasFile('wp_images5')) {
            $image = $request->file('wp_images5');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images5'] = $imageName;
        }

        if ($request->hasFile('wp_images_arabic')) {
            $image = $request->file('wp_images_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_images_arabic'] = $imageName;
        }

        if ($request->hasFile('wp_desc1_image')) {
            $image = $request->file('wp_desc1_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_desc1_image'] = $imageName;
        }

        if ($request->hasFile('wp_desc1_image_arabic')) {
            $image = $request->file('wp_desc1_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_desc1_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wp_desc2_image')) {
            $image = $request->file('wp_desc2_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_desc2_image'] = $imageName;
        }

        if ($request->hasFile('wp_desc2_image_arabic')) {
            $image = $request->file('wp_desc2_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductData['wp_desc2_image_arabic'] = $imageName;
        }

        $SubmitProductData = DB::table('website_products')->insert($ProductData);

        if ($SubmitProductData) {
            return redirect()->back()->with('success', 'Product Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProduct($id)
    {

        try {
            $FetchProduct = DB::table('website_products')->where('wp_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchProduct]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminFetchSubCategoryforProductCourse($categoryId)
    {
        // Fetch subcategories based on selected category ID
        // $subCategories = DB::table('sub_category')
        //     ->where('sub_category_cid', $categoryId)
        //     ->get();

        // // Return JSON response
        // return response()->json(['category' => $subCategories]);

        $SubCategoryList = DB::table('website_product_sub_category')->where('wpsc_category_id', $categoryId)->get();
        return response()->json(['status' => 201, 'data' => $SubCategoryList]);
    }

    public function adminUpdateProduct(Request $request, $id)
    {
        // dd($request->all());
        $ProductDataUpdate['wp_category_id'] = $request->wp_category_id;
        $ProductDataUpdate['wp_sub_category_id'] = $request->wp_sub_category_id;
        $ProductDataUpdate['wp_name'] = $request->wp_name;
        $ProductDataUpdate['wp_name_arabic'] = $request->wp_name_arabic;
        $ProductDataUpdate['wp_short_desc'] = $request->wp_short_desc;
        $ProductDataUpdate['wp_short_desc_arabic'] = $request->wp_short_desc_arabic;
        $ProductDataUpdate['wp_price'] = $request->wp_price;
        $ProductDataUpdate['wp_offred_price'] = $request->wp_offred_price;
        $ProductDataUpdate['wp_tagline'] = $request->wp_tagline;
        $ProductDataUpdate['wp_tagline_arabic'] = $request->wp_tagline_arabic;
        $ProductDataUpdate['wp_coupon_id'] = $request->wp_coupon_id;
        $ProductDataUpdate['wp_product_type'] = $request->wp_product_type;

        $ProductDataUpdate['wp_ingredient_id'] = json_encode($request->wp_ingredient_id);

        $ProductDataUpdate['wp_desc1_title'] = $request->wp_desc1_title;
        $ProductDataUpdate['wp_desc1_title_arabic'] = $request->wp_desc1_title_arabic;
        $ProductDataUpdate['wp_desc1_desc'] = $request->wp_desc1_desc;
        $ProductDataUpdate['wp_desc1_desc_arabic'] = $request->wp_desc1_desc_arabic;

        $ProductDataUpdate['wp_desc2_title'] = $request->wp_desc2_title;
        $ProductDataUpdate['wp_desc2_title_arabic'] = $request->wp_desc2_title_arabic;
        $ProductDataUpdate['wp_desc2_desc'] = $request->wp_desc2_desc;
        $ProductDataUpdate['wp_desc2_desc_arabic'] = $request->wp_desc2_desc_arabic;


        $ProductDataUpdate['wp_meta_title'] = $request->wp_meta_title;
        $ProductDataUpdate['wp_meta_desc'] = $request->wp_meta_desc;
        $ProductDataUpdate['wp_meta_keyword'] = $request->wp_meta_keyword;
        $ProductDataUpdate['wp_gender'] = $request->wp_gender;
        $ProductDataUpdate['wp_updatedAt'] = time();

        $ProductDataUpdate['wp_mass'] = $request->wp_mass;
        $ProductDataUpdate['wp_weight'] = $request->wp_weight;
        $ProductDataUpdate['wp_unit'] = $request->wp_unit;
        $ProductDataUpdate['wp_height'] = $request->wp_height;
        $ProductDataUpdate['wp_lenght'] = $request->wp_lenght;
        $ProductDataUpdate['wp_width'] = $request->wp_width;

        $slug = str_replace(' ', '-', $request->input('wp_sku'));
        $slug = strtolower($slug);
        $slug = str_replace('/', '', $slug);
        $slug = str_replace('|', '', $slug);
        $slug = str_replace('?', '', $slug);
        $slug = str_replace('%', '', $slug);
        $slug = str_replace('$', '', $slug);
        $slug = str_replace(',', '', $slug);
        $slug = str_replace(':', '', $slug);
        $slug = str_replace(';', '', $slug);
        $slug = str_replace("'", '', $slug);
        $sku = str_replace(' \\<.*?\\>', '', $slug);
        $ProductDataUpdate['wp_sku'] = $sku;

        if ($request->hasFile('wp_images')) {
            $image = $request->file('wp_images');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images'] = $imageName;
        }

        if ($request->hasFile('wp_images2')) {
            $image = $request->file('wp_images2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images2'] = $imageName;
        }

        if ($request->hasFile('wp_images3')) {
            $image = $request->file('wp_images3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images3'] = $imageName;
        }

        if ($request->hasFile('wp_images4')) {
            $image = $request->file('wp_images4');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images4'] = $imageName;
        }

        if ($request->hasFile('wp_images5')) {
            $image = $request->file('wp_images5');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images5'] = $imageName;
        }

        if ($request->hasFile('wp_images_arabic')) {
            $image = $request->file('wp_images_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_images_arabic'] = $imageName;
        }

        if ($request->hasFile('wp_desc1_image')) {
            $image = $request->file('wp_desc1_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_desc1_image'] = $imageName;
        }

        if ($request->hasFile('wp_desc1_image_arabic')) {
            $image = $request->file('wp_desc1_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_desc1_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wp_desc2_image')) {
            $image = $request->file('wp_desc2_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_desc2_image'] = $imageName;
        }

        if ($request->hasFile('wp_desc2_image_arabic')) {
            $image = $request->file('wp_desc2_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductImages'), $image->getClientOriginalName());
            $ProductDataUpdate['wp_desc2_image_arabic'] = $imageName;
        }

        $UpdateProductData = DB::table('website_products')->where('wp_id', $id)->update($ProductDataUpdate);

        if ($UpdateProductData) {
            return redirect()->back()->with('success', 'Product Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductStatus(Request $request, $id)
    {

        $ProductStatus['wp_status'] = $request->productStatus;

        $UpdateProductStatus = DB::table('website_products')->where('wp_id', $id)->update($ProductStatus);

        if ($UpdateProductStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }


    public function adminProductIngredients()
    {

        $ProductIngredientsList = DB::table('website_product_ingredients')->orderBy('wpi_id', 'desc')->get();


        return view('panels.adminPanel.panelPages.websiteProductIngredients', compact('ProductIngredientsList'));
    }

    public function adminAddProductIngredient(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wpi_name' => 'required',
            'wpi_name_arabic' => 'required',
            'wpi_desc' => 'required',
            'wpi_desc_arabic' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $ProductIngredientData['wpi_name'] = $request->wpi_name;
        $ProductIngredientData['wpi_name_arabic'] = $request->wpi_name_arabic;
        $ProductIngredientData['wpi_desc'] = $request->wpi_desc;
        $ProductIngredientData['wpi_desc_arabic'] = $request->wpi_desc_arabic;
        $ProductIngredientData['wpi_createdAt'] = time();

        if ($request->hasFile('wpi_image')) {
            $image = $request->file('wpi_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductIngredientsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductIngredientsImages'), $image->getClientOriginalName());
            $ProductIngredientData['wpi_image'] = $imageName;
        }

        if ($request->hasFile('wpi_image_arabic')) {
            $image = $request->file('wpi_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductIngredientsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductIngredientsImages'), $image->getClientOriginalName());
            $ProductIngredientData['wpi_image_arabic'] = $imageName;
        }

        $SubmitProductIngredientData = DB::table('website_product_ingredients')->insert($ProductIngredientData);

        if ($SubmitProductIngredientData) {
            return redirect()->back()->with('success', 'Product Ingredient Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductIngredient($id)
    {

        try {
            $FetchProductIngredient = DB::table('website_product_ingredients')->where('wpi_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchProductIngredient]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductIngredient(Request $request, $id)
    {

        $ProductIngredientDataUpdate['wpi_name'] = $request->wpi_name;
        $ProductIngredientDataUpdate['wpi_name_arabic'] = $request->wpi_name_arabic;
        $ProductIngredientDataUpdate['wpi_desc'] = $request->wpi_desc;
        $ProductIngredientDataUpdate['wpi_desc_arabic'] = $request->wpi_desc_arabic;
        $ProductIngredientDataUpdate['wpi_createdAt'] = time();

        if ($request->hasFile('wpi_image')) {
            $image = $request->file('wpi_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductIngredientsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductIngredientsImages'), $image->getClientOriginalName());
            $ProductIngredientDataUpdate['wpi_image'] = $imageName;
        }

        if ($request->hasFile('wpi_image_arabic')) {
            $image = $request->file('wpi_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/ProductIngredientsImages/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/ProductIngredientsImages'), $image->getClientOriginalName());
            $ProductIngredientDataUpdate['wpi_image_arabic'] = $imageName;
        }

        $UpdateProductIngredientData = DB::table('website_product_ingredients')->where('wpi_id', $id)->update($ProductIngredientDataUpdate);

        if ($UpdateProductIngredientData) {
            return redirect()->back()->with('success', 'Product Ingredient Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }


    public function adminUpdateProductIngredientStatus(Request $request, $id)
    {

        $ProductIngredientStatus['wpi_status'] = $request->productStatus;

        $UpdateProductIngredientStatus = DB::table('website_product_ingredients')->where('wpi_id', $id)->update($ProductIngredientStatus);

        if ($UpdateProductIngredientStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductCoupons()
    {

        $ProductCouponList = DB::table('website_product_coupon')->orderBy('wpc_coupon_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.websiteProductCoupon', compact('ProductCouponList'));
    }

    public function adminAddProductCoupon(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wpc_coupon_name' => 'required',
            'wpc_coupon_name_arabic' => 'required',
            'wpc_coupon_discount_amt' => 'required'
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $ProductCouponData['wpc_coupon_name'] = $request->wpc_coupon_name;
        $ProductCouponData['wpc_coupon_name_arabic'] = $request->wpc_coupon_name_arabic;
        $ProductCouponData['wpc_coupon_discount_amt'] = $request->wpc_coupon_discount_amt;
        $ProductCouponData['wpc_coupon_createdAt'] = time();

        $SubmitProductCouponData = DB::table('website_product_coupon')->insert($ProductCouponData);

        if ($SubmitProductCouponData) {
            return redirect()->back()->with('success', 'Product Coupon Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductCoupon($id)
    {

        try {
            $FetchProductCoupon = DB::table('website_product_coupon')->where('wpc_coupon_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchProductCoupon]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductCoupon(Request $request, $id)
    {

        $ProductCouponDataUpdate['wpc_coupon_name'] = $request->wpc_coupon_name;
        $ProductCouponDataUpdate['wpc_coupon_name_arabic'] = $request->wpc_coupon_name_arabic;
        $ProductCouponDataUpdate['wpc_coupon_discount_amt'] = $request->wpc_coupon_discount_amt;
        $ProductCouponDataUpdate['wpc_coupon_createdAt'] = time();

        $UpdateProductCouponData = DB::table('website_product_coupon')->where('wpc_coupon_id', $id)->update($ProductCouponDataUpdate);

        if ($UpdateProductCouponData) {
            return redirect()->back()->with('success', 'Product Coupon Update Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductCouponStatus(Request $request, $id)
    {

        $ProductCouponStatus['wpc_coupon_status'] = $request->productStatus;

        $UpdateProductCouponStatus = DB::table('website_product_coupon')->where('wpc_coupon_id', $id)->update($ProductCouponStatus);

        if ($UpdateProductCouponStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminHomePage()
    {
        return view('panels.adminPanel.panelPages.websiteHomePage');
    }

    public function adminFetchHomePage()
    {
        try {
            $homePageData = DB::table('website_home_page')->first();
            if ($homePageData) {
                return response()->json(['status' => 201, 'data' => $homePageData]);
            } else {
                return response()->json(['status' => 401, 'error' => 'No data found']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function adminUpdateHomePage(Request $request)
    {
        $HomeContentUpdate['whp_sec1_heading'] = $request->whp_sec1_heading;
        $HomeContentUpdate['whp_sec1_heading_arabic'] = $request->whp_sec1_heading_arabic;
        $HomeContentUpdate['whp_sec1_btn_text'] = $request->whp_sec1_btn_text;
        $HomeContentUpdate['whp_sec1_btn_text_arabic'] = $request->whp_sec1_btn_text_arabic;
        $HomeContentUpdate['whp_sec2_heading'] = $request->whp_sec2_heading;
        $HomeContentUpdate['whp_sec2_heading_arabic'] = $request->whp_sec2_heading_arabic;
        $HomeContentUpdate['whp_sec3_heading'] = $request->whp_sec3_heading;
        $HomeContentUpdate['whp_sec3_heading_arabic'] = $request->whp_sec3_heading_arabic;
        $HomeContentUpdate['whp_sec3_title1'] = $request->whp_sec3_title1;
        $HomeContentUpdate['whp_sec3_title1_arabic'] = $request->whp_sec3_title1_arabic;
        $HomeContentUpdate['whp_sec3_desc1'] = $request->whp_sec3_desc1;
        $HomeContentUpdate['whp_sec3_desc1_arabic'] = $request->whp_sec3_desc1_arabic;
        $HomeContentUpdate['whp_sec3_title2'] = $request->whp_sec3_title2;
        $HomeContentUpdate['whp_sec3_title2_arabic'] = $request->whp_sec3_title2_arabic;
        $HomeContentUpdate['whp_sec3_desc2'] = $request->whp_sec3_desc2;
        $HomeContentUpdate['whp_sec3_desc2_arabic'] = $request->whp_sec3_desc2_arabic;
        $HomeContentUpdate['whp_sec3_title3'] = $request->whp_sec3_title3;
        $HomeContentUpdate['whp_sec3_title3_arabic'] = $request->whp_sec3_title3_arabic;
        $HomeContentUpdate['whp_sec3_desc3'] = $request->whp_sec3_desc3;
        $HomeContentUpdate['whp_sec3_desc3_arabic'] = $request->whp_sec3_desc3_arabic;
        $HomeContentUpdate['whp_sec4_title'] = $request->whp_sec4_title;
        $HomeContentUpdate['whp_sec4_title_arabic'] = $request->whp_sec4_title_arabic;
        $HomeContentUpdate['whp_sec4_desc'] = $request->whp_sec4_desc;
        $HomeContentUpdate['whp_sec4_desc_arabic'] = $request->whp_sec4_desc_arabic;
        $HomeContentUpdate['whp_sec4_icon_title'] = $request->whp_sec4_icon_title;
        $HomeContentUpdate['whp_sec4_icon_title_arabic'] = $request->whp_sec4_icon_title_arabic;
        $HomeContentUpdate['whp_sec4_icon_title2'] = $request->whp_sec4_icon_title2;
        $HomeContentUpdate['whp_sec4_icon_title2_arabic'] = $request->whp_sec4_icon_title2_arabic;
        $HomeContentUpdate['whp_sec4_icon_title3'] = $request->whp_sec4_icon_title3;
        $HomeContentUpdate['whp_sec4_icon_title3_arabic'] = $request->whp_sec4_icon_title3_arabic;
        $HomeContentUpdate['whp_sec4_icon_title4'] = $request->whp_sec4_icon_title4;
        $HomeContentUpdate['whp_sec4_icon_title4_arabic'] = $request->whp_sec4_icon_title4_arabic;
        $HomeContentUpdate['whp_sec4_btn_text'] = $request->whp_sec4_btn_text;
        $HomeContentUpdate['whp_sec4_btn_text_arabic'] = $request->whp_sec4_btn_text_arabic;
        $HomeContentUpdate['whp_sec4_btn_url'] = $request->whp_sec4_btn_url;
        $HomeContentUpdate['whp_sec5_heading'] = $request->whp_sec5_heading;
        $HomeContentUpdate['whp_sec5_heading_arabic'] = $request->whp_sec5_heading_arabic;
        $HomeContentUpdate['whp_sec5_desc'] = $request->whp_sec5_desc;
        $HomeContentUpdate['whp_sec5_desc_arabic'] = $request->whp_sec5_desc_arabic;
        $HomeContentUpdate['whp_sec6_heading'] = $request->whp_sec6_heading;
        $HomeContentUpdate['whp_sec6_heading_arabic'] = $request->whp_sec6_heading_arabic;
        $HomeContentUpdate['whp_sec6_btn_text'] = $request->whp_sec6_btn_text;
        $HomeContentUpdate['whp_sec6_btn_text_arabic'] = $request->whp_sec6_btn_text_arabic;
        $HomeContentUpdate['whp_sec7_tagline'] = $request->whp_sec7_tagline;
        $HomeContentUpdate['whp_sec7_tagline_arabic'] = $request->whp_sec7_tagline_arabic;
        $HomeContentUpdate['whp_sec7_heading'] = $request->whp_sec7_heading;
        $HomeContentUpdate['whp_sec7_heading_arabic'] = $request->whp_sec7_heading_arabic;
        $HomeContentUpdate['whp_sec8_heading'] = $request->whp_sec8_heading;
        $HomeContentUpdate['whp_sec8_heading_arabic'] = $request->whp_sec8_heading_arabic;
        $HomeContentUpdate['whp_sec8_desc'] = $request->whp_sec8_desc;
        $HomeContentUpdate['whp_sec8_desc_arabic'] = $request->whp_sec8_desc_arabic;
        $HomeContentUpdate['whp_sec8_btn_text'] = $request->whp_sec8_btn_text;
        $HomeContentUpdate['whp_sec8_btn_text_arabic'] = $request->whp_sec8_btn_text_arabic;
        $HomeContentUpdate['whp_sec8_btn_url'] = $request->whp_sec8_btn_url;

        if ($request->hasFile('whp_sec3_image1')) {
            $image = $request->file('whp_sec3_image1');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec3_image1'] = $imageName;
        }

        if ($request->hasFile('whp_sec3_image2')) {
            $image = $request->file('whp_sec3_image2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec3_image2'] = $imageName;
        }

        if ($request->hasFile('whp_sec3_image3')) {
            $image = $request->file('whp_sec3_image3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec3_image3'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_image')) {
            $image = $request->file('whp_sec4_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_image'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_image_arabic')) {
            $image = $request->file('whp_sec4_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_image_arabic'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_icon')) {
            $image = $request->file('whp_sec4_icon');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_icon'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_icon2')) {
            $image = $request->file('whp_sec4_icon2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_icon2'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_icon3')) {
            $image = $request->file('whp_sec4_icon3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_icon3'] = $imageName;
        }

        if ($request->hasFile('whp_sec4_icon4')) {
            $image = $request->file('whp_sec4_icon4');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec4_icon4'] = $imageName;
        }

        if ($request->hasFile('whp_sec8_image')) {
            $image = $request->file('whp_sec8_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec8_image'] = $imageName;
        }

        if ($request->hasFile('whp_sec8_image_arabic')) {
            $image = $request->file('whp_sec8_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/HomePage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/HomePage'), $image->getClientOriginalName());
            $HomeContentUpdate['whp_sec8_image_arabic'] = $imageName;
        }

        try {

            $UpdateHomeData = DB::table('website_home_page')->update($HomeContentUpdate);

            if ($UpdateHomeData) {
                return redirect()->back()->with('success', 'Settings Updated Successfully');
            } else {
                return redirect()->back()->with('error', 'Settings Not Updated');
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function adminAboutUs()
    {
        return view('panels.adminPanel.panelPages.websiteAboutPage');
    }

    public function adminFetchAboutUs()
    {
        try {
            $aboutUsData = DB::table('website_about_page')->first();
            if ($aboutUsData) {
                return response()->json(['status' => 201, 'data' => $aboutUsData]);
            } else {
                return response()->json(['status' => 401, 'error' => 'No data found']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function adminUpdateAboutUs(Request $request)
    {

        $AboutContentUpdate['wap_hero_heading'] = $request->wap_hero_heading;
        $AboutContentUpdate['wap_hero_heading_arabic'] = $request->wap_hero_heading_arabic;
        $AboutContentUpdate['wap_hero_description'] = $request->wap_hero_description;
        $AboutContentUpdate['wap_hero_description_arabic'] = $request->wap_hero_description_arabic;
        $AboutContentUpdate['wap_sec1_heading'] = $request->wap_sec1_heading;
        $AboutContentUpdate['wap_sec1_heading_arabic'] = $request->wap_sec1_heading_arabic;
        $AboutContentUpdate['wap_sec1_desc'] = $request->wap_sec1_desc;
        $AboutContentUpdate['wap_sec1_desc_arabic'] = $request->wap_sec1_desc_arabic;
        $AboutContentUpdate['wap_sec2_heading'] = $request->wap_sec2_heading;
        $AboutContentUpdate['wap_sec2_heading_arabic'] = $request->wap_sec2_heading_arabic;
        $AboutContentUpdate['wap_sec2_title'] = $request->wap_sec2_title;
        $AboutContentUpdate['wap_sec2_title_arabic'] = $request->wap_sec2_title_arabic;
        $AboutContentUpdate['wap_sec2_sub_title'] = $request->wap_sec2_sub_title;
        $AboutContentUpdate['wap_sec2_sub_title_arabic'] = $request->wap_sec2_sub_title_arabic;
        $AboutContentUpdate['wap_sec2_desc'] = $request->wap_sec2_desc;
        $AboutContentUpdate['wap_sec2_desc_arabic'] = $request->wap_sec2_desc_arabic;
        $AboutContentUpdate['wap_sec3_heading'] = $request->wap_sec3_heading;
        $AboutContentUpdate['wap_sec3_heading_arabic'] = $request->wap_sec3_heading_arabic;
        $AboutContentUpdate['wap_sec3_desc'] = $request->wap_sec3_desc;
        $AboutContentUpdate['wap_sec3_desc_arabic'] = $request->wap_sec3_desc_arabic;
        $AboutContentUpdate['wap_sec3_icon1_heading'] = $request->wap_sec3_icon1_heading;
        $AboutContentUpdate['wap_sec3_icon1_heading_arabic'] = $request->wap_sec3_icon1_heading_arabic;
        $AboutContentUpdate['wap_sec3_icon1_desc'] = $request->wap_sec3_icon1_desc;
        $AboutContentUpdate['wap_sec3_icon1_desc_arabic'] = $request->wap_sec3_icon1_desc_arabic;
        $AboutContentUpdate['wap_sec3_icon2_heading'] = $request->wap_sec3_icon2_heading;
        $AboutContentUpdate['wap_sec3_icon2_heading_arabic'] = $request->wap_sec3_icon2_heading_arabic;
        $AboutContentUpdate['wap_sec3_icon2_desc'] = $request->wap_sec3_icon2_desc;
        $AboutContentUpdate['wap_sec3_icon2_desc_arabic'] = $request->wap_sec3_icon2_desc_arabic;
        $AboutContentUpdate['wap_sec3_icon3_heading'] = $request->wap_sec3_icon3_heading;
        $AboutContentUpdate['wap_sec3_icon3_heading_arabic'] = $request->wap_sec3_icon3_heading_arabic;
        $AboutContentUpdate['wap_sec3_icon3_desc'] = $request->wap_sec3_icon3_desc;
        $AboutContentUpdate['wap_sec3_icon3_desc_arabic'] = $request->wap_sec3_icon3_desc_arabic;
        $AboutContentUpdate['wap_sec3_icon4_heading'] = $request->wap_sec3_icon4_heading;
        $AboutContentUpdate['wap_sec3_icon4_heading_arabic'] = $request->wap_sec3_icon4_heading_arabic;
        $AboutContentUpdate['wap_sec3_icon4_desc'] = $request->wap_sec3_icon4_desc;
        $AboutContentUpdate['wap_sec3_icon4_desc_arabic'] = $request->wap_sec3_icon4_desc_arabic;
        $AboutContentUpdate['wap_sec4_heading'] = $request->wap_sec4_heading;
        $AboutContentUpdate['wap_sec4_heading_arabic'] = $request->wap_sec4_heading_arabic;
        $AboutContentUpdate['wap_sec4_desc'] = $request->wap_sec4_desc;
        $AboutContentUpdate['wap_sec4_desc_arabic'] = $request->wap_sec4_desc_arabic;
        $AboutContentUpdate['wap_sec5_heading'] = $request->wap_sec5_heading;
        $AboutContentUpdate['wap_sec5_heading_arabic'] = $request->wap_sec5_heading_arabic;
        $AboutContentUpdate['wap_sec5_desc'] = $request->wap_sec5_desc;
        $AboutContentUpdate['wap_sec5_desc_arabic'] = $request->wap_sec5_desc_arabic;
        $AboutContentUpdate['wap_sec6_heading'] = $request->wap_sec6_heading;
        $AboutContentUpdate['wap_sec6_heading_arabic'] = $request->wap_sec6_heading_arabic;
        $AboutContentUpdate['wap_sec7_desc'] = $request->wap_sec7_desc;
        $AboutContentUpdate['wap_sec7_desc_arabic'] = $request->wap_sec7_desc_arabic;
        $AboutContentUpdate['wap_sec7_heading'] = $request->wap_sec7_heading;
        $AboutContentUpdate['wap_sec7_heading_arabic'] = $request->wap_sec7_heading_arabic;

        if ($request->hasFile('wap_hero_image')) {
            $image = $request->file('wap_hero_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_hero_image'] = $imageName;
        }

        if ($request->hasFile('wap_hero_image_arabic')) {
            $image = $request->file('wap_hero_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_hero_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wap_sec1_image')) {
            $image = $request->file('wap_sec1_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec1_image'] = $imageName;
        }

        if ($request->hasFile('wap_sec1_image_arabic')) {
            $image = $request->file('wap_sec1_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec1_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wap_sec2_image')) {
            $image = $request->file('wap_sec2_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec2_image'] = $imageName;
        }

        if ($request->hasFile('wap_sec2_signature_image')) {
            $image = $request->file('wap_sec2_signature_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec2_signature_image'] = $imageName;
        }

        if ($request->hasFile('wap_sec3_icon1')) {
            $image = $request->file('wap_sec3_icon1');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec3_icon1'] = $imageName;
        }

        if ($request->hasFile('wap_sec3_icon2')) {
            $image = $request->file('wap_sec3_icon2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec3_icon2'] = $imageName;
        }

        if ($request->hasFile('wap_sec3_icon3')) {
            $image = $request->file('wap_sec3_icon3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec3_icon3'] = $imageName;
        }

        if ($request->hasFile('wap_sec3_icon4')) {
            $image = $request->file('wap_sec3_icon4');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec3_icon4'] = $imageName;
        }

        if ($request->hasFile('wap_sec4_image')) {
            $image = $request->file('wap_sec4_image');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec4_image'] = $imageName;
        }

        if ($request->hasFile('wap_sec4_image_arabic')) {
            $image = $request->file('wap_sec4_image_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec4_image_arabic'] = $imageName;
        }

        if ($request->hasFile('wap_sec7_image1')) {
            $image = $request->file('wap_sec7_image1');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec7_image1'] = $imageName;
        }

        if ($request->hasFile('wap_sec7_image2')) {
            $image = $request->file('wap_sec7_image2');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec7_image2'] = $imageName;
        }

        if ($request->hasFile('wap_sec7_image3')) {
            $image = $request->file('wap_sec7_image3');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec7_image3'] = $imageName;
        }

        if ($request->hasFile('wap_sec7_image4')) {
            $image = $request->file('wap_sec7_image4');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/AboutPage/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/AboutPage'), $image->getClientOriginalName());
            $AboutContentUpdate['wap_sec7_image4'] = $imageName;
        }

        try {

            $UpdateAboutData = DB::table('website_about_page')->update($AboutContentUpdate);

            if ($UpdateAboutData) {
                return redirect()->back()->with('success', 'Settings Updated Successfully');
            } else {
                return redirect()->back()->with('error', 'Settings Not Updated');
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function adminSettings()
    {
        return view('panels.adminPanel.panelPages.websiteSetting');
    }

    public function adminFetchSettings()
    {
        try {
            $settingsData = DB::table('website_settings')->first();
            if ($settingsData) {
                return response()->json(['status' => 201, 'data' => $settingsData]);
            } else {
                return response()->json(['status' => 401, 'error' => 'No data found']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => $e->getMessage()]);
        }
    }

    public function adminUpdateSettings(Request $request)
    {

        $settingData['ws_header_title'] = $request->ws_header_title;
        $settingData['ws_header_title_arabic'] = $request->ws_header_title_arabic;
        $settingData['ws_mobile_header_title'] = $request->ws_mobile_header_title;
        $settingData['ws_mobile_header_title_arabic'] = $request->ws_mobile_header_title_arabic;
        $settingData['ws_mobile_header_desc'] = $request->ws_mobile_header_desc;
        $settingData['ws_mobile_header_desc_arabic'] = $request->ws_mobile_header_desc_arabic;
        $settingData['ws_email'] = $request->ws_email;
        $settingData['ws_email_arabic'] = $request->ws_email_arabic;
        $settingData['ws_snapchat_url'] = $request->ws_snapchat_url;
        $settingData['ws_instagram_url'] = $request->ws_instagram_url;
        $settingData['ws_shipping_fee'] = $request->ws_shipping_fee;
        $settingData['ws_shipping_note'] = $request->ws_shipping_note;
        $settingData['ws_tax_rate'] = $request->ws_tax_rate;

        $settingData['ws_Key_mode'] = $request->ws_Key_mode;
        $settingData['ws_live_publish_key'] = $request->ws_live_publish_key;
        $settingData['ws_live_secret_key'] = $request->ws_live_secret_key;
        $settingData['ws_test_publish_key'] = $request->ws_test_publish_key;
        $settingData['ws_test_secret_key'] = $request->ws_test_secret_key;
        $settingData['ws_shipping_key_mode'] = $request->ws_shipping_key_mode;
        $settingData['ws_live_usps_user_id'] = $request->ws_live_usps_user_id;
        $settingData['ws_live_usps_server'] = $request->ws_live_usps_server;
        $settingData['ws_test_usps_user_id'] = $request->ws_test_usps_user_id;
        $settingData['ws_test_usps_server'] = $request->ws_test_usps_server;
        $settingData['ws_pickup_zipcode'] = $request->ws_pickup_zipcode;


        if ($request->hasFile('ws_logo')) {
            $image = $request->file('ws_logo');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/Settings/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/Settings'), $image->getClientOriginalName());
            $settingData['ws_logo'] = $imageName;
        }

        if ($request->hasFile('ws_logo_arabic')) {
            $image = $request->file('ws_logo_arabic');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/Settings/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/Settings'), $image->getClientOriginalName());
            $settingData['ws_logo_arabic'] = $imageName;
        }

        $settingInsert = DB::table('website_settings')->update($settingData);

        if ($settingInsert) {
            return redirect()->back()->with('success', 'Settings Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Settings Not Updated');
        }
    }

    public function adminYoutubeVideos()
    {
        $YoutubeVideo = DB::table('website_youtube_vdo')->orderBy('wyv_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.webisteYoutubeVideo', compact('YoutubeVideo'));
    }

    public function adminAddYoutubeVideo(Request $request)
    {

        $Validator = Validator($request->all(), [
            'wyv_thumbnail' => 'required',
            'wyv_embed_code' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        // $YoutubeVideoData['wyv_thumbnail'] = $request->wyv_thumbnail; this is image 
        if ($request->hasFile('wyv_thumbnail')) {
            $image = $request->file('wyv_thumbnail');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/YoutubeVideosThumbnail/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/YoutubeVideosThumbnail'), $image->getClientOriginalName());
            $YoutubeVideoData['wyv_thumbnail'] = $imageName;
        }

        $YoutubeVideoData['wyv_embed_code'] = $request->wyv_embed_code;

        $YoutubeVideoData['wyv_createdAt'] = time();

        $SubmitYoutubeVideoData = DB::table('website_youtube_vdo')->insert($YoutubeVideoData);

        if ($SubmitYoutubeVideoData) {
            return redirect()->back()->with('success', 'Youtube Video Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchYoutubeVideo($id)
    {

        try {
            $FetchYoutubeVideo = DB::table('website_youtube_vdo')->where('wyv_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchYoutubeVideo]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateYoutubeVideo(Request $request, $id)
    {

        $YoutubeVideoDataUpdate['wyv_embed_code'] = $request->wyv_embed_code;

        if ($request->hasFile('wyv_thumbnail')) {
            $image = $request->file('wyv_thumbnail');
            $imageName = env('APP_URL') . 'assets/luxbysandyPanel/YoutubeVideosThumbnail/' . $image->getClientOriginalName();
            $image->move(public_path('assets/luxbysandyPanel/YoutubeVideosThumbnail'), $image->getClientOriginalName());
            $YoutubeVideoDataUpdate['wyv_thumbnail'] = $imageName;
        }

        $UpdateYoutubeVideoData = DB::table('website_youtube_vdo')->where('wyv_id', $id)->update($YoutubeVideoDataUpdate);

        if ($UpdateYoutubeVideoData) {
            return redirect()->back()->with('success', 'Youtube Video Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateYoutubeVideoStatus(Request $request, $id)
    {

        $YoutubeVideoStatus['wyv_status'] = $request->productStatus;

        $UpdateYoutubeVideoStatus = DB::table('website_youtube_vdo')->where('wyv_id', $id)->update($YoutubeVideoStatus);

        if ($UpdateYoutubeVideoStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminPages()
    {
        $Pages = DB::table('pages')->orderBy('pageId', 'desc')->get();

        return view('panels.adminPanel.panelPages.websitePagesDynamic', compact('Pages'));
    }

    public function adminAddPage(Request $request)
    {

        $Validator = Validator($request->all(), [
            'pageType' => 'required',
            'pageDescription' => 'required',
            'pageTitle' => 'required',
            'metaTitle' => 'required',
            'metaDescriptioin' => 'required',
            'metaKeywords' => 'required',
        ]);

        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $PageData['pageType'] = $request->pageType;
        $PageData['pageTitle'] = $request->pageTitle;
        $PageData['pageDescription'] = $request->pageDescription;
        $PageData['metaTitle'] = $request->metaTitle;
        $PageData['metaDescriptioin'] = $request->metaDescriptioin;
        $PageData['metaKeywords'] = $request->metaKeywords;
        $PageData['createdAt'] = time();

        $SubmitPageData = DB::table('pages')->insert($PageData);

        if ($SubmitPageData) {
            return redirect()->back()->with('success', 'Page Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchPage($id)
    {

        try {
            $FetchPage = DB::table('pages')->where('pageId', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchPage]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdatePage(Request $request, $id)
    {

        $PageDataUpdate['pageType'] = $request->pageType;
        $PageDataUpdate['pageTitle'] = $request->pageTitle;
        $PageDataUpdate['pageDescription'] = $request->pageDescription;
        $PageDataUpdate['metaTitle'] = $request->metaTitle;
        $PageDataUpdate['metaDescriptioin'] = $request->metaDescriptioin;
        $PageDataUpdate['metaKeywords'] = $request->metaKeywords;

        $UpdatePageData = DB::table('pages')->where('pageId', $id)->update($PageDataUpdate);

        if ($UpdatePageData) {
            return redirect()->back()->with('success', 'Page Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdatePageStatus(Request $request, $id)
    {

        $PageStatus['pageStatus'] = $request->productStatus;

        $UpdatePageStatus = DB::table('pages')->where('pageId', $id)->update($PageStatus);

        if ($UpdatePageStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductKitOrdersNewList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->where('pcd_order_status', 1)
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.prodKitOrderDetail', compact('GetOrdersLists'));
    }

    public function adminProductKitConfirmOrdersList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->where('pcd_order_status', 2)
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.confirmOrderList', compact('GetOrdersLists'));
    }

    public function adminProductKitShippingOrdersList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->where('pcd_order_status', 3)
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.shippingOrderList', compact('GetOrdersLists'));
    }

    public function adminProductKitCompleteOrdersList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->where('pcd_order_status', 4)
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.completeOrderList', compact('GetOrdersLists'));
    }

    public function adminProductKitCancelOrdersList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->where('pcd_order_status', 5)
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.cancelOrderList', compact('GetOrdersLists'));
    }

    public function adminProductKitOrdersListDetails($id)
    {
        $GetOrdersDetailData = DB::table('productKit_checkout_details')
            ->leftJoin('consumer', 'productKit_checkout_details.pcd_user_id', '=', 'consumer.consumer_id')
            ->where('pk_checkout_id', $id)
            ->first();

        return view('panels.adminPanel.panelPages.productKitOrderDetails', compact('GetOrdersDetailData'));
    }

    public function adminReviews()
    {
        $GetReviews = DB::table('website_product_reviews')
            ->leftJoin('website_products', 'website_product_reviews.wpr_product_id', '=', 'website_products.wp_id')
            ->orderBy('wpr_id', 'desc')
            ->get();

        $ProductLists = DB::table('website_products')->get();

        return view('panels.adminPanel.panelPages.websiteReview', compact('GetReviews', 'ProductLists'));
    }

    public function adminAddReview(Request $request)
    {

        $validation = Validator::make($request->all(), [
            'wpr_name' => 'required',
            'wpr_name_arabic' => 'required',
            'wpr_email' => 'required',
            'wpr_email_arabic' => 'required',
            'wpr_rating' => 'required',
            'wpr_title' => 'required',
            'wpr_title_arabic' => 'required',
            'wpr_desc' => 'required',
            'wpr_desc_arabic' => 'required',
            'wpr_review_type' => 'required',
        ]);

        if ($validation->fails()) {
            return response()->json(['status' => 401, 'error' => $validation->errors()->all()]);
        }

        $ReviewData['wpr_verified_icon'] = 'https://luxbysandy.com/public/assets/luxbysandyPanel/Settings/reviewVerified.png';
        if ($request->wpr_product_id) {
            $ReviewData['wpr_product_id'] = $request->wpr_product_id;
        }
        $ReviewData['wpr_name'] = $request->wpr_name;
        $ReviewData['wpr_name_arabic'] = $request->wpr_name_arabic;
        $ReviewData['wpr_email'] = $request->wpr_email;
        $ReviewData['wpr_email_arabic'] = $request->wpr_email_arabic;
        $ReviewData['wpr_rating'] = $request->wpr_rating;
        $ReviewData['wpr_title'] = $request->wpr_title;
        $ReviewData['wpr_title_arabic'] = $request->wpr_title_arabic;
        $ReviewData['wpr_desc'] = $request->wpr_desc;
        $ReviewData['wpr_desc_arabic'] = $request->wpr_desc_arabic;
        $ReviewData['wpr_review_type'] = $request->wpr_review_type;
        $ReviewData['wpr_createdAt'] = time();

        $SubmitReviewData = DB::table('website_product_reviews')->insert($ReviewData);

        if ($SubmitReviewData) {
            return redirect()->back()->with('success', 'Review Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchReview($id)
    {

        try {
            $FetchReview = DB::table('website_product_reviews')->where('wpr_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchReview]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateReview(Request $request, $id)
    {

        if ($request->wpr_product_id) {
            $ReviewDataUpdate['wpr_product_id'] = $request->wpr_product_id;
        }
        $ReviewDataUpdate['wpr_name'] = $request->wpr_name;
        $ReviewDataUpdate['wpr_name_arabic'] = $request->wpr_name_arabic;
        $ReviewDataUpdate['wpr_email'] = $request->wpr_email;
        $ReviewDataUpdate['wpr_email_arabic'] = $request->wpr_email_arabic;
        $ReviewDataUpdate['wpr_rating'] = $request->wpr_rating;
        $ReviewDataUpdate['wpr_title'] = $request->wpr_title;
        $ReviewDataUpdate['wpr_title_arabic'] = $request->wpr_title_arabic;
        $ReviewDataUpdate['wpr_desc'] = $request->wpr_desc;
        $ReviewDataUpdate['wpr_desc_arabic'] = $request->wpr_desc_arabic;
        $ReviewDataUpdate['wpr_review_type'] = $request->wpr_review_type;

        $UpdateReviewData = DB::table('website_product_reviews')->where('wpr_id', $id)->update($ReviewDataUpdate);

        if ($UpdateReviewData) {
            return redirect()->back()->with('success', 'Review Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateReviewStatus(Request $request, $id)
    {

        $ReviewStatus['wpr_status'] = $request->productStatus;

        $UpdateReviewStatus = DB::table('website_product_reviews')->where('wpr_id', $id)->update($ReviewStatus);

        if ($UpdateReviewStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminUpdateOrderStatus(Request $request)
    {
        $OrderStatus = [
            'pcd_order_status' => $request->pcd_order_status,
            'pcd_order_status_remark' => $request->pcd_order_status_remark,
        ];

        if ($request->pcd_order_status == 3) {

            $RateID = DB::table('productKit_checkout_details')
                ->where('pk_checkout_id', $request->order_id)
                ->value('pcd_rate_id');

            $this->shippingTransLabel($RateID);
            return redirect()->back()->with('success', 'Order Status Updated Successfully');

            // exit();
        } else {

            $InsertStatus = DB::table('productKit_checkout_details')
                ->where('pk_checkout_id', $request->order_id)
                ->update($OrderStatus);

            if ($InsertStatus !== false) { // Check if update was successful
                return redirect()->back()->with('success', 'Order Status Updated Successfully');
            } else {
                return redirect()->back()->with('error', 'Something Went Wrong');
            }
        }
    }

    private function shippingTransLabel($RateID)
    {

        $wps = DB::table('website_settings')->select(
            'ws_live_secret_key',
            'ws_test_secret_key',
            'ws_shipping_key_mode'
        )->first();

        $keyMode = $wps->ws_shipping_key_mode;
        if ($keyMode == 1) {
            $wps->secretKey = $wps->ws_test_secret_key;
        } else {
            $wps->secretKey = $wps->ws_live_secret_key;
        }

        $payload = [
            'rate' => $RateID,
            'label_file_type' => 'PDF',
            'async' => false,
        ];

        // Step 3: Send POST request via Laravel's Http client
        try {
            $response = Http::withHeaders([
                'Authorization' => $wps->secretKey,
                'Content-Type'  => 'application/json',
            ])->post('https://api.goshippo.com/transactions', $payload);

            // Step 4: Handle response
            // dd($response->body(), $RateID);
            if ($response->successful()) {
                $responseData = json_decode($response->body(), true);
                if ($responseData['label_url'] != null) {
                    // dd($responseData['label_url'], $RateID);
                    DB::table('productKit_checkout_details')
                        ->where('pcd_rate_id', $RateID)
                        ->update(['pcd_shipping_label' => $responseData['label_url'], 'pcd_order_status' => 3], ['pcd_order_status_update_time' => time()]);
                    return redirect()->route('admin.productKitConfirmOrdersListPanel')->with('success', 'Shipping Label Created Successfully');
                } else {
                    // dd($RateID.'err', $response->body());
                    return redirect()->route('admin.productKitConfirmOrdersListPanel')->with('success', 'Label URL not found in response');
                }
            } elseif ($response->failed()) {
                return redirect()->route('admin.productKitConfirmOrdersListPanel')->with('success', 'Failed to create shipping label');
            } else {
                return redirect()->route('admin.productKitConfirmOrdersListPanel')->with('success', 'Unexpected response');
               
            }
        } catch (\Exception $e) {
            return redirect()->route('admin.productKitConfirmOrdersListPanel')->with('success', 'Something went wrong!!!');
               
        }
    }

    public function subscribersPage(Request $request)
    {

        $subscribers = DB::table('website_subscribe_user')->orderBy('wsu_id', 'desc')->get();
        return view('panels.adminPanel.panelPages.webiste_subscribe', compact('subscribers'));
    }
}
