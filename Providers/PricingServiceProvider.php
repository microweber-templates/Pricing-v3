<?php

namespace Templates\Pricing\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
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
