<?php

namespace Firefly\Http\Middleware;

use Closure;
use Firefly\Features;
use Firefly\Models\Reaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ConvertReactionRequest
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response|RedirectResponse)  $next
     * @return Response|RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Features::option('reactions', 'convert')) {
            $values = $request->all();

            if (array_key_exists('reaction', $values) && is_string($values['reaction'])) {
                $values['reaction'] = Reaction::encode($values['reaction']);
            }

            $request->replace($values);
        }

        return $next($request);
    }
}
