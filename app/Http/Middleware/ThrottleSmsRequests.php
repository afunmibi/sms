<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThrottleSmsRequests
{
    protected int $maxAttempts;
    protected int $decayMinutes;

    public function __construct()
    {
        $this->maxAttempts = config('sms.rate_limit.max_per_minute', 60);
        $this->decayMinutes = 1;
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'sms_rate_limit:' . $request->user()?->id ?? $request->ip();

        if ($this->tooManyAttempts($key)) {
            return response()->json([
                'error' => 'Rate limit exceeded. Please try again later.',
                'retry_after' => $this->getRetryAfter($key),
            ], 429);
        }

        $this->hit($key);

        return $next($request);
    }

    /**
     * Determine if the user has too many failed login attempts.
     */
    protected function tooManyAttempts(string $key): bool
    {
        return $this->getAttempts($key) >= $this->maxAttempts;
    }

    /**
     * Get the number of attempts for the given key.
     */
    protected function getAttempts(string $key): int
    {
        return (int) \Illuminate\Support\Facades\Redis::get($key) ?? 0;
    }

    /**
     * Increment the counter for a given key.
     */
    protected function hit(string $key): void
    {
        \Illuminate\Support\Facades\Redis::incr($key);
        \Illuminate\Support\Facades\Redis::expire($key, $this->decayMinutes * 60);
    }

    /**
     * Get the number of seconds until the key is accessible again.
     */
    protected function getRetryAfter(string $key): int
    {
        return \Illuminate\Support\Facades\Redis::ttl($key);
    }
}
