<?php namespace Matth\EventStack\System\QueueRunner;

use Illuminate\Support\ServiceProvider;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use Matth\EventStack\Bridge\WebSocketBroadcast\Commands\WebsocketBridgeListener;

class QueueRunnerProvider extends ServiceProvider
{
    use UsesRabbitMq;

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Matth\EventStack\System\QueueRunner\Commands\QueueRunner::class
            ]);
        }
    }
}
