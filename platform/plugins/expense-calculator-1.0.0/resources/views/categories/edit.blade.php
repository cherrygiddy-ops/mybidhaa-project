@extends('core/base::layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>{{ trans('plugins/expense-calculator::general.edit') }} {{ trans('plugins/expense-calculator::general.categories') }}</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('expense-calculator.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ trans('plugins/expense-calculator::general.name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">{{ trans('plugins/expense-calculator::general.type') }}</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="expense" @if(old('type', $category->type) == 'expense') selected @endif>Expense</option>
                                
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.update') }}</button>
                        <a href="{{ route('expense-calculator.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 