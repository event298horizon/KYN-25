<div class="summary">
    Subtotal · {{ count($cartData) }} items <span>${{ $subtotal }}</span>
</div>
<div class="summary">
    Shipping <i class="fas fa-question-circle" data-bs-toggle="tooltip"
        data-bs-placement="right" data-bs-title="{{ $shippingNote }}"></i>
    <span>${{ $shippingFee }}</span>
    <input type="hidden" name="pcd_shipping_type" value="Shipping Charge">
    <input type="hidden" name="pcd_shipping_amount" value="{{ $shippingFee }}">
</div>

<div class="summary">
    Estimated Tax <i class="fas fa-question-circle" data-bs-toggle="tooltip"
        data-bs-placement="right" data-bs-title="Estimated Tax is {{ $TaxRate }}%"></i>
    <span id="taxRate">${{ $taxAmount }}</span>
    <input type="hidden" name="pcd_tax_amount" value="{{ $taxAmount }}">
</div>
<div class="total">
    Total
    {{-- <span class="usd">USD</span>  --}}
    <span>${{ $total }}</span>
</div>