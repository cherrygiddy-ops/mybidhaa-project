@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="max-width-1200">
        <div class="mb-3">
            <a href="{{ route('school-booklist.schools.index') }}" class="btn btn-secondary">
                <i class="ti ti-arrow-left"></i> Back to Schools
            </a>
            <a href="{{ route('school-booklist.grades.create', $school->id) }}" class="btn btn-primary">
                <i class="ti ti-plus"></i> Add Grade
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Grades for {{ $school->name }}</h4>
            </div>
            <div class="card-body">
                @if($school->grades->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Grade Name</th>
                                    <th>Order</th>
                                    <th>Products Count</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($school->grades as $grade)
                                    <tr>
                                        <td><strong>{{ $grade->name }}</strong></td>
                                        <td>{{ $grade->order }}</td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $grade->products->count() }} books
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('school-booklist.grades.products', [$school->id, $grade->id]) }}" 
                                               class="btn btn-sm btn-info"
                                               title="Add/Remove books for this grade">
                                                <i class="ti ti-book"></i> Manage Books
                                            </a>
                                            <a href="{{ route('school-booklist.grades.edit', [$school->id, $grade->id]) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="ti ti-edit"></i> Edit
                                            </a>
                                            <form action="{{ route('school-booklist.grades.destroy', [$school->id, $grade->id]) }}" 
                                                  method="POST" 
                                                  style="display: inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this grade?')">
                                                    <i class="ti ti-trash"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle"></i> 
                        No grades added yet. 
                        <a href="{{ route('school-booklist.grades.create', $school->id) }}" class="alert-link">
                            Add your first grade
                        </a>.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
