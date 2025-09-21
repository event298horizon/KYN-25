<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use HTTP_Request2;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CartController;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Session as Session_Controller;

// use Illuminate\Support\Facades\Log;
// use Stripe\Webhook;
// use Stripe\Event;

// use Stripe\Stripe;
// use Stripe\Charge;


// use Stripe\Customer;
// use Stripe\Checkout\Session;

use App\Services\USPSService;

class CheckoutController extends Controller
{


    public function checkout()
    {
        $consumerId = Session::get('consumerId');
        if ($consumerId == null) {
            return redirect()->route('Login');
        }


        $orders = DB::table('productKit_cart')
            ->leftJoin('productKit', 'productKit_cart.cartProductId', '=', 'productKit.productKit_id')
            ->select('productKit_cart.*', 'productKit.productKit_id', 'productKit.productKit_image', 'productKit.productKit_image_alt', 'productKit.productKit_Name')
            ->where('cartConsumerId', $consumerId)
            ->groupBy('productKit_cart.cartProductId')
            ->get();

        $subtotal =  $total = 0;
        foreach ($orders as $order) {
            $subtotal += $order->cartOfferPrice * $order->cartProductQuantity;
        }
        $total = $subtotal;

        $orderDetails = (object)[
            'subtotal' => $subtotal,
            'total' => $total,
            'orders' => $orders
        ];

        return view('checkout', compact('orderDetails'));
    }

