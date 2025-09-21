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

class ProductKitController extends Controller
{

    public function allProducts(): mixed
    {
        $consumerId = Session::get('consumerId');

        $AllProductKits = DB::table('productKit')
            ->leftJoin('productKit_cart', function($join)  use ($consumerId) {
            $join->on('productKit.productKit_id', '=', 'productKit_cart.cartProductId')
                 ->where('productKit_cart.cartConsumerId', $consumerId);
            })
            ->select('productKit.*', DB::raw('IF(productKit_cart.cartId IS NULL, 0, 1) as cart_status'), 'productKit_cart.cartProductQuantity as quantity','productKit_cart.cartId')
            ->where('productKit_status','0')
            ->groupBy('productKit.productKit_id')
            ->orderBy('productKit.productKit_id','ASC')
            ->get();

        return view('store', compact('AllProductKits'));
    }
}
