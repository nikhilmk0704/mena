<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lib_mysql
{
    public $connection;

    function connect($server, $username, $password)
    {
        if (!$server or !$username) {
            return FALSE;
        }

        if ($connection = @mysqli_connect($server, $username, $password)) {
            return $connection;
        }

        return FALSE;
    }

    function select_db($database, $can_connect = false)
    {
        if (@mysqli_select_db($can_connect, $database)) {
            return TRUE;
        }

        return FALSE;
    }

    function query($sql, $can_connect = false)
    {
        $result = mysqli_query($can_connect, $sql);

        return mysqli_fetch_object($can_connect, $result);
    }

}
