<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Customers extends MY_Controller {

    public    $pageData      = array();
    protected $pageModuleUID = 2;

    public function __construct() {
        parent::__construct();
    }

    // ── Page routes ───────────────────────────────────────────────────────────
    public function index() {
        if (!$this->_loadPageTitle($this->pageModuleUID)) {
            $this->load->view('common/module_error', $this->pageData);
            return;
        }
        try {

            $orgUID = $this->pageData['JwtData']->Org->OrgUID;

            $tabSlugMap = ['all' => 'All', 'groups' => 'Groups'];
            $tabSlug    = strtolower(trim($this->input->get('tab') ?: 'all'));
            $initTab    = $tabSlugMap[$tabSlug] ?? 'All';
            $initSearch = trim($this->input->get('search') ?: '');

            $roleTabs       = $this->_loadRoleTabs($this->pageModuleUID);
            $tabKeyToActive = ['all' => 'All', 'groups' => 'Groups'];

            /* If the requested tab is not in plan, fall back to first visible tab */
            if (!empty($roleTabs)) {
                $activeTabKey = array_search($initTab, $tabKeyToActive) ?: 'all';
                if (($roleTabs[$activeTabKey] ?? 0) !== 1) {
                    foreach ($tabKeyToActive as $key => $val) {
                        if (($roleTabs[$key] ?? 0) === 1) { $initTab = $val; break; }
                    }
                }
            }

            $this->pageData['InitTab']    = $initTab;
            $this->pageData['InitSearch'] = $initSearch;
            $this->pageData['RoleTabs']   = $roleTabs;

            $orgUsers = $this->_requireCache($this->redisservice->orgKey('org-users'));
            if (!$orgUsers) return;
            
            $this->pageData['OrgUsers']      = $orgUsers;
            $this->pageData['ShowUserFilter'] = count($orgUsers) > 1;

            $this->_loadUpstashConfig();

            $this->pageData['RoleModuleActions'] = $this->_loadRoleModuleActions();

            $this->load->view('customers/view', $this->pageData);

        } catch (Exception $e) {
            notifyError('Customers::index', $e);
            redirect('dashboard', 'refresh');
        }
    }

}