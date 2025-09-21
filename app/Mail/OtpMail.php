<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;
    public $fromEmail;
    public $fromName;

    public function __construct($order, $fromEmail, $fromName = null)
    {
        $this->order = $order;
        $this->fromEmail = $fromEmail;
        $this->fromName = $fromName;
    }

    public function build()
    {

        return $this->from(config('mail.from.address'), config('mail.from.name'))
        ->subject('New Order Received - Order #' . $this->order->order_number) // Dynamic order number
        ->html('
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px; background-color: #f9f9f9;">
                <h2 style="text-align: center; color: #333;">New Order Notification</h2>
                <p style="font-size: 16px; color: #555;">Dear Seller,</p>
                <p style="font-size: 16px; color: #555;">A customer has placed a new order. Here are the details:</p>
                
                <div style="background-color: #fff; padding: 15px; border-radius: 5px; margin: 15px 0; border: 1px solid #eee;">
                    <h3 style="color: #007bff; margin-top: 0;">Order #' . $this->order->order_number . '</h3>
                    <p><strong>Customer Name:</strong> ' . $this->order->customer_name . '</p>
                    <p><strong>Total Amount:</strong> $' . number_format($this->order->total_amount, 2) . '</p>
                    <p><strong>Shipping Address:</strong> ' . $this->order->shipping_address . '</p>
                    <p><strong>Check Dashboard: </strong><a href=' . $this->order->url .'>View Here</a></p>
                </div>
    
                <h3 style="color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px;">Order Items</h3>
               
    
                <p style="font-size: 16px; color: #555;">Please process this order at your earliest convenience.</p>
                <p style="font-size: 14px; color: #999; text-align: center; margin-top: 20px;">© 2025 Lux By Sandy. All Rights Reserved.</p>
            </div>
        ');



    }
}

