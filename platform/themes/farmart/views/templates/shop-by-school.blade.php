@extends(Theme::getThemeNamespace() . '::views.layouts.master')

@section('content')
    @php
        use Botble\SchoolBooklist\Models\School;
        use Botble\Media\Facades\RvMedia;

        // Debug: Check if model exists
        try {
            $schools = School::where('status', 'published')
                ->orderBy('order')
                ->orderBy('name')
                ->get();
            
            $schoolCount = $schools->count();
        } catch (\Exception $e) {
            $schoolCount = 0;
            $schools = collect([]);
            $errorMessage = $e->getMessage();
        }
        
        $search = request()->input('search');
        if ($search && $schools->count() > 0) {
            $schools = $schools->filter(function($school) use ($search) {
                return stripos($school->name, $search) !== false || 
                       stripos($school->location ?? '', $search) !== false;
            });
        }
    @endphp

    <section class="section--shopping-cart section-padding">
        <div class="container">
            <div class="page-header mb-4">
                <h1 class="page-title mb-3">{{ $page->name }}</h1>
                @if($page->description)
                    <p class="text-muted">{{ $page->description }}</p>
                @endif
            </div>

            <!-- Debug Info -->
            <div class="alert alert-info mb-4">
                <strong>Debug Info:</strong><br>
                Total Schools Found: {{ $schoolCount }}<br>
                @if(isset($errorMessage))
                    Error: {{ $errorMessage }}<br>
                @endif
                Search Query: {{ $search ?? 'None' }}
            </div>

            <!-- Search Bar -->
            <div class="row mb-5">
                <div class="col-md-6 mx-auto">
                    <form method="GET" action="">
                        <div class="input-group input-group-lg">
                            <input type="text" name="search" class="form-control" 
                                placeholder="Search for your school..." 
                                value="{{ $search }}">
                            <button class="btn btn-primary" type="submit">
                                <i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if($schools->count() > 0)
                <!-- Schools Grid -->
                <div class="row" style="row-gap: 30px;">
                    @foreach($schools as $school)
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="school-card">
                                <a href="{{ url('school/' . $school->slug) }}" class="school-link">
                                    <div class="school-image">
                                        @if($school->logo)
                                            <img src="{{ RvMedia::getImageUrl($school->logo) }}" 
                                                alt="{{ $school->name }}" 
                                                class="img-fluid">
                                        @else
                                            <div class="school-placeholder">
                                                <i class="fa fa-university"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="school-info">
                                        <h5 class="school-name">{{ $school->name }}</h5>
                                        @if($school->location)
                                            <p class="school-location">
                                                <i class="fa fa-map-marker"></i> {{ $school->location }}
                                            </p>
                                        @endif
                                        @if($school->contact)
                                            <p class="school-contact">
                                                <i class="fa fa-phone"></i> {{ $school->contact }}
                                            </p>
                                        @endif
                                        <div class="school-action">
                                            <span class="btn btn-sm btn-primary">
                                                View Booklists <i class="fa fa-arrow-right"></i>
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fa fa-info-circle"></i> 
                    @if($search)
                        No schools found matching "{{ $search }}". Try a different search term.
                    @else
                        No schools available at the moment. Please check back later.
                    @endif
                </div>
            @endif
        </div>
    </section>

    <style>
    .school-card {
        background: #fff;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }
    .school-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }
    .school-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .school-image {
        height: 200px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        padding: 20px;
    }
    .school-image img {
        max-height: 180px;
        max-width: 100%;
        object-fit: contain;
    }
    .school-placeholder {
        font-size: 80px;
        color: #ccc;
    }
    .school-info {
        padding: 20px;
    }
    .school-name {
        font-size: 18px;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }
    .school-location,
    .school-contact {
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }
    .school-action {
        margin-top: 15px;
    }
    .school-action .btn {
        width: 100%;
    }
    </style>
@endsection
