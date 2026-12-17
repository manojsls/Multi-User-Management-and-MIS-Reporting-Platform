<?php

namespace App\Controllers\MIS\Sale\Vendorwise;

use App\Controllers\BaseController;

use \App\Models\LoginModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class summaryReport extends BaseController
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
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('listOwner');
        $this->session->set('assetWiseSummaryJPSData', currentFullUrl());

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
        $data['companyDetails'] = '';
        $data['franchise'] = '';
        $data['asset'] = '';

        if ($this->formInput->getVar('saveChanges')):
            $error = false;
            $companyId = '';
            $franchiseId = '';
            $assetId = '';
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

            if ($this->formInput->getVar('asset')):
                $rules['asset'] = ['label' => 'Asset Name', 'rules' => 'required'];
            endif;

            if ($this->validate($rules)):
                $companyData = explode('_____', $this->formInput->getVar('company'));
                $franchiseData = explode('_____', $this->formInput->getVar('franchise'));
                $companyId = $companyData[0];
                $franchiseId = $franchiseData[0];

                if ($this->formInput->getVar('asset')):
                    $assetId = $this->formInput->getVar('asset');
                    $data['asset'] = $this->formInput->getVar('asset');
                endif;

                $data['companyDetails'] = $this->formInput->getVar('company');
                $data['structureLabelCountDetail'] = $this->formInput->getVar('structureLabelCount');

                if ($this->formInput->getVar('structureLabelCount')):
                    $data['structureLabelCount'] = $this->formInput->getVar('structureLabelCount');

                    for ($i = 2; $i <= $data['structureLabelCount']; $i++):
                        if ($this->formInput->getVar('structure_' . $i)):
                            $structure = explode("_____", $this->formInput->getVar('structure_' . $i));
                            $data['structure_' . $i] = $this->formInput->getVar('structure_' . $i);
                        else:
                            $data['structure_' . $i] = '';
                        endif;
                    endfor;
                endif;
                $data['franchise'] = $this->formInput->getVar('franchise');

                $dataArray['url'] = apiBackendBaseUrl . '/mis/get-vendorwise-summary-report?companyId=' . $companyId . '&franchiseId=' . $franchiseId . '&vendorEmail=' . $assetId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = array();
                $dataArray['dataType'] = 'GET';

                $returnData = getDataFromAPI($dataArray);
                // print_r('<pre/>');
                // print_r($returnData);
                // die();

                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $data['reportData'] = $returnData['data']['data'];
                    $totalRows = $returnData['data']['count'];
                    $data['totalDispenseQuantity'] = $returnData['data']['totalDispenseQuantity'];
                    $data['totalAmount'] = $returnData['data']['totalAmount'];
                    $data['templateFields'] = $returnData['data']['templateFields'];

                    $data['downloadExcelURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId . "&franchiseId=" . $franchiseId . '&assetId=' . $assetId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=excel' . '&skip=' . $pageOffset . '&limit=' . $length;

                    $data['downloadPdfURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId . "&franchiseId=" . $franchiseId . '&assetId=' . $assetId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=pdf' . '&skip=' . $pageOffset . '&limit=' . $length;

                    // Go to asset wise summary Listing Page
                    $this->session->setFlashdata('alert_success', $returnData['message']);
                    // return redirect()->to(session('assetWiseSummaryJPSData'));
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
        // Get All COmpanies List
        $dataArray['url'] = apiBackendBaseUrl . '/companies/get-all';
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['companiesData'] = $returnData['data']['data'];
        else:
            $data['companiesData'] = array();
        endif;
        // Get All Franchise List
        $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all';
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['franchisesData'] = $returnData['data']['data'];
        else:
            $data['franchisesData'] = array();
        endif;


        if (session('FRONT_USER_OWN_LABEL') == 23):
            // Get parent detail
            $dataArray['url'] = apiBackendBaseUrl . '/userGroups/details/' . session('FRONT_USER_ID');
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['userGroupData'] = $returnData['data']['data'];

            else:
                $data['userGroupData'] = array();
            endif;

            if (!empty($data['userGroupData'])):
                foreach ($data['userGroupData']['parentsDetails'] as $parentInfo):
                    if ($parentInfo['parentLabel'] == 1):
                        $data['userCompanyId'] = $parentInfo['parentId'];
                        foreach ($data['companiesData'] as $companyInfo):
                            if ($parentInfo['parentId'] == $companyInfo['_id']):
                                $data['companieData'] = $companyInfo;
                            endif;
                        endforeach;
                    endif;
                    if ($parentInfo['parentLabel'] == 22):
                        $data['userFranchiseId'] = $parentInfo['parentId'];
                        foreach ($data['franchisesData'] as $franchiseInfo):
                            if ($parentInfo['parentId'] == $franchiseInfo['_id']):
                                $data['franchiseData'] = $franchiseInfo;
                            endif;
                        endforeach;
                    endif;
                endforeach;
            endif;

        endif;





        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Vendor Wise Summary Report');
        return $this->layouts->renderView('MIS/VendorWiseReport/VendorWiseSummaryReport', $data);
    }   // END OF FUNCTION 

    public function getStructureBYParentId()
    {
        $parentData = explode('_____', $this->formInput->getVar('parentData'));
        $currStructureLabel = ($parentData[1] + 1);
        $structureData = [];

        $dataArray['url'] = apiBackendBaseUrl . '/structures/get-all?parentId=' . $parentData[0] . '&parentLabel=' . $parentData[1] . '&ownLabel=' . $currStructureLabel;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $structureData = $returnData['data']['data'];
        endif;
        if ($structureData):

            $html = '<div class="structureTagId col-lg-3 col-md-4 col-12"><div class="form-group"><label for="structure_' . $currStructureLabel . '">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger">';
            if ($parentData[1] == 1):
                $html .= '<option value="Default_____' . $currStructureLabel . '" selected="selected">Select Structure</option>';
            else:
                $html .= '<option value="Default_____' . $currStructureLabel . '" selected="selected">Select Structure</option>';
            endif;
            foreach ($structureData as $structureInfo):
                $select = '';
                $html .= '<option value="' . $structureInfo['_id'] . '_____' . $structureInfo['ownLabel'] . '"  ' . $select . '>' . $structureInfo["name"] . '</option>';
            endforeach;
            $html .= '</select></div></div></div>';
        else:

            if ($parentData[1] <= 21):
                $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $parentData[0] . '&parentLabel=' . $parentData[1] . '&ownLabel=22';
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = array();
                $dataArray['dataType'] = 'GET';
                $returnData = getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $franchiseData = $returnData['data']['data'];
                endif;

                if ($franchiseData):
                    $html = '<div class="col-lg-3 col-md-4 col-12" id ="franchiseTagId"><div class="form-group"><label for="franchise">Project Name  <span class="required">*</span></label><select name="franchise" id="franchise" class="form-control rounded required ">';
                    $html .= '<option value="Default_____22" selected="selected">Select Project</option>';
                    foreach ($franchiseData as $structureInfo):
                        $select = '';
                        $html .= '<option value="' . $structureInfo['_id'] . '_____' . $structureInfo['ownLabel'] . '"  ' . $select . '>' . $structureInfo["name"] . '</option>';
                    endforeach;
                    $html .= '</select></div></div></div>';
                    // else:
                    //     $html = '<div class="col-lg-3 col-md-4 col-12"><div class="form-group"><label for="middle-name">Franchise <span class="required">*</span></label><select name="franchise" id="franchise" class="form-control rounded required structureLabelTrigger"><option value="Default_____22" selected="selected">Select Franchise</option></select></div></div></div>';
                endif;
            endif;

        endif;
        echo $html;
        die;
    }

    public function getDetailData()
    {
        $data['repTempDetailFields'] = array();
        $data['noOfContent'] = '';
        $data['paginationData'] = '';

        if ($this->formInput->getVar('franchiseId') && $this->formInput->getVar('fuelingDate')):
            $length = 100000;
            $pageOffset = 0;

            if ($this->formInput->getVar('companyId')):
                $companyId = $this->formInput->getVar('companyId');
            endif;

            $franchiseId = '';
            if ($this->formInput->getVar('franchiseId')):
                $franchiseId = $this->formInput->getVar('franchiseId');
            endif;

            $assetId = '';
            if ($this->formInput->getVar('assetId')):
                $assetId = $this->formInput->getVar('assetId');
            endif;

            $startDate = '';
            $endDate = '';
            if ($this->formInput->getVar('fuelingDate')):
                $startDate = $this->formInput->getVar('fuelingDate');
                $endDate = $this->formInput->getVar('fuelingDate');
            endif;

            $dataArray['url'] = apiBackendBaseUrl . '/mis/get-vendorwise-detail-report?companyId=' . $companyId . '&franchiseId=' . $franchiseId . '&vendorEmail=' . $assetId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';

            $returnData = getDataFromAPI($dataArray);


            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):

                $data['reportData'] = $returnData['data']['data'];

                // $totalRows = $returnData['data']['count'];
                $data['totalDispenseQuantity'] = $returnData['data']['totalDispenseQuantity'];
                $data['totalAmount'] = $returnData['data']['totalAmount'];
                $data['templateFields'] = $returnData['data']['templateFields'];


                // Go to  franchisewise detailListing Page
                $this->session->setFlashdata('alert_success', $returnData['message']);
                // return redirect()->to(session('franchiseWiseDetailsJPSData'));
            else:
                // Show asset error 
                $data['error'] = $returnData['message'];
            endif;
        endif;
        // echo "<pre/>"; print_r($data );die("test");
        return $this->layouts->renderView('MIS/Viewdata', $data);
    } // End of function

    public function downloadData()
    {

        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $repTempFields = array();
        $reportData = array();


        ///////////start: fetch  data records //////////////

        if ($this->formInput->getVar('franchiseId') && $this->formInput->getVar('startDate') && $this->formInput->getVar('endDate')):
            $length = 100000;
            $pageOffset = 0;

            if ($this->formInput->getVar('companyId')):
                $companyId = $this->formInput->getVar('companyId');
            endif;

            $postField['franchiseId'] = '';
            if ($this->formInput->getVar('franchiseId')):
                $franchiseId = $this->formInput->getVar('franchiseId');
            endif;



            $postField['assetId'] = '';
            if ($this->formInput->getVar('assetId')):
                $assetId = $this->formInput->getVar('assetId');
            endif;

            $startDate = '';
            $endDate = '';

            if ($this->formInput->getVar('startDate')):
                $startDate = $this->formInput->getVar('startDate');

            endif;
            if ($this->formInput->getVar('endDate')):

                $endDate = $this->formInput->getVar('endDate');
            endif;


            $dataArrayRep['url'] = apiBackendBaseUrl . '/mis/get-vendorwise-summary-report?companyId=' . $companyId . '&franchiseId=' . $franchiseId . '&vendorEmail=' . $assetId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;

            $dataArrayRep['Authorization'] = $this->accessToken;
            $dataArrayRep['postData'] = array();
            $dataArrayRep['dataType'] = 'GET';


            $returnData = getDataFromAPI($dataArrayRep);


            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $reportData = $returnData['data']['data'];

                // $totalRows = $returnData['data']['count'];
                $data['totalDispenseQuantity'] = $returnData['data']['totalDispenseQuantity'];
                $data['totalAmount'] = $returnData['data']['totalAmount'];
                $repTempFields = $returnData['data']['templateFields'];


                // Go to  franchisewise summary view Listing Page
                $this->session->setFlashdata('alert_success', $returnData['message']);
            else:
                // Show asset error 
                $data['error'] = $returnData['message'];
            endif;
        endif;
        ///////////end: fetch  data records //////////////



        if (!empty($reportData) && !empty($repTempFields)) {
            $file_name = WRITEPATH . 'exports/vendorWiseSummaryReport';
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // print_r('<pre/>'); print_r($reportData); die();

            $letter = "A";
            foreach ($repTempFields as $field) {
                $sheet->setCellValue($letter++ . '1', $field['templateId']['fieldDisplayName']);
            }

            $count = 2;
            foreach ($reportData as $row) {
                $letter = "A";
                foreach ($repTempFields as $fieldInfo) {
                    $field = $fieldInfo['templateId'];

                    if ($field['populateType'] == 'Y'):
                        $currentFieldValue = isset($row[$field['populateOn'] .'_'. $field['fieldName']]) ? $row[$field['populateOn'] .'_'. $field['fieldName']] : '';
                    else:
                        if ($field['fieldName'] == 'fuelingStartTime' || $field['fieldName'] == 'fuelingStopTime' || $field['fieldName'] == 'createdDate'):
                            $currentFieldValue = isset($row[$field['fieldName']]) ? date('d-m-Y H:i:s', strtotime($row[$field['fieldName']])) : '';
                            if ($field['fieldDisplayName'] == "Date"):
                                $currentFieldValue = isset($row[$field['fieldName']]) ? date('d-m-Y', strtotime($row[$field['fieldName']])) : '';
                            elseif ($field['fieldDisplayName'] == "Time"):
                                $currentFieldValue = isset($row[$field['fieldName']]) ? date('H:i:s', strtotime($row[$field['fieldName']])) : '';
                            endif;
                        elseif ($field['fieldName'] == 'price' || $field['fieldName'] == 'volume' || $field['fieldName'] == 'amount'):
                            $currentFieldValue = isset($row[$field['fieldName']]) ? number_format($row[$field['fieldName']], 2) : '';
                        else:
                            $currentFieldValue = isset($row[$field['fieldName']]) ? $row[$field['fieldName']] : '';
                        endif;
                    endif;

                    $sheet->setCellValue($letter++ . '' . $count, $currentFieldValue);
                }

                $count++;
            }
            $fileType = "";
            $fileType = $this->formInput->getVar('type');
            if ($fileType === "excel") {
                 $file_name .= '.xls';
                
                $writer = new Xls($spreadsheet);
                $writer->save($file_name);

                header("Content-Type: application/vnd.ms-excel");
                header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length:' . filesize($file_name));

                flush();
                readfile($file_name);
                unlink($file_name);
            } else if ($fileType === 'pdf') {
                $file_name .= '.pdf';

                $dompdf = new Dompdf($spreadsheet);
                $dompdf->setOrientation('portrait');
                $dompdf->setPaperSize(9);
                $dompdf->save($file_name);

                header("Content-Type: application/pdf");
                header('Content-Disposition: attachment; filename="' . basename($file_name) . '"');
                header('Expires: 0');
                header('Cache-Control: must-revalidate');
                header('Pragma: public');
                header('Content-Length:' . filesize($file_name));

                flush();
                readfile($file_name);
                unlink($file_name);
            }
        }

    } // END OF FUNCTION

    public function getVendorsForFranchisee()
    {
        $franchiseData = explode('_____', $this->formInput->getVar('franchiseData'));
        // $currStructureLabel = ($franchiseData[1] + 1);

        $dataArray['url'] = apiBackendBaseUrl . '/assets/get-all-vendors?franchise=' . $franchiseData[0];
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $assetData = $returnData['data']['data'];
        endif;
        if (!empty($assetData)):

            $html = '<div class="col-lg-3 col-md-4 col-12" id ="assetTagId"><div class="form-group"><label for="asset">Vendor Name  <span class="required"></span></label><select name="asset" id="asset" class="form-control rounded  ">';
            $html .= '<option value="" selected="selected">Select Vendor</option>';
            foreach ($assetData as $assetInfo):
                $select = '';
                $html .= '<option value="' . $assetInfo['vendorEmail'] . '"  ' . $select . '>' . $assetInfo["vendorName"] . '('. $assetInfo["vendorEmail"] .')</option>';
            endforeach;
            $html .= '</select></div></div>';
        endif;
        echo $html;


    }
}
