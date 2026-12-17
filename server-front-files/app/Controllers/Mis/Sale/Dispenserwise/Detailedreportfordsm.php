<?php

namespace App\Controllers\MIS\Sale\Dispenserwise;

use App\Controllers\BaseController;

use \App\Models\LoginModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class Detailedreportfordsm extends BaseController
{
    protected $LoginModel;
    protected $db;

    public function __construct()
    {
        $this->LoginModel = new LoginModel();
        $this->db = \Config\Database::connect();
    }

    public function managedata()
    {
        $authCheck = $this->LoginModel->authCheckLogin('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('listOwner');
        $this->session->set('dispenserWiseDetailsJPSForDsmData', currentFullUrl());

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

        $data['error'] = '';
        $data['allData'] = array();
        $data['repTempFields'] = array();
        $data['noOfContent'] = "";
        $getRowCount = 0;
        $totalRows = 0;
        $data['dispenserData'] = '';

        if ($this->formInput->getVar('saveChanges')):
            $error = false;
            $companyId = '';
            $franchiseId = '';
            $dispenserId = '';
            $startDate = '';
            $endDate = '';

            //Set rules
            $startDate1 = explode("-",$this->formInput->getVar('startDate'));
            $endDate1 = explode("-",$this->formInput->getVar('endDate'));
            $todayDate = date('Y-m-d');

            $startDate   =   $startDate1[2]."-".$startDate1[1]."-".$startDate1[0];
            $endDate   =   $endDate1[2]."-".$endDate1[1]."-".$endDate1[0];

            $rules = [
                'company' => ['label' => 'Company Name', 'rules' => 'required'],
                'franchise' => ['label' => 'Franchise Name', 'rules' => 'required'],
                'dispenser' => ['label' => 'Dispenser', 'rules' => 'required'],
                'startDate' => [
                    'label' => 'Start Date',
                    'rules' => 'required|less_than_equal_end_date[' . $endDate . ']',
                    'errors' => [
                        'less_than_equal_end_date' => 'Start Date must be less than/Equal to End Date',
                    ],
                ],
                'endDate' => [
                    'label' => 'End Date',
                    'rules' => 'required|greater_than_equal_start_date[' . $startDate . ']|less_than_equal_end_date[' . $todayDate . ']',
                    'errors' => [
                        'greater_than_equal_start_date' => 'End Date must be greater than/Equal to Start Date',
                        'less_than_equal_end_date' => 'End Date Should be less then/Equal to Today\'s date'
                    ],
                ],
            ];

            if ($this->validate($rules)):

                $companyId = $this->formInput->getVar('company');
                $franchiseId = $this->formInput->getVar('franchise');
                $dispenserId = $this->formInput->getVar('dispenser');

                $dataArray['url'] = apiBackendBaseUrl . '/mis/get-dispenserwise-detail-report?companyId=' . $companyId . '&franchiseId=' . $franchiseId . '&dispenserId=' . $dispenserId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = array();
                $dataArray['dataType'] = 'GET';

                $returnData = getDataFromAPI($dataArray);

                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $data['reportData'] = $returnData['data']['data'];
                    $totalRows = $returnData['data']['count'];
                    $data['totalDispenseQuantity'] = $returnData['data']['totalDispenseQuantity'];
                    $data['totalAmount'] = $returnData['data']['totalAmount'];
                    $data['templateFields'] = $returnData['data']['templateFields'];

                    $data['downloadExcelURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId . "&franchiseId=" . $franchiseId . '&dispenserId=' . $dispenserId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=excel' . '&skip=' . $pageOffset . '&limit=' . $length;

                    $data['downloadPdfURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId . "&franchiseId=" . $franchiseId . '&dispenserId=' . $dispenserId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=pdf' . '&skip=' . $pageOffset . '&limit=' . $length;

                    // Go to dispenser wise detail Listing Page
                    $this->session->setFlashdata('alert_success', $returnData['message']);

                else:
                    // Show asset error 
                    $data['error'] = $returnData['message'];
                endif;
            else:
                $data['error'] = "field is empty";

            endif;
        endif;

        #################  PAGINATION SECOND PART START HERE  #########################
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
        // Get dispenser details by dsm id
        $dataArray['url'] = apiBackendBaseUrl . '/dispensers/dispenser-details/' . session('FRONT_USER_ID');
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['dispenserData'] = $returnData['data']['data'];
        else:
            $data['dispenserData'] = array();
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Bowser Wise Detailed Report');
        return $this->layouts->renderView('MIS/DispenserWiseReport/DispenserWiseDetailedReportForDsm', $data);
    }   // END OF FUNCTION 

    public function sendprintrequest($transId = '')
    {
        $authCheck = $this->LoginModel->authCheckLogin('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        
        $dataArray['url'] = apiBackendBaseUrl . '/dispensers/print-transaction/' . $transId;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('dispenserWiseDetailsJPSForDsmData'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('dispenserWiseDetailsJPSForDsmData'));
        endif;
    }
}
