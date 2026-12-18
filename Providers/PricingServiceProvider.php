<?php

namespace Templates\Pricing\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class PricingServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Pricing';

    protected string $moduleNameLower = 'pricing';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {
        View::composer('templates.base::layouts.master', function ($view) {
            $name = '';
            try {
                if (function_exists('template_name')) {
                    $name = strtolower((string) template_name());
                }
            } catch (\Throwable $e) {
                $name = '';
            }
            if ($name === 'pricing') {
                $view->with('disable_header', true);
                $view->with('disable_footer', true);
            }
        });
    }


    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();

    }

}
