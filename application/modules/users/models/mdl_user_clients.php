<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Mdl_User_Clients extends MY_Model
{
    public $table = 'osssb_user_clients';
    public $primary_key = 'osssb_user_clients.user_client_id';

    public function default_select()
    {
        $this->db->select('osssb_user_clients.*, osssb_users.user_name, osssb_clients.client_name');
    }

    public function default_join()
    {
        $this->db->join('osssb_users', 'osssb_users.user_id = osssb_user_clients.user_id');
        $this->db->join('osssb_clients', 'osssb_clients.client_id = osssb_user_clients.client_id');
    }

    public function default_order_by()
    {
        $this->db->order_by('osssb_clients.client_name');
    }

    public function assigned_to($user_id)
    {
        $this->filter_where('osssb_user_clients.user_id', $user_id);
        return $this;
    }

}
