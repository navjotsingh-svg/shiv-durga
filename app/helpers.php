<?php

if (! function_exists('format_inr')) {
    function format_inr(float|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return '₹0.00';
        }

        $amount = round((float) $amount, 2);
        $formatted = number_format($amount, 2, '.', '');
        [$integer, $decimal] = array_pad(explode('.', $formatted), 2, '00');

        $lastThree = substr($integer, -3);
        $rest = substr($integer, 0, -3);

        if ($rest !== '') {
            $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
            $integer = $rest.','.$lastThree;
        } else {
            $integer = $lastThree;
        }

        return '₹'.$integer.'.'.$decimal;
    }
}

if (! function_exists('per_page_limit')) {
    function per_page_limit(int $default = 20): int
    {
        $perPage = (int) request()->input('per_page', $default);

        return in_array($perPage, [10, 20, 50, 100], true) ? $perPage : $default;
    }
}

if (! function_exists('app_route')) {
    function app_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $path = route($name, $parameters, false);

        if (! $absolute) {
            return $path;
        }

        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return url($path);
        }

        return rtrim(request()->getSchemeAndHttpHost().request()->getBaseUrl(), '/').$path;
    }
}
