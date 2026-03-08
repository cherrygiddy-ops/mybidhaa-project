@php
    Theme::set('pageTitle', $grade->name . ' - ' . $school->name);
@endphp

<div class="container my-5">
    <div class="page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('public.school-booklist.index') }}">Shop by School</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('public.school-booklist.show', $school->slug) }}">{{ $school->name }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $grade->name }}</li>
            </ol>
        </nav>
        
        <h1>{{ $grade->name }} Booklist - {{ $school->name }}</h1>
        <p class="text-muted">{{ $products->total() }} items in this booklist</p>
    </div>

    @if($products->count() > 0)
        <div class="products products-list">
            <div class="list-content-loading">
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            {!! Theme::partial('ecommerce.product-item', compact('product')) !!}
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {!! $products->links() !!}
        </div>

        <!-- Add All to Cart Button -->
        <div class="mt-4 text-center">
            <button class="btn btn-primary btn-lg" id="add-all-to-cart">
                <i class="ti ti-shopping-cart-plus"></i> Add All Items to Cart
            </button>
        </div>
    @else
        <div class="alert alert-info">
            <i class="ti ti-info-circle"></i> 
            No products have been added to this booklist yet.
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('public.school-booklist.show', $school->slug) }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left"></i> Back to Grades
        </a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const addAllBtn = document.getElementById('add-all-to-cart');
    
    if (addAllBtn) {
        addAllBtn.addEventListener('click', function() {
            const productIds = @json($products->pluck('id')->toArray());
            
            // Add each product to cart
            let addedCount = 0;
            productIds.forEach((productId, index) => {
                setTimeout(() => {
                    fetch('/ajax/cart/add', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            id: productId,
                            qty: 1
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        addedCount++;
                        if (addedCount === productIds.length) {
                            window.location.reload();
                        }
                    });
                }, index * 100);
            });
        });
    }
});
</script>
