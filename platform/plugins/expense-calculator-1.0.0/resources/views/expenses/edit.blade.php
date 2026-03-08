@extends('core/base::layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>{{ trans('plugins/expense-calculator::general.edit') }} {{ trans('plugins/expense-calculator::general.expenses') }}</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('expense-calculator.expenses.update', $expense->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select class="form-control" id="category_id" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @if($expense->category_id == $category->id) selected @endif>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <input type="text" class="form-control" id="payment_method" name="payment_method" value="{{ old('payment_method', $expense->payment_method) }}">
                        </div>
                        <div class="mb-3">
                            <label for="receipt" class="form-label">Receipt</label>
                            <input type="text" class="form-control" id="receipt" name="receipt" value="{{ old('receipt', $expense->receipt) }}">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description">{{ old('description', $expense->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $expense->date) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.update') }}</button>
                        <a href="{{ route('expense-calculator.expenses.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 