@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="max-width-1200">
        <div class="flexbox-annotated-section">
            <div class="flexbox-annotated-section-annotation">
                <div class="annotated-section-title pd-all-20">
                    <h2>{{ trans('Manage Products for :grade - :school', ['grade' => $grade->name, 'school' => $school->name]) }}</h2>
                </div>
                <div class="annotated-section-description pd-all-20 p-none-t">
                    <p class="color-note">{{ trans('Search and select products/books to include in this grade booklist') }}</p>
                    <p class="color-note"><strong>Currently assigned: {{ $assignedProducts->count() }} books</strong></p>
                </div>
            </div>

            <div class="flexbox-annotated-section-content">
                <div class="wrapper-content pd-all-20">
                    <form method="POST" action="{{ route('school-booklist.grades.products.update', [$school->id, $grade->id]) }}" id="products-form">
                        @csrf
                        
                        <!-- Currently Assigned Products -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Currently Assigned Books ({{ $assignedProducts->count() }})</h5>
                            </div>
                            <div class="card-body">
                                @if($assignedProducts->count() > 0)
                                    <div class="table-responsive" id="assigned-products-table">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th width="50">Remove</th>
                                                    <th>Product Name</th>
                                                    <th>SKU</th>
                                                    <th>Price</th>
                                                    <th width="100">Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($assignedProducts as $product)
                                                    <tr data-product-id="{{ $product->id }}">
                                                        <td>
                                                            <input type="checkbox" 
                                                                   name="products[]" 
                                                                   value="{{ $product->id }}" 
                                                                   class="product-checkbox assigned-product"
                                                                   checked>
                                                        </td>
                                                        <td>{{ $product->name }}</td>
                                                        <td>{{ $product->sku }}</td>
                                                        <td>KES {{ number_format($product->price, 2) }}</td>
                                                        <td>
                                                            <input type="number" 
                                                                   name="quantity_{{ $product->id }}" 
                                                                   value="{{ $product->pivot->quantity }}" 
                                                                   min="1" 
                                                                   class="form-control form-control-sm">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-muted">No products assigned yet. Search below to add products.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Search and Add Products -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Search and Add Books</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group mb-3">
                                    <label class="text-title-field">Search Products (by name or SKU)</label>
                                    <input type="text" 
                                           id="product-search" 
                                           class="form-control" 
                                           placeholder="Type at least 3 characters to search..."
                                           autocomplete="off">
                                    <small class="text-muted">Search from {{ number_format(\Botble\Ecommerce\Models\Product::where('status', 'published')->count()) }} available products</small>
                                </div>

                                <div id="search-results" class="mt-3" style="display: none;">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-hover">
                                            <thead>
                                                <tr>
                                                    <th width="50">Add</th>
                                                    <th>Product Name</th>
                                                    <th>SKU</th>
                                                    <th>Price</th>
                                                    <th width="100">Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody id="search-results-body">
                                                <!-- Results will be loaded here via AJAX -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="text-center mt-2">
                                        <button type="button" id="load-more-btn" class="btn btn-sm btn-secondary" style="display: none;">
                                            Load More Results
                                        </button>
                                    </div>
                                </div>

                                <div id="search-loading" style="display: none;" class="text-center py-3">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                </div>

                                <div id="no-results" style="display: none;" class="alert alert-info mt-3">
                                    No products found matching your search.
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-info btn-lg">
                                <i class="fa fa-save"></i> Save Changes
                            </button>
                            <a href="{{ route('school-booklist.grades.index', $school->id) }}" class="btn btn-secondary btn-lg">
                                <i class="fa fa-arrow-left"></i> Back to Grades
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let searchTimeout = null;
            let currentPage = 1;
            let hasMoreResults = false;
            let currentSearch = '';

            const searchInput = document.getElementById('product-search');
            const searchResults = document.getElementById('search-results');
            const searchResultsBody = document.getElementById('search-results-body');
            const searchLoading = document.getElementById('search-loading');
            const noResults = document.getElementById('no-results');
            const loadMoreBtn = document.getElementById('load-more-btn');

            // Search products with debounce
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.trim();
                
                clearTimeout(searchTimeout);
                
                if (searchTerm.length < 3) {
                    searchResults.style.display = 'none';
                    noResults.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    currentSearch = searchTerm;
                    currentPage = 1;
                    searchProducts(searchTerm, 1, true);
                }, 500);
            });

            // Load more results
            loadMoreBtn.addEventListener('click', function() {
                currentPage++;
                searchProducts(currentSearch, currentPage, false);
            });

            function searchProducts(search, page, clearResults) {
                searchLoading.style.display = 'block';
                searchResults.style.display = 'none';
                noResults.style.display = 'none';

                fetch(`{{ route('school-booklist.grades.products.search', [$school->id, $grade->id]) }}?search=${encodeURIComponent(search)}&page=${page}`)
                    .then(response => response.json())
                    .then(data => {
                        searchLoading.style.display = 'none';

                        if (clearResults) {
                            searchResultsBody.innerHTML = '';
                        }

                        if (data.products.length === 0 && clearResults) {
                            noResults.style.display = 'block';
                            return;
                        }

                        searchResults.style.display = 'block';
                        
                        data.products.forEach(product => {
                            const isAssigned = data.assigned_ids.includes(product.id);
                            const row = createProductRow(product, isAssigned);
                            searchResultsBody.insertAdjacentHTML('beforeend', row);
                        });

                        hasMoreResults = data.has_more;
                        loadMoreBtn.style.display = hasMoreResults ? 'block' : 'none';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        searchLoading.style.display = 'none';
                        alert('Error searching products. Please try again.');
                    });
            }

            function createProductRow(product, isAssigned) {
                const assignedBadge = isAssigned ? '<span class="badge badge-success ml-2">Already Assigned</span>' : '';
                return `
                    <tr data-product-id="${product.id}">
                        <td>
                            <input type="checkbox" 
                                   name="products[]" 
                                   value="${product.id}" 
                                   class="product-checkbox"
                                   ${isAssigned ? 'disabled' : ''}>
                        </td>
                        <td>${product.name} ${assignedBadge}</td>
                        <td>${product.sku}</td>
                        <td>KES ${parseFloat(product.price).toLocaleString('en-US', {minimumFractionDigits: 2})}</td>
                        <td>
                            <input type="number" 
                                   name="quantity_${product.id}" 
                                   value="1" 
                                   min="1" 
                                   class="form-control form-control-sm"
                                   ${isAssigned ? 'disabled' : ''}>
                        </td>
                    </tr>
                `;
            }

            // Handle form submission
            document.getElementById('products-form').addEventListener('submit', function(e) {
                // Remove disabled attribute from checkboxes before submit
                document.querySelectorAll('input[type="checkbox"]:disabled').forEach(cb => {
                    cb.disabled = false;
                });
            });
        });
    </script>
@endsection
