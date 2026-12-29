<?php

namespace App\Http\Middleware;

use App\Models\Cms_config;
use Closure;

class CheckMaintainMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $check = Cms_config::checkMaintainMode();
        if ($check == true){

        }
        return $next($request);
    }
}
