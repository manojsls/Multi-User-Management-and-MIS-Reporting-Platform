<?php

namespace App\Controllers\Generalsettings\Template;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Templatefieldlisting extends BaseController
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
        $rowsCount = 0;

        #################  PAGINATION FIRST PART START HERE  #########################
        // $paginationBaseUrl                  =   getCurrentControllerPath('listOwner');
        $paginationBaseUrl                  =   currentFullUrl();
        $this->session->set('JPSgeneralSettingsTemplateFieldListing', currentFullUrl());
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
            $sValue                         =   $this->formInput->getVar('search');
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

        
        $dataArray['url']                   =   apiBackendBaseUrl . '/templateData?skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die('Bearer '. session('FRONT_USER_LOGIN_TOKEN'));

        $data['allData'] = $returnData['data']['data'];
        $rowsCount = $returnData['data']['count'];

        #################  PAGINATION SECOND PART START HERE  #########################
        if ($rowsCount) :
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

        $this->layouts->set_title('Template Field Listing');
        return $this->layouts->renderView('GeneralSettings/TemplateData/TemplateField/TemplateFieldList', $data);
    }

    public function addeditdata($editId = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        if ($editId) :
            $authCheck = $this->LoginModel->authCheck('edit_data');
            if ($authCheck != 'success') : return redirect()->to($authCheck);
            endif;
        else :
            $authCheck = $this->LoginModel->authCheck('add_data');
            if ($authCheck != 'success') : return redirect()->to($authCheck);
            endif;
        endif;

        $data['error'] =   '';
        $data['PERERROR'] = '';
        $data['editData'] = array();
        $data['editId'] = $editId;

        if ($this->formInput->getVar('saveChanges')) :

            $error = false;
            $rules = [
                'fieldName' => ['label'  => 'Field Name', 'rules'  => 'required'],
                'fieldDisplayName' => ['label'  => 'Field Display Name', 'rules'  => 'required'],
                'order' => ['label'  => 'Order', 'rules'  => 'required|min_length[1]'],
                'populateType' => ['label'  => 'Populate Type', 'rules'  => 'required'],
            ];

            if ($this->formInput->getVar('populateType') == 'Y'):
                $rules['populateOn'] = array('label'  => 'Populate On', 'rules'  => 'required');
           
            endif;


            if ($this->validate($rules)):

                $postField['fieldName'] = $this->formInput->getVar('fieldName');
                $postField['fieldDisplayName'] = $this->formInput->getVar('fieldDisplayName');
                $postField['order'] = $this->formInput->getVar('order');
                $postField['populateOn'] = $this->formInput->getVar('populateOn');
                $postField['populateType'] = $this->formInput->getVar('populateType');

                if ($this->formInput->getVar('populateType') == 'Y'):
                    $postField['populateOn']          =   $this->formInput->getVar('populateOn');
                else:
                    $postField['populateOn']          =   "";

                endif;
                // echo "<pre/>";print_r($postField);die("test2");
                if ($editId) :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/templateData/templateFieldUpdate/' . $editId;
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);
                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['editData'] = $returnData['data']['data'];
                        
                        // Go to template Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSgeneralSettingsTemplateFieldListing'));
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                else :    

                    $dataArray['url']                   =   apiBackendBaseUrl . '/templateData';
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 201 && isset($returnData['data']['data'])):
                        $createdUser = $returnData['data']['data'];

                        // Go to Template Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSgeneralSettingsTemplateFieldListing'));
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/templateData/templateFieldDetails/' . $editId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData']               =   $returnData['data']['data'];
            else:
                $data['editData']               =   array();
            endif;
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Template Field Listing');
        return $this->layouts->renderView('GeneralSettings/TemplateData/TemplateField/AddeditTemplateField', $data);
    }   // END OF FUNCTION

   
    public function changestatus($id = '')
    {
        
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']                   =   apiBackendBaseUrl . '/templateData/templateFieldStatus/' . $id;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'POST';
        $returnData                         =   getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSgeneralSettingsTemplateFieldListing'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSgeneralSettingsTemplateFieldListing'));
        endif;
    }
}
