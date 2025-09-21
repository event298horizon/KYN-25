<?php

namespace App\Http\Controllers;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use Razorpay\Api\Api;
use Illuminate\Support\Facades\Log;
use Session;

class CartController extends Controller
{

    public function getConsumerCart($consumerId)
    {
        if ($consumerId == null) {
            return response()->json(['status' => 'Something went wrong', 'message' => 'User Not Logged In or Session expired']);
        }
        return DB::table('productKit_cart')
            ->leftJoin('consumer', 'productKit_cart.cartConsumerId', '=', 'consumer.consumer_id')
            ->leftJoin('productKit', 'productKit_cart.cartProductId', '=', 'productKit.productKit_id')
            ->select(
                'productKit_cart.cartId',
                'productKit_cart.cartOriginalPrice',
                'productKit_cart.cartOfferPrice',
                'productKit_cart.cartProductQuantity',
                'productKit.productKit_id',
                'productKit.productKit_image',
                'productKit.productKit_image_alt',
                'productKit.productKit_Name',
                'productKit.productKit_Sku',
                'consumer.consumer_name',
                'consumer.consumer_email',
                'consumer.consumer_phone_no'
            )
            ->groupBy('productKit_cart.cartProductId')
            ->where('cartConsumerId', $consumerId)
            ->get();
    }

    public function cart()
    {
        $consumerId = Session::get('consumerId');

        if ($consumerId == null) {
            return redirect()->route('Login');
        }

        $cart = $this->getConsumerCart($consumerId);

        // calculate subtotal and total price
        $subtotal = 0;
        $total = 0;
        foreach ($cart as $list) {
            $subtotal += $list->cartOfferPrice * $list->cartProductQuantity;
        }
        $total = $subtotal;

        $cartDetails = (object)[
            'cart' => $cart,
            'subtotal' => $subtotal,
            'total' => $total
        ];

        return view('cart', compact('cartDetails'));
    }

    public function updateQty($cartId, Request $request)
    {
        $consumerId = Session::get('consumerId');
        if ($consumerId == null) {
            return response()->json(['message' => 'Error', 'status' => '401', 'data' => 'User Not Logged In or Session expired'], 401);
        }

        $cart = DB::table('productKit_cart')
            ->where('cartConsumerId', $consumerId)
            ->where('cartId', $cartId)
            ->first();

        if ($cart) {
            $quantity = $request->quantity;
            DB::table('productKit_cart')
                ->where('cartConsumerId', $consumerId)
                ->where('cartId', $cartId)
                ->update([
                    'cartProductQuantity' => $quantity
                ]);

            $cart = $this->getConsumerCart($consumerId);

            if ($cart->isEmpty()) {
                return response()->json(['message' => 'Your Cart is empty', 'status' => '404']);
            }
            // calculate subtotal and total price
            $subtotal = 0;
            $total = 0;
            foreach ($cart as $list) {
                $subtotal += $list->cartOfferPrice * $list->cartProductQuantity;
            }
            $total = $subtotal;

            $cartDetails = (object)[
                'cart' => $cart,
                'subtotal' => $subtotal,
                'total' => $total
            ];
            $data = view('include.cart_items', compact('cartDetails'))->render();
            $cartDetails->data = $data;

            return response()->json(['message' => 'Success', 'status' => '200', 'data' => $cartDetails], 200);
        }
        return response()->json(['status' => 'error'], 400);
    }

    public function removeFromCart($cartId)
    {
        try {
            $consumerId = Session::get('consumerId');

            // if ($consumerId == null) {
            //     return response()->json(['message' => 'Error', 'status' => '401', 'data' => 'User Not Logged In or Session expired'], 401);
            // }
            $cart = DB::table('productKit_cart')
                // ->where('cartConsumerId', $consumerId)
                ->where('cartId', $cartId)
                ->first();

            if ($cart) {
                DB::table('productKit_cart')
                    // ->where('cartConsumerId', $consumerId)
                    ->where('cartId', $cartId)
                    ->delete();

                $cart = $this->getConsumerCart($consumerId);

                if ($cart->isEmpty()) {
                    return response()->json(['message' => 'Your Cart is empty', 'status' => '404']);
                }
                // calculate subtotal and total price
                $subtotal = 0;
                $total = 0;
                foreach ($cart as $list) {
                    $subtotal += $list->cartOfferPrice * $list->cartProductQuantity;
                }
                $total = $subtotal;

                $cartDetails = (object)[
                    'cart' => $cart,
                    'subtotal' => $subtotal,
                    'total' => $total
                ];
                $data = view('include.carts.cart_items', compact('cartDetails'))->render();
                $cartDetails->data = $data;

                return response()->json(['message' => 'Success', 'status' => '200', 'data' => $cartDetails], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'error' => $e->getMessage()], 400);
        }
    }

    public function addToCart(Request $request)
    {
        try {
            // validation originalPrice, offerPrice, productId
            $validator = \Validator::make($request->all(), [
                'originalPrice' => 'required|numeric',
                'offerPrice' => 'required|numeric',
                'productId' => 'required|integer',
                'quantity' => 'required'
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => 'Validation Error', 'status' => '422', 'errors' => $validator->errors()]);
            }

            // $consumerId = Session::get('consumerId');

            // if ($consumerId == null) {
            //     return response()->json(['message' => 'Error', 'status' => '401', 'data' => 'User Not Logged In or Session expired'], 401);
            // }
            $consumerId = $request->ip();

            $data['cartConsumerId'] = $consumerId;
            $data['cartProductId'] = $request->productId;
            $data['cartOriginalPrice'] = $request->originalPrice;
            $data['cartOfferPrice'] = $request->offerPrice;
            $data['cartProductQuantity'] = $request->quantity; // default 1 update from cart page
            $data['createdAt'] = time();

            $cartId = DB::table('productKit_cart')->insertGetId($data);
            Session::put('consumerId', $consumerId);
            return response()->json(['message' => 'Success', 'status' => '200', 'data' => 'Product is added to cart', 'cartId' => $cartId], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error', 'status' => '500', 'data' => 'Something went wrong', 'error' => $e->getMessage()], 500);
        }
    }

    public function emptyCart()
    {
        try {
            $consumerId = Session::get('consumerId');

            if ($consumerId == null) {
                return response()->json(['message' => 'Error', 'status' => '401', 'data' => 'User Not Logged In or Session expired'], 401);
            }

            DB::table('productKit_cart')
                ->where('cartConsumerId', $consumerId)
                ->delete();

            return response()->json(['message' => 'Success', 'status' => '200', 'data' => 'Cart is empty'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'Error', 'status' => '500', 'data' => 'Something went wrong'], 500);
        }
    }
}
