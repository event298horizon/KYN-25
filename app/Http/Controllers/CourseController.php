<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Session;

class CourseController extends Controller
{

    public function courseDetail($category, $courseSku)
    {
        $courseDetail = DB::table('courses')
            ->leftJoin('educators', function ($join) {
                $join->on('courses.course_select_educator_id', '=', 'educators.educator_id')
                    ->where('educators.educator_status', 0);
            })
            ->where('course_sku', $courseSku)
            ->where('course_status', 0)
            ->first();


        if (!$courseDetail) {
            abort(404);
        }
        $relatedCourses = DB::table('courses')
            ->leftJoin('categories', 'courses.course_category_id', 'categories.category_id')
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
            )
            ->whereNot('course_sku', $courseSku)
            ->where('categories.category_sku', $category)
            ->get();

        $courseFaq = DB::table('courses_faqs')
            ->where('faq_course_id', $courseDetail->course_id)
            ->get();

        $courseCirriculum = DB::table('courses_curriculum')
            ->select(
                'curriculum_id',
                'curriculum_course_id',
                'curriculum_heading',
                'curriculum_desc',
                'curriculum_status',
                'curriculum_CreatedAt',
                DB::raw("JSON_ARRAYAGG(
                JSON_OBJECT(
                    'cclectures_id', course_curriculum_lectures.cclectures_id,
                    'cclectures_name', course_curriculum_lectures.cclectures_name,
                    'cclectures_description', course_curriculum_lectures.cclectures_description,
                    'cclectures_status', course_curriculum_lectures.cclectures_status,
                    'cclectures_createdAt', course_curriculum_lectures.cclectures_createdAt
                )
            ) AS lectures"),
                DB::raw('count(cclectures_curriculum_id) as lectures_count')
            )
            ->leftJoin('course_curriculum_lectures', 'courses_curriculum.curriculum_id', '=', 'course_curriculum_lectures.cclectures_curriculum_id')
            ->where('curriculum_course_id', $courseDetail->course_id)
            ->where('curriculum_status', 0)
            ->groupBy('cclectures_curriculum_id')
            ->get();

        // dd($courseCirriculum);

