<?php

namespace Wit3\FilamentRelationNavigator\Tests\Fixtures\Http;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The route middleware of the nested PostResource: the tests switch it to deny.
 */
class NestedPostsMiddleware
{
    public static bool $deny = false;

    public function handle(Request $request, Closure $next): Response
    {
        abort_if(static::$deny, 403);

        return $next($request);
    }
}
