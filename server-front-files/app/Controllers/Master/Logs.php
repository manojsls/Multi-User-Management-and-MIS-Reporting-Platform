<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

use function PHPSTORM_META\type;

class Logs extends BaseController
{
  protected $LoginModel;
  protected $db;

  public function __construct()
  {
    $this->LoginModel  = new LoginModel();
    $this->db = \Config\Database::connect();
  }

  public function managedata()
  {
    $authCheck          =   $this->LoginModel->authCheck('view_data');
    if ($authCheck != 'success') return redirect()->to($authCheck);
    $this->LoginModel->getPermissionType($data);

    $data['error'] = '';
    $data['allData'] = array();
    $data['forAction'] = '';
    $data['page'] = '';
    $data['length'] = '';
    $data['search'] = '';
    $data['noOfContent'] = '';
    $data['paginationData'] = '';
    $rowsCount = 0;

    #################  PAGINATION FIRST PART START HERE  #########################
    $paginationBaseUrl                  =   getCurrentControllerPath('managedata');
    $this->session->set('backendCompanyLogData', currentFullUrl());
    $paginationqStringdata              =   explode('?', currentFullUrl());
    $paginationSuffix                   =   isset($paginationqStringdata[1]) ? '?' . $paginationqStringdata[1] : '';
    if ($this->formInput->getVar('length') == 'All') :
      $length                         =   100000000;
      $data['length']                 =   $this->formInput->getVar('length');
    elseif ($this->formInput->getVar('length')) :
      $length                         =   $this->formInput->getVar('length');
      $data['length']                 =   $this->formInput->getVar('length');
    else :
      $length                         =   SHOW_NO_OF_DATA;
      $data['length']                 =   SHOW_NO_OF_DATA;
    endif;

    if ($this->formInput->getVar('search')) :
      $sValue                         =   trim($this->formInput->getVar('search'));
      $data['search']                 =   $sValue;
      $uri = new \CodeIgniter\HTTP\URI(str_replace('/index.php/', '/', current_url(true)));
      $search                         =   $uri->getQuery(['only' => ['search']]);
    else :
      $data['search']                 =   '';
      $search                         =   'search=';
    endif;

    if ($this->formInput->getVar('page')) :
      $page                           =   $this->formInput->getVar('page');
      $pageOffset                     =   (($page - 1) * $length);
      $data['page']                   =   $this->formInput->getVar('page');
    else :
      $page                           =   0;
      $pageOffset                     =   0;
      $data['page']                   =   1;
    endif;
    #################  PAGINATION FIRST PART END HERE  #########################

    if ($this->formInput->getVar('saveChanges')) {
      //Set rules
      $startDate   =  $this->formInput->getVar('startDate');
      $endDate   =  $this->formInput->getVar('endDate');
      $todayDate = date('Y-m-d');

      // die($startDate);

      $rules = [
        'startDate' => [
          'label'  => 'Start Date',
          'rules'  => 'required|less_than_equal_date[' . $endDate . ']',
          'errors' => [
            'less_than_equal_date' => 'Start Date must be less than/Equal to End Date',
          ],
        ],
        'endDate' => [
          'label'  => 'End Date',
          'rules'  => 'required|greater_than_equal_date[' . $startDate . ']|less_than_equal_date[' . $todayDate . ']',
          'errors' => [
            'greater_than_equal_date' => 'End Date must be greater than/Equal to Start Date',
            'less_than_equal_date' => 'End Date Should be less then/Equal to Today\'s date'
          ],
        ]
      ];

      if ($this->validate($rules)) {
        $dateCondition = '';
        if (strcmp($startDate, $endDate) == 0) {
          $dateCondition .= " AND DATE(`updated_at`) = '$startDate'";
        } else {
          $dateCondition .= " AND DATE(`updated_at`) BETWEEN '$startDate' AND '$endDate'";
        }

        $logConditions = "";
        if (session('BPCL_GROUP_ID') == LoginModel::$SUPERADMIN_GROUP) :
          $logConditions .= '';
        elseif (session('BPCL_GROUP_ID') == LoginModel::$OWNER_GROUP) :
          $logConditions .= ' AND owner_id = ' . session('BPCL_LOGIN_ID');
        elseif (session('BPCL_GROUP_ID') == LoginModel::$RETAIL_GROUP) :
          $logConditions .= ' AND franchisee_id = ' . session('BPCL_LOGIN_ID');
        endif;

        // die($dateCondition);
  
        // print_r('<pre/>'); print_r($retOutData); die();
        $sql = 'SELECT lg.*, franchisee.name as franchisee_name, owner.name as owner_name FROM `log_files` AS lg LEFT JOIN login_mast AS franchisee ON franchisee.login_id = lg.franchisee_id LEFT JOIN login_mast AS owner ON owner.login_id = lg.owner_id WHERE 1 ' . $logConditions . ' '. $dateCondition;

        // die($sql);
        $rowsCount = $this->db->query($sql)->getNumRows();
  
        $sql .= ' ORDER BY lg.id DESC LIMIT ' . $pageOffset . "," . $length;
        $logs = $this->db->query($sql)->getResultArray();
  
        if (!empty($logs)) {
          $data['allData'] = $logs;
        }
      } else {
        die($this->validation->listErrors());
      }
    }

    #################  PAGINATION SECOND PART START HERE  #########################
    if ($data['allData']) :
      $totalRows = $rowsCount;
    else :
      $totalRows = 1;
    endif;

    $data['paginationData']             =   $this->pager->makeLinks($page, $length, $totalRows, 'bpcl_full');

    $data['forAction']                  =   $paginationBaseUrl;
    if ($totalRows) :
      $first                          =   (int)($pageOffset) + 1;
      $data['first']                  =   $first;

      if ($data['length'] == 'All') :
        $pageData                   =   $totalRows;
      else :
        $pageData                   =   $data['length'];
      endif;

      $last                           =   ((int)($pageOffset) + $pageData) > $totalRows ? $totalRows : ((int)($pageOffset) + $pageData);
      $data['noOfContent']            =   'Showing ' . $first . '-' . $last . ' of ' . $totalRows . ' items';
    else :
      $data['first']                  =   1;
      $data['noOfContent']            =   '';
    endif;
    #################  PAGINATION SECOND PART END HERE  #########################

    $this->layouts->set_title('BPCL | Logs Listing');
    return $this->layouts->renderView('Master/Logs/logsList', $data);
  }

  public function deletedata($logId = "")
  {
    $authCheck = $this->LoginModel->authCheck('delete_data');
    if ($authCheck != 'success') return redirect()->to($authCheck);

    $deleteModuleId = array('id' => $logId);
    $this->LoginModel->deleteDataToTable('log_files', $deleteModuleId);

    $this->session->setFlashdata('alert_success', lang('statictext.deleteSuccess'));
    return redirect()->to(session('backendCompanyLogData'));
  }
}
