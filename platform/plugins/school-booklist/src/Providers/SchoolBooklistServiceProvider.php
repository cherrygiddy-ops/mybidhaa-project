<?php

namespace Botble\SchoolBooklist\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class SchoolBooklistServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/school-booklist')
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadMigrations();

        // Load admin routes
        if (file_exists($webRoutes = plugin_path('school-booklist/routes/web.php'))) {
            $this->loadRoutesFrom($webRoutes);
        }

        // Load public routes
        if (file_exists($publicRoutes = plugin_path('school-booklist/routes/public.php'))) {
            Route::middleware('web')->group($publicRoutes);
        }

        DashboardMenu::default()->beforeRetrieving(function () {
            DashboardMenu::make()
                ->registerItem([
                    'id' => 'cms-plugins-school-booklist',
                    'priority' => 100,
                    'parent_id' => 'cms-plugins-ecommerce',
                    'name' => 'School Booklist',
                    'icon' => 'ti ti-school',
                    'url' => route('school-booklist.schools.index'),
                    'permissions' => ['school-booklist.schools.index'],
                ]);
        });
    }
}
