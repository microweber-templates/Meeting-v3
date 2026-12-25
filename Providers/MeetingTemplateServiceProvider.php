<?php

namespace Templates\Meeting\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class MeetingTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Meeting';

    protected string $moduleNameLower = 'meeting';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
