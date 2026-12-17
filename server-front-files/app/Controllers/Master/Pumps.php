<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

use function PHPSTORM_META\type;

class Pumps extends BaseController
{
    protected $LoginModel;
    protected $db;

    public function __construct()
    {
        $this->LoginModel  = new LoginModel();
        $this->db = \Config\Database::connect();
    }

    public function pumpDetailReport($dispenserId = "")
    {
        // $authCheck          =   $this->LoginModel->authCheck('view_data');
        // if ($authCheck != 'success') return redirect()->to($authCheck);
        // $this->LoginModel->getPermissionType($data);

        // Default Value 
        $data['error'] = '';
        $data['dispenserData'] = [];
        $data['allData'] = [];
        $data['forAction'] = '';
        $data['page'] = '';
        $data['length'] = '';
        $data['search'] = '';
        $data['noOfContent'] = '';
        $data['paginationData'] = '';


        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('pumpDetailsReport');
        $this->session->set('pumpDetailsReport', currentFullUrl());
        $paginationqStringdata = explode('?', currentFullUrl());
        $paginationSuffix = isset($paginationqStringdata[1]) ? '?' . $paginationqStringdata[1] : '';
        if ($this->formInput->getVar('length') == 'All'):
            $length = 100000000;
            $data['length'] = $this->formInput->getVar('length');
        elseif ($this->formInput->getVar('length')):
            $length = $this->formInput->getVar('length');
            $data['length'] = $this->formInput->getVar('length');
        else:
            $length = SHOW_NO_OF_DATA;
            $data['length'] = SHOW_NO_OF_DATA;
        endif;

        if ($this->formInput->getVar('search')):
            $sValue = trim($this->formInput->getVar('search'));
            $data['search'] = $sValue;
            $uri = new \CodeIgniter\HTTP\URI(str_replace('/index.php/', '/', current_url(true)));
            $search = $uri->getQuery(['only' => ['search']]);
        else:
            $data['search'] = '';
            $search = 'search=';
        endif;

        if ($this->formInput->getVar('page')):
            $page = $this->formInput->getVar('page');
            $pageOffset = (($page - 1) * $length);
            $data['page'] = $this->formInput->getVar('page');
        else:
            $page = 0;
            $pageOffset = 0;
            $data['page'] = 1;
        endif;

        #################  PAGINATION FIRST PART END HERE  #########################
        if ($this->formInput->getVar('saveChanges') || $this->formInput->getVar('saveFlag')):
            //Set rules
            $startDate1 = explode("-",$this->formInput->getVar('startDate'));
            $endDate1 = explode("-",$this->formInput->getVar('endDate'));
            $todayDate = date('Y-m-d');

            $startDate   =   $startDate1[2]."-".$startDate1[1]."-".$startDate1[0];
            $endDate   =   $endDate1[2]."-".$endDate1[1]."-".$endDate1[0];

            $rules = [
                'startDate' => [
                    'label' => 'Start Date',
                    'rules' => 'required|less_than_end_date[' . $endDate . ']',
                    'errors' => [
                        'less_than_end_date' => 'Start Date and Time must be less than End Date',
                    ],
                ],
                'endDate' => [
                    'label' => 'End Date',
                    'rules' => 'required|greater_than_start_date[' . $startDate . ']',
                    'errors' => [
                        'greater_than_start_date' => 'End Date and Time must be greater than Start Date'
                    ],
                ],
            ];

            if ($this->validate($rules)):
                if ($data['search']):
                    $searchValue = $data['search'];
                    $pageSearch = "";
                else:
                    $pageSearch = "";
                endif;

                $skip = 0;
                if ($data['page'] > 0) {
                    $skip = ($data['page'] - 1) * $data['length'];
                }

                $postField = [
                    "dispenserId" => $dispenserId,
                    "startDate" => $startDate,
                    "endDate" => $endDate,
                    "skip" => $skip,
                    "limit" => $data['length']
                ];

                // print_r('<pre/>');
                // print_r($postField);
                // die();

                // Fetch Transactions Detailed Data
                $apiDataArray['url'] = apiBackendBaseUrl . '/pumpReports/detailedReport';
                $apiDataArray['Authorization'] = $this->accessToken;
                $apiDataArray['dataType'] = 'POST';
                $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $returnData = getDataFromAPI($apiDataArray);
                // print_r('<pre/>'); print_r($returnData); die('Transactions');

                $getRowCount = 0;
                if ($returnData['success'] && isset($returnData['data'])):
                    $data['allData'] = $returnData['data']['data'];
                    $getRowCount = $returnData['data']['totalCount'];
                endif;
            endif;
        endif;

        #################  PAGINATION SECOND PART START HERE  #########################
        if ($data['allData']):
            $totalRows = $getRowCount;
        else:
            $totalRows = 1;
        endif;

        $data['paginationData'] = $this->pager->makeLinks($page, $length, $totalRows, 'bpcl_full');

        $data['forAction'] = $paginationBaseUrl;
        if ($totalRows):
            $first = (int) ($pageOffset) + 1;
            $data['first'] = $first;

            if ($data['length'] == 'All'):
                $pageData = $totalRows;
            else:
                $pageData = $data['length'];
            endif;

            $last = ((int) ($pageOffset) + $pageData) > $totalRows ? $totalRows : ((int) ($pageOffset) + $pageData);
            $data['noOfContent'] = 'Showing ' . $first . '-' . $last . ' of ' . $totalRows . ' items';
        else:
            $data['first'] = 1;
            $data['noOfContent'] = '';
        endif;
        #################  PAGINATION SECOND PART END HERE  #########################

        $data['forAction'] = currentFullUrl();

        // Fetch Tanks Data 
        if ($dispenserId) {
            $dataArray['url']                   =   apiBackendBaseUrl . '/dispensers/details/' . $dispenserId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['dispenserData']               =   $returnData['data']['data'];
            endif;
        } else {
            // TODO: Throw Error : Accesing withour any tank id...
        }

        // print_r('<pre/>'); print_r($data['dispenserData']); die();


        $this->layouts->set_title('Pump Details Report | Testing Drishti');
        return $this->layouts->renderView('Master/Pumps/pumpDetailReport', $data);
    }

