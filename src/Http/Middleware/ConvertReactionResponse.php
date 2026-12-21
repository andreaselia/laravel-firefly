<?php

namespace Firefly\Http\Middleware;

use Closure;
use Firefly\Features;
use Firefly\Models\Reaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ConvertReactionResponse
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response|RedirectResponse)  $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        /**
         * @var Response $response
         */
        $response = $next($request);

        if (Features::option('reactions', 'convert')) {
            $emojis = json_decode($response->getContent());
            $converted = Reaction::convertReactions($emojis);

            $response->setContent($converted);
        }

        return $response;
    }
}
