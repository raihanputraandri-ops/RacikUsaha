<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class CheckRole {
 public function handle(Request $request, Closure $next, string ...$roles) {
  abort_unless($request->user() && $request->user()->role && in_array($request->user()->role->name,$roles,true),403);
  return $next($request);
 }
}
