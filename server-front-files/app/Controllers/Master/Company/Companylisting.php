<?php

namespace App\Controllers\Master\Company;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class CompanyListing extends BaseController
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
        $this->session->set('JPSbackendCompanyOwnerData', currentFullUrl());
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

        // $dataArray['url']                   =   apiBackendBaseUrl.'master/get-company-listing-data?userType=Company&ownLabel=1&'.$search.'&skip='.$pageOffset.'&limit='.$length;
        $dataArray['url']                   =   apiBackendBaseUrl . '/companies?skip=' . $pageOffset . '&limit=' . $length;
        // $dataArray['Authorization']         =   'Bearer '. $this->LoginModel->getUserTokenFromTable();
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

        $this->layouts->set_title('Company Listing');
        return $this->layouts->renderView('Master/Company/Companylist', $data);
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
        $data['NotPerModule'] = array('1');
        if(PRESET_TYPE == "Keyboard"):
            foreach(NOT_PER_MODULE as $not_per_module):
                array_push($data['NotPerModule'],$not_per_module);
            endforeach;
        endif;
        $data['menuData'] = array();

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

        // print_r('<pre/>'); print_r($data['menuData']); die();

        if ($this->formInput->getVar('saveChanges')) :
            $error = false;
            $rules = [
                'name' => ['label'  => 'name', 'rules'  => 'required|min_length[3]'],
                'contactPersonName' => ['label'  => 'Contact Person Name', 'rules'  => 'required|min_length[3]'],
                'email' => ['label'  => 'Email', 'rules'  => 'required|valid_email'],
                'phone' => ['label'  => 'Mobile', 'rules'  => 'required|min_length[10]'],
                'address' => ['label'  => 'Address', 'rules'  => 'required'],
                'state' => ['label'  => 'State', 'rules'  => 'required'],
                'district' => ['label'  => 'District', 'rules'  => 'required'],
                'city' => ['label'  => 'City', 'rules'  => 'required'],
                'pincode' => ['label'  => 'Pincode', 'rules'  => 'required']
            ];

            if (empty($editId)) :
                $rules['newPassword'] = ['label'  => 'Password', 'rules'  => 'required|min_length[6]|max_length[25]'];
                $rules['confPassword'] = ['label'  => 'Confirm Password', 'rules'  => 'required|min_length[6]|matches[newPassword]'];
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

            if ($this->validate($rules) && !$error):
                // die('No Error');

                $postField['name'] = $this->formInput->getVar('name');
                $postField['contactPersonName'] = $this->formInput->getVar('contactPersonName');
                $postField['email'] = $this->formInput->getVar('email');
                $postField['phone'] = $this->formInput->getVar('phone');

                if (!empty($this->formInput->getVar('confPassword'))) :
                    $postField['password'] = $this->formInput->getVar('confPassword');
                endif;

                $address = [
                    'state' => $this->formInput->getVar('state'),
                    'district' => $this->formInput->getVar('district'),
                    'city' => $this->formInput->getVar('city'),
                    'pincode' => $this->formInput->getVar('pincode'),
                    'address' => $this->formInput->getVar('address')
                ];
                $postField['address'] = $address;

                $alerts = [
                    'sms' => $this->formInput->getVar('smsAlert'),
                    'email' => $this->formInput->getVar('emailAlert'),
                    'notification' => $this->formInput->getVar('notificationAlert'),
                ];
                $postField['alerts'] = $alerts;

                // TODO: Upload Images to server
                // $imagesFilesPath                        =   '';
                // if (isset($_FILES['imageLogo']) && $_FILES['imageLogo']['error'] === 0) :
                //     $tmpfile            =   $_FILES['imageLogo']['tmp_name'];
                //     $filetype           =   $_FILES['imageLogo']['type'];
                //     $fileName           =   basename($_FILES['imageLogo']['name']);
                //     $fileNameCmps       =   explode(".", $fileName);
                //     $fileExtension      =   strtolower(end($fileNameCmps));
                //     $newFileName        =   md5(time() . $fileName) . '.' . $fileExtension;
                //     $uploadFilesPath    =   $this->crop_image->_upload_image($fileName, $tmpfile, 'companylogo', $newFileName, '');
                //     if ($uploadFilesPath != 'UPLODEERROR') :
                //         $imagesFilesPath   =   $uploadFilesPath;
                //     endif;
                // endif;

                // if ($editId) :
                //     if ($imagesFilesPath) :
                //         $postField['logo']             =   $imagesFilesPath;
                //     else :
                //         $postField['logo']             =   $this->formInput->getVar('priviousLogo');
                //     endif;
                // else :
                //     $postField['logo']                 =   $imagesFilesPath;
                // endif;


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

                $insertUserId = '';
                if ($editId) :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/companies/update/' . $editId;
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);
                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $createdUser = $returnData['data']['data'];
                        $insertUserId = $createdUser['_id'];

                        // Go to Company Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                else :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/companies';
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 201 && isset($returnData['data']['data'])):
                        $createdUser = $returnData['data']['data'];
                        $insertUserId = $createdUser['_id'];

                        // Go to Company Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                endif;

                if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0 && $insertUserId):
                    $tmpfile                            =   $_FILES['logo']['tmp_name'];
                    $filetype                           =   $_FILES['logo']['type'];
                    $fileName                           =   basename($_FILES['logo']['name']);
                    
                    $imageFile                          =   new \CURLFile($tmpfile, $filetype, $fileName);
                    $imageData['logo']             =   $imageFile;

                    $dataArray['url']                   =   apiBackendBaseUrl . '/companies/update-logo/' . $insertUserId;
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['imagePost']           =   "Yes";
                    $dataArray['postData']              =   $imageData;
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);

                    // print_r('<pre/>'); print_r($returnData); die();
                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    endif;
                endif;

                if (empty($data['error'])):
                    return redirect()->to(session('JPSbackendCompanyOwnerData'));
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/companies/details/' . $editId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData']               =   $returnData['data']['data'];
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

        $dataArray['url']                   =   apiBackendBaseUrl . '/states/get-all';
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['statesData']               =   $returnData['data']['data'];
        else:
            $data['statesData']               =   array();
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Company Listing');
        return $this->layouts->renderView('Master/Company/Addeditdata', $data);
    }   // END OF FUNCTION

    public function getDistrictByState()
    {
        $stateId = $this->formInput->getVar('state');
        $district = $this->formInput->getVar('district');

        $dataArray['url']                   =   apiBackendBaseUrl . '/districts/get-all/' . $stateId;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);

        $districtsData = [];
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $districtsData = $returnData['data']['data'];
        endif;


        if ($districtsData):
            $html = '<option value="">Select district</option>';
            foreach ($districtsData as $districtInfo):
                $select = '';
                if ($district == $districtInfo['_id']):
                    $select = 'selected="selected"';
                endif;

                $html .= '<option value="' . $districtInfo['_id'] . '"  ' . $select . '>' . $districtInfo["name"] . '</option>';
            endforeach;
        else:
            $html = '<option value="">Select district</option>';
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
}
