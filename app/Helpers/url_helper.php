<?php

if (!function_exists('base_url')) {
    function base_url($uri = '')
    {
        $config = \Config\Services::config('App');
        $baseURL = $config->baseURL;
        return rtrim($baseURL, '/') . '/' . ltrim($uri, '/');
    }
}

