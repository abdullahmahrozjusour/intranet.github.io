<?php

if (!function_exists('lang')) {
    function lang()
    {
        return session('locale');
    }
}