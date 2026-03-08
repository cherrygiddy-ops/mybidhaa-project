<div class="form-group mb-3">
    <label for="name" class="text-title-field">{{ trans('plugins/school-booklist::school.name') }} *</label>
    {!! Form::text('name', $school->name ?? null, ['class' => 'form-control', 'id' => 'name', 'placeholder' => trans('plugins/school-booklist::school.name')]) !!}
</div>

<div class="form-group mb-3">
    <label for="slug" class="text-title-field">{{ trans('plugins/school-booklist::school.slug') }}</label>
    {!! Form::text('slug', $school->slug ?? null, ['class' => 'form-control', 'id' => 'slug', 'placeholder' => trans('plugins/school-booklist::school.slug')]) !!}
</div>

<div class="form-group mb-3">
    <label for="location" class="text-title-field">{{ trans('plugins/school-booklist::school.location') }}</label>
    {!! Form::text('location', $school->location ?? null, ['class' => 'form-control', 'id' => 'location', 'placeholder' => trans('plugins/school-booklist::school.location')]) !!}
</div>

<div class="form-group mb-3">
    <label for="contact" class="text-title-field">{{ trans('plugins/school-booklist::school.contact') }}</label>
    {!! Form::text('contact', $school->contact ?? null, ['class' => 'form-control', 'id' => 'contact', 'placeholder' => trans('plugins/school-booklist::school.contact')]) !!}
</div>

<div class="form-group mb-3">
    <label for="description" class="text-title-field">{{ trans('plugins/school-booklist::school.description') }}</label>
    {!! Form::textarea('description', $school->description ?? null, ['class' => 'form-control', 'id' => 'description', 'rows' => 3, 'placeholder' => trans('plugins/school-booklist::school.description')]) !!}
</div>

<div class="form-group mb-3">
    <label for="logo" class="text-title-field">{{ trans('plugins/school-booklist::school.logo') }}</label>
    {!! Form::mediaImage('logo', $school->logo ?? null) !!}
</div>

<div class="form-group mb-3">
    <label for="order" class="text-title-field">{{ trans('plugins/school-booklist::school.order') }}</label>
    {!! Form::number('order', $school->order ?? 0, ['class' => 'form-control', 'id' => 'order', 'min' => 0]) !!}
</div>

<div class="form-group mb-3">
    <label for="status" class="text-title-field">{{ trans('plugins/school-booklist::school.status') }}</label>
    {!! Form::customSelect('status', [
        'published' => trans('core/base::tables.published'),
        'draft' => trans('core/base::tables.draft'),
    ], $school->status ?? 'published') !!}
</div>
