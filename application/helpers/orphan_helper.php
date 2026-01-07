<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

function delete_orphans()
{
    $CI =& get_instance();

    $queries = array(
        'DELETE FROM osssb_invoices WHERE client_id NOT IN (SELECT client_id FROM osssb_clients)',
        'DELETE FROM osssb_quotes WHERE client_id NOT IN (SELECT client_id FROM osssb_clients)',
        'DELETE FROM osssb_invoice_amounts WHERE invoice_id NOT IN (SELECT invoice_id FROM osssb_invoices)',
        'DELETE FROM osssb_quote_amounts WHERE quote_id NOT IN (SELECT quote_id FROM osssb_quotes)',
        'DELETE FROM osssb_payments WHERE invoice_id NOT IN (SELECT invoice_id FROM osssb_invoices)',
        'DELETE FROM osssb_client_custom WHERE client_id NOT IN (SELECT client_id FROM osssb_clients)',
        'DELETE FROM osssb_invoice_custom WHERE invoice_id NOT IN (SELECT invoice_id FROM osssb_invoices)',
        'DELETE FROM osssb_user_custom WHERE user_id NOT IN (SELECT user_id FROM osssb_users)',
        'DELETE FROM osssb_payment_custom WHERE payment_id NOT IN (SELECT payment_id FROM osssb_payments)',
        'DELETE FROM osssb_quote_custom WHERE quote_id NOT IN (SELECT quote_id FROM osssb_quotes)',
        'DELETE FROM osssb_invoice_items WHERE invoice_id NOT IN (SELECT invoice_id FROM osssb_invoices)',
        'DELETE FROM osssb_invoice_item_amounts WHERE item_id NOT IN (SELECT item_id FROM osssb_invoice_items)',
        'DELETE FROM osssb_quote_items WHERE quote_id NOT IN (SELECT quote_id FROM osssb_quotes)',
        'DELETE FROM osssb_quote_item_amounts WHERE item_id NOT IN (SELECT item_id FROM osssb_quote_items)',
        'DELETE FROM osssb_client_notes WHERE client_id NOT IN (SELECT client_id FROM osssb_clients)'
    );

    foreach ($queries as $query) {
        $CI->db->query($query);
    }
}

?>