@extends('core/base::layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>{{ trans('plugins/expense-calculator::general.add_new') }} {{ trans('plugins/expense-calculator::general.categories') }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('expense-calculator.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">{{ trans('plugins/expense-calculator::general.name') }}</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">{{ trans('plugins/expense-calculator::general.type') }}</label>
                            <select class="form-control" id="type" name="type" required>
                                <option value="expense">Expense</option>
                                
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.save') }}</button>
                        <a href="{{ route('expense-calculator.categories.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 