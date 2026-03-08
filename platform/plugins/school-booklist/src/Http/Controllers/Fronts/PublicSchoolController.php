<?php

namespace Botble\SchoolBooklist\Http\Controllers\Fronts;

use Botble\Base\Http\Controllers\BaseController;
use Botble\SchoolBooklist\Models\School;
use Botble\SchoolBooklist\Models\SchoolGrade;
use Botble\Theme\Facades\Theme;

class PublicSchoolController extends BaseController
{
    public function show(string $slug)
    {
        $school = School::where('slug', $slug)
            ->where('status', 'published')
            ->with('grades.products')
            ->firstOrFail();
        
        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            ->add(__('Shop by School'), route('public.index') . 'shop-by-school')
            ->add($school->name);
        
        return Theme::scope('school-grades', compact('school'))->render();
    }

    public function products(string $schoolSlug, string $gradeSlug)
    {
        $school = School::where('slug', $schoolSlug)
            ->where('status', 'published')
            ->firstOrFail();
        
        $grade = SchoolGrade::where('school_id', $school->id)
            ->where('slug', $gradeSlug)
            ->firstOrFail();
        
        // Get products for this grade
        $products = $grade->products()
            ->where('ec_products.status', 'published')
            ->with(['slugable', 'variationInfo', 'productCollections', 'variationProductAttributes'])
            ->paginate(24);
        
        Theme::breadcrumb()
            ->add(__('Home'), route('public.index'))
            ->add(__('Shop by School'), route('public.index') . 'shop-by-school')
            ->add($school->name, url('school/' . $schoolSlug))
            ->add($grade->name);
        
        return Theme::scope('school-products', compact('school', 'grade', 'products'))->render();
    }
}
