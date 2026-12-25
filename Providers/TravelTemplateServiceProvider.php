<?php

namespace Templates\Travel\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TravelTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Travel';

    protected string $moduleNameLower = 'travel';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