    public function saveBillingAddress(Request $request)
    {
        // dd($request->all());
        try {
            // validation
            $validator = Validator::make($request->all(), [
                // 'pcd_product_details' => 'required|string',
                // 'pcd_user_id' => 'required|integer|exists:users,id',
                'pcd_first_name' => 'required|string|max:255',
                'pcd_last_name' => 'required|string|max:255',
                'pcd_phone_no' => 'required',
                'pcd_email' => 'required|email',
                'pcd_address_line1' => 'required|string|max:255',
                'pcd_address_line2' => 'nullable|string|max:255',
                'pcd_city' => 'required|string|max:100',
                'pcd_state' => 'required|string|max:100',
                'pcd_country' => 'required|string|max:100',
                'pcd_zip_code' => 'required|string|max:10',
                'pcd_order_notes' => 'nullable|string',
                'shipping_option' => 'required|string|max:100',
                // 'pcd_coupon_id' => 'nullable|integer|exists:coupons,id',
                // 'pcd_coupon_name' => 'nullable|string|max:255',
                // 'pcd_coupon_discount_amt' => 'nullable|numeric|min:0',
                // 'pcd_shipping_type' => 'required|string|max:100',
                // 'pcd_shipping_amount' => 'required|numeric|min:0',
                // 'pcd_final_order_price' => 'required|numeric|min:0',
                // 'pcd_createdAt' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors()
                ], 422);
            }

            DB::beginTransaction();

            $consumerId = Session_Controller::get('consumerId');
            $cartData = $this->getConsumerCart($consumerId);
            $defaultShippingFee = DB::table('website_settings')->value('ws_shipping_fee') ?? 15;
            $shippingFee = $request->shipping_fee ?? $defaultShippingFee;
            $subtotal = 0;
            $TaxRate = DB::table('website_settings')->value('ws_tax_rate') ?? 8; // Assuming integer tax rate

            foreach ($cartData as $item) {
                $subtotal += is_numeric($item->product_offred_price) ? intval($item->product_offred_price) : 0;
            }

            $totalpriceShippping = $subtotal + $shippingFee;

            $taxAmount = round(($TaxRate / 100) * $totalpriceShippping, 2);

            $total = $totalpriceShippping + $taxAmount;

            $data['pcd_product_details'] = json_encode($cartData, true);
            $data['pcd_user_id'] = $consumerId;
            $data['pcd_first_name'] = $request->pcd_first_name;
            $data['pcd_last_name'] = $request->pcd_last_name;
            $data['pcd_phone_no'] = $request->pcd_phone_no;
            $data['pcd_email'] = $request->pcd_email;
            $data['pcd_address_line1'] = $request->pcd_address_line1;
            $data['pcd_address_line2'] = $request->pcd_address_line2;
            $data['pcd_city'] = $request->pcd_city;
            $data['pcd_state'] = $request->pcd_state;
            $data['pcd_country'] = $request->pcd_country;
            $data['pcd_zip_code'] = $request->pcd_zip_code;
            $data['pcd_rate_id'] = $request->shipping_option;
            // $data['pcd_order_notes'] = $request->pcd_order_notes;
            $data['pcd_coupon_id'] = $request->pcd_coupon_id ?? 0;
            $data['pcd_coupon_name'] = $request->pcd_coupon_name ?? "";
            $data['pcd_coupon_discount_amt'] = $request->pcd_coupon_discount_amt ?? 0;
            $data['pcd_shipping_type'] = $request->pcd_shipping_type ?? 'Free shipping';
            $data['pcd_shipping_amount'] = $request->pcd_shipping_amount ?? 0;
            $data['pcd_tax_amount'] = $request->pcd_tax_amount ?? 0;
            $data['pcd_order_notes'] = $request->checkoutNotes ?? 0;
            $data['pcd_final_order_price'] = $total;
            $data['pcd_order_status'] = 1; //pending order
            $data['pcd_createdAt'] = time();

            // put pcd_email on sesion for thank you page
            Session_Controller::put('pcd_email', $request->pcd_email);

            // dd($data);
            $checkoutId = DB::table('productKit_checkout_details')->insertGetId($data);
            DB::commit();

            Session()->put('OrderIdThanku', $checkoutId);

            $controller = new CartController();
            $controller->emptyCart();
            // $request = new Request();
            // $request->amount = $total;
            // return $this->stripecheckouts($request);
            // return redirect()->route('Thankyou');

            $Insert = DB::table('productKit_checkout_details')
                ->where('pk_checkout_id', Session_Controller::get('OrderIdThanku'))
                ->update(['payment_status' => 'Pending']);


            return response()->json(['status' => '200', 'data' => 'Checkout details submitted', 'checkoutId' => $checkoutId]);
        } catch (Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', $e->getMessage());
            // return response()->json(['status' => '500', 'message' => $e->getMessage()], 500);
        }
    }


    public function checkoutRazorpayResponse(Request $request)
    {
        $request->validate([
            'checkoutId' => 'required',
            'orderId' => 'required',
            'paymentId' => 'required',
            'totalAmount' => 'required',
        ]);


        $consumerId = Session::get('consumerId') ?? 1;
        $data = [
            'prodKitPurchase_kit_id' => $request->checkoutId, // change this to checkoutid
            'prodKitPurchase_consumer_id' => $consumerId,
            'prodKitPurchase_order_id' => $request->orderId,
            'prodKitPurchase_transaction_id' => $request->paymentId,
            'prodKitPurchase_payment_amount' => $request->totalAmount,
            'prodKitPurchase_payment_gateway' => 'razorpay',
            'prodKitPurchase_payment_status' => 0, // Assuming 1 means 'success'
            'prodKitPurchase_payment_createdAt' => time(),
        ];


        $updated = DB::table('productKit_transaction_details')->insert($data);

        if ($updated) {
            return response()->json(['message' => 'Product Payment details stored successfully.', 'status' => 200]);
        } else {
            return response()->json(['error' => 'Failed to store payment details.', 'status' => 500]);
        }
    }

    public function getConsumerCart($consumerId)
    {
        $lang = Session_Controller::get('lang') ?? 'en';
        if ($lang == 'en') {
            $cartData = DB::table('productKit_cart as pc')
                ->leftJoin('website_products as wp', 'pc.cartProductId', '=', 'wp.wp_id')
                ->select(
                    'pc.cartId',
                    'pc.cartProductQuantity',
                    'wp_id as product_id',
                    'wp_name as product_name',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_images as product_images',
                    'wp_tagline as product_tagline'
                )
                ->where('cartConsumerId', $consumerId)
                ->get();
        } else if ($lang == 'ar') {
            $cartData = DB::table('productKit_cart as pc')
                ->leftJoin('website_products as wp', 'pc.cartProductId', '=', 'wp.wp_id')
                ->select(
                    'pc.cartId',
                    'pc.cartProductQuantity',
                    'wp_id as product_id',
                    'wp_name_arabic as product_name',
                    'wp_price as product_price',
                    'wp_offred_price as product_offred_price',
                    'wp_images_arabic as product_images',
                    'wp_tagline_arabic as product_tagline'
                )
                ->where('cartConsumerId', $consumerId)
                ->get();
        }
        return $cartData;
    }

    public function removeProductCart($id, Request $request)
    {
        // dd($request->all());

        $RemoveProductFromCart = DB::table('productKit_cart')
            ->where('cartId', $id)
            ->where('cartProductId', $request->ProductIDCart)
            ->delete();

        if ($RemoveProductFromCart) {
            return response()->json(['status' => '200', 'message' => 'Product removed from cart']);
        } else {
            return response()->json(['status' => '500', 'message' => 'Failed to remove product from cart']);
        }
    }

    public function stripeCheckout()
    {

        $consumerId = Session_Controller::get('consumerId');
        $lang = Session_Controller::get('lang') ?? 'en';

        if ($lang == 'en') {
            $cartData = $this->getConsumerCart($consumerId);

            $recommendations = DB::table('website_products')
                ->leftJoin('productKit_cart', function ($join) use ($consumerId) {
                    $join->on('website_products.wp_id', '=', 'productKit_cart.cartProductId')
                        ->where('productKit_cart.cartConsumerId', '=', $consumerId);
                })
                ->select(
                    'website_products.wp_id as product_id',
                    'website_products.wp_name as product_name',
                    'website_products.wp_price as product_price',
                    'website_products.wp_images as product_images',
                    'website_products.wp_offred_price as product_offred_price',
                    'productKit_cart.cartProductQuantity as product_quantity',
                )
                ->where('website_products.wp_status', 0)
                ->where('wp_stock_mgmt', '>', 0)
                ->whereNull('productKit_cart.cartProductId')
                ->take(2)
                ->get();
        } elseif ($lang == 'ar') {
            $cartData = $this->getConsumerCart($consumerId);


            $recommendations = DB::table('website_products')
                ->leftJoin('productKit_cart', function ($join) use ($consumerId) {
                    $join->on('website_products.wp_id', '=', 'productKit_cart.cartProductId')
                        ->where('productKit_cart.cartConsumerId', '=', $consumerId);
                })
                ->select(
                    'website_products.wp_id as product_id',
                    'wp_name_arabic as product_name',
                    'wp_price as product_price',
                    'website_products.wp_offred_price as product_offred_price',
                    'wp_images_arabic as product_images',
                    'productKit_cart.cartProductQuantity as product_quantity',
                )
                ->where('wp_status', 0)
                ->where('wp_stock_mgmt', '>', 0)
                ->whereNull('productKit_cart.cartProductId')
                ->take(2)
                ->get();
        }

        // $TaxRate = DB::table('website_settings')->value('ws_tax_rate as taxRate');



        // if ($cartData->isEmpty()) {
        //     return redirect()->route('Home');
        // }


        // $shippingFee = DB::table('website_settings')->value('ws_shipping_fee') ?? 15;
        // $shippingNote = DB::table('website_settings')->value('ws_shipping_note');
        // $subtotal = $total = 0;
        // foreach ($cartData as $item) {
        //     $subtotal += $item->product_offred_price;
        // }
        // $total = $subtotal + $shippingFee + $TaxRate;

        // dd($cartData, $recommendations);

        $TaxRate = DB::table('website_settings')->value('ws_tax_rate') ?? 8; // Assuming integer tax rate
        $shippingFee = DB::table('website_settings')->value('ws_shipping_fee') ?? 15;
        $shippingNote = DB::table('website_settings')->value('ws_shipping_note');

        if ($cartData->isEmpty()) {
            return redirect()->route('Home');
        }

        $subtotal = 0;

        
        $parcelDetails = [];
        $length = $width = $height = $weight = 0;
        foreach ($cartData as $item) {
            // multiply with cartProductQuantity
            $subtotal += is_numeric($item->product_offred_price) ? intval($item->product_offred_price) * $item->cartProductQuantity : 1;
            // $subtotal += is_numeric($item->product_offred_price) ? intval($item->product_offred_price) : 0;
            $parcelDetail = DB::table('website_products')
                ->select('wp_lenght', 'wp_width', 'wp_height', 'wp_unit', 'wp_weight', 'wp_mass')
                ->where('wp_id', $item->product_id)
            ->first();

            $length += (int)$parcelDetail->wp_lenght * $item->cartProductQuantity;
            $width += (int)$parcelDetail->wp_width * $item->cartProductQuantity;
            $height += (int)$parcelDetail->wp_height * $item->cartProductQuantity;
            $distance_unit = $parcelDetail->wp_unit;
            $weight += (int)$parcelDetail->wp_weight * $item->cartProductQuantity;
            $mass_unit = $parcelDetail->wp_mass;
        }
        $parcelDetails[] = [
            'length' => $length,
            'width' => $width,
            'height' => $height,
            'distance_unit' => 'in',
            'weight' => $weight,
            'mass_unit' => 'lb',
        ];
        // dd($parcelDetails,$cartData);

        $totalpriceShippping = $subtotal + $shippingFee;

        $taxAmount = round(($TaxRate / 100) * $totalpriceShippping, 2);

        $total = $totalpriceShippping + $taxAmount;

        // Calculate tax as an integer (avoiding floating points)
        // $taxAmount = intval(($subtotal * $TaxRate) / 100);
        // $total = intval($subtotal + $shippingFee + $taxAmount);



        return view('stripe_checkout', compact('cartData', 'recommendations', 'total', 'subtotal', 'shippingFee', 'shippingNote', 'TaxRate', 'taxAmount', 'parcelDetails'));
    }

    public function updateCartInvoice(Request $request)
    {
        $consumerId = Session_Controller::get('consumerId');
        $shippingFee = $request->shippingFee;
        $shippingNote = DB::table('website_settings')->value('ws_shipping_note');
        $cartData = $this->getConsumerCart($consumerId);
        $subtotal = 0;

        $TaxRate = DB::table('website_settings')->value('ws_tax_rate') ?? 8; // Assuming integer tax rate

        foreach ($cartData as $item) {
            // multiply with cartProductQuantity
            $subtotal += is_numeric($item->product_offred_price) ? intval($item->product_offred_price) * $item->cartProductQuantity : 1;
            // $subtotal += is_numeric($item->product_offred_price) ? intval($item->product_offred_price) : 0;
        }

        $totalpriceShippping = $subtotal + $shippingFee;

        $taxAmount = round(($TaxRate / 100) * $totalpriceShippping, 2);

        $total = $totalpriceShippping + $taxAmount;

        $cartInvoice = view('include.carts.cart_invoice', compact('cartData', 'total', 'subtotal', 'shippingFee', 'shippingNote', 'TaxRate', 'taxAmount'))->render();
        return response()->json(['cartInvoice' => $cartInvoice,'total' => $total]);
    }


    public function processPayment(Request $request)
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            $customer = Customer::create([
                'email' => $request->email,
                'source' => $request->stripeToken,
            ]);

            $charge = Charge::create([
                'customer' => $customer->id,
                'amount' => $request->amount * 100, // Convert to cents
                'currency' => 'usd',
                'description' => 'Stripe Payment Test',
            ]);

            return back()->with('success', 'Payment successful!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function stripecheckouts(Request $request)
    {
        // Validate the amount
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $amount = $request->input('amount') * 100; // Convert to cents
        $email = Session_Controller::get('pcd_email');

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'], // ✅ Only use valid methods
            'customer_email' => $email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => 'Custom Payment'],
                    'unit_amount' => $amount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('stripe.success'),
            'cancel_url' => route('stripe.cancel'),
        ]);



        return redirect($session->url);
    }

    public function success()
    {
        // return "Payment Successful!";

        $Insert = DB::table('productKit_checkout_details')
            ->where('pk_checkout_id', Session_Controller::get('OrderIdThanku'))
            ->update(['payment_status' => 'Success']);

        // Send mail to user

        // Sending mail to info@luxbysandy for order notification
        $checkout = DB::table('productKit_checkout_details')
            ->where('pk_checkout_id', Session_Controller::get('OrderIdThanku'))
            ->select('pcd_email', 'pk_checkout_id as order_number', 'pcd_first_name as customer_name', 'pcd_createdAt as created_at', 'pcd_final_order_price as total_amount', 'pcd_address_line1 as shipping_address')
            ->first();



        $fromEmail = 'info@luxbysandy.com';
        $fromName = 'Lux by Sandy';

        $checkout->url = 'https://luxbysandy.com/admin/product-kits/orders-list/details/' . $checkout->order_number;



        Mail::to($fromEmail)->send(new OtpMail($checkout, $fromEmail, $fromName));

        // $userEmail = $checkout->pcd_email;
        // Mail::to($userEmail)->send(new OtpMail($checkout, $fromEmail, $fromName));

        return redirect()->route('Thankyou');
    }

    public function cancel()
    {
        $Insert = DB::table('productKit_checkout_details')
            ->where('pk_checkout_id', Session_Controller::get('OrderIdThanku'))
            ->update(['payment_status' => 'failed']);

        return "Payment Cancelled!";
    }

    public function shipment(Request $request)
    {
        // Step 1: Get the API key from settings
        $wps = DB::table('website_settings')->select(
            'ws_live_secret_key',
            'ws_test_secret_key',
            'brand_name',
            'wps_address',
            'wps_city',
            'wps_state',
            'wps_zipcode',
            'wps_country',
            'wps_phone',
            'ws_email',
            'ws_shipping_key_mode'
        )->first();

        $keyMode = $wps->ws_shipping_key_mode;
        if ($keyMode == 1) {
            $wps->secretKey = $wps->ws_test_secret_key;
        } else {
            $wps->secretKey = $wps->ws_live_secret_key;
        }

        // Step 2: Build request payload
        $payload = [
            'address_from' => [
                'name'    => $wps->brand_name ?? 'Sender Name',
                'street1' => $wps->wps_address ?? '215 Clayton St.',
                'city'    => $wps->wps_city ?? 'San Francisco',
                'state'   => $wps->wps_state ?? 'CA',
                'zip'     => $wps->wps_zipcode ?? '94117',
                'country' => $wps->wps_country ?? 'US',
                'phone'   => $wps->wps_phone ?? '555 341 9393',
                'email'   => $wps->ws_email ?? 'sender@example.com',
            ],
            'address_to' => $request->address_to,
            'parcels' => [
                [
                    'length'        => '5',
                    'width'         => '5',
                    'height'        => '5',
                    'distance_unit' => 'in',
                    'weight'        => '2',
                    'mass_unit'     => 'lb',
                ],
            ],
        ];


        // Step 3: Send POST request via Laravel's Http client
        try {
            $response = Http::withHeaders([
                'Authorization' => $wps->secretKey,
                'Content-Type'  => 'application/json',
            ])->post('https://api.goshippo.com/shipments/', $payload);

            // Step 4: Handle response
            if ($response->successful()) {
                $shippedId = $response->json()['object_id'] ?? null;

                if ($shippedId == null) {
                    return response()->json([
                        'error' => 'Invalid response from API',
                        'status' => $response->status(),
                        'response' => $response->body(),
                    ], 500);
                } else {
                    $shippingDetails = $this->shipmentRates($shippedId);
                    return response()->json([$shippingDetails], 200);
                }
            } else {
                return response()->json([
                    'error' => 'Unexpected response',
                    'status' => $response->status(),
                    'shipped_id' => $response->body(),

                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Request failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function shipmentRates($shippedId)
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
        // Step 3: Send POST request via Laravel's Http client
        try {
            $response = Http::withHeaders([
                'Authorization' => $wps->secretKey,
                'Content-Type'  => 'application/json',
            ])->get("https://api.goshippo.com/shipments/$shippedId/rates");

            // Step 4: Handle response
            if ($response->successful()) {
                $results = $response->json()['results'] ?? null;
                if ($results == null) {
                    return response()->json([
                        'error' => 'Invalid response from API',
                        'status' => $response->status(),
                        'response' => $response->body(),
                    ], 500);
                } else {
                    // filter this response array by object 'provider' = 'USPS' only
                    $results = array_filter($results, function ($item) {
                        return $item['provider'] === 'USPS';
                    });
                    $shippingDetails = view('include.carts.shipping_options', compact('results'))->render();
                    return $shippingDetails;
                }
            } else {
                return response()->json([
                    'error' => 'Unexpected response',
                    'status' => $response->status(),
                    'shipped_id' => $response->body(),

                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Request failed',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function handleWebhook(Request $request)
    // {
    //     Stripe::setApiKey(env('STRIPE_SECRET'));

    //     // Retrieve the event data
    //     $payload = @file_get_contents('php://input');
    //     $event = json_decode($payload, true);

    //     if (!$event) {
    //         return response()->json(['error' => 'Invalid payload'], 400);
    //     }

    //     try {
    //         switch ($event['type']) {
    //             case 'checkout.session.completed':
    //                 $this->handleSuccessfulPayment($event['data']['object']);
    //                 break;

    //             case 'payment_intent.succeeded':
    //                 $this->handleSuccessfulPayment($event['data']['object']);
    //                 break;

    //             case 'payment_intent.payment_failed':
    //                 $this->handleFailedPayment($event['data']['object']);
    //                 break;

    //             case 'charge.refunded':
    //                 $this->handleRefund($event['data']['object']);
    //                 break;

    //             case 'charge.dispute.created':
    //                 $this->handleDispute($event['data']['object']);
    //                 break;

    //             default:
    //                 Log::info('Unhandled event type: ' . $event['type']);
    //                 break;
    //         }
    //     } catch (\Exception $e) {
    //         Log::error('Stripe webhook error: ' . $e->getMessage());
    //         return response()->json(['error' => $e->getMessage()], 400);
    //     }

    //     return response()->json(['status' => 'success']);
    // }

    // private function handleSuccessfulPayment($data)
    // {
    //     DB::table('stripe_payments')->insert([
    //         'payment_id' => $data['id'],
    //         'customer_email' => $data['receipt_email'] ?? null,
    //         'amount' => $data['amount_received'] / 100,
    //         'currency' => $data['currency'],
    //         'status' => 'succeeded',
    //         'payment_method' => $data['payment_method_types'][0] ?? null,
    //         'created_at' => time()
    //     ]);
    // }

    // private function handleFailedPayment($data)
    // {
    //     DB::table('stripe_payments')->insert([
    //         'payment_id' => $data['id'],
    //         'customer_email' => $data['receipt_email'] ?? null,
    //         'amount' => $data['amount'] / 100,
    //         'currency' => $data['currency'],
    //         'status' => 'failed',
    //         'failure_reason' => $data['last_payment_error']['message'] ?? 'Unknown',
    //         'created_at' => time()
    //     ]);
    // }

    // private function handleRefund($data)
    // {
    //     DB::table('stripe_payments')->where('payment_id', $data['payment_intent'])
    //         ->update(['status' => 'refunded']);
    // }

    // private function handleDispute($data)
    // {
    //     DB::table('stripe_disputes')->insert([
    //         'charge_id' => $data['charge'],
    //         'amount' => $data['amount'] / 100,
    //         'currency' => $data['currency'],
    //         'status' => $data['status'],
    //         'reason' => $data['reason'],
    //         'created_at' => time()
    //     ]);
    // }


    public function policy($policy)
    {
        $Policy = DB::table('pages')
            ->where('pageType', $policy)
            ->first();

        return view('website_policy', compact('Policy'));
    }

    public function calculateShipping_old(Request $request)
    {
        $uspsService = new USPSService();

        $pickupZipcode = DB::table('website_settings')
            ->value('ws_pickup_zipcode');
        $fromZip = $pickupZipcode; // Your business ZIP
        $toZip = $request->input('zip');
        $weight = $request->input('weight');

        // dd($fromZip, $toZip, $weight);

        $shippingRate = $uspsService->getShippingRate($fromZip, $toZip, $weight);
        dd($shippingRate);
        return response()->json([
            'shipping_rate' => $shippingRate->Package->Postage->Rate ?? 'N/A'
        ]);
    }

    public function checkUspsActivation()
    {
        $userID = env('USPS_USER_ID', '79T45SANDY345');
        $testZip = "10001"; // Use a valid ZIP Code for testing

        // API Endpoint for Address Verification
        $url = "https://secure.shippingapis.com/ShippingAPI.dll?API=Verify&XML=<AddressValidateRequest USERID='{$userID}'><Address><Zip5>{$testZip}</Zip5><Zip4></Zip4></Address></AddressValidateRequest>";

        // Make a GET request
        $response = Http::get($url);

        if ($response->successful()) {
            return response()->json(["message" => "USPS Account is Active", "data" => $response->body()]);
        } else {
            return response()->json(["error" => "USPS Account Not Active or Invalid Credentials"], 400);
        }
    }

    public function checkUspsBasic()
    {
        $userID = env('USPS_USER_ID', '79T45SANDY345');
        $zipCode = "10001"; // Example ZIP Code

        $url = "https://secure.shippingapis.com/ShippingAPI.dll?API=CarrierPick&XML=<CityStateLookupRequest USERID='{$userID}'></CityStateLookupRequest>";

        $response = Http::get($url);

        return response()->json(["message" => "USPS Test Response", "data" => $response->body()]);
    }



    public function calculateShipping(Request $request)
    {
        $request->validate([
            'zip' => 'required|string|max:10',
            'weight' => 'required|numeric|min:0.1'
        ]);

        $uspsService = new USPSService();

        // Get pickup ZIP from settings (adjust table/column as needed)
        $fromZip = DB::table('website_settings')->value('ws_pickup_zipcode') ?? '12345';
        $toZip = $request->input('zip');
        $weight = $request->input('weight');

        $shippingRate = $uspsService->getShippingRate($fromZip, $toZip, $weight);

        if (isset($shippingRate['error'])) {
            return response()->json(['error' => $shippingRate['error']], 400);
        }

        // Extract rate (assuming single package response)
        $rate = $shippingRate->Package->Postage->Rate ?? 'N/A';

        // dd($shippingRate, $rate);

        return response()->json([
            'shipping_rate' => $rate,
            'service' => (string) $shippingRate->Package->Postage->MailService
        ]);
    }
}
