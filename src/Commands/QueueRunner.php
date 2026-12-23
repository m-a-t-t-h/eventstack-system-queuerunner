<?php namespace Matth\EventStack\System\QueueRunner\Commands;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Matth\EventStack\Common\Services\EventStack;
use Matth\EventStack\Common\Services\RabbitMq\Queue;
use Matth\EventStack\Common\Services\ArtisanListener;
use Matth\EventStack\Common\Exceptions\RuntimeExceeded;
use Matth\EventStack\Common\Exceptions\ShutdownService;
use Matth\EventStack\System\QueueRunner\QueueRunnerGuids;
use Matth\EventStack\Common\Exceptions\InvalidPlacementException;

class QueueRunner extends ArtisanListener
{
    public const SERVICE_GUID = QueueRunnerGuids::SERVICE_GUID;
    public const LOOP_TIMEOUT = 5;

    protected $signature = "eventstack:system:queuerunner {--timeout=20}";
    //
    public string $service_name = "queuerunner";
    //
    public string $hostname;
    public string $stream;
    public Queue  $source;


    public function init()
    {
        $this->listen_timeout = $this->option("timeout");
    }

    private function eventloop()
    {
        print __METHOD__ . "\n";
    }

    public function onMessage(array $headers, mixed $payload, string $hostname) {}

    public function onLoopRestart(): bool
    {
        $job_queue = "default";

        self::printpid("queuerunner running for {$this->listen_timeout}s");

        // ---- There appears to be no way to prevent the queue:work command overriding the already set
        //      signal handlers and intercepting SIGINT/SIGTERM and handling them itself - but because
        //      we're inside the outer loop which does the service placement checks, those are respected
        //      and queuerunner can be killed by command. Just not by Ctrl-C.
        //
        //      @bug So, until I figure this out, Ctrl-C doesn't work to interrupt queuerunner.
        //
        Artisan::call("queue:work", ["--queue" => $job_queue, "--max-time" => $this->listen_timeout]);

        return false;
    }
}
