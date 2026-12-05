<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Products extends MY_Controller {

    public $pageData = array();
    protected $pageModuleUID = 4;

    public function __construct() {
        parent::__construct();

        $this->pageModuleUID = 4;

    }

    public function index() {

        if (!$this->_loadPageTitle($this->pageModuleUID)) {
            $this->load->view('common/module_error', $this->pageData);
            return;
        }

        try {

            $tabRaw    = strtolower($this->input->get('tab', TRUE) ?: 'item');
            $tabMap    = ['item' => 'item', 'group' => 'group', 'category' => 'category', 'pricelist' => 'pricelist', 'brand' => 'brand', 'size' => 'size', 'items' => 'item', 'groups' => 'group', 'categories' => 'category', 'pricelists' => 'pricelist', 'brands' => 'brand', 'sizes' => 'size'];
            $activeTab  = $tabMap[$tabRaw] ?? 'item';
            $initSearch = $this->input->get('search', TRUE) ?: '';

            $OrgUID = (int) $this->pageData['JwtData']->Org->OrgUID;

            /* Tab visibility — keyed by TabKey (items, groups …) → 1/0. Empty = all visible. */
            $roleTabs = $this->_loadRoleTabs($this->pageModuleUID);

            /* Tab key → internal activeTab value mapping */
            $tabKeyToActive = ['items' => 'item', 'groups' => 'group', 'pricelists' => 'pricelist', 'categories' => 'category', 'brands' => 'brand', 'sizes' => 'size'];

            /* If the requested tab is hidden or not in plan, fall back to first visible tab */
            if (!empty($roleTabs)) {
                $activeTabKey = array_search($activeTab, $tabKeyToActive) ?: 'items';
                if (($roleTabs[$activeTabKey] ?? 0) !== 1) {
                    foreach ($tabKeyToActive as $key => $val) {
                        if (($roleTabs[$key] ?? 0) === 1) { $activeTab = $val; break; }
                    }
                }
            }

            $this->pageData['ActiveTabData']  = $activeTab;
            $tabNameMap = ['item' => 'Item', 'group' => 'Groups', 'pricelist' => 'PriceLists', 'category' => 'Categories', 'brand' => 'Brands', 'size' => 'Sizes'];
            $this->pageData['ActiveTabName']  = $tabNameMap[$activeTab] ?? ucfirst($activeTab);
            $this->pageData['InitSearch']     = $initSearch;
            $this->pageData['ActiveModuleId'] = $this->pageModuleUID;
            $this->pageData['RoleTabs']       = $roleTabs;

            $resp = services_get('api/users/getOrgUsers?orgId=' . $OrgUID, withJwt: true);
            $this->pageData['OrgUsers'] = ($resp && !$resp->Error) ? ($resp->Users ?? []) : [];

            $this->pageData['RoleModuleActions'] = $this->_loadRoleModuleActions();

            $this->load->view('products/view', $this->pageData);

        } catch (Exception $e) {
            notifyError('Products::index', $e);
            redirect('dashboard', 'refresh');
        }

    }

}