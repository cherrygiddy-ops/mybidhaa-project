<?php

namespace Botble\ExpenseCalculator\Providers;

use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Base\Facades\DashboardMenu;

class ExpenseCalculatorServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        // Bind interfaces to implementations here if needed
    }

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/expense-calculator')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadRoutes()
            ->loadMigrations()
            ->publishAssets();

        DashboardMenu::default()->beforeRetrieving(function () {
            DashboardMenu::make()
                ->registerItem(
                    \Botble\Base\Supports\DashboardMenuItem::make()
                        ->id('cms-plugins-expense-calculator')
                        ->priority(5)
                        ->name('plugins/expense-calculator::general.menu')
                        ->icon('ti ti-calculator')
                )
                ->registerItem(
                    \Botble\Base\Supports\DashboardMenuItem::make()
                        ->id('cms-plugins-expense-calculator-dashboard')
                        ->priority(1)
                        ->parentId('cms-plugins-expense-calculator')
                        ->name('plugins/expense-calculator::general.dashboard')
                        ->icon('ti ti-home')
                        ->route('expense-calculator.dashboard')
                        ->permission('expense-calculator.index')
                )
                ->registerItem(
                    \Botble\Base\Supports\DashboardMenuItem::make()
                        ->id('cms-plugins-expense-calculator-expenses')
                        ->priority(2)
                        ->parentId('cms-plugins-expense-calculator')
                        ->name('plugins/expense-calculator::general.expenses')
                        ->icon('ti ti-wallet')
                        ->route('expense-calculator.expenses.index')
                        ->permission('expense-calculator.expenses')
                )
                ->registerItem(
                    \Botble\Base\Supports\DashboardMenuItem::make()
                        ->id('cms-plugins-expense-calculator-categories')
                        ->priority(3)
                        ->parentId('cms-plugins-expense-calculator')
                        ->name('plugins/expense-calculator::general.categories')
                        ->icon('ti ti-list')
                        ->route('expense-calculator.categories.index')
                        ->permission('expense-calculator.categories')
                )
                ->registerItem(
                    \Botble\Base\Supports\DashboardMenuItem::make()
                        ->id('cms-plugins-expense-calculator-incomes')
                        ->priority(4)
                        ->parentId('cms-plugins-expense-calculator')
                        ->name('plugins/expense-calculator::general.incomes')
                        ->icon('ti ti-cash')
                        ->route('expense-calculator.incomes.index')
                        ->permission('expense-calculator.incomes')
                );
        });
    }
} 