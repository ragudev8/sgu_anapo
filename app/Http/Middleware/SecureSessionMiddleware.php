<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SecureSessionMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Verificar cambios de IP si está configurado
        if (config('session_security.check_ip_changes', true)) {
            $this->checkIpChanges($request);
        }

        // Verificar cambios de User Agent si está configurado
        if (config('session_security.check_user_agent_changes', true)) {
            $this->checkUserAgentChanges($request);
        }

        // Regenerar ID de sesión periódicamente
        if ($this->shouldRegenerateSessionId($request)) {
            $request->session()->regenerate();
        }

        $response = $next($request);

        // Configurar cookies seguras
        if (config('session_security.secure_cookies', true)) {
            $this->setSecureCookieHeaders($response);
        }

        return $response;
    }

    private function checkIpChanges(Request $request)
    {
        if ($request->session()->has('last_ip')) {
            $lastIp = $request->session()->get('last_ip');
            $currentIp = $request->ip();
            
            if ($lastIp !== $currentIp) {
                Log::warning('Session IP change detected', [
                    'user_id' => auth()->id(),
                    'old_ip' => $lastIp,
                    'new_ip' => $currentIp,
                    'session_id' => $request->session()->getId()
                ]);
                
                // Opcionalmente, invalidar sesión en cambio de IP sospechoso
                // $request->session()->invalidate();
            }
        }
        
        $request->session()->put('last_ip', $request->ip());
    }

    private function checkUserAgentChanges(Request $request)
    {
        if ($request->session()->has('last_user_agent')) {
            $lastUserAgent = $request->session()->get('last_user_agent');
            $currentUserAgent = $request->userAgent();
            
            if ($lastUserAgent !== $currentUserAgent) {
                Log::warning('Session User Agent change detected', [
                    'user_id' => auth()->id(),
                    'session_id' => $request->session()->getId()
                ]);
            }
        }
        
        $request->session()->put('last_user_agent', $request->userAgent());
    }

    private function shouldRegenerateSessionId(Request $request)
    {
        if (!$request->session()->has('last_regenerated')) {
            $request->session()->put('last_regenerated', now());
            return true;
        }

        $lastRegenerated = $request->session()->get('last_regenerated');
        $minutesSinceRegeneration = now()->diffInMinutes($lastRegenerated);
        
        // Regenerar cada 15 minutos
        if ($minutesSinceRegeneration >= 15) {
            $request->session()->put('last_regenerated', now());
            return true;
        }

        return false;
    }

    private function setSecureCookieHeaders($response)
    {
        $cookieName = config('session.cookie');
        
        if ($response->headers->getCookies()) {
            foreach ($response->headers->getCookies() as $cookie) {
                if ($cookie->getName() === $cookieName) {
                    $response->headers->setCookie(
                        cookie(
                            $cookie->getName(),
                            $cookie->getValue(),
                            $cookie->getExpiresTime(),
                            $cookie->getPath(),
                            $cookie->getDomain(),
                            config('session_security.secure_cookies', true), // Secure
                            config('session_security.http_only', true), // HttpOnly
                            false, // Raw
                            config('session_security.same_site', 'strict') // SameSite
                        )
                    );
                }
            }
        }
    }
}