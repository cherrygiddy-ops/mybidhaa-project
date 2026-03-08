@extends(BaseHelper::getAdminMasterLayoutTemplate())

@section('content')
    <div class="max-width-1200">
        <div class="flexbox-annotated-section">
            <div class="flexbox-annotated-section-annotation">
                <div class="annotated-section-title pd-all-20">
                    <h2>{{ trans('plugins/school-booklist::school.edit_school') }}</h2>
                </div>
                <div class="annotated-section-description pd-all-20 p-none-t">
                    <p class="color-note">{{ trans('plugins/school-booklist::school.edit_school_description') }}</p>
                </div>
            </div>

            <div class="flexbox-annotated-section-content">
                <div class="wrapper-content pd-all-20">
                    {!! Form::open(['route' => ['school-booklist.schools.update', $school->id], 'method' => 'PUT', 'files' => true]) !!}
                        @include('plugins/school-booklist::admin.schools.form')
                        <div class="form-actions">
                            <button type="submit" name="submit" value="save" class="btn btn-primary">
                                {{ trans('core/base::forms.save') }}
                            </button>
                            <button type="submit" name="submit" value="apply" class="btn btn-secondary">
                                {{ trans('core/base::forms.save_and_continue') }}
                            </button>
                            <a href="{{ route('school-booklist.schools.index') }}" class="btn btn-secondary">
                                {{ trans('core/base::forms.cancel') }}
                            </a>
                        </div>
                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
@stop
