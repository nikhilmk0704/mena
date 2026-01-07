<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/*
 * smartBilling
 * 
 * A free and open source web based invoicing system
 *
 * @package		smartBilling
 * @author		Kovah (www.kovah.de)
 * @copyright	Copyright (c) 2012 - 2015 smartBilling.com
 * @license		https://smartillinge.com/license.txt
 * @link		https://smartillinge.com
 * 
 */

class Crypt
{
    public function salt()
    {
        return substr(sha1(mt_rand()), 0, 22);
    }

    public function generate_password($password, $salt)
    {
        return crypt($password, '$2a$10$' . $salt);
    }

    public function check_password($hash, $password)
    {
        $new_hash = crypt($password, $hash);

        return ($hash == $new_hash);
    }

}
