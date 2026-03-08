@php
    Theme::layout('full-width');
    $products->loadMissing('defaultVariation');
@endphp

{!! $widgets = dynamic_sidebar('products_list_sidebar') !!}

@if (empty($widgets))
    {!! Theme::partial('page-header', ['size' => 'xxxl', 'withTitle' => false]) !!}
@endif

<div class="container-xxxl">
    <div class="row my-3 my-md-5">
        <div class="col-12">
            @if (isset($category))
                <div class="row justify-content-center my-5 mb-2">
                    <div class="col-12">
                        <div class="mb-3">
                            <form
                                class="products-filter-form-category"
                                action="{{ URL::current() }}"
                                method="GET"
                            >
                                <div class="input-group">
                                    <input
                                        class="form-control category-search-input"
                                        name="q"
                                        type="text"
                                        value="{{ BaseHelper::stringify(request()->query('q')) }}"
                                        placeholder="{{ __('Search in this category...') }}"
                                        autocomplete="off"
                                    >
                                    <button
                                        class="btn btn-primary px-3 justify-content-center"
                                        type="submit"
                                    >
                                        <span class="svg-icon me-2 d-block text-center w-100">
                                            <svg>
                                                <use
                                                    href="#svg-icon-search"
                                                    xlink:href="#svg-icon-search"
                                                ></use>
                                            </svg>
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="row catalog-header justify-content-between">
                <div class="col-auto catalog-header__left d-flex align-items-center">
                    <h1 class="h2 catalog-header__title d-none d-lg-block">{{ SeoHelper::getTitleOnly() }}</h1>

                    @if (EcommerceHelper::hasAnyProductFilters())
                        
                            <a class="d-lg-none sidebar-filter-mobile"
                            href="#"
                        >
                            <span class="svg-icon me-2">
                                <svg>
                                    <use
                                        href="#svg-icon-filter"
                                        xlink:href="#svg-icon-filter"
                                    ></use>
                                </svg>
                            </span>
                            <span>{{ __('Filter') }}</span>
                        </a>
                    @endif
                </div>
                <div class="col-auto catalog-header__right">
                    <div class="catalog-toolbar row align-items-center">
                        @include(Theme::getThemeNamespace('views.ecommerce.includes.sort'))
                        @include(Theme::getThemeNamespace('views.ecommerce.includes.layout'))
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (Theme::get('pageDescription'))
        <div class="ps-block__content">
            <div class="ps-section__content">
                {!! BaseHelper::clean(Theme::get('pageDescription')) !!}
            </div>
        </div>
    @endif

    <div class="row">
        @if (EcommerceHelper::hasAnyProductFilters())
            <div class="col-xxl-2 col-lg-3">
                <aside
                    class="catalog-primary-sidebar catalog-sidebar"
                    data-toggle-target="product-categories-primary-sidebar"
                >
                    <div class="backdrop"></div>

                    <div class="catalog-sidebar--inner side-left">
                        @include(EcommerceHelper::viewPath('includes.filters'))
                    </div>
                </aside>
            </div>
        @endif
        <div @class(['products-listing position-relative bb-product-items-wrapper col-12', 'col-xxl-10 col-lg-9' => EcommerceHelper::hasAnyProductFilters()])>
            @include(Theme::getThemeNamespace('views.ecommerce.includes.product-items'))
        </div>
    </div>
</div>

@push('footer')
<script>
(function($) {
    'use strict';
    
    let searchTimeout = null;
    let $searchInput = $('.category-search-input');
    let $resultsContainer = null;

    if ($searchInput.length) {
        initAutocomplete();
    }

    function initAutocomplete() {
        // Create results container
        $resultsContainer = $('<div class="category-search-results position-absolute bg-white border rounded shadow-sm" style="display:none; z-index: 1000; width: 100%; max-height: 400px; overflow-y: auto;"></div>');
        $searchInput.parent().css('position', 'relative').append($resultsContainer);

        // Listen for input
        $searchInput.on('input', function() {
            const keyword = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            
            if (keyword.length < 2) {
                hideResults();
                return;
            }
            
            searchTimeout = setTimeout(function() {
                searchProducts(keyword);
            }, 300);
        });

        // Hide results when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.category-search-input, .category-search-results').length) {
                hideResults();
            }
        });

        // Keep form submission working
        $searchInput.closest('form').on('submit', function() {
            hideResults();
        });
    }

    function searchProducts(keyword) {
        const categoryId = '{{ isset($category) ? $category->id : "" }}';
        
        $.ajax({
            url: '/ajax/search-products-by-category',
            type: 'GET',
            data: {
                q: keyword,
                category_id: categoryId,
                num: 5
            },
            success: function(response) {
                if (response.error === false && response.data) {
                    showResults(response.data, keyword);
                }
            },
            error: function(xhr) {
                console.error('Search error:', xhr);
            }
        });
    }

    function showResults(html, keyword) {
        const $tempDiv = $('<div>').html(html);
        const $products = $tempDiv.find('.product-inner');
        
        if ($products.length === 0) {
            $resultsContainer.html('<div class="p-3 text-muted">No products found</div>');
        } else {
            let resultsHtml = '<div class="list-group list-group-flush">';
            
            $products.slice(0, 5).each(function() {
                const $product = $(this);
                const $link = $product.find('a').first();
                const productUrl = $link.attr('href');
                const productName = $link.find('h3, .product-title').text().trim() || $link.attr('title');
                const $img = $product.find('img').first();
                const imgSrc = $img.attr('data-src') || $img.attr('src');
                const $price = $product.find('.product-price, .price');
                const priceText = $price.text().trim();
                
                resultsHtml += '<a href="' + productUrl + '" class="list-group-item list-group-item-action d-flex align-items-center py-2">';
                if (imgSrc) {
                    resultsHtml += '<img src="' + imgSrc + '" alt="' + productName + '" class="me-2" style="width: 40px; height: 40px; object-fit: cover;">';
                }
                resultsHtml += '<div class="flex-grow-1">';
                resultsHtml += '<div class="fw-bold small">' + productName + '</div>';
                if (priceText) {
                    resultsHtml += '<div class="text-primary small">' + priceText + '</div>';
                }
                resultsHtml += '</div>';
                resultsHtml += '</a>';
            });
            
            resultsHtml += '<a href="#" class="list-group-item list-group-item-action text-center text-primary small see-all-results">See all results</a>';
            resultsHtml += '</div>';
            
            $resultsContainer.html(resultsHtml);
            
            // Handle "See all results" click
            $resultsContainer.find('.see-all-results').on('click', function(e) {
                e.preventDefault();
                $searchInput.closest('form').submit();
            });
        }
        
        $resultsContainer.show();
    }

    function hideResults() {
        if ($resultsContainer) {
            $resultsContainer.hide();
        }
    }

})(jQuery);
</script>
@endpush
