<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {

    public $pageData = array();
    protected $pageModuleUID = 15;

    public function __construct() {
        parent::__construct();
    }

    public function index(): void {

        if (!$this->_loadPageTitle($this->pageModuleUID)) {
            $this->load->view('common/module_error', $this->pageData);
            return;
        }

        $this->pageData['userInfo']       = null;
        $this->pageData['userFullData']   = null;
        $this->pageData['userAttachments'] = [];
        $this->pageData['DepartmentsList'] = [];
        $this->pageData['DesignationsList'] = [];
        $this->pageData['OrgUsersList']    = [];
        $this->pageData['bankDetails']     = null;

        try {

            $userUID  = (int) $this->pageData['JwtData']->User->UserUID;
            $orgUID   = (int) $this->pageData['JwtData']->Org->OrgUID;
            $resp = services_get(
                'api/profile/getProfileDetails?orgId=' . $orgUID . '&userId=' . $userUID,
                withJwt: true
            );

            if ($resp && !$resp->Error) {
                $this->pageData['userInfo']         = $resp->userInfo        ?? null;
                $this->pageData['userFullData']     = $resp->userFullData    ?? null;
                $this->pageData['userAttachments']  = $resp->userAttachments ?? [];
                $this->pageData['DepartmentsList']  = $resp->DepartmentsList ?? [];
                $this->pageData['DesignationsList'] = $resp->DesignationsList ?? [];
                $this->pageData['OrgUsersList']     = $resp->OrgUsersList    ?? [];
                $this->pageData['bankDetails']      = $resp->bankDetails     ?? null;
            }

            $this->load->view('profile/view', $this->pageData);

        } catch (Exception $e) {
            $this->notifyError('Profile::index', $e);
            $this->load->view('profile/view', $this->pageData);
        }

    }

}