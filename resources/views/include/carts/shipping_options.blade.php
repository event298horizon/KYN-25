<div class="shipping-container p-2 m-0 shadow-none mt-md-5 mt-4">
    <h2>Choose a Shipping Method</h2>
    <div>
        <input type="hidden" name="shipping_fee" id="shipping_fee" value="0">
        @foreach ($results as $index => $rate)
            @if ($index < 3)
                <label class="shipping-option">
                    <div class="shipping-details">
                        <input required type="radio" class="shipping_option" data-shipping-fee="{{ $rate['amount'] }}" name="shipping_option"
                            value="{{ $rate['object_id'] }}">
                        <img class="d-md-block d-none" src="{{ $rate['provider_image_75'] }}" alt="{{ $rate['provider'] }}"
                            style="width: 40px; margin-right: 10px;">
                        <div class="shipping-info">
                            <strong>{{ $rate['provider'] }} - {{ $rate['servicelevel']['name'] }}</strong>
                            <small>{{ $rate['duration_terms'] }}</small>
                        </div>
                    </div>
                    <span class="ms-auto shipping-price text-nowrap">{{ $rate['currency'] }} ${{ $rate['amount'] }}</span>
                </label>
            @else
                <div id="more-shipping-options" class="d-none">
                    <label class="shipping-option">
                        <div class="shipping-details">
                            <input required type="radio" class="shipping_option" data-shipping-fee="{{ $rate['amount'] }}" name="shipping_option"
                                value="{{ $rate['object_id'] }}">
                            <img class="d-md-block d-none" src="{{ $rate['provider_image_75'] }}" alt="{{ $rate['provider'] }}"
                                style="width: 40px; margin-right: 10px;">
                            <div class="shipping-info">
                                <strong>{{ $rate['provider'] }} - {{ $rate['servicelevel']['name'] }}</strong>
                                <small>{{ $rate['duration_terms'] }}</small>
                            </div>
                        </div>
                        <span class="ms-auto shipping-price">{{ $rate['currency'] }} ${{ $rate['amount'] }}</span>
                    </label>
                </div>
            @endif
        @endforeach
        @if (count($results) > 3)
            <button type="button" id="toggle-more-options" class="btn btn-link mt-2  text-dark fs-4">View
                More</button>
        @endif


        <!-- View More Button -->
    </div>
</div>
