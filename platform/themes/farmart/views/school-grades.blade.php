@php
use Botble\Media\Facades\RvMedia;
Theme::set('pageTitle', $school->name . ' - Select Grade');
@endphp

<section class="section--shopping-cart section-padding">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ url('/shop-by-school') }}">Shop by School</a>
                </li>
                <li class="breadcrumb-item active">{{ $school->name }}</li>
            </ol>
        </nav>
        
        <div class="school-header mb-4">
            <div class="row align-items-center">
                @if($school->logo)
                    <div class="col-md-2">
                        <img src="{{ RvMedia::getImageUrl($school->logo) }}" 
                            alt="{{ $school->name }}" 
                            class="img-fluid"
                            style="max-height: 100px;">
                    </div>
                @endif
                <div class="col-md-10">
                    <h1 class="mb-2">{{ $school->name }}</h1>
                    @if($school->location)
                        <p class="text-muted mb-1">
                            <i class="fa fa-map-marker"></i> {{ $school->location }}
                        </p>
                    @endif
                    @if($school->description)
                        <p class="text-muted">{{ $school->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        @if($school->grades->count() > 0)
            <h3 class="mb-4">Select Your Grade</h3>
            <div class="row" style="row-gap: 30px;">
                @foreach($school->grades as $grade)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="{{ url('school/' . $school->slug . '/' . $grade->slug) }}" class="grade-card-link">
                            <div class="grade-card text-center">
                                <div class="grade-icon">
                                    <i class="fa fa-book"></i>
                                </div>
                                <h5 class="grade-name">{{ $grade->name }}</h5>
                                <p class="grade-count">{{ $grade->products->count() }} items</p>
                                <div class="grade-action">
                                    <span class="btn btn-sm btn-outline-primary">
                                        View Booklist <i class="fa fa-arrow-right"></i>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-warning">
                <i class="fa fa-exclamation-triangle"></i> 
                No grades have been set up for this school yet. Please check back later.
            </div>
        @endif

        <div class="mt-4">
            <a href="{{ url('/shop-by-school') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Back to Schools
            </a>
        </div>
    </div>
</section>

<style>
.grade-card {
    background: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    padding: 30px 20px;
    transition: all 0.3s ease;
    min-height: 200px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.grade-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    border-color: #007bff;
}
.grade-card-link {
    text-decoration: none;
    color: inherit;
}
.grade-icon {
    font-size: 48px;
    color: #007bff;
    margin-bottom: 15px;
}
.grade-name {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 10px;
    color: #333;
}
.grade-count {
    color: #666;
    margin-bottom: 15px;
}
</style>
