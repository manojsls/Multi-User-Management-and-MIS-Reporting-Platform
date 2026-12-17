<?php
namespace App\Controllers\Master\Templates;
use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Usertemplatelisting extends BaseController
{
    protected $LoginModel;
    protected $db;

    public function __construct()
    {
        $this->LoginModel = new LoginModel();
        $this->db = \Config\Database::connect();
    }
    
    /***********************************************************************
    ** Function name : managedata
    ** Developed By : Manoj Kumar
    ** Purpose  : This function used for Master Template listing
    ** Date : 16 DECEMBER 2023
    ************************************************************************/
    public function managedata()
    {  
        
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $data['allData'] = array();
        $totalRows = 1;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('managedata');
        $this->session->set('JPSUserTemplateListing', currentFullUrl());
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
            $sValue = $this->formInput->getVar('search');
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
           $userId =  session('FRONT_USER_ID'); // this user id only used for not nullable userId at backend 
           $userType =  session('FRONT_USER_USER_TYPE'); 
        $dataArray['url']                   =   apiBackendBaseUrl.'/templates/getUserTemplateData?userType='.$userType.'&userId='.$userId.'&templateFor=1&skip='.$pageOffset.'&limit='.$length;
        // echo   $dataArray['url'] ;die("test");
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['allData'] = $returnData['data']['data'];
            $totalRows = $returnData['data']['count'];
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

      

        $this->layouts->set_title('User Template Listing');
        return $this->layouts->renderView('Master/Templates/Usertemplatelisting/ManageUserTemplates',$data);
    }   // END OF FUNCTION 

    /* * *********************************************************************
     * * Function name : addeditdata
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for add edit data
     * * Date : 16 DECEMBER 2023
     * * **********************************************************************/
    public function addeditdata($editId='')
    {   
        $authCheck = $this->LoginModel->authCheck('add_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        if ($editId):
            $authCheck = $this->LoginModel->authCheck('edit_data');
            if ($authCheck != 'success'):
                return redirect()->to($authCheck);
            endif;
        endif;
        
        

        $data['error']                      =   '';
        $data['PERERROR']                   =   '';
        $data['editData']                   =   array();
        $data['editId']                     =   $editId;

      
        
        if($this->formInput->getVar('saveChanges')): 
            $error = 'Yes';
                        $rules = [
                    'templateName' => ['label'  => 'Template Name', 'rules'  => 'required'],
                    'templateType' => ['label'  => 'Template Type', 'rules'  => 'required'],
                    'TotalField' => ['label'  => 'Total Field', 'rules'  => 'required'],
                    'TotalFieldCount' => ['label'  => 'Total Field Count', 'rules'  => 'required'],
                    'userId' => ['label'  => 'user Id', 'rules'  => 'required']
                    ];



            $TotalFieldCount                            =   $this->formInput->getVar('TotalFieldCount');
            if($TotalFieldCount):  
                for($i=1; $i <= $TotalFieldCount; $i++):
                    //$rules['templateFields_'.$i] = array('label'  => 'Template Field '.$i, 'rules'  => 'required');
                    //$rules['templateFieldsOrder_'.$i] = array('label'  => 'Template Field '.$i, 'rules'  => 'required');
                    if($this->formInput->getVar('templateFields_'.$i) && $this->formInput->getVar('templateFieldsOrder_'.$i)):
                        $error                      =   'No';
                    endif;
                endfor;
            endif;
            if($error == 'Yes'):
                $data['error']                          =   'Please select atleast ine fields';
            endif;

            if ($this->validate($rules) && $error == 'No'):

                $postField['userId']                    =  $this->formInput->getVar('userId');
                $postField['templateName']              =   $this->formInput->getVar('templateName');
                $postField['templateType']              =   $this->formInput->getVar('templateType');

                $noCoNo                                 =   0;
                $TotalFieldCount                        =   $this->formInput->getVar('TotalFieldCount');
                if($TotalFieldCount):  
                    for($i=1; $i <= $TotalFieldCount; $i++):
                        if($this->formInput->getVar('templateFields_'.$i) && $this->formInput->getVar('templateFieldsOrder_'.$i)):
                            $postField['templateFields'][$noCoNo]  =   array("templateId"=>$this->formInput->getVar('templateFields_'.$i),
                                                                             "order"=>$noCoNo+1);
                            $noCoNo++;
                        endif;
                    endfor;
                endif; 

                $postField['templateFor']               =   1; //  0: master template ,  1: usertemplate

                // echo "<pre/>";print_r($postField);die("test temp");
                if ($editId):
                    $dataArray['url'] = apiBackendBaseUrl . '/templates/updateTemplate/' . $editId;
                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType'] = 'POST';
                    $returnData = getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['editData'] = $returnData['data']['data'];
                        // Go to Master Template Listing Page

                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSUserTemplateListing'));
                    else:
                        // Show asset error 

                        $data['error'] = $returnData['message'];
                    endif;
                else:

                    $dataArray['url'] = apiBackendBaseUrl . '/templates/addTemplate';
                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType'] = 'POST';
                    $returnData = getDataFromAPI($dataArray);


                    if ($returnData['statusCode'] == 201 && isset($returnData['data']['data'])):
                        $createdAsset = $returnData['data']['data'];

                        // Go to Master Template Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSUserTemplateListing'));
                    else:
                        // Show asset error 
                        $data['error'] = $returnData['message'];
                    endif;
                endif;
                
            endif;
        endif;

        if($editId):
           
            $dataArray['url'] = apiBackendBaseUrl . '/templates/templateDetails/' . $editId;
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData'] = $returnData['data']['data'];
            else:
                $data['editData'] = array();
            endif;
        endif;
// fetch user type from user table
        $dataTempTypeArray['url']                   =   apiBackendBaseUrl.'/templates/getAllUserData';
        $dataTempTypeArray['Authorization'] = $this->accessToken;
        $dataTempTypeArray['postData'] = array();
        $dataTempTypeArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataTempTypeArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['userData'] = $returnData['data']['data'];
            // $totalRows = $returnData['data']['count'];
        else:
            $data['userData']            =   array();


        endif;
// fetch template type from master table
        $dataTempTypeArray['url']                   =   apiBackendBaseUrl.'/templateData/get-template-type-data';
        $dataTempTypeArray['Authorization'] = $this->accessToken;
        $dataTempTypeArray['postData'] = array();
        $dataTempTypeArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataTempTypeArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['templateTypeData'] = $returnData['data']['data'];
            // $totalRows = $returnData['data']['count'];
        else:
            $data['templateTypeData']            =   array();


        endif;

        // fetch template fields from master table
        $dataTempFieldArray['url']                   =   apiBackendBaseUrl.'/templateData/get-template-fields-data';
        $dataTempFieldArray['Authorization'] = $this->accessToken;
        $dataTempFieldArray['postData'] = array();
        $dataTempFieldArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataTempFieldArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['templateFieldsData'] = $returnData['data']['data'];
            // $totalRows = $returnData['data']['count'];
        else:
            $data['templateFieldsData']          =   array();
        endif;
        // echo "<pre/>";print_r($data['allTempFieldData']);die("test field");

        

        $data['forAction']                       =   currentFullUrl(); 

        $this->layouts->set_title('Add/edit User Template Listing');
        return $this->layouts->renderView('Master/Templates/Usertemplatelisting/Addeditdata',$data);
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : addeditdata
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for add edit data
     * * Date : 16 DECEMBER 2023
     * * **********************************************************************/
    public function manageorder($editId='')
    {       
        $data['error']                      =   '';
        $data['PERERROR']                   =   '';
        $data['editData']                   =   array();
        $data['editId']                     =   $editId;
        $templateFieldsArrData = array();
        $templateFieldsArr = array();
        $templateFieldCount = 0;

        $authCheck          =   $this->LoginModel->authCheck('edit_data');
        if($authCheck != 'success'): return redirect()->to($authCheck); endif;

        if($editId):
            $dataArray['url']                   =   apiBackendBaseUrl.'/templates/templateDetails/'.$editId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray); 
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $templateFieldsArrData               =   $returnData['data']['data'];
                $templateFieldCount               =   count( $templateFieldsArrData['templateFields']  );
                // echo "<pre/>";print_r($templateFieldsArrData );die("test");

                for($i=1; $i<=$templateFieldCount;$i++):
                    foreach($templateFieldsArrData['templateFields']   as $templateFieldsArrInfo):
                        if($i == $templateFieldsArrInfo['order'] ):
                            array_push($templateFieldsArr, $templateFieldsArrInfo);
                        endif;
                    endforeach;

                endfor;
                $data['templateFieldsData'] = $templateFieldsArr;
            endif;
        else:
            return redirect()->to(session('backendMasterTemplateJPSData'));
        endif;

        $this->layouts->set_title('User Template Fiels Order');
        return $this->layouts->renderView('Master/Templates/Usertemplatelisting/Manageorder',$data);
    }   // END OF FUNCTION

    /***********************************************************************
    ** Function name : updatefieldsorder
    ** Developed By : Manoj Kumar
    ** Purpose  : This function used for change status
    ** Date : 16 DECEMBER 2023
    ************************************************************************/
    function updatefieldsorder($editId='')
    {  
        $authCheck          =   $this->LoginModel->authCheck('edit_data');
        if($authCheck != 'success') return redirect()->to($authCheck);

        if($this->formInput->getVar('orders')):
            $ordersStr      =   $this->formInput->getVar('orders');
            $orders         =   explode(', ', $ordersStr);
            if ($orders):
                $noCoNo     =   1;
               
                foreach($orders as $order) {
                    $fieldId = substr($order, strlen('order_'));
                    $postField['templateFields'][$noCoNo]  =   array("_id"=>$fieldId,
                                                                     "order"=>$noCoNo);
                    $noCoNo++;
                }
                // $postField['userId']                    =   "";
                // $postField['templateFor']               =   0;
                $postField['templateEditId']                    =   $editId;

            $dataArray['url']                   =   apiBackendBaseUrl.'/templates/manage-template-field-order/'.$editId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
            $dataArray['dataType']              =   'POST';
            $returnData                         =   getDataFromAPI($dataArray); 

            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                echo 'Success'; 
                // die;
            else:                    echo 'Error'; 
            // die;

                        endif; 
              
            endif;
        else:
            echo 'Error'; 
            // die;
        endif;
    }

    /***********************************************************************
    ** Function name : changestatus
    ** Developed By : Manoj Kumar
    ** Purpose  : This function used for change status
    ** Date : 16 DECEMBER 2023
    ************************************************************************/
    function changestatus( $id = '')
    {  
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        $dataArray['url'] = apiBackendBaseUrl . '/templates/updateStatus/' . $id;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'POST';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSUserTemplateListing'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSUserTemplateListing'));
        endif;
    }

    /***********************************************************************
    ** Function name : deletedata
    ** Developed By : Manoj Kumar
    ** Purpose  : This function used for delete data
    ** Date : 16 DECEMBER 2023
    ************************************************************************/
    /*
    function deletedata($deleteId='')
    {  
        $authCheck          =   $this->LoginModel->authCheck('delete_data');
        if($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']                   =   apiBackendBaseUrl.'master/delete-template?templateFor=0&userId=&dataId='.$deleteId;
        $dataArray['Authorization']         =   $this->LoginModel->getUserTokenFromTable();
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'DELETE';
        $returnData                         =   getDataFromAPI($dataArray); 
    
        $this->session->setFlashdata('alert_success',lang('statictext.deleteSuccess'));
        return redirect()->to(session('backendMasterTemplateSHPCLDRISHTIData'));
    }
    */

    /***********************************************************************
    ** Function name : blockUnblockdata
    ** Developed By : Manoj Kumar
    ** Purpose  : This function used for Block Unblock data
    ** Date : 16 DECEMBER 2023
    ************************************************************************/
    function blockUnblockdata($changeStatusId='',$statusType='')
    {  
        $authCheck          =   $this->LoginModel->authCheck('edit_data');
        if($authCheck != 'success') return redirect()->to($authCheck);

        $postField['status']                =   $statusType;

        $rawData                            =   json_encode($postField, JSON_UNESCAPED_SLASHES);
        $dataArray['url']                   =   apiBackendBaseUrl.'master/change-template-status?templateFor=0&userId=&dataId='.$changeStatusId;
        $dataArray['Authorization']         =   $this->LoginModel->getUserTokenFromTable();
        $dataArray['postData']              =   $rawData;
        $dataArray['dataType']              =   'POST';
        $returnData                         =   getDataFromAPI($dataArray); 

        $this->session->setFlashdata('alert_success',lang('statictext.statusSuccess'));
        return redirect()->to(session('backendMasterTemplateSHPCLDRISHTIData'));
    }
}
