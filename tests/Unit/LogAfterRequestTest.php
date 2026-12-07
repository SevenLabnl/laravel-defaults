<?php

use Illuminate\Contracts\Http\Kernel as KernelContract;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\Test;
use SevenLab\LaravelDefaults\Http\Middleware\LogAfterRequest;
use SevenLab\LaravelDefaults\LaravelDefaultsServiceProvider;
use SevenLab\LaravelDefaults\Tests\TestCase;

class LogAfterRequestTest extends TestCase
{
    /**
     * @test
     */
    #[Test]
    public function a_request_will_be_logged(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->with('LogAfterRequest', \Mockery::type('array'));

        $request = Request::create('/some-endpoint');
        $middleware = new LogAfterRequest();

        $middleware->handle($request, static fn () => new Response());
        $middleware->terminate($request, new Response());
    }

    /**
     * @test
     */
    #[Test]
    public function excluded_uris_are_not_logged(): void
    {
        Log::shouldReceive('info')->never();

        $request = Request::create('/health');

        (new LogAfterRequest())->terminate($request, new Response());
    }

    /**
     * @test
     */
    #[Test]
    public function the_middleware_is_loaded_by_default(): void
    {
        $this->assertTrue($this->app->make(KernelContract::class)->hasMiddleware(LogAfterRequest::class));
    }

    /**
     * @test
     */
    #[Test]
    public function the_middleware_can_be_disabled_by_config(): void
    {
        config(['laravel-defaults.log_after_request.enabled' => false]);

        $kernel = new Kernel($this->app, $this->app['router']);
        (new LaravelDefaultsServiceProvider($this->app))->boot($kernel);

        $this->assertFalse($kernel->hasMiddleware(LogAfterRequest::class));
    }
}
