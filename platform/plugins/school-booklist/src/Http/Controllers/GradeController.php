<?php

namespace Botble\SchoolBooklist\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\SchoolBooklist\Models\School;
use Botble\SchoolBooklist\Models\SchoolGrade;
use Botble\Ecommerce\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GradeController extends BaseController
{
    public function index(int $schoolId)
    {
        $school = School::with('grades')->findOrFail($schoolId);

        $this->pageTitle(trans('Grades for :name', ['name' => $school->name]));

        return view('plugins/school-booklist::admin.grades.index', compact('school'));
    }

    public function create(int $schoolId)
    {
        $school = School::findOrFail($schoolId);

        // CBC Curriculum grades
        $cbcGrades = [
            'PP1' => 'Pre-Primary 1',
            'PP2' => 'Pre-Primary 2',
            'Grade 1' => 'Grade 1',
            'Grade 2' => 'Grade 2',
            'Grade 3' => 'Grade 3',
            'Grade 4' => 'Grade 4',
            'Grade 5' => 'Grade 5',
            'Grade 6' => 'Grade 6',
            'Grade 7' => 'Grade 7',
            'Grade 8' => 'Grade 8',
            'Grade 9' => 'Grade 9',
            'Grade 10' => 'Grade 10',
            'Grade 11' => 'Grade 11',
            'Grade 12' => 'Grade 12',
        ];

        $this->pageTitle(trans('Add Grade to :name', ['name' => $school->name]));

        return view('plugins/school-booklist::admin.grades.create', compact('school', 'cbcGrades'));
    }

    public function store(Request $request, int $schoolId)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'order' => 'nullable|integer',
        ]);

        $school = School::findOrFail($schoolId);

        $grade = SchoolGrade::create([
            'school_id' => $schoolId,
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'order' => $request->input('order', 0),
        ]);

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('school-booklist.grades.index', $schoolId))
            ->setMessage(trans('core/base::notices.create_success_message'));
    }

    public function edit(int $schoolId, int $gradeId)
    {
        $school = School::findOrFail($schoolId);
        $grade = SchoolGrade::where('school_id', $schoolId)->findOrFail($gradeId);

        $this->pageTitle(trans('Edit Grade: :name', ['name' => $grade->name]));

        return view('plugins/school-booklist::admin.grades.edit', compact('school', 'grade'));
    }

    public function update(Request $request, int $schoolId, int $gradeId)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'order' => 'nullable|integer',
        ]);

        $grade = SchoolGrade::where('school_id', $schoolId)->findOrFail($gradeId);

        $grade->update([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name')),
            'order' => $request->input('order', 0),
        ]);

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('school-booklist.grades.index', $schoolId))
            ->setMessage(trans('core/base::notices.update_success_message'));
    }

    public function destroy(int $schoolId, int $gradeId)
    {
        $grade = SchoolGrade::where('school_id', $schoolId)->findOrFail($gradeId);
        $grade->delete();

        return $this
            ->httpResponse()
            ->setMessage(trans('core/base::notices.delete_success_message'));
    }

    public function products(int $schoolId, int $gradeId)
    {
        $school = School::findOrFail($schoolId);
        $grade = SchoolGrade::with('products')->where('school_id', $schoolId)->findOrFail($gradeId);

        $this->pageTitle(trans('Manage Products for :grade - :school', [
            'grade' => $grade->name,
            'school' => $school->name
        ]));

        // Don't load all products - just load currently assigned ones
        $assignedProducts = $grade->products;

        return view('plugins/school-booklist::admin.grades.products', compact('school', 'grade', 'assignedProducts'));
    }

    // New method for AJAX product search
    public function searchProducts(Request $request, int $schoolId, int $gradeId)
    {
        $search = $request->input('search', '');
        $page = $request->input('page', 1);
        $perPage = 50; // Load 50 at a time

        $query = Product::where('status', 'published')
            ->select(['id', 'name', 'sku', 'price']);

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')
            ->paginate($perPage, ['*'], 'page', $page);

        // Get assigned product IDs for this grade
        $grade = SchoolGrade::findOrFail($gradeId);
        $assignedProductIds = $grade->products->pluck('id')->toArray();

        return response()->json([
            'products' => $products->items(),
            'has_more' => $products->hasMorePages(),
            'current_page' => $products->currentPage(),
            'total' => $products->total(),
            'assigned_ids' => $assignedProductIds,
        ]);
    }

    public function updateProducts(Request $request, int $schoolId, int $gradeId)
    {
        $grade = SchoolGrade::where('school_id', $schoolId)->findOrFail($gradeId);

        $productIds = $request->input('products', []);

        // Sync products with quantities
        $syncData = [];
        foreach ($productIds as $productId) {
            $syncData[$productId] = [
                'school_id' => $schoolId,
                'quantity' => $request->input('quantity_' . $productId, 1),
            ];
        }

        $grade->products()->sync($syncData);

        return $this
            ->httpResponse()
            ->setPreviousUrl(route('school-booklist.grades.index', $schoolId))
            ->setMessage(trans('Products updated successfully'));
    }
}
