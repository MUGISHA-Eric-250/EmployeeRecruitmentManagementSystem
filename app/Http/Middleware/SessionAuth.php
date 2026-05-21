<?php 
namespace App\Http\Middleware; 
use Closure; 
class SessionAuth 
{ 
    public function handle($request, Closure $next) 
    { 
        if (!session()->has('logged_in')) { 
            return redirect()->route('login'); 
        } 
        return $next($request); 
    } 
} 
