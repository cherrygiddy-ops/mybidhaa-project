@extends('core/base::layouts.base')

@section('content')
    <div class="max-width-1200">
        <form method="POST" action="{{ route('school-booklist.grades.update', [$school->id, $grade->id]) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Edit Grade: {{ $grade->name }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="control-label required">Grade Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $grade->name) }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label class="control-label">Order</label>
                                <input type="number" name="order" class="form-control" value="{{ old('order', $grade->order) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 right-sidebar">
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-device-floppy"></i> Update Grade
                        </button>
                    </div>

                    <div class="form-group mb-3">
                        <a href="{{ route('school-booklist.grades.index', $school->id) }}" class="btn btn-secondary w-100">
                            <i class="ti ti-arrow-left"></i> Back to Grades
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
