<?php

if (!function_exists('orientate')) {
    /**
     * Orientate an image based on EXIF data.
     *
     * @param \Intervention\Image\Image $image
     * @param int $orientation
     * @return \Intervention\Image\Image
     */
    function orientate($image, $orientation)
    {
        switch ($orientation) {
            case 2:
                return $image->flip();
            case 3:
                return $image->rotate(180);
            case 4:
                return $image->rotate(180)->flip();
            case 5:
                return $image->rotate(270)->flip();
            case 6:
                return $image->rotate(270);
            case 7:
                return $image->rotate(90)->flip();
            case 8:
                return $image->rotate(90);
            default:
                return $image;
        }
    }
}

if (!function_exists('formatDate')) {
    /**
     * Format a date.
     *
     * @param string $date
     * @param string $format
     * @return string
     */
    function formatDate($date, $format = 'Y-m-d')
    {
        return date($format, strtotime($date));
    }
}

if (!function_exists('formatCurrency')) {
    /**
     * Format a number as currency.
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    function formatCurrency($amount, $currency = 'USD')
    {
        return number_format($amount, 2);
    }
}

if (!function_exists('getSettings')) {
    /**
     * Get settings from the database.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function getSettings($key, $default = null)
    {
        $setting = \App\Models\Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('setting_by_key')) {
    /**
     * Get setting by key from the database.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function setting_by_key($key, $default = null)
    {
        $setting = \App\Models\Setting::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}

if (!function_exists('getSlider')) {
    /**
     * Get all active sliders.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getSlider()
    {
        return \App\Models\Slider::where('status', 1)->get();
    }
}