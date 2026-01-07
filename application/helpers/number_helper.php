<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

function format_currency($amount)
{
    global $CI;
    $currency_symbol = $CI->mdl_settings->setting('currency_symbol');
    $currency_symbol_placement = $CI->mdl_settings->setting('currency_symbol_placement');
    $thousands_separator = format_thousands_separator($CI->mdl_settings->setting('thousands_separator'));
    $decimal_point = $CI->mdl_settings->setting('decimal_point');

    if ($currency_symbol_placement == 'before') {
        return $currency_symbol . number_format($amount, ($decimal_point) ? 2 : 0, $decimal_point, $thousands_separator);
    } elseif ($currency_symbol_placement == 'afterspace') {
        return number_format($amount, ($decimal_point) ? 2 : 0, $decimal_point, $thousands_separator) . "&nbsp;" . $currency_symbol;
    } else {
        return number_format($amount, ($decimal_point) ? 2 : 0, $decimal_point, $thousands_separator) . $currency_symbol;
    }
}

function format_amount($amount = NULL)
{
    if ($amount) {
        global $CI;
        $thousands_separator = format_thousands_separator($CI->mdl_settings->setting('thousands_separator'));
        $decimal_point = $CI->mdl_settings->setting('decimal_point');

        return number_format($amount, ($decimal_point) ? 2 : 0, $decimal_point, $thousands_separator);
    }
    return NULL;
}

function standardize_amount($amount)
{
    global $CI;
    $thousands_separator = format_thousands_separator($CI->mdl_settings->setting('thousands_separator'));
    $decimal_point = $CI->mdl_settings->setting('decimal_point');

    $amount = str_replace($thousands_separator, '', $amount);
    $amount = str_replace($decimal_point, '.', $amount);

    return $amount;
}

function format_thousands_separator($thousands_separator) {
    if (preg_match("/\\s+/",$thousands_separator)) $thousands_separator = "&nbsp;";
    return $thousands_separator;     
}

function shortNumber($num, $currency = false){
    if ($num > 1000000000000) {
        $num = round($num / 1000000000000, 1) . 'T';
    } elseif ($num > 1000000000) {
        $num = round($num / 1000000000, 1) . 'B';
    } elseif ($num > 1000000) {
        $num = round($num / 1000000, 1) . 'M';
    } elseif ($num > 1000) {
        $num = round($num / 1000, 1) . 'K';
    } else {
        $num = round($num);
    }

    if($currency){
        global $CI;
        $currency_symbol = $CI->mdl_settings->setting('currency_symbol');
        $currency_symbol_placement = $CI->mdl_settings->setting('currency_symbol_placement');
        $thousands_separator = format_thousands_separator($CI->mdl_settings->setting('thousands_separator'));
        $decimal_point = $CI->mdl_settings->setting('decimal_point');

        if ($currency_symbol_placement == 'before') {
            return $currency_symbol . $num;
        } elseif ($currency_symbol_placement == 'afterspace') {
            return $num . "&nbsp;" . $currency_symbol;
        } else {
            return $num . $currency_symbol;
        }
    }

    return $num;
}
