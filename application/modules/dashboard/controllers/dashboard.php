<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function index()
    {
        $this->load->model('invoices/mdl_invoice_amounts');
        $this->load->model('quotes/mdl_quote_amounts');
        $this->load->model('invoices/mdl_invoices');
        $this->load->model('quotes/mdl_quotes');

        $quote_overview_period = $this->mdl_settings->setting('quote_overview_period');
        $invoice_overview_period = $this->mdl_settings->setting('invoice_overview_period');

        $invoice_status_totals = $this->mdl_invoice_amounts->get_status_totals($invoice_overview_period);
        $overdue_invoices = $this->mdl_invoices->is_overdue(NULL)->limit(10)->get()->result();
        $invoice_statuses = $this->mdl_invoices->statuses();

        $quote_status_totals = $this->mdl_quote_amounts->get_status_totals($quote_overview_period);
        $quote_statuses = $this->mdl_quotes->statuses();

        $chart_quote_amount = $chart_quote_total = [];
        foreach($quote_status_totals as $quote_status_total){
            $chart_quote_amount[$quote_status_total['label']] = (double) $quote_status_total['sum_total'];
            $chart_quote_total[$quote_status_total['label']] = (double) $quote_status_total['num_total'];
        }

        $chart_invoice_amount = $chart_invoice_total = [];
        foreach($invoice_status_totals as $invoice_status_total){
            $chart_invoice_amount[$invoice_status_total['label']] = (double) $invoice_status_total['sum_total'];
            $chart_invoice_total[$invoice_status_total['label']] = (double) $invoice_status_total['num_total'];
        }

        $data = [
            'invoice_status_totals' => $invoice_status_totals,
            'quote_status_totals' => $quote_status_totals,
            'invoice_status_period' => str_replace('-', '_', $invoice_overview_period),
            'quote_status_period' => str_replace('-', '_', $quote_overview_period),
            'invoices' => $this->mdl_invoices->limit(10)->get()->result(),
            'quotes' => $this->mdl_quotes->limit(10)->get()->result(),
            'invoice_statuses' => $invoice_statuses,
            'quote_statuses' => $quote_statuses,
            'overdue_invoices' => $overdue_invoices,

            'chart_quote_amount' => $chart_quote_amount,
            'chart_quote_total' => $chart_quote_total,
            'chart_invoice_amount' => $chart_invoice_amount,
            'chart_invoice_total' => $chart_invoice_total,
        ];

        // Top Widgets ////
        $invoice_totals = $this->mdl_invoice_amounts->get_status_totals('this-year');
        $quote_totals = $this->mdl_quote_amounts->get_status_totals('this-year');

        $data['invoice_totals'] = $data['quote_totals'] = $data['overdue_invoice_totals'] = [];
        $data['overdue_invoice_totals']['total'] = 0;
        foreach($invoice_totals as $invoice_total){
            $data['invoice_totals']['total'] += $invoice_total['num_total'];
            $data['invoice_totals']['amount'] += $invoice_total['sum_total'];
        }
        foreach($quote_totals as $quote_total){
            $data['quote_totals']['total'] += $quote_total['num_total'];
            $data['quote_totals']['amount'] += $quote_total['sum_total'];
        }

        $start_date = date('Y-01-01');
        $end_date = date('Y-12-31');
        $total_overdue_invoices = $this->mdl_invoices->is_overdue(NULL)->where("invoice_date_created BETWEEN '".$start_date."' AND '".$end_date."'")->get()->result_array();
        foreach($total_overdue_invoices as $overdue_invoice){
            $data['overdue_invoice_totals']['total']++;
            $data['overdue_invoice_totals']['amount'] += $overdue_invoice['invoice_total'];
        }

        $data['total_clients'] = $this->db->select("COUNT(client_id) as total")->where("client_date_created BETWEEN '".$start_date."' AND '".$end_date."'")->get("osssb_clients")->row_array()['total'];

        $this->layout->set($data);

        $this->layout->buffer('content', 'dashboard/index');
        $this->layout->render();
    }

}
