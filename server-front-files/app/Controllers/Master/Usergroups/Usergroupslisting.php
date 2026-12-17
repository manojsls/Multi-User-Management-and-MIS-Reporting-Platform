<?php

namespace App\Controllers\Master\Usergroups;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class UsergroupsListing extends BaseController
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
        $this->session->set('JPSbackendUserGroupListing', currentFullUrl());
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

        $dataArray['url'] = apiBackendBaseUrl . '/userGroups?skip=' . $pageOffset . '&limit=' . $length;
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

        $this->layouts->set_title('User Group Listing');
        return $this->layouts->renderView('Master/Usergroups/UserGroupList', $data);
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
        $data['menuPerData'] = array();
        $data['editId'] = $editId;
        $data['menuData'] = array();
        $data['currUserGroupFor'] =   '';
        //$data['NotPerModule'] = array('1010000000','1020000000','1030000000','1040000000','1050100000');
        $data['NotPerModule'] = array('1010000000','1020000000','1040000000','1050100000');
        if(PRESET_TYPE == "Keyboard"):
            foreach(NOT_PER_MODULE as $not_per_module):
                array_push($data['NotPerModule'],$not_per_module);
            endforeach;
        endif;

        // Fetching User Modules From Backend 
        $dataArray['url']                   =   apiBackendBaseUrl . '/userModules';
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['menuData'] = $returnData['data']['data'];
        else:
            $data['menuData'] = array();
        endif;

        
        if ($this->formInput->getVar('saveChanges')) :
            // print_r('<pre/>'); print_r($this->formInput->getVar()); die();
            $error = false;
            $rules = [
                'name' => ['label'  => 'name', 'rules'  => 'required|min_length[3]'],
                'email' => ['label'  => 'Email', 'rules'  => 'required|valid_email'],
                'phone' => ['label'  => 'Mobile', 'rules'  => 'required|min_length[10]'],
                'address' => ['label'  => 'Address', 'rules'  => 'required'],
                'company' => ['label'  => 'company', 'rules'  => 'required|min_length[3]'],
            ];

            if (empty($editId)) :
                $rules['newPassword'] = ['label'  => 'Password', 'rules'  => 'required|min_length[6]|max_length[25]'];
                $rules['confPassword'] = ['label'  => 'Confirm Password', 'rules'  => 'required|min_length[6]|matches[newPassword]'];
            endif;

            if ($this->formInput->getVar('structureLabelCount')):
                for ($pi = 2; $pi <= $this->formInput->getVar('structureLabelCount'); $pi++):
                    $rules['structure_' . $pi] = array('label' => 'Structure' . numberToString($pi, 'long'), 'rules' => 'required');
                endfor;
            endif;

            if($this->formInput->getVar('userFor') == USER_FOR['FRANCHISE']['key']):
                $rules['franchisee'] = array('label'  => 'Franchisee', 'rules'  => 'required|min_length[3]');
            endif;

            if ($data['menuData'] <> ""):
                $pererror = true;
                foreach ($data['menuData'] as $MMDInfo):
                    if ($this->formInput->getVar('m_module_' . $MMDInfo['moduleId'])):
                        $pererror = false;
                        break;
                    endif;
                endforeach;

                if ($pererror):
                    $error = true;
                    $data['PERERROR'] = 'Please give at least one module permission.';
                endif;
            endif;

            
            // print_r('<pre/>'); print_r($rules); die();
            if ($this->validate($rules) && !$error):
                $postField['name'] = $this->formInput->getVar('name');
                $postField['email'] = $this->formInput->getVar('email');
                $postField['phone'] = $this->formInput->getVar('phone');
                $postField['userFor'] = $this->formInput->getVar('userFor');

                if (!empty($this->formInput->getVar('confPassword'))) :
                    $postField['password'] = $this->formInput->getVar('confPassword');
                endif;

                $address = [
                    'address' => $this->formInput->getVar('address')
                ];
                $postField['address'] = $address;

                $parentIndex = 0;
                $companyPInfo = explode('_____', $this->formInput->getVar('company'));
                $postField['parentsDetails'][$parentIndex] = array("parentId" => $companyPInfo[0], "parentLabel" => $companyPInfo[1]);

                if ($this->formInput->getVar('structureLabelCount')):
                    for ($pi = 2; $pi <= $this->formInput->getVar('structureLabelCount'); $pi++):
                        $parentIndex++;
                        $userlabelPInfo = explode('_____', $this->formInput->getVar('structure_' . $pi));
                        if ($userlabelPInfo[0] != 'Default'):
                            $postField['parentsDetails'][$parentIndex] = array("parentId" => $userlabelPInfo[0], "parentLabel" => $userlabelPInfo[1]);
                        endif;
                    endfor;
                endif;

                if($postField['userFor'] == USER_FOR['FRANCHISE']['key']):
                    $parentIndex++;
                    $franchiseePInfo                    =   explode('_____',$this->formInput->getVar('franchisee'));
                    $postField['parentsDetails'][$parentIndex]  =   array("parentId"=>$franchiseePInfo[0],"parentLabel"=>$franchiseePInfo[1]);
                endif;

                $MMPermission = array();
                if ($data['menuData']):
                    foreach ($data['menuData'] as $MMDInfo):
                        $MMDID                              =   $MMDInfo['moduleId'];
                        if ($this->formInput->getVar('m_module_' . $MMDID)):
                            $MMParams['userId']             =   '';
                            $MMParams['moduleId']           =   $MMDInfo['moduleId'];
                            $MMParams['moduleName']         =   $MMDInfo['moduleName'];
                            $MMParams['moduleDisplayName']  =   $MMDInfo['moduleDisplayName'];
                            $MMParams['moduleOrders']       =   $MMDInfo['moduleOrders'];
                            $MMParams['moduleIcone']        =   $MMDInfo['moduleIcone'];

                            if ($this->formInput->getVar('m_module_view_data_' . $MMDID)):
                                $MMParams['viewData']       =   'Y';
                            else:
                                $MMParams['viewData']       =   'N';
                            endif;
                            if ($this->formInput->getVar('m_module_add_data_' . $MMDID)):
                                $MMParams['addData']        =   'Y';
                            else:
                                $MMParams['addData']        =   'N';
                            endif;
                            if ($this->formInput->getVar('m_module_edit_data_' . $MMDID)):
                                $MMParams['editData']       =   'Y';
                            else:
                                $MMParams['editData']       =   'N';
                            endif;
                            if ($this->formInput->getVar('m_module_delete_data_' . $MMDID)):
                                $MMParams['deleteData']     =   'Y';
                            else:
                                $MMParams['deleteData']     =   'N';
                            endif;
                            if ($this->formInput->getVar('m_module_download_data_' . $MMDID)):
                                $MMParams['downloadData']   =   'Y';
                            else:
                                $MMParams['downloadData']   =   'N';
                            endif;

                            if ($MMDInfo['firstData']):
                                $FMMPermission                          =   array();
                                foreach ($MMDInfo['firstData'] as $FMDInfo):
                                    $FMDID                              =   $FMDInfo['moduleId'];
                                    if ($this->formInput->getVar('f_module_' . $MMDID . '_' . $FMDID)):
                                        $FMParams['moduleId']           =   $FMDInfo['moduleId'];
                                        $FMParams['moduleName']         =   $FMDInfo['moduleName'];
                                        $FMParams['moduleDisplayName']  =   $FMDInfo['moduleDisplayName'];
                                        $FMParams['moduleOrders']       =   $FMDInfo['moduleOrders'];

                                        if ($this->formInput->getVar('f_module_view_data_' . $MMDID . '_' . $FMDID)):
                                            $FMParams['viewData']       =   'Y';
                                        else:
                                            $FMParams['viewData']       =   'N';
                                        endif;
                                        if ($this->formInput->getVar('f_module_add_data_' . $MMDID . '_' . $FMDID)):
                                            $FMParams['addData']        =   'Y';
                                        else:
                                            $FMParams['addData']        =   'N';
                                        endif;
                                        if ($this->formInput->getVar('f_module_edit_data_' . $MMDID . '_' . $FMDID)):
                                            $FMParams['editData']       =   'Y';
                                        else:
                                            $FMParams['editData']       =   'N';
                                        endif;
                                        if ($this->formInput->getVar('f_module_delete_data_' . $MMDID . '_' . $FMDID)):
                                            $FMParams['deleteData']     =   'Y';
                                        else:
                                            $FMParams['deleteData']     =   'N';
                                        endif;
                                        if ($this->formInput->getVar('f_module_download_data_' . $MMDID . '_' . $FMDID)):
                                            $FMParams['downloadData']   =   'Y';
                                        else:
                                            $FMParams['downloadData']   =   'N';
                                        endif;

                                        if ($FMDInfo['secondData']):
                                            $SMMPermission                          =   array();
                                            foreach ($FMDInfo['secondData'] as $SMDInfo):
                                                $SMDID                              =   $SMDInfo['moduleId'];
                                                if ($this->formInput->getVar('s_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                    $SMParams['moduleId']           =   $SMDInfo['moduleId'];
                                                    $SMParams['moduleName']         =   $SMDInfo['moduleName'];
                                                    $SMParams['moduleDisplayName']  =   $SMDInfo['moduleDisplayName'];
                                                    $SMParams['moduleOrders']       =   $SMDInfo['moduleOrders'];

                                                    if ($this->formInput->getVar('s_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                        $SMParams['viewData']       =   'Y';
                                                    else:
                                                        $SMParams['viewData']       =   'N';
                                                    endif;
                                                    if ($this->formInput->getVar('s_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                        $SMParams['addData']        =   'Y';
                                                    else:
                                                        $SMParams['addData']        =   'N';
                                                    endif;
                                                    if ($this->formInput->getVar('s_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                        $SMParams['editData']       =   'Y';
                                                    else:
                                                        $SMParams['editData']       =   'N';
                                                    endif;
                                                    if ($this->formInput->getVar('s_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                        $SMParams['deleteData']     =   'Y';
                                                    else:
                                                        $SMParams['deleteData']     =   'N';
                                                    endif;
                                                    if ($this->formInput->getVar('s_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID)):
                                                        $SMParams['downloadData']   =   'Y';
                                                    else:
                                                        $SMParams['downloadData']   =   'N';
                                                    endif;

                                                    if ($SMDInfo['thirdData']):
                                                        $TMMPermission                          =   array();
                                                        foreach ($SMDInfo['thirdData'] as $TMDInfo):
                                                            $TMDID                              =   $TMDInfo['moduleId'];
                                                            if ($this->formInput->getVar('t_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                $TMParams['moduleId']           =   $TMDInfo['moduleId'];
                                                                $TMParams['moduleName']         =   $TMDInfo['moduleName'];
                                                                $TMParams['moduleDisplayName']  =   $TMDInfo['moduleDisplayName'];
                                                                $TMParams['moduleOrders']       =   $TMDInfo['moduleOrders'];

                                                                if ($this->formInput->getVar('t_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                    $TMParams['viewData']       =   'Y';
                                                                else:
                                                                    $TMParams['viewData']       =   'N';
                                                                endif;
                                                                if ($this->formInput->getVar('t_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                    $TMParams['addData']        =   'Y';
                                                                else:
                                                                    $TMParams['addData']        =   'N';
                                                                endif;
                                                                if ($this->formInput->getVar('t_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                    $TMParams['editData']       =   'Y';
                                                                else:
                                                                    $TMParams['editData']       =   'N';
                                                                endif;
                                                                if ($this->formInput->getVar('t_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                    $TMParams['deleteData']     =   'Y';
                                                                else:
                                                                    $TMParams['deleteData']     =   'N';
                                                                endif;
                                                                if ($this->formInput->getVar('t_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID)):
                                                                    $TMParams['downloadData']   =   'Y';
                                                                else:
                                                                    $TMParams['downloadData']   =   'N';
                                                                endif;

                                                                if ($TMDInfo['fourthData']):
                                                                    $FOMMPermission                          =   array();
                                                                    foreach ($TMDInfo['fourthData'] as $FOMDInfo):
                                                                        $FOMDID                              =   $FOMDInfo['moduleId'];
                                                                        if ($this->formInput->getVar('fo_module_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                            $FOMParams['moduleId']           =   $FOMDInfo['moduleId'];
                                                                            $FOMParams['moduleName']         =   $FOMDInfo['moduleName'];
                                                                            $FOMParams['moduleDisplayName']  =   $FOMDInfo['moduleDisplayName'];
                                                                            $FOMParams['moduleOrders']       =   $FOMDInfo['moduleOrders'];

                                                                            if ($this->formInput->getVar('fo_module_view_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                                $FOMParams['viewData']       =   'Y';
                                                                            else:
                                                                                $FOMParams['viewData']       =   'N';
                                                                            endif;
                                                                            if ($this->formInput->getVar('fo_module_add_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                                $FOMParams['addData']        =   'Y';
                                                                            else:
                                                                                $FOMParams['addData']        =   'N';
                                                                            endif;
                                                                            if ($this->formInput->getVar('fo_module_edit_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                                $FOMParams['editData']       =   'Y';
                                                                            else:
                                                                                $FOMParams['editData']       =   'N';
                                                                            endif;
                                                                            if ($this->formInput->getVar('fo_module_delete_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                                $FOMParams['deleteData']     =   'Y';
                                                                            else:
                                                                                $FOMParams['deleteData']     =   'N';
                                                                            endif;
                                                                            if ($this->formInput->getVar('fo_module_download_data_' . $MMDID . '_' . $FMDID . '_' . $SMDID . '_' . $TMDID . '_' . $FOMDID)):
                                                                                $FOMParams['downloadData']   =   'Y';
                                                                            else:
                                                                                $FOMParams['downloadData']   =   'N';
                                                                            endif;
                                                                            array_push($FOMMPermission, $FOMParams);
                                                                        endif;
                                                                    endforeach;
                                                                    $TMParams['fourthData']            =   $FOMMPermission;
                                                                else:
                                                                    $TMParams['fourthData']      =   array();
                                                                endif;
                                                                array_push($TMMPermission, $TMParams);
                                                            endif;
                                                        endforeach;
                                                        $SMParams['thirdData']                  =   $TMMPermission;
                                                    else:
                                                        $SMParams['thirdData']      =   array();
                                                    endif;
                                                    array_push($SMMPermission, $SMParams);
                                                endif;
                                            endforeach;
                                            $FMParams['secondData']                 =   $SMMPermission;
                                        else:
                                            $FMParams['secondData']      =   array();
                                        endif;
                                        array_push($FMMPermission, $FMParams);
                                    endif;
                                endforeach;
                                $MMParams['firstData']                  =   $FMMPermission;
                            else:
                                $MMParams['firstData']      =   array();
                            endif;
                            array_push($MMPermission, $MMParams);
                        endif;
                    endforeach;
                endif;

                $postField['modulePermissions'] = $MMPermission;

                // print_r('<pre/>'); print_r($postField); die();

                if ($editId) :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups/update/' . $editId;
                else :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups';
                endif;

                $dataArray['Authorization']         =   $this->accessToken;
                $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['dataType']              =   'POST';
                $returnData                         =   getDataFromAPI($dataArray);

                if (($returnData['statusCode'] == 200 || $returnData['statusCode'] == 201) && isset($returnData['data']['data'])):
                    $this->session->setFlashdata('alert_success', $returnData['message']);
                else:
                    $data['error'] = $returnData['message'];
                endif;

                if (empty($data['error'])):
                    return redirect()->to(session('JPSbackendUserGroupListing'));
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups/details/' . $editId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData']               =   $returnData['data']['data'];

                if($data['editData']['parentsDetails']):
                    $data['companyDetails']     =   array();
                    $data['parentsDetails']     =   array();
                    $data['UGparentsDetails']   =   array();
                    array_push($data['parentsDetails'],'0_____0');
                    array_push($data['parentsDetails'],'0_____0');
                    $pi=0;
                    foreach($data['editData']['parentsDetails'] as $parentsDetailsInfo):
                        if($parentsDetailsInfo['parentLabel'] < 22):
                            if($pi == 0):
                                array_push($data['companyDetails'],$parentsDetailsInfo['parentId'].'_____'.$parentsDetailsInfo['parentLabel']);
                            else:
                                array_push($data['parentsDetails'],$parentsDetailsInfo['parentId'].'_____'.$parentsDetailsInfo['parentLabel']);
                            endif;
                            $pi++;
                        else:
                            array_push($data['UGparentsDetails'],$parentsDetailsInfo['parentId'].'_____'.$parentsDetailsInfo['parentLabel']);
                        endif;
                    endforeach;
                else:
                    $data['companyDetails']     =   array();
                    $data['parentsDetails']     =   array();
                    $data['UGparentsDetails']   =   array();
                endif;
            else:
                $data['editData']               =   array();
            endif;

            // Fetch Company Module Permission
            $MPdataStateArray['url']            =   apiBackendBaseUrl . '/userPermissions/user/' . $editId;
            $MPdataStateArray['Authorization']  =   $this->accessToken;
            $MPdataStateArray['postData']       =   array();
            $MPdataStateArray['dataType']       =   'GET';
            $MPreturnStateData                  =   getDataFromAPI($MPdataStateArray);
            if ($MPreturnStateData['statusCode'] == 200 && isset($MPreturnStateData['data']['data'])):
                $data['menuPerData']            =   $MPreturnStateData['data']['data'];
            else:
                $data['menuPerData']            =   array();
            endif;
        endif;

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

        // Fetching States List
        $dataArray['url'] = apiBackendBaseUrl . '/states/get-all';
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['statesData'] = $returnData['data']['data'];
        else:
            $data['statesData'] = array();
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit UserGroup');
        return $this->layouts->renderView('Master/Usergroups/Addeditdata', $data);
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

        $html = "NoData";
        if ($structureData):
            $html = '<div class="col-lg-4 col-md-6 col-12 structure-item structure"><div class="form-group"><label for="middle-name">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger">';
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
        endif;
        
        echo $html;
        die;
    }

    public function getFranchiseBYParentId()
    {
        $parentData = explode('_____', $this->formInput->getVar('parentData'));
        
        $frenchiseData = [];

        $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $parentData[0] . '&parentLabel=' . $parentData[1] . '&ownLabel=' . 22;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $frenchiseData = $returnData['data']['data'];
        endif;

        if($frenchiseData):
            $html = '<option value="">Select '.franchise_Name.'</option>';
            $i=1;foreach($frenchiseData as $frenchiseInfo):
                $select = '';
                $html .='<option value="'.$frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'].'"  '.$select.'>'.$frenchiseInfo["name"].'</option>';
            $i++;endforeach;
        else:
            $html = '<option value="">Select '.franchise_Name.'</option>';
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
