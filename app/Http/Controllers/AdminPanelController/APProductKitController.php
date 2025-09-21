<?php

namespace App\Http\Controllers\AdminPanelController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Session;


class APProductKitController extends Controller
{

    public function adminProductKits()
    {

        $GetProductKitList = DB::table('productKit')->orderByDesc('productKit_id')->get();
        return view('panels.adminPanel.panelPages.productKitAdmin', compact('GetProductKitList'));
    }

    public function adminAddProductKit(Request $request)
    {
        // dd($request->all());
        try {
            $validator = Validator::make($request->all(), [
                // 'productKit_image' => 'required',
                // 'productKit_image_alt' => 'required',
                // 'productKit_Name' => 'required',
                // 'productKit_Short_Desc' => 'required',
                // 'productKit_Stock_Status' => 'required',
                // 'productKit_Discount_Desc' => 'required',

                // 'productKit_Sec1_Heading' => 'required',
                // 'productKit_Sec1_Image' => 'required',
                // 'productKit_Sec1_Image_Alt' => 'required',
                // 'productKit_Sec1_Image_Title' => 'required',

                // 'productKit_Sec2_Heading' => 'required',
                // 'productKit_Sec2_Image' => 'required',
                // 'productKit_Sec2_Image_Alt' => 'required',
                // 'productKit_Sec2_Image_Title' => 'required',

                // 'productKit_Sec3_Heading' => 'required',
                // 'productKit_Sec3_Desc' => 'required',
                // 'productKit_Sec3_Image' => 'required',
                // 'productKit_Sec3_Image_Alt' => 'required',
                // 'productKit_Sec3_Image_Title' => 'required',
                // 'productKit_Sec3_Image_Desc' => 'required',

                // 'productKit_Sec4_Heading' => 'required',
                // 'productKit_Sec4_Desc' => 'required',
                // 'productKit_Sec4_Image' => 'required',
                // 'productKit_Sec4_Image_Alt' => 'required',
                // 'productKit_Sec4_Image_Title' => 'required',
                // 'productKit_Sec4_Image_Desc' => 'required',

                // 'productKit_Sec5_Heading' => 'required',
                // 'productKit_Sec5__Youtube_links' => 'required',

                // 'productKit_Meta_Title' => 'required',
                // 'productKit_Meta_Desc' => 'required',
                // 'productKit_Meta_Keyword' => 'required',

                // 'productKit_Sku' => 'required',
                // 'productKit_Schema' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.productKitsPanel')->with('error', implode(', ', $errors));
            }

            $slug = str_replace(' ', '-', $request->productKit_Sku);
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

            $existingCategory = DB::table('productKit')->where('productKit_Sku', $sku)->first();
            if ($existingCategory) {
                return redirect()->route('admin.productKitsPanel')->with('error', 'Already Exists, The category SKU must be unique.');
            }

            $data['productKit_Sku'] = $sku;

            if ($request->hasFile('productKit_image')) {
                $image = $request->file('productKit_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/productkit'), $image->getClientOriginalName());
                $data['productKit_image'] = $imageName;
            }

            $data['productKit_image_alt'] = $request->productKit_image_alt;
            $data['productKit_Name'] = $request->productKit_Name;

            $data['productKit_mrp'] = $request->productKit_mrp;
            $data['productKit_price'] = $request->productKit_price;
            $data['productKit_stock_qty'] = $request->productKit_stock_qty;

            $data['productKit_Short_Desc'] = $request->productKit_Short_Desc;
            $data['productKit_Stock_Status'] = $request->productKit_Stock_Status;
            $data['productKit_Discount_Desc'] = $request->productKit_Discount_Desc;
            $data['productKit_Sec1_Heading'] = $request->productKit_Sec1_Heading;
            $data['productKit_Sec2_Heading'] = $request->productKit_Sec2_Heading;
            $data['productKit_Sec3_Heading'] = $request->productKit_Sec3_Heading;
            $data['productKit_Sec3_Desc'] = $request->productKit_Sec3_Desc;
            $data['productKit_Sec4_Heading'] = $request->productKit_Sec4_Heading;
            $data['productKit_Sec4_Desc'] = $request->productKit_Sec4_Desc;
            $data['productKit_Sec5_Heading'] = $request->productKit_Sec5_Heading;


            $data['productKit_Meta_Title'] = $request->productKit_Meta_Title;
            $data['productKit_Meta_Desc'] = $request->productKit_Meta_Desc;
            $data['productKit_Meta_Keyword'] = $request->productKit_Meta_Keyword;
            $data['productKit_CreatedAt'] = time();


            $section1_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec1_Image_Title) && $key < count($request->productKit_Sec1_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec1_Image_Alt' => $request->productKit_Sec1_Image_Alt[$key],
                    'productKit_Sec1_Image_Title' => $request->productKit_Sec1_Image_Title[$key],
                    'productKit_Sec1_Image' => null
                ];

                if ($request->hasFile("productKit_Sec1_Image.$key")) {
                    $image = $request->file("productKit_Sec1_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec1_Image'] = $imageName;
                }

                $section1_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec1_Body'] = json_encode($section1_bucket);

            $section2_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec2_Image) && $key < count($request->productKit_Sec2_Image); $key++) {
                $sectionData = [
                    'productKit_Sec2_Image_Alt' => $request->productKit_Sec2_Image_Alt[$key],
                    'productKit_Sec2_Image_Title' => $request->productKit_Sec2_Image_Title[$key],
                    'productKit_Sec2_Image' => null
                ];

                if ($request->hasFile("productKit_Sec2_Image.$key")) {
                    $image = $request->file("productKit_Sec2_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec2_Image'] = $imageName;
                }

                $section2_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec2_Body'] = json_encode($section2_bucket);

            $section3_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec3_Image_Title) && $key < count($request->productKit_Sec3_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec3_Image_Desc' => $request->productKit_Sec3_Desc[$key],
                    'productKit_Sec3_Image_Alt' => $request->productKit_Sec3_Image_Alt[$key],
                    'productKit_Sec3_Image_Title' => $request->productKit_Sec3_Image_Title[$key],
                    'productKit_Sec3_Image' => null
                ];

                if ($request->hasFile("productKit_Sec3_Image.$key")) {
                    $image = $request->file("productKit_Sec3_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec3_Image'] = $imageName;
                }

                $section3_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec3_Body'] = json_encode($section3_bucket);


            $section4_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec4_Image_Title) && $key < count($request->productKit_Sec4_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec4_Image_Desc' => $request->productKit_Sec4_Desc[$key],
                    'productKit_Sec4_Image_Alt' => $request->productKit_Sec4_Image_Alt[$key],
                    'productKit_Sec4_Image_Title' => $request->productKit_Sec4_Image_Title[$key],
                    'productKit_Sec4_Image' => null
                ];

                if ($request->hasFile("productKit_Sec4_Image.$key")) {
                    $image = $request->file("productKit_Sec4_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec4_Image'] = $imageName;
                }

                $section4_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec4_Body'] = json_encode($section4_bucket);

            $section5_bucket = [];
            for ($key = 0; is_array($request->productKit_Sec5__Youtube_links) && $key < count($request->productKit_Sec5__Youtube_links); $key++) {
                $sectionData = [
                    'productKit_Sec5__Youtube_links' => $request->productKit_Sec5__Youtube_links[$key],
                ];
                $section5_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec5__Youtube_links'] =  json_encode($section5_bucket);

            // dd($data);
            DB::table('productKit')->insert($data);

            return redirect()->route('admin.productKitsPanel')->with('success', 'Kit added successfully');
        } catch (\Exception $e) {
            //  return response with error message
            return response()->json(array('error' => $e->getMessage()));

            // return redirect()->route('admin.productKitsPanel')->with('error', 'An error occurred while adding Kit');
        }
    }

    public function adminFetchProductKit($id)
    {
        try {
            $fetchCategory = DB::table('productKit')
                ->where('productKit_id', $id)
                ->first();

            return response()->json(['status' => 'success', 'data' => $fetchCategory]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductKit($categoryId, Request $request)
    {
        //  dd($request->all());
        try {
            $validator = Validator::make($request->all(), [
                // 'productKit_image' => 'required',
                // 'productKit_image_alt' => 'required',
                // 'productKit_Name' => 'required',
                // 'productKit_Short_Desc' => 'required',
                // 'productKit_Stock_Status' => 'required',
                // 'productKit_Discount_Desc' => 'required',

                // 'productKit_Sec1_Heading' => 'required',
                // 'productKit_Sec1_Image' => 'required',
                // 'productKit_Sec1_Image_Alt' => 'required',
                // 'productKit_Sec1_Image_Title' => 'required',

                // 'productKit_Sec2_Heading' => 'required',
                // 'productKit_Sec2_Image' => 'required',
                // 'productKit_Sec2_Image_Alt' => 'required',
                // 'productKit_Sec2_Image_Title' => 'required',

                // 'productKit_Sec3_Heading' => 'required',
                // 'productKit_Sec3_Desc' => 'required',
                // 'productKit_Sec3_Image' => 'required',
                // 'productKit_Sec3_Image_Alt' => 'required',
                // 'productKit_Sec3_Image_Title' => 'required',
                // 'productKit_Sec3_Image_Desc' => 'required',

                // 'productKit_Sec4_Heading' => 'required',
                // 'productKit_Sec4_Desc' => 'required',
                // 'productKit_Sec4_Image' => 'required',
                // 'productKit_Sec4_Image_Alt' => 'required',
                // 'productKit_Sec4_Image_Title' => 'required',
                // 'productKit_Sec4_Image_Desc' => 'required',

                // 'productKit_Sec5_Heading' => 'required',
                // 'productKit_Sec5__Youtube_links' => 'required',

                // 'productKit_Meta_Title' => 'required',
                // 'productKit_Meta_Desc' => 'required',
                // 'productKit_Meta_Keyword' => 'required',

                // 'productKit_Sku' => 'required',
                // 'productKit_Schema' => 'required',
            ]);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return redirect()->route('admin.productKitsPanel')->with('error', implode(', ', $errors));
            }

            $slug = str_replace(' ', '-', $request->productKit_Sku);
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

            // $existingCategory = DB::table('productKit')->where('productKit_Sku', $sku)->first();
            // if ($existingCategory) {
            //     return redirect()->route('admin.productKitsPanel')->with('error', 'Already Exists, The category SKU must be unique.');
            // }

            $data['productKit_Sku'] = $sku;

            if ($request->hasFile('productKit_image')) {
                $image = $request->file('productKit_image');
                $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                $image->move(public_path('assets/panelImagesUpload/productkit'), $image->getClientOriginalName());
                $data['productKit_image'] = $imageName;
            }

            $data['productKit_image_alt'] = $request->productKit_image_alt;
            $data['productKit_Name'] = $request->productKit_Name;

            $data['productKit_mrp'] = $request->productKit_mrp;
            $data['productKit_price'] = $request->productKit_price;
            $data['productKit_stock_qty'] = $request->productKit_stock_qty;


            $data['productKit_Short_Desc'] = $request->productKit_Short_Desc;
            $data['productKit_Stock_Status'] = $request->productKit_Stock_Status;
            $data['productKit_Discount_Desc'] = $request->productKit_Discount_Desc;
            $data['productKit_Sec1_Heading'] = $request->productKit_Sec1_Heading;
            $data['productKit_Sec2_Heading'] = $request->productKit_Sec2_Heading;
            $data['productKit_Sec3_Heading'] = $request->productKit_Sec3_Heading;
            $data['productKit_Sec3_Desc'] = $request->productKit_Sec3_Desc;
            $data['productKit_Sec4_Heading'] = $request->productKit_Sec4_Heading;
            $data['productKit_Sec4_Desc'] = $request->productKit_Sec4_Desc;
            $data['productKit_Sec5_Heading'] = $request->productKit_Sec5_Heading;
            $data['productKit_Meta_Title'] = $request->productKit_Meta_Title;
            $data['productKit_Meta_Desc'] = $request->productKit_Meta_Desc;
            $data['productKit_Meta_Keyword'] = $request->productKit_Meta_Keyword;
            $data['productKit_CreatedAt'] = time();


            $section1_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec1_Image_Title) && $key < count($request->productKit_Sec1_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec1_Image_Alt' => $request->productKit_Sec1_Image_Alt[$key],
                    'productKit_Sec1_Image_Title' => $request->productKit_Sec1_Image_Title[$key],
                    // 'productKit_Sec1_Image' => null 
                ];

                if ($request->hasFile("productKit_Sec1_Image.$key")) {
                    $image = $request->file("productKit_Sec1_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec1_Image'] = $imageName;
                }

                $section1_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec1_Body'] = json_encode($section1_bucket);

            $section2_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec2_Image) && $key < count($request->productKit_Sec2_Image); $key++) {
                $sectionData = [
                    'productKit_Sec2_Image_Alt' => $request->productKit_Sec2_Image_Alt[$key],
                    'productKit_Sec2_Image_Title' => $request->productKit_Sec2_Image_Title[$key],
                    // 'productKit_Sec2_Image' => null 
                ];

                if ($request->hasFile("productKit_Sec2_Image.$key")) {
                    $image = $request->file("productKit_Sec2_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec2_Image'] = $imageName;
                }

                $section2_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec2_Body'] = json_encode($section2_bucket);

            $section3_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec3_Image_Title) && $key < count($request->productKit_Sec3_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec3_Image_Desc' => $request->productKit_Sec3_Desc[$key],
                    'productKit_Sec3_Image_Alt' => $request->productKit_Sec3_Image_Alt[$key],
                    'productKit_Sec3_Image_Title' => $request->productKit_Sec3_Image_Title[$key],
                    // 'productKit_Sec3_Image' => null 
                ];

                if ($request->hasFile("productKit_Sec3_Image.$key")) {
                    $image = $request->file("productKit_Sec3_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec3_Image'] = $imageName;
                }

                $section3_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec3_Body'] = json_encode($section3_bucket);


            $section4_bucket = [];

            for ($key = 0; is_array($request->productKit_Sec4_Image_Title) && $key < count($request->productKit_Sec4_Image_Title); $key++) {
                $sectionData = [
                    'productKit_Sec4_Image_Desc' => $request->productKit_Sec4_Desc[$key],
                    'productKit_Sec4_Image_Alt' => $request->productKit_Sec4_Image_Alt[$key],
                    'productKit_Sec4_Image_Title' => $request->productKit_Sec4_Image_Title[$key],
                    // 'productKit_Sec4_Image' => null 
                ];

                if ($request->hasFile("productKit_Sec4_Image.$key")) {
                    $image = $request->file("productKit_Sec4_Image.$key");
                    $imageName = env('APP_URL') . 'assets/panelImagesUpload/productkit/' . $image->getClientOriginalName();
                    $image->move(public_path('assets/panelImagesUpload/productkit/'), $image->getClientOriginalName());
                    $sectionData['productKit_Sec4_Image'] = $imageName;
                }

                $section4_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec4_Body'] = json_encode($section4_bucket);

            $section5_bucket = [];
            for ($key = 0; is_array($request->productKit_Sec5__Youtube_links) && $key < count($request->productKit_Sec5__Youtube_links); $key++) {
                $sectionData = [
                    'productKit_Sec5__Youtube_links' => $request->productKit_Sec5__Youtube_links[$key],
                ];
                $section5_bucket[] = (object)$sectionData;
            }
            $data['productKit_Sec5__Youtube_links'] =  json_encode($section5_bucket);

            // dd($data);
            DB::table('productKit')->where('productKit_id', $categoryId)->update($data);

            return redirect()->route('admin.productKitsPanel')->with('success', 'Kit updated successfully');
        } catch (\Exception $e) {
            //  return response with error message
            return response()->json(array('error' => $e->getMessage()));

            // return redirect()->route('admin.productKitsPanel')->with('error', 'An error occurred while adding Kit');
        }
    }

    public function adminUpdateProductKitStatus($id, Request $request)
    {
        $productStatus = $request->productStatus;

        try {
            $updateStatus = DB::table('productKit')
                ->where('productKit_id', $id)
                ->update(['productKit_Status' => $productStatus]);

            if ($updateStatus) {
                return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
            } else {
                return response()->json(['status' => 401, 'error' => 'Status Not Updated']);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 401, 'error' => 'Exception occurred: ' . $e->getMessage()]);
        }
    }

    public function adminProductKitFaqs()
    {
        $GetProductFaqList = DB::table('productKit_faqs')->leftJoin('productKit', 'productKit_faqs.prodKit_faq_productKit_id', '=', 'productKit.productKit_id')->select('productKit_faqs.*', 'productKit.productKit_id', 'productKit.productKit_Name')->orderBy('prodKit_faqs_id', 'desc')->get();

        $GetProductKitList = DB::table('productKit')->select('productKit_id', 'productKit_Name')->orderBy('productKit_id', 'desc')->get();

        return view('panels.adminPanel.panelPages.productKitFaqAdmin', compact('GetProductFaqList', 'GetProductKitList'));
    }

    public function adminAddProductKitFaq(Request $request)
    {

        $Validator = Validator::make($request->all(), [
            'prodKit_faq_productKit_id' => 'required', // Ensure product exists
            'prodKit_faqs_ques' => 'required', // Must be an array
            'prodKit_faqs_ques.*' => 'required', // Each question must be a string
            'prodKit_faqs_answer' => 'required', // Must be an array
            'prodKit_faqs_answer.*' => 'required', // Each answer must be a string
        ]);

        // Handle Validation Errors
        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        // Prepare Data for Insertion
        $FAQs = [];
        foreach ($request->prodKit_faqs_ques as $index => $question) {
            $FAQs[] = [
                'prodKit_faq_productKit_id' => $request->prodKit_faq_productKit_id,
                'prodKit_faqs_ques' => $question,
                'prodKit_faqs_answer' => $request->prodKit_faqs_answer[$index],
                'prodKit_faqs_status' => 0,
                'prodKit_faqs_createdAt' => time(),
            ];
        }

        // Insert Data into Database
        $SubmitFAQs = DB::table('productKit_faqs')->insert($FAQs);

        // Return Success or Error Message
        if ($SubmitFAQs) {
            return redirect()->back()->with('success', 'FAQs Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductKitFaq($id)
    {

        try {
            $FetchCourseFaq = DB::table('productKit_faqs')->where('prodKit_faqs_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchCourseFaq]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductKitFaq($id, Request $request)
    {

        $ProductFaqUpdate['prodKit_faq_productKit_id'] = $request->prodKit_faq_productKit_id;
        $ProductFaqUpdate['prodKit_faqs_ques'] = $request->prodKit_faqs_ques;
        $ProductFaqUpdate['prodKit_faqs_answer'] = $request->prodKit_faqs_answer;

        $UpdateProductFaq = DB::table('productKit_faqs')->where('prodKit_faqs_id', $id)->update($ProductFaqUpdate);

        if ($UpdateProductFaq) {
            return redirect()->back()->with('success', 'Product Kit Faq Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductKitFaqStatus(Request $request, $id)
    {

        $Status['prodKit_faqs_status'] = $request->eventsStatus;

        $UpdateStatus = DB::table('productKit_faqs')->where('prodKit_faqs_id', $id)->update($Status);

        if ($UpdateStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductKitOrdersList()
    {
        $GetOrdersLists = DB::table('productKit_checkout_details')
            ->orderBy('pk_checkout_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.prodKitOrderDetail', compact('GetOrdersLists'));
    }

    public function adminProductKitOrdersListDetails($id)
    {
        $GetOrdersDetailData = DB::table('productKit_checkout_details')
            ->leftJoin('consumer', 'productKit_checkout_details.pcd_user_id', '=', 'consumer.consumer_id')
            ->where('pk_checkout_id', $id)
            ->first();

        return view('panels.adminPanel.panelPages.productKitOrderDetails', compact('GetOrdersDetailData'));
    }

    public function adminProductKitCoupons()
    {
        $GetCouponsList = DB::table('productKit_coupon')
            ->orderBy('pk_coupon_id', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.prodKitCoupons', compact('GetCouponsList'));
    }

    public function adminAddProductKitCoupon(Request $request)
    {

        $Validator = Validator::make($request->all(), [
            'pk_coupon_name' => 'required',
            'pk_coupon_discount_amt' => 'required',
        ]);

        // Handle Validation Errors
        if ($Validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $Validator->errors()->all()]);
        }

        $CouponData = [
            'pk_coupon_name' => $request->pk_coupon_name,
            'pk_coupon_discount_amt' => $request->pk_coupon_discount_amt,
            'pk_coupon_status' => 0,
            'pk_coupon_createdAt' => time(),
        ];

        $SubmitCoupon = DB::table('productKit_coupon')->insert($CouponData);

        if ($SubmitCoupon) {
            return redirect()->back()->with('success', 'Coupon Added Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminFetchProductKitCoupon($id)
    {
        try {
            $FetchCoupon = DB::table('productKit_coupon')->where('pk_coupon_id', $id)->first();
            return response()->json(['status' => 201, 'data' => $FetchCoupon]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => $e->getMessage()]);
        }
    }

    public function adminUpdateProductKitCoupon($id, Request $request)
    {

        $CouponData = [
            'pk_coupon_name' => $request->pk_coupon_name,
            'pk_coupon_discount_amt' => $request->pk_coupon_discount_amt,
            'pk_coupon_updatedAt' => time(),
        ];

        $UpdateCoupon = DB::table('productKit_coupon')->where('pk_coupon_id', $id)->update($CouponData);

        if ($UpdateCoupon) {
            return redirect()->back()->with('success', 'Coupon Updated Successfully');
        } else {
            return redirect()->back()->with('error', 'Something Went Wrong');
        }
    }

    public function adminUpdateProductKitCouponStatus(Request $request, $id)
    {

        $Status['pk_coupon_status'] = $request->productStatus;

        $UpdateStatus = DB::table('productKit_coupon')->where('pk_coupon_id', $id)->update($Status);

        if ($UpdateStatus) {
            return response()->json(['status' => 201, 'success' => 'Status Updated Successfully']);
        } else {
            return response()->json(['status' => 401, 'error' => 'Something Went Wrong']);
        }
    }

    public function adminProductKitPurchaseTransactions()
    {
        $ProdKitTransLists = DB::table('productKit_transaction_details')
            ->leftJoin('consumer', 'productKit_transaction_details.prodKitPurchase_consumer_id', '=', 'consumer.consumer_id')
            ->leftJoin('productKit', 'productKit_transaction_details.prodKitPurchase_kit_id', '=', 'productKit.productKit_id')
            ->orderBy('prodKitPurchaseId', 'desc')
            ->get();

        return view('panels.adminPanel.panelPages.prodKitPaymentTrans', compact('ProdKitTransLists'));
    }
}
