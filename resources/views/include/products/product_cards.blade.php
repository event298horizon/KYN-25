@if (count($products) == 0)
    <div class="alert alert-warning secondaryText mx-auto" role="alert">
        {{ Session::get('lang') == 'en' || Session::get('lang') == null ? ' No products found' : ' لا توجد منتجات' }}
    </div>
@else
    @foreach ($products as $product)
        <li class="splide__slide sandy_ctg_prod_card col-md-3 col-sm-6 d-flex flex-column">
            @include('include.products.product_card')
        </li>
    @endforeach
@endif
