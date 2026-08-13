<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported locales and their metadata.
     */
    public const SUPPORTED_LOCALES = [
        'en' => [
            'name'      => 'English',
            'native'    => 'English',
            'flag'      => '🇺🇸',
            'dir'       => 'ltr',
            'currency'  => 'EGP',
            'country'   => 'EG',
        ],
        'ar' => [
            'name'      => 'Arabic',
            'native'    => 'العربية',
            'flag'      => '🇪🇬',
            'dir'       => 'rtl',
            'currency'  => 'EGP',
            'country'   => 'EG',
        ],
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Determine locale: URL param → session → browser Accept-Language → default
        $locale = $request->query('lang')
            ?? $request->session()->get('locale')
            ?? $this->detectBrowserLocale($request)
            ?? config('app.locale', 'en');

        // Validate locale is supported
        if (!array_key_exists($locale, self::SUPPORTED_LOCALES)) {
            $locale = config('app.locale', 'en');
        }

        // Persist in session
        $request->session()->put('locale', $locale);

        // Apply to Laravel
        App::setLocale($locale);

        // Share locale data with all views
        $localeData = self::SUPPORTED_LOCALES[$locale];
        view()->share('currentLocale', $locale);
        view()->share('currentDirection', $localeData['dir']);
        view()->share('currentLocaleName', $localeData['native']);
        view()->share('currentLocaleFlag', $localeData['flag']);
        view()->share('currentCurrency', $localeData['currency']);
        view()->share('supportedLocales', self::SUPPORTED_LOCALES);

        return $next($request);
    }

    /**
     * Detect browser locale from Accept-Language header.
     */
    private function detectBrowserLocale(Request $request): ?string
    {
        $acceptLanguage = $request->header('Accept-Language', '');
        if (str_contains($acceptLanguage, 'ar')) {
            return 'ar';
        }
        return null;
    }
}
