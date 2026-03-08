@extends('core/base::layouts.base')

@section('content')
    <div class="max-width-1200">
        <form method="POST" action="{{ route('school-booklist.grades.store', $school->id) }}">
            @csrf
            
            <div class="row">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Add Grade to {{ $school->name }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group mb-3">
                                <label class="control-label required">Grade Name</label>
                                <select name="name" class="form-control" required>
                                    <option value="">-- Select Grade --</option>
                                    @foreach($cbcGrades as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">Based on CBC Curriculum</small>
                            </div>

                            <div class="form-group mb-3">
                                <label class="control-label">Order</label>
                                <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
                                <small class="form-text text-muted">Order for sorting grades</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 right-sidebar">
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-device-floppy"></i> Save Grade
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