        return view('course_details_new', compact('courseDetail', 'courseCirriculum', 'relatedCourses','courseFaq'));
    }

    private $razorpaySecret;
    private $razorpayKey;

    public function __construct()
    {
        $this->razorpayKey = env('RAZORPAY_KEY', 'rzp_test_6826eJBOMSExzs');
        $this->razorpaySecret = env('RAZORPAY_SECRET', 'jQB5JKtyHtsDLVFsVJ5V02Bt');

        if (!$this->razorpayKey || !$this->razorpaySecret) {
            throw new \Exception('Razorpay credentials are not set in .env');
        }
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'amount' => 'required',
        ]);

        try {
            $api = new Api($this->razorpayKey, $this->razorpaySecret);
            $amount = $request->input('amount') * 100;

            $order = $api->order->create([
                'amount' => $amount,
                'currency' => 'INR',
                'payment_capture' => 1,
            ]);


            $consumerDetails = DB::table('consumer')
                ->select('consumer_name', 'consumer_email', 'consumer_phone_no')
                ->where('consumer_id', Session::get('consumerId'))
                ->first();

            return response()->json(['order_id' => $order->id, 'consumerDetails' => $consumerDetails], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create order: ' . $e->getMessage()], 500);
        }
    }

    public function handleSuccess(Request $request)
    {
        $request->validate([
            'razorpay_order_id' => 'required',
            'razorpay_payment_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $orderId = $request->input('razorpay_order_id');
        $paymentId = $request->input('razorpay_payment_id');
        $signature = $request->input('razorpay_signature');

        // Generate the expected signature using Razorpay's secret key
        $generatedSignature = hash_hmac('sha256', "$orderId|$paymentId", env('RAZORPAY_SECRET'));

        \Log::info("Order ID: $orderId");
        \Log::info("Payment ID: $paymentId");
        \Log::info("Received Signature: $signature");
        \Log::info("Generated Signature: $generatedSignature");

        // update payment status in checkout details
        $lastCheckoutId = DB::table('productKit_checkout_details')
            ->where('pcd_user_id', Session::get('consumerId'))
            ->orderBy('pk_checkout_id', 'DESC')
            ->value('pk_checkout_id');

        DB::table('productKit_checkout_details')
            ->where('pk_checkout_id', $lastCheckoutId)
            ->update(['pcd_order_status' => 0]);

        // empty cart data of session user
        $controller = new CartController();
        $controller->emptyCart();


        if ($generatedSignature === $signature) {
            return response()->json(['status' => 'Payment verified successfully'], 200);
        }

        return response()->json(['error' => 'Payment verification failed'], 400);
    }


    public function storeRazorpayResponse(Request $request)
    {
        $request->validate([
            'courseId' => 'required',
            'orderId' => 'required',
            'paymentId' => 'required',
            'totalAmount' => 'required',
        ]);

        $RazorPayResponse = [
            'coursePurchase_course_id' => $request->courseId,
            'coursePurchase_order_id' => $request->orderId,
            'coursePurchase_transaction_id' => $request->paymentId,
            'coursePurchase_payment_amount' => $request->totalAmount,
            'coursePurchase_payment_gateway' => 'razorpay',
            'coursePurchase_payment_status' => 1, // Assuming 1 means 'success'
            'coursePurchase_payment_createdAt' => time(),
        ];

        // $updated = DB::table('courseTransactionDetails')
        //     ->where('clientPurchase_client_id', $request->clientId)
        //     ->update($RazorPayResponse);

        $updated = DB::table('courseTransactionDetails')->insert($RazorPayResponse);

        if ($updated) {
            return response()->json(['message' => 'Course Payment details stored successfully.', 'status' => 200]);
        } else {
            return response()->json(['error' => 'Failed to store payment details.', 'status' => 500]);
        }
    }

    public function courseEnquiry(Request $request)
    {

        // submit on this 
        // csd_course_id		
        // csd_enquiry_type		
        // csd_preferred_date	
        // csd_any_comments	
        // csd_createdAt

        // $request->validate([
        //     'courseId' => 'required',
        //     'enquiryType' => 'required',
        //     'preferredDate' => 'required',
        //     'commentsEnquiry' => 'required',
        // ]);

        $enquiry = [
            'csd_name' => $request->csd_name,
            'csd_phoneNo' => $request->csd_phoneNo,
            'csd_course_id' => $request->courseId,
            'csd_principal_name' => $request->csd_principal_name,
            'csd_email' => $request->csd_email,
            'csd_enquiry_type' => $request->enquiryType,
            'csd_preferred_date' => $request->preferredDate,
            'csd_any_comments' => $request->commentsEnquiry,
            'csd_createdAt' => time(),
        ];

        $enquiry = DB::table('courses_enquiry_data')->insert($enquiry);

        if ($enquiry) {
            return redirect()->back()->with('success', 'Enquiry submitted successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to submit enquiry.');
        }
    }

    public function courseReview(Request $request)
    {
        // dd($request->all());

        $SubmitReview['course_review_pId'] = $request->courseId;
        $SubmitReview['course_review_rating'] = $request->course_rating_star;
        $SubmitReview['course_review_name'] = $request->review_name;
        $SubmitReview['course_review_email'] = $request->review_email;
        $SubmitReview['course_review_text'] = $request->review_text;
        $SubmitReview['course_review_status'] = 0;
        $SubmitReview['course_review_createdAt'] = time();

        $review = DB::table('courses_reviews')->insert($SubmitReview);

        if ($review) {
            return redirect()->back()->with('success', 'Review submitted successfully.');
        } else {
            return redirect()->back()->with('error', 'Failed to submit review.');
        }
    }
}
