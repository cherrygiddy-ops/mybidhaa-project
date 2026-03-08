@extends('core/base::layouts.master')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>{{ trans('plugins/expense-calculator::general.expenses') }}</h4>
        <a href="{{ route('expense-calculator.expenses.create') }}" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.add_new') }}</a>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Category</th>
                <th>Currency</th>
                <th>Date</th>
                <th>{{ trans('plugins/expense-calculator::general.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>{{ $expense->id }}</td>
                    <td>{{ $expense->amount }}</td>
                    <td>{{ $expense->category->name ?? '-' }}</td>
                    <td>{{ get_application_currency()->symbol }}</td>
                    <td>{{ $expense->date }}</td>
                    <td>
                        <a href="{{ route('expense-calculator.expenses.edit', $expense->id) }}" class="btn btn-sm btn-info">{{ trans('plugins/expense-calculator::general.edit') }}</a>
                        <form action="{{ route('expense-calculator.expenses.destroy', $expense->id) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">{{ trans('plugins/expense-calculator::general.delete') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No data to display</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection 