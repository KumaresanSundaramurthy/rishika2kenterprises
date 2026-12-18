<?php defined('BASEPATH') or exit('No direct script access allowed');

class Notifications extends MY_Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index(): void {

        $this->pageData['pageTitle']       = 'Notifications';
        $this->pageData['pageIcon']        = 'ph ph-bell';
        $this->pageData['pageIconBg']      = '#eef2ff';
        $this->pageData['pageIconColor']   = '#696cff';
        $this->pageData['pageDescription'] = 'Manage and view system notifications, alerts, and important updates across the application.';

        $isSuperAdmin = ($this->pageData['JwtData']->User->RoleName ?? '') === 'Super Admin';
        $this->pageData['IsSuperAdmin'] = $isSuperAdmin;

        if ($isSuperAdmin) {
            $orgUsers = $this->_requireCache($this->redisservice->orgKey('org-users'));
            $this->pageData['OrgUsers'] = is_array($orgUsers) ? $orgUsers : [];
        } else {
            $this->pageData['OrgUsers'] = [];
        }

        $this->load->view('common/header',          $this->pageData);
        $this->load->view('notifications/view',     $this->pageData);
        $this->load->view('common/footer');
        $this->load->view('notifications/view_script');

    }
    
}