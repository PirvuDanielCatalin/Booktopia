<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Stat;

class CountPeople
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
        $ip = $request->ip(); // Current visitor's IP
        $visitor = Stat::where('value', $ip)->first(); // Look up whether this visitor already exists in the database
        if ($visitor == null) { // If not found, store the visitor
            $stat = new Stat();
            $stat->name = 'Visitor';
            $stat->value = $ip;
            $stat->save();
        }

        $visits = Stat::where('name', 'visits')->first(); // Read the total number of visits
        $visits->value = $visits->value + 1;
        $visits->save(); // Increment the total and persist it to the database

        return $next($request);
    }
}
