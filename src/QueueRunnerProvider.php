<?php namespace Matth\EventStack\System\QueueRunner;

use Illuminate\Support\ServiceProvider;

class QueueRunnerProvider extends ServiceProvider
{
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Matth\EventStack\System\QueueRunner\Commands\QueueRunner::class
            ]);
        }
    }
}
