<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

function pager($base_url, $model, $hidden_sm = false)
{
    $CI = &get_instance();
    $hidden_sm = $hidden_sm ? 'hidden-sm-down' : '';

    $pager = '<div class="btn-group mr-4 '.$hidden_sm.'">';

    if (($previous_page = $CI->$model->previous_offset) >= 0) {
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark" href="' . $base_url . '/0" title="' . lang('first') . '"><i class="zmdi zmdi-skip-previous"></i></a>';
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark" href="' . $base_url . '/' . $CI->$model->previous_offset . '" title="' . lang('prev') . '"><i class="zmdi zmdi-fast-rewind"></i></a>';
    } else {
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark disabled" href="#" title="' . lang('first') . '"><i class="zmdi zmdi-skip-previous"></i></a>';
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark disabled" href="#" title="' . lang('prev') . '"><i class="zmdi zmdi-fast-rewind"></i></a>';
    }

    if (($next_page = $CI->$model->next_offset) <= $CI->$model->last_offset) {
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark" href="' . $base_url . '/' . $CI->$model->next_offset . '" title="' . lang('next') . '"><i class="zmdi zmdi-fast-forward"></i></a>';
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark" href="' . $base_url . '/' . $CI->$model->last_offset . '" title="' . lang('last') . '"><i class="zmdi zmdi-skip-next"></i></a>';
    } else {
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark disabled" href="#" title="' . lang('next') . '"><i class="zmdi zmdi-fast-forward"></i></a>';
        $pager .= '<a data-toggle="tooltip" class="btn btn-dark disabled" href="#" title="' . lang('last') . '"><i class="zmdi zmdi-skip-next"></i></a>';
    }

    $pager .= '</div>';

    return $pager;

}
