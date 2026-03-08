<?php

namespace Botble\SchoolBooklist\Tables;

use Botble\SchoolBooklist\Models\School;
use Botble\Table\Abstracts\TableAbstract;
use Botble\Table\Actions\DeleteAction;
use Botble\Table\Actions\EditAction;
use Botble\Table\Actions\Action;
use Botble\Table\BulkActions\DeleteBulkAction;
use Botble\Table\Columns\Column;
use Botble\Table\Columns\CreatedAtColumn;
use Botble\Table\Columns\IdColumn;
use Botble\Table\Columns\NameColumn;
use Botble\Table\Columns\StatusColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Query\Builder as QueryBuilder;

class SchoolTable extends TableAbstract
{
    public function setup(): void
    {
        $this
            ->model(School::class)
            ->addActions([
                Action::make('grades')
                    ->route('school-booklist.grades.index')
                    ->icon('ti ti-list')
                    ->label(trans('Manage Grades'))
                    ->color('info'),
                EditAction::make()->route('school-booklist.schools.edit'),
                DeleteAction::make()->route('school-booklist.schools.destroy'),
            ]);
    }

    public function query(): Relation|Builder|QueryBuilder
    {
        $query = $this
            ->getModel()
            ->query()
            ->select([
                'id',
                'name',
                'location',
                'status',
                'created_at',
            ]);

        return $this->applyScopes($query);
    }

    public function columns(): array
    {
        return [
            IdColumn::make(),
            NameColumn::make()->route('school-booklist.schools.edit'),
            Column::make('location')
                ->title(trans('Location'))
                ->alignLeft(),
            StatusColumn::make(),
            CreatedAtColumn::make(),
        ];
    }

    public function buttons(): array
    {
        return $this->addCreateButton(
            route('school-booklist.schools.create'),
            'school-booklist.schools.create'
        );
    }

    public function bulkActions(): array
    {
        return [
            DeleteBulkAction::make()->permission('school-booklist.schools.destroy'),
        ];
    }

    public function getBulkChanges(): array
    {
        return [
            'name' => [
                'title' => trans('core/base::tables.name'),
                'type' => 'text',
                'validate' => 'required|max:120',
            ],
            'status' => [
                'title' => trans('core/base::tables.status'),
                'type' => 'select',
                'choices' => [
                    'published' => trans('core/base::tables.published'),
                    'draft' => trans('core/base::tables.draft'),
                ],
                'validate' => 'required|in:published,draft',
            ],
        ];
    }
}
