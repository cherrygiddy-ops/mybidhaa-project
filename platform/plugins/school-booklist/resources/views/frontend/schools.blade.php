@php
    Theme::set('pageTitle', __('Shop by School'));
@endphp

<div class="container my-5">
    <div class="page-header mb-4">
        <h1 class="page-title">Shop by School</h1>
        <p class="text-muted">Find your school and browse the official booklist</p>
    </div>

    <!-- Search Bar -->
    <div class="row mb-4">
        <div class="col-md-6 mx-auto">
            <form action="{{ route('public.school-booklist.index') }}" method="GET">
                <div class="input-group input-group-lg">
                    <input type="text" name="search" class="form-control" 
                        placeholder="Search for your school..." 
                        value="{{ $search ?? '' }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="ti ti-search"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($schools->count() > 0)
        <!-- Schools Grid -->
        <div class="row g-4">
            @foreach($schools as $school)
                <div class="col-md-4 col-sm-6">
                    <a href="{{ route('public.school-booklist.show', $school->slug) }}" class="text-decoration-none">
                        <div class="card h-100 hover-shadow school-card">
                            @if($school->logo)
                                <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 200px; background: #f8f9fa;">
                                    <img src="{{ RvMedia::getImageUrl($school->logo) }}" 
                                        alt="{{ $school->name }}" 
                                        class="img-fluid" 
                                        style="max-height: 180px; object-fit: contain;">
                                </div>
                            @else
                                <div class="card-img-top d-flex align-items-center justify-content-center p-4" style="height: 200px; background: #f8f9fa;">
                                    <i class="ti ti-school" style="font-size: 80px; color: #ccc;"></i>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $school->name }}</h5>
                                @if($school->location)
                                    <p class="card-text text-muted mb-1">
                                        <i class="ti ti-map-pin"></i> {{ $school->location }}
                                    </p>
                                @endif
                                @if($school->contact)
                                    <p class="card-text text-muted">
                                        <i class="ti ti-phone"></i> {{ $school->contact }}
                                    </p>
                                @endif
                            </div>
                            <div class="card-footer bg-transparent">
                                <span class="btn btn-sm btn-primary w-100">
                                    View Booklists <i class="ti ti-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {!! $schools->appends(request()->query())->links() !!}
        </div>
    @else
        <div class="alert alert-info text-center">
            <i class="ti ti-info-circle"></i> 
            @if($search)
                No schools found matching "{{ $search }}". Try a different search term.
            @else
                No schools available at the moment.
            @endif
        </div>
    @endif
</div>

<style>
.school-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.school-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.hover-shadow {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
