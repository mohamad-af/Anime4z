<?php

namespace App\Http\Middleware;

use App\Support\SiteAnalytics;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RecordSiteVisit
{
    public function __construct(private SiteAnalytics $analytics) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response->isSuccessful() || ! $this->analytics->shouldRecordVisit($request)) {
            return $response;
        }

        try {
            $this->analytics->recordPageView($request);
        } catch (Throwable $exception) {
            report($exception);
        }

        return $response;
    }
}