    public function pumpSummaryReport($dispenserId = "")
    {
        // $authCheck          =   $this->LoginModel->authCheck('view_data');
        // if ($authCheck != 'success') return redirect()->to($authCheck);
        // $this->LoginModel->getPermissionType($data);

        // Default Value 
        $data['error'] = '';
        $data['dispenserData'] = [];
        $data['allData'] = [];
        $data['forAction'] = '';
        $data['page'] = '';
        $data['length'] = '';
        $data['search'] = '';
        $data['noOfContent'] = '';
        $data['paginationData'] = '';


        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('pumpDetailsReport');
        $this->session->set('pumpDetailsReport', currentFullUrl());
        $paginationqStringdata = explode('?', currentFullUrl());
        $paginationSuffix = isset($paginationqStringdata[1]) ? '?' . $paginationqStringdata[1] : '';
        if ($this->formInput->getVar('length') == 'All'):
            $length = 100000000;
            $data['length'] = $this->formInput->getVar('length');
        elseif ($this->formInput->getVar('length')):
            $length = $this->formInput->getVar('length');
            $data['length'] = $this->formInput->getVar('length');
        else:
            $length = SHOW_NO_OF_DATA;
            $data['length'] = SHOW_NO_OF_DATA;
        endif;

        if ($this->formInput->getVar('search')):
            $sValue = trim($this->formInput->getVar('search'));
            $data['search'] = $sValue;
            $uri = new \CodeIgniter\HTTP\URI(str_replace('/index.php/', '/', current_url(true)));
            $search = $uri->getQuery(['only' => ['search']]);
        else:
            $data['search'] = '';
            $search = 'search=';
        endif;

        if ($this->formInput->getVar('page')):
            $page = $this->formInput->getVar('page');
            $pageOffset = (($page - 1) * $length);
            $data['page'] = $this->formInput->getVar('page');
        else:
            $page = 0;
            $pageOffset = 0;
            $data['page'] = 1;
        endif;

        #################  PAGINATION FIRST PART END HERE  #########################
        if ($this->formInput->getVar('saveChanges') || $this->formInput->getVar('saveFlag')):
            //Set rules
            $startDate1 = explode("-",$this->formInput->getVar('startDate'));
            $endDate1 = explode("-",$this->formInput->getVar('endDate'));
            $todayDate = date('Y-m-d');

            $startDate   =   $startDate1[2]."-".$startDate1[1]."-".$startDate1[0];
            $endDate   =   $endDate1[2]."-".$endDate1[1]."-".$endDate1[0];

            $rules = [
                'startDate' => [
                    'label' => 'Start Date',
                    'rules' => 'required|less_than_end_date[' . $endDate . ']',
                    'errors' => [
                        'less_than_end_date' => 'Start Date and Time must be less than End Date',
                    ],
                ],
                'endDate' => [
                    'label' => 'End Date',
                    'rules' => 'required|greater_than_start_date[' . $startDate . ']',
                    'errors' => [
                        'greater_than_start_date' => 'End Date and Time must be greater than Start Date'
                    ],
                ],
            ];

            if ($this->validate($rules)):
                if ($data['search']):
                    $searchValue = $data['search'];
                    $pageSearch = "";
                else:
                    $pageSearch = "";
                endif;

                $skip = 0;
                if ($data['page'] > 0) {
                    $skip = ($data['page'] - 1) * $data['length'];
                }

                $postField = [
                    "dispenserId" => $dispenserId,
                    "startDate" => $startDate,
                    "endDate" => $endDate,
                    "skip" => $skip,
                    "limit" => $data['length']
                ];

                // Fetch Transactions Summary Data
                $apiDataArray['url'] = apiBackendBaseUrl . '/pumpReports/summaryReport';
                $apiDataArray['Authorization'] = $this->accessToken;
                $apiDataArray['dataType'] = 'POST';
                $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $returnData = getDataFromAPI($apiDataArray);
                // print_r('<pre/>'); print_r($returnData); die('Transactions');

                $getRowCount = 0;
                if ($returnData['success'] && isset($returnData['data'])):
                    $data['allData'] = $returnData['data']['data'];
                    $getRowCount = $returnData['data']['totalCount'];
                endif;
            
            endif;
        endif;

        #################  PAGINATION SECOND PART START HERE  #########################
        if ($data['allData']):
            $totalRows = $getRowCount;
        else:
            $totalRows = 1;
        endif;

        $data['paginationData'] = $this->pager->makeLinks($page, $length, $totalRows, 'bpcl_full');

        $data['forAction'] = $paginationBaseUrl;
        if ($totalRows):
            $first = (int) ($pageOffset) + 1;
            $data['first'] = $first;

            if ($data['length'] == 'All'):
                $pageData = $totalRows;
            else:
                $pageData = $data['length'];
            endif;

            $last = ((int) ($pageOffset) + $pageData) > $totalRows ? $totalRows : ((int) ($pageOffset) + $pageData);
            $data['noOfContent'] = 'Showing ' . $first . '-' . $last . ' of ' . $totalRows . ' items';
        else:
            $data['first'] = 1;
            $data['noOfContent'] = '';
        endif;
        #################  PAGINATION SECOND PART END HERE  #########################

        $data['forAction'] = currentFullUrl();

        // Fetch Tanks Data 
        if ($dispenserId) {
            $dataArray['url']                   =   apiBackendBaseUrl . '/dispensers/details/' . $dispenserId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['dispenserData']               =   $returnData['data']['data'];
            endif;
        } else {
            // TODO: Throw Error : Accesing withour any tank id...
        }


        $this->layouts->set_title('Pump Summary Report | Testing Drishti');
        return $this->layouts->renderView('Master/Pumps/pumpSummaryReport', $data);
    }
}
