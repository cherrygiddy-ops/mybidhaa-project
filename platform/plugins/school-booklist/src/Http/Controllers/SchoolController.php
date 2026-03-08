<?php

namespace Botble\SchoolBooklist\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\SchoolBooklist\Http\Requests\SchoolRequest;
use Botble\SchoolBooklist\Models\School;
use Botble\SchoolBooklist\Tables\SchoolTable;
use Exception;
use Illuminate\Http\Request;

class SchoolController extends BaseController
{
    public function index(SchoolTable $table)
    {
        page_title()->setTitle(trans('plugins/school-booklist::school.schools'));

        return $table->renderTable();
    }

    public function create()
    {
        page_title()->setTitle(trans('plugins/school-booklist::school.create_school'));

        return view('plugins/school-booklist::admin.schools.create');
    }

    public function store(SchoolRequest $request, BaseHttpResponse $response)
    {
        $school = School::query()->create($request->validated());

        return $response
            ->setPreviousUrl(route('school-booklist.schools.index'))
            ->setNextUrl(route('school-booklist.schools.edit', $school->id))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit($id)
    {
        $school = School::query()->findOrFail($id);

        page_title()->setTitle(trans('plugins/school-booklist::school.edit_school') . ' "' . $school->name . '"');

        return view('plugins/school-booklist::admin.schools.edit', compact('school'));
    }

    public function update($id, SchoolRequest $request, BaseHttpResponse $response)
    {
        $school = School::query()->findOrFail($id);
        $school->update($request->validated());

        return $response
            ->setPreviousUrl(route('school-booklist.schools.index'))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy($id, BaseHttpResponse $response)
    {
        try {
            $school = School::query()->findOrFail($id);
            $school->delete();

            return $response->setMessage(trans('core/base::notices.delete_success_message'));
        } catch (Exception $exception) {
            return $response
                ->setError()
                ->setMessage($exception->getMessage());
        }
    }
}
