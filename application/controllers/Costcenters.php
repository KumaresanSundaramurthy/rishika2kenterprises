<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Costcenters extends MY_Controller {

    public  $pageData     = [];
    protected $pageModuleUID = 121;

    public function __construct() { parent::__construct(); }

    public function index(): void {
        $this->_loadPageTitle($this->pageModuleUID);
        try {
            $this->load->view('settings/costcenters/view', $this->pageData);
        } catch (Exception $e) {
            notifyError('Costcenters::index', $e);
            redirect('dashboard');
        }
    }

    public function report(): void {
        $this->_loadPageTitle($this->pageModuleUID);
        try {
            $rawFrom = $this->input->get('from') ?? '';
            $rawTo   = $this->input->get('to')   ?? '';
            $this->pageData['_initFrom'] = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawFrom) ? $rawFrom : date('Y-01-01');
            $this->pageData['_initTo']   = preg_match('/^\d{4}-\d{2}-\d{2}$/', $rawTo)   ? $rawTo   : date('Y-m-d');
            $this->load->view('settings/costcenters/report', $this->pageData);
        } catch (Exception $e) {
            notifyError('Costcenters::report', $e);
            redirect('costcenters');
        }
    }

}
