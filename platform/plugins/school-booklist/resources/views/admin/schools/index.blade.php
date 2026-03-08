@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    {!! $table->renderTable() !!}
@endsection
