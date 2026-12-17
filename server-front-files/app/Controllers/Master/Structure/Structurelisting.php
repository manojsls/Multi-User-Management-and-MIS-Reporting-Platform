<?php

namespace App\Controllers\Master\Structure;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class StructureListing extends BaseController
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

        $data['error']                      =   '';
        $data['allData']                    =   array();
        $totalRows                          =   1;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl                  =   getCurrentControllerPath('managedata');
        $this->session->set('JPSbackendStructureListing', currentFullUrl());
        $paginationqStringdata              =   explode('?', currentFullUrl());
        $paginationSuffix                   =   isset($paginationqStringdata[1]) ? '?' . $paginationqStringdata[1] : '';
        if ($this->formInput->getVar('length') == 'All'):
            $length                         =   100000000;
            $data['length']                 =   $this->formInput->getVar('length');
        elseif ($this->formInput->getVar('length')):
            $length                         =   $this->formInput->getVar('length');
            $data['length']                 =   $this->formInput->getVar('length');
        else:
            $length                         =   SHOW_NO_OF_DATA;
            $data['length']                 =   SHOW_NO_OF_DATA;
        endif;

        if ($this->formInput->getVar('search')):
            $sValue                         =   $this->formInput->getVar('search');
            $data['search']                 =   $sValue;
            $uri = new \CodeIgniter\HTTP\URI(str_replace('/index.php/', '/', current_url(true)));
            $search                         =   $uri->getQuery(['only' => ['search']]);
        else:
            $data['search']                 =   '';
            $search                         =   'search=';
        endif;

        if ($this->formInput->getVar('page')):
            $page                           =   $this->formInput->getVar('page');
            $pageOffset                     =   (($page - 1) * $length);
            $data['page']                   =   $this->formInput->getVar('page');
        else:
            $page                           =   0;
            $pageOffset                     =   0;
            $data['page']                   =   1;
        endif;
        #################  PAGINATION FIRST PART END HERE  #########################

        $dataArray['url'] = apiBackendBaseUrl . '/structures?skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['allData'] = $returnData['data']['data'];
            $totalRows = $returnData['data']['count'];
        endif;

        #################  PAGINATION SECOND PART START HERE  #########################
        // $totalRows                          =   $returnData['response']['result']['count'];

        $data['paginationData']             =   $this->pager->makeLinks($page, $length, $totalRows, 'bpcl_full');

        $data['forAction']                  =   $paginationBaseUrl;
        if ($totalRows):
            $first                          =   (int)($pageOffset) + 1;
            $data['first']                  =   $first;

            if ($data['length'] == 'All'):
                $pageData                   =   $totalRows;
            else:
                $pageData                   =   $data['length'];
            endif;

            $last                           =   ((int)($pageOffset) + $pageData) > $totalRows ? $totalRows : ((int)($pageOffset) + $pageData);
            $data['noOfContent']            =   'Showing ' . $first . '-' . $last . ' of ' . $totalRows . ' items';
        else:
            $data['first']                  =   1;
            $data['noOfContent']            =   '';
        endif;
        #################  PAGINATION SECOND PART END HERE  #########################

        $this->layouts->set_title('Structure Listing');
        return $this->layouts->renderView('Master/Structure/Structurelist', $data);
    }

    public function addeditdata($editId = '')
    {
        $authCheck = $this->LoginModel->authCheck('add_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        if ($editId) :
            $authCheck = $this->LoginModel->authCheck('edit_data');
            if ($authCheck != 'success') : return redirect()->to($authCheck);
            endif;
        endif;

        $data['error']                      =   '';
        $data['PERERROR']                   =   '';
        $data['editData']                   =   array();
        $data['editId']                     =   $editId;
        $data['currUserType']               = session('FRONT_USER_USER_TYPE');
        $data['companiesData']              =   array();

        // print_r('<pre/>'); print_r($this->formInput->getVar()); die();

        if ($this->formInput->getVar('saveChanges')):
            $error = 'NO';

            //Set rules 
            $rules = [
                'name' => ['label'  => 'name', 'rules'  => 'required|min_length[3]'],
                'contactPersonName' => ['label'  => 'Details', 'rules'  => 'required|min_length[3]'],
                'company' => ['label'  => 'company', 'rules'  => 'required'],
                'structureLabelCount' => ['label'  => 'Structure Count', 'rules'  => 'required']
            ];

            if ($this->formInput->getVar('structureLabelCount')):
                for ($pi = 2; $pi <= $this->formInput->getVar('structureLabelCount'); $pi++):
                    $rules['structure_' . $pi] = array('label'  => 'Structure' . numberToString($pi, 'long'), 'rules'  => 'required');
                endfor;
            endif;

            // print_r('<pre/>'); print_r($this->formInput->getVar()); die();
            // print_r('<pre/>'); print_r($rules); die();

            if ($this->validate($rules) && $error == 'NO'):
                $postField['name'] = $this->formInput->getVar('name');
                $postField['contactPersonName'] = $this->formInput->getVar('contactPersonName');

                $parentIndex = 0;
                $companyPInfo = explode('_____', $this->formInput->getVar('company'));
                $postField['parentsData'][$parentIndex] = array("parentId" => $companyPInfo[0], "parentLabel" => $companyPInfo[1]);

                if ($this->formInput->getVar('structureLabelCount')):
                    for ($pi = 2; $pi <= $this->formInput->getVar('structureLabelCount'); $pi++):
                        $parentIndex++;
                        $userlabelPInfo = explode('_____', $this->formInput->getVar('structure_' . $pi));
                        if ($userlabelPInfo[0] != 'Default'):
                            $postField['parentsData'][$parentIndex] = array("parentId" => $userlabelPInfo[0], "parentLabel" => $userlabelPInfo[1]);
                        endif;
                    endfor;
                endif;

                $postField['ownLabel']                  =   ($parentIndex + 1);
                $postField['dataId']                    =   $editId;

                // print_r('<pre/>'); print_r($postField); die();
                if (empty($editId)):
                    $PrawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $PdataArray['url'] = apiBackendBaseUrl . '/structures';
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);

                    if ($PreturnData['statusCode'] == 201 && isset($PreturnData['data']['data'])):
                        $result = $PreturnData['data']['data'];

                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSbackendStructureListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                else:
                    $PrawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $PdataArray['url'] = apiBackendBaseUrl . '/structures/update/'. $editId;
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);

                    if ($PreturnData['statusCode'] == 200 && isset($PreturnData['data']['data'])):
                        $result = $PreturnData['data']['data'];

                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSbackendStructureListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                endif;
            endif;
        endif;

        if ($editId):
            $dataArray['url'] = apiBackendBaseUrl . '/structures/details/' . $editId;
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData']               =   $returnData['data']['data'];
                if ($data['editData']['parentsDetails']):
                    $data['companyDetails']     =   array();
                    $data['parentsDetails']     =   array();
                    array_push($data['parentsDetails'], '0_____0');
                    array_push($data['parentsDetails'], '0_____0');
                    $pi = 0;
                    foreach ($data['editData']['parentsDetails'] as $parentsDetailsInfo):
                        if ($pi == 0):
                            array_push($data['companyDetails'], $parentsDetailsInfo['parentId'] . '_____' . $parentsDetailsInfo['parentLabel']);
                        else:
                            array_push($data['parentsDetails'], $parentsDetailsInfo['parentId'] . '_____' . $parentsDetailsInfo['parentLabel']);
                        endif;
                        $pi++;
                    endforeach;
                else:
                    $data['companyDetails']      =   array();
                    $data['parentsDetails']      =   array();
                endif;
            else:
                $data['editData']                =   array();
            endif;
        endif;

        // Get All COmpanies List

        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $dataArray['url']                   =   apiBackendBaseUrl . '/companies/get-all';
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['companiesData']               =   $returnData['data']['data'];
            endif;
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Structure Listing');
        return $this->layouts->renderView('Master/Structure/Addeditdata', $data);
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
            $html = '<div class="col-lg-4 col-md-6 col-12"><div class="form-group"><label for="middle-name">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger">';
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
            if ($parentData[1] == 1):
            endif;
            $html = '<div class="col-lg-4 col-md-6 col-12"><div class="form-group"><label for="middle-name">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger"><option value="Default_____' . $currStructureLabel . '" selected="selected">Select Structure</option></select></div></div></div>';
        endif;
        echo $html;
        die;
    }

    public function changestatus($changeStatusId = '', $statusType = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $getResult = $this->LoginModel->updateSingleDataFromTable('login_mast', array('login_id' => $changeStatusId), array('status' => $statusType));
        if ($getResult) :
            $this->session->setFlashdata('alert_success', lang('statictext.statusSuccess'));
        else :
            $this->session->setFlashdata('alert_success', lang('statictext.updateError'));
        endif;

        return redirect()->to(session('backendCompanyOwnerData'));
    }

    public function deleteOwner($deleteId = '')
    {
        $authCheck          =   $this->LoginModel->authCheck('delete_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $deleteModuleId = array('login_id' => $deleteId);
        $this->LoginModel->deleteDataToTable('login_mast', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_first_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_second_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_third_module_permission', $deleteModuleId);

        $this->session->setFlashdata('alert_success', lang('statictext.deleteSuccess'));
        return redirect()->to(session('backendCompanyOwnerData'));
    }
}
