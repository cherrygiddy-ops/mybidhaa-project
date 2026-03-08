@extends('core/base::layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ trans('plugins/expense-calculator::general.edit') }} {{ trans('plugins/expense-calculator::general.incomes') }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('expense-calculator.incomes.update', $income->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount', $income->amount) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="source" class="form-label">Source</label>
                            <input type="text" class="form-control" id="source" name="source" value="{{ old('source', $income->source) }}">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description">{{ old('description', $income->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $income->date) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.update') }}</button>
                        <a href="{{ route('expense-calculator.incomes.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 