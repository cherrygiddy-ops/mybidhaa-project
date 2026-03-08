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
        <h4>{{ trans('plugins/expense-calculator::general.incomes') }}</h4>
        <div>
            <a href="{{ route('expense-calculator.incomes.importForm') }}" class="btn btn-success me-2">Import from Order</a>
            <a href="{{ route('expense-calculator.incomes.create') }}" class="btn btn-primary">{{ trans('plugins/expense-calculator::general.add_new') }}</a>
        </div>
    </div>
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Source</th>
                <th>Currency</th>
                <th>Date</th>
                <th>{{ trans('plugins/expense-calculator::general.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($incomes as $income)
                <tr>
                    <td>{{ $income->id }}</td>
                    <td>{{ $income->amount }}</td>
                    <td>{{ $income->source }}</td>
                    <td>{{ get_application_currency()->symbol }}</td>
                    <td>{{ $income->date }}</td>
                    <td>
                        <a href="{{ route('expense-calculator.incomes.edit', $income->id) }}" class="btn btn-sm btn-info">{{ trans('plugins/expense-calculator::general.edit') }}</a>
                        <form action="{{ route('expense-calculator.incomes.destroy', $income->id) }}" method="POST" style="display:inline-block">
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