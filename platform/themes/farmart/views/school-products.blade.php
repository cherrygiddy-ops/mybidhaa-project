@php
    Theme::set('pageTitle', $grade->name . ' - ' . $school->name);
@endphp

<section class="section--shopping-cart section-padding">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('public.index') }}shop-by-school">Shop by School</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('school/' . $school->slug) }}">{{ $school->name }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $grade->name }}</li>
            </ol>
        </nav>
        
        <h1 class="mb-2">{{ $grade->name }} Booklist - {{ $school->name }}</h1>
        <p class="text-muted mb-4">{{ $products->total() }} items in this booklist</p>

        @if($products->count() > 0)
            <div class="products-listing position-relative">
                <div class="list-content-loading">
                    <div class="row product-grid">
                        @foreach($products as $product)
                            <div class="col-xxl-3 col-xl-4 col-lg-4 col-md-4 col-sm-6 col-12">
                                {!! Theme::partial('ecommerce.product-item', compact('product')) !!}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination-area mt-4">
                {!! $products->links() !!}
            </div>
        @else
            <div class="alert alert-info">
                <i class="fa fa-info-circle"></i> 
                No products have been added to this booklist yet.
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ url('school/' . $school->slug) }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back to Grades
            </a>
        </div>
    </div>
</section>
