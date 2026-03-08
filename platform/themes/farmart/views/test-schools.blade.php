@extends(Theme::getThemeNamespace() . '::views.layouts.master')

@section('content')
    <div class="container mt-5">
        <h1>Test Schools Page</h1>
        <p>If you can see this, the template system is working.</p>
        
        @php
            use Botble\SchoolBooklist\Models\School;
            $testSchools = School::where('status', 'published')->get();
        @endphp
        
        <div class="alert alert-info">
            Schools Count: {{ $testSchools->count() }}
        </div>
        
        @foreach($testSchools as $school)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $school->name }}</h5>
                    <p class="card-text">{{ $school->location }}</p>
                    <a href="{{ url('school/' . $school->slug) }}" class="btn btn-primary">View Grades</a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
