@php
    Theme::set('pageTitle', $school->name . ' - Select Grade');
@endphp

<div class="container my-5">
    <div class="page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('public.school-booklist.index') }}">Shop by School</a>
                </li>
                <li class="breadcrumb-item active">{{ $school->name }}</li>
            </ol>
        </nav>
        
        <div class="d-flex align-items-center mb-3">
            @if($school->logo)
                <img src="{{ RvMedia::getImageUrl($school->logo) }}" 
                    alt="{{ $school->name }}" 
                    class="me-3" 
                    style="height: 80px; object-fit: contain;">
            @endif
            <div>
                <h1 class="mb-1">{{ $school->name }}</h1>
                @if($school->location)
                    <p class="text-muted mb-0">
                        <i class="ti ti-map-pin"></i> {{ $school->location }}
                    </p>
                @endif
            </div>
        </div>
        
        @if($school->description)
            <p class="text-muted">{{ $school->description }}</p>
        @endif
    </div>

    @if($school->grades->count() > 0)
        <h3 class="mb-4">Select Your Grade</h3>
        <div class="row g-4">
            @foreach($school->grades as $grade)
                <div class="col-md-3 col-sm-6">
                    <a href="{{ route('public.school-booklist.products', [$school->slug, $grade->slug]) }}" 
                        class="text-decoration-none">
                        <div class="card h-100 text-center hover-shadow grade-card">
                            <div class="card-body d-flex flex-column justify-content-center" style="min-height: 150px;">
                                <div class="mb-3">
                                    <i class="ti ti-book" style="font-size: 48px; color: #0d6efd;"></i>
                                </div>
                                <h5 class="card-title mb-2">{{ $grade->name }}</h5>
                                <p class="text-muted small mb-0">
                                    {{ $grade->products->count() }} items
                                </p>
                            </div>
                            <div class="card-footer bg-transparent border-0">
                                <span class="btn btn-sm btn-outline-primary w-100">
                                    View Booklist <i class="ti ti-arrow-right"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning">
            <i class="ti ti-alert-circle"></i> 
            No grades have been set up for this school yet. Please check back later.
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('public.school-booklist.index') }}" class="btn btn-secondary">
            <i class="ti ti-arrow-left"></i> Back to Schools
        </a>
    </div>
</div>

<style>
.grade-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
}
.grade-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.hover-shadow {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
