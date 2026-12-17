<?php

namespace App\Controllers\Mis;

use App\Controllers\BaseController;

use \App\Models\LoginModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Receivefuelreports extends BaseController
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
        $this->session->set('receiveWiseDetailsJPSData', currentFullUrl());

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
      $data['companyDetails']                  =   '';
      $data['franchise']                       =   '';
      $data['tank']                       =   '';
    


      // Fetching User Template field data 
        $dataArray['url']                   =   apiBackendBaseUrl . '/templates/get-user-template-by-userid?userId='. session('FRONT_USER_ID') . '&templateTypeOrder=11';
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'POST';
        $returnData                         =   getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['templateAllData']               =   $returnData['data']['data'];
        else:
            $data['templateAllData']               =   array();
        endif;

        if(empty($data['templateAllData']) && session('FRONT_USER_USER_TYPE') == 0 && session('FRONT_USER_OWN_LABEL') == 0):
            $data['error'] = $returnData['message'];

        endif;

      // Fetching super User data 
        $dataArray['url']                   =   apiBackendBaseUrl . '/templates/getAllUserData';
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['userData']               =   $returnData['data']['data'];
        else:
            $data['userData']               =   array();
        endif;
       
        $superUserId = '';
        if( $data['userData']):
           
            foreach($data['userData'] as $userDataInfo):
                if($userDataInfo['userType'] == 0 && $userDataInfo['ownLabel'] == 0 ):
                    $superUserId = $userDataInfo['_id'];
                endif;
            endforeach;
        endif;
        
       
       
                if(empty($data['templateAllData']) && session('FRONT_USER_USER_TYPE') != 0 && session('FRONT_USER_OWN_LABEL') != 0):
                    // die("test form input 2");
                    $dataArray['url']                   =   apiBackendBaseUrl . '/templates/get-user-template-by-userid?userId=' . $superUserId . '&templateTypeOrder=11'; // userid for testing ,  
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   array();
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);
                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['templateAllData']               =   $returnData['data']['data'];
                    else:
                        $data['templateAllData']               =   array();
                        $data['error'] = $returnData['message'];
                    endif;
               
                endif;
               

                if(!empty($data['templateAllData'])):
                    for($i=1; $i<=count( $data['templateAllData'][0]['templateFields']);$i++):
                
                        foreach($data['templateAllData'][0]['templateFields'] as $templateFieldsInfo):
                            if($i == $templateFieldsInfo['order'] ):
                            $getTemplateData = $this->LoginModel->getTemplateFieldData($templateFieldsInfo['templateId']);
                            
                                    if($getTemplateData):
                                            $getTemplateData['order'] = $templateFieldsInfo['order'];
                                            array_push($data['repTempFields'], $getTemplateData );
                                    endif;
                          endif;
                        endforeach;
                endfor;
            // echo "<pre/>";print_r($data['repTempFields']);die("test");
            endif;

        

        if ($this->formInput->getVar('saveChanges')):

            $error = false;
            $companyId  = '';
            $franchiseId  = '';
            $tankId  = '';
            $startDate  = '';
            $endDate  = '';
 
             //Set rules
             $startDate = $this->formInput->getVar('startDate');
             $endDate = $this->formInput->getVar('endDate');
         

          $todayDate = date('Y-m-d');

          $rules = [
            'company' => ['label' => 'Company Name', 'rules' => 'required'],
            'franchise' => ['label' => 'franchise Name', 'rules' => 'required'],
            'tank' => ['label' => 'Tank Name', 'rules' => 'required'],
              'startDate' => [
                  'label' => 'Start Date',
                  'rules' => 'required|less_than_equal_date[' . $endDate . ']',
                  'errors' => [
                      'less_than_equal_date' => 'Start Date must be less than/Equal to End Date',
                  ],
              ],
              'endDate' => [
                  'label' => 'End Date',
                  'rules' => 'required|greater_than_equal_date[' . $startDate . ']|less_than_equal_date[' . $todayDate . ']',
                  'errors' => [
                      'greater_than_equal_date' => 'End Date must be greater than/Equal to Start Date',
                      'less_than_equal_date' => 'End Date Should be less then/Equal to Today\'s date'
                  ],
              ],
          ];
          
       

            if ($this->validate($rules)):
                $companyData = explode('_____', $this->formInput->getVar('company'));
                $franchiseData = explode('_____', $this->formInput->getVar('franchise'));
                $companyId = $companyData[0];
                $franchiseId = $franchiseData[0];
               
                $tankId = $this->formInput->getVar('tank');

                $data['companyDetails'] = $this->formInput->getVar('company');
                $data['structureLabelCountDetail'] = $this->formInput->getVar('structureLabelCount');

                if($this->formInput->getVar('structureLabelCount')):
                    $data['structureLabelCount']        =   $this->formInput->getVar('structureLabelCount');

                    for($i=2; $i <= $data['structureLabelCount']; $i++):
                        if($this->formInput->getVar('structure_'.$i)):
                            $structure      =   explode("_____",$this->formInput->getVar('structure_'.$i));
                            $data['structure_'.$i]      =   $this->formInput->getVar('structure_'.$i);
                        else:
                            $data['structure_'.$i]      =   '';
                        endif;
                    endfor;
                endif;
                $data['franchise'] = $this->formInput->getVar('franchise');
                $data['tank'] = $this->formInput->getVar('tank');
               
               
               

                $dataArray['url'] = apiBackendBaseUrl . '/mis/get-receivefuel-report?companyId=' . $companyId .'&franchiseId=' . $franchiseId . '&tankId=' . $tankId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;

                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = array();
                    $dataArray['dataType'] = 'GET';


                    $returnData = getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['reportData'] = $returnData['data']['data'];
                        $totalRows = $returnData['data']['count'];
                        $data['totalReceiveQuantity'] = $returnData['data']['totalReceiveQuantity'];

                        $data['downloadExcelURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId  . "&franchiseId=" . $franchiseId . '&tankId=' . $tankId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=excel' . '&skip=' . $pageOffset . '&limit=' . $length;
                        
                        $data['downloadPdfURL'] = getCurrentControllerPath('downloadData') . '?companyId=' . $companyId  . "&franchiseId=" . $franchiseId . '&tankId=' . $tankId . "&startDate=" . $startDate . "&endDate=" . $endDate . '&type=pdf' . '&skip=' . $pageOffset . '&limit=' . $length; 
                        // Go to product wise detail Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        // return redirect()->to(session('receiveWiseDetailsJPSData'));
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
         $dataArray['url']                   =   apiBackendBaseUrl . '/companies/get-all';
         $dataArray['Authorization']         =   $this->accessToken;
         $dataArray['postData']              =   array();
         $dataArray['dataType']              =   'GET';
         $returnData                         =   getDataFromAPI($dataArray);
         if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
             $data['companiesData']               =   $returnData['data']['data'];
         else:
             $data['companiesData']               =   array();
         endif;
           // Get All Franchise List
           $dataArray['url']                   =   apiBackendBaseUrl . '/franchises/get-all';
           $dataArray['Authorization']         =   $this->accessToken;
           $dataArray['postData']              =   array();
           $dataArray['dataType']              =   'GET';
           $returnData                         =   getDataFromAPI($dataArray);
           if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
               $data['franchisesData']               =   $returnData['data']['data'];
           else:
               $data['franchisesData']               =   array();
           endif;

         
         if(session('FRONT_USER_OWN_LABEL') == 23 ):
             // Get parent detail
                $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups/details/'.session('FRONT_USER_ID');
                $dataArray['Authorization']         =   $this->accessToken;
                $dataArray['postData']              =   array();
                $dataArray['dataType']              =   'GET';
                $returnData                         =   getDataFromAPI($dataArray);
                        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                            $data['userGroupData']               =   $returnData['data']['data'];
                            
                        else:
                            $data['userGroupData']               =   array();
                        endif;

                if (!empty($data['userGroupData'])):
                    foreach ($data['userGroupData']['parentsDetails'] as $parentInfo): 
                        if($parentInfo['parentLabel'] ==  1):
                            $data['userCompanyId'] = $parentInfo['parentId'];
                            foreach ( $data['companiesData']  as $companyInfo): 
                                if( $parentInfo['parentId'] == $companyInfo['_id']):
                                    $data['companieData']  = $companyInfo;
                                endif;
                            endforeach;
                        endif;
                        if($parentInfo['parentLabel'] ==  22):
                            $data['userFranchiseId'] = $parentInfo['parentId'];
                            foreach ( $data['franchisesData']  as $franchiseInfo): 
                                if( $parentInfo['parentId'] == $franchiseInfo['_id']):
                                    $data['franchiseData']  = $franchiseInfo;
                                endif;
                            endforeach;
                        endif;
                    endforeach;
                endif;
              
         endif;
        

        
 

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('ADDAM | Receive Fuel Report');
        return $this->layouts->renderView('MIS/ReceiveFuel/ReceiveFuelReport.php', $data);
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

            if ($parentData[1] <= 21  ):
                $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $parentData[0] . '&parentLabel=' . $parentData[1] . '&ownLabel=22';
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = array();
                $dataArray['dataType'] = 'GET';
                $returnData = getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $franchiseData = $returnData['data']['data'];
                endif;

                if($franchiseData):
                    $html = '<div class="col-lg-3 col-md-4 col-12" id ="franchiseTagId"><div class="form-group"><label for="franchise">Customer Name  <span class="required">*</span></label><select name="franchise" id="franchise" class="form-control rounded required ">';
                    $html .= '<option value="Default_____22" selected="selected">Select Customer</option>';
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
    public function downloadData()
    {

        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $repTempFields = array();
        $reportData = array();
        $templateAllData = array();
        
       
             /////////////////start: get template fields //////////////////
               
             // Fetching User Template field data 
                $dataArrayUTemp['url']                   =   apiBackendBaseUrl . '/templates/get-user-template-by-userid?userId='. session('FRONT_USER_ID') . '&templateTypeOrder=11';
                $dataArrayUTemp['Authorization']         =   $this->accessToken;
                $dataArrayUTemp['postData']              =   array();
                $dataArrayUTemp['dataType']              =   'POST';
                $returnData                         =   getDataFromAPI($dataArrayUTemp);
                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $templateAllData               =   $returnData['data']['data'];
                else:
                    $templateAllData                =   array();
                endif;

                if(empty($templateAllData) && session('FRONT_USER_USER_TYPE') == 0 && session('FRONT_USER_OWN_LABEL') == 0):
                    $data['error'] = $returnData['message'];

                endif;

                // Fetching super User data 
                $dataArrayAllU['url']                   =   apiBackendBaseUrl . '/templates/getAllUserData';
                $dataArrayAllU['Authorization']         =   $this->accessToken;
                $dataArrayAllU['postData']              =   array();
                $dataArrayAllU['dataType']              =   'GET';
                $returnData                         =   getDataFromAPI($dataArrayAllU);
                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $data['userData']               =   $returnData['data']['data'];
                else:
                    $data['userData']               =   array();
                endif;
                
                $superUserId = '';
                if( $data['userData']):
                    
                    foreach($data['userData'] as $userDataInfo):
                        if($userDataInfo['userType'] == 0 && $userDataInfo['ownLabel'] == 0 ):
                            $superUserId = $userDataInfo['_id'];
                        endif;
                    endforeach;
                endif;
                
                
                
                        if(empty($templateAllData) && session('FRONT_USER_USER_TYPE') != 0 && session('FRONT_USER_OWN_LABEL') != 0):
                            // die("test form input 2");
                            $dataArrayUserTemp['url']                   =   apiBackendBaseUrl . '/templates/get-user-template-by-userid?userId=' . $superUserId . '&templateTypeOrder=11'; // userid for testing ,  
                            $dataArrayUserTemp['Authorization']         =   $this->accessToken;
                            $dataArrayUserTemp['postData']              =   array();
                            $dataArrayUserTemp['dataType']              =   'POST';
                            $returnData                         =   getDataFromAPI($dataArrayUserTemp);
                            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                                $templateAllData               =   $returnData['data']['data'];
                            else:
                                $templateAllData               =   array();
                                $data['error'] = $returnData['message'];
                            endif;
                        
                        endif;
                        
                if(!empty($templateAllData)):
                        for($i=1; $i<=count( $templateAllData[0]['templateFields']);$i++):
                    
                            foreach($templateAllData[0]['templateFields'] as $templateFieldsInfo):
                                if($i == $templateFieldsInfo['order'] ):
                                $getTemplateData = $this->LoginModel->getTemplateFieldData($templateFieldsInfo['templateId']);
                                
                                        if($getTemplateData):
                                                $getTemplateData['order'] = $templateFieldsInfo['order'];
                                                array_push($repTempFields, $getTemplateData );
                                        endif;
                                endif;
                            endforeach;
                    endfor;
                endif;

   

                  ///////////end: template fields data //////////////


              ///////////start: fetch  data records //////////////

                if($this->formInput->getVar('franchiseId') && $this->formInput->getVar('startDate')&& $this->formInput->getVar('endDate') ):
                    $length             =   100000;
                    $pageOffset              =   0;

                    if($this->formInput->getVar('companyId')):
                        $companyId     =   $this->formInput->getVar('companyId');
                    endif;

                    $postField['franchiseId']       =   '';
                    if($this->formInput->getVar('franchiseId')):
                        $franchiseId   =   $this->formInput->getVar('franchiseId');
                    endif;
                    $postField['tankId']       =   '';
                    if($this->formInput->getVar('tankId')):
                        $tankId   =   $this->formInput->getVar('tankId');
                    endif;

                    $startDate     =   '';
                    $endDate      =   '';

                    if($this->formInput->getVar('startDate')):
                        $startDate   =   $this->formInput->getVar('startDate');
                    
                    endif;
                    if($this->formInput->getVar('endDate')):
                    
                        $endDate   =   $this->formInput->getVar('endDate');
                    endif;
                    
                
                    $dataArrayRep['url'] = apiBackendBaseUrl . '/mis/get-receivefuel-report?companyId=' . $companyId .'&franchiseId=' . $franchiseId . '&tankId=' . $tankId . '&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;

                    $dataArrayRep['Authorization'] = $this->accessToken;
                    $dataArrayRep['postData']      =   array();
                    $dataArrayRep['dataType']      = 'GET';


                    $returnData = getDataFromAPI($dataArrayRep);
                

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $reportData = $returnData['data']['data'];

                        // $totalRows = $returnData['data']['count'];
                        $data['totalReceiveQuantity'] = $returnData['data']['totalReceiveQuantity'];

                        
                        // Go to  franchisewise summary view Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                    else:
                        // Show asset error 
                        $data['error'] = $returnData['message'];
                    endif;
                endif;
             ///////////end: fetch  data records //////////////



        if (!empty($reportData) && !empty($repTempFields)) {
            $file_name = WRITEPATH . 'exports/receiveFuelReport';
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $letter = "A";
            foreach ($repTempFields as $field) {
                $sheet->setCellValue($letter++ . '1', $field['fieldDisplayName']);
            }

            $count = 2;
            foreach ($reportData as $row) {
                $letter = "A";
                foreach ($repTempFields as $field) {
                if($field['populateType'] == 'Y'): 
                            $currentFieldValue = isset($row[$field['populateOn']][$field['fieldName']])?$row[$field['populateOn']][$field['fieldName']]:''; 
                        else: 
                                if($field['fieldName'] == 'fuelingStartTime' || $field['fieldName'] == 'fuelingStopTime' || $field['fieldName'] == 'createdDate'): 
                                $currentFieldValue = isset($row[$field['fieldName']])?date('F d Y H:i:s',strtotime($row[$field['fieldName']])):''; 
                                elseif($field['fieldName'] == 'price' || $field['fieldName'] == 'volume' || $field['fieldName'] == 'amount'):
                                $currentFieldValue =  isset($row[$field['fieldName']])?number_format($row[$field['fieldName']],2):'';
                                else: 
                                    $currentFieldValue = isset($row[$field['fieldName']])?$row[$field['fieldName']]:''; 
                                endif;
                endif; 

                    $sheet->setCellValue($letter++ . '' . $count, $currentFieldValue);
                }

                $count++;
            }
            $fileType = "";
            $fileType = $this->formInput->getVar('type');
            if ($fileType === "excel") {
                $file_name .= '.xlsx';

                $writer = new Xlsx($spreadsheet);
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
                $dompdf->setOrientation('landscape');
                $dompdf->setPaperSize(64);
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

    public function getTanksForFranchisee($getFranchiseData = "")
    {
        $franchiseData = explode('_____', $this->formInput->getVar('franchiseData'));
        $franchiseId = $franchiseData[0];
        
        $dataArray['url'] = apiBackendBaseUrl . '/tanks/get-all/?franchiseId=' . $franchiseId;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $tankData = $returnData['data']['data'];
        endif;
        if(!empty($tankData)):

            $html = '<div class="col-lg-3 col-md-4 col-12" id ="tankTagId"><div class="form-group"><label for="tank">Tank Name  <span class="required">*</span></label><select name="tank" id="tank" class="form-control rounded required ">';
            $html .= '<option value="" selected="selected">Select Tank</option>';
            foreach ($tankData as $tankInfo):
                $select = '';
                $html .= '<option value="' . $tankInfo['_id'] . '"  ' . $select . '>' . $tankInfo["tankName"] . '</option>';
            endforeach;
            $html .= '</select></div></div></div>';
        endif;
        echo $html;


  }
}
