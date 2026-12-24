<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Dataimport extends MY_Controller {

    protected $pageModuleUID = 42;

    private const ALLOWED_MODULES = ['customers', 'vendors', 'products'];

    public function __construct() {
        parent::__construct();
    }

    // ── Page load ────────────────────────────────────────────────────────────
    public function index(): void {
        if (!$this->_loadPageTitle($this->pageModuleUID)) {
            $this->load->view('common/module_error', $this->pageData);
            return;
        }

        $initModule = trim($this->input->get('module') ?: '');
        $this->pageData['InitModule'] = in_array($initModule, self::ALLOWED_MODULES, true) ? $initModule : '';

        $this->load->view('common/header',                   $this->pageData);
        $this->load->view('settings/dataimport/view',        $this->pageData);
        $this->load->view('common/footer');
        $this->load->view('settings/dataimport/view_script');
    }

    // ── Import history page ───────────────────────────────────────────────────
    public function history(): void {
        if (!$this->_loadPageTitle($this->pageModuleUID)) {
            $this->load->view('common/module_error', $this->pageData);
            return;
        }
        $this->pageData['pageBackUrl'] = site_url('settings/dataimport');

        $this->load->view('common/header',                      $this->pageData);
        $this->load->view('settings/dataimport/history',        $this->pageData);
        $this->load->view('common/footer');
        $this->load->view('settings/dataimport/history_script');
    }

    // ── Download sample CSV template ─────────────────────────────────────────
    public function download_template(string $module = ''): void {
        $templates = [
            'customers' => [
                'filename' => 'customers_import_template.csv',
                'headers'  => ['CustomerName', 'Mobile', 'Email', 'GSTIN', 'BillingAddress', 'City', 'State', 'Pincode', 'CustomerType', 'OpeningBalance', 'OpeningBalanceType'],
                'sample'   => ['Ravi Kumar', '9876543210', 'ravi@example.com', '33AAAAA1234A1Z5', '10 Main St', 'Chennai', 'Tamil Nadu', '600001', 'Regular', '5000', 'Debit'],
            ],
            'vendors' => [
                'filename' => 'vendors_import_template.csv',
                'headers'  => ['VendorName', 'Mobile', 'Email', 'GSTIN', 'BillingAddress', 'City', 'State', 'Pincode', 'OpeningBalance', 'OpeningBalanceType'],
                'sample'   => ['ABC Traders', '9123456780', 'abc@example.com', '29BBBBB5678B1Z3', '5 Market Rd', 'Bangalore', 'Karnataka', '560001', '10000', 'Credit'],
            ],
            'products' => [
                'filename' => 'products_import_template.csv',
                'headers'  => ['ProductName', 'SKU', 'Category', 'Brand', 'Unit', 'HSNCode', 'TaxRate', 'PurchasePrice', 'SellingPrice', 'OpeningStock'],
                'sample'   => ['Blue Pen', 'PEN-001', 'Stationery', 'Pilot', 'Box', '9608', '12', '5.00', '10.00', '100'],
            ],
        ];

        if (!isset($templates[$module])) { show_404(); }

        $t = $templates[$module];
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $t['filename'] . '"');
        $out = fopen('php://output', 'w');
        fputcsv($out, $t['headers']);
        fputcsv($out, $t['sample']);
        fclose($out);
        exit;
    }

}
