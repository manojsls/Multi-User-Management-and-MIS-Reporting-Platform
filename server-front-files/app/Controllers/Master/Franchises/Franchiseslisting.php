<?php

namespace App\Controllers\Master\Franchises;

use App\Controllers\BaseController;

use \App\Models\LoginModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Writer\Xls;

class Franchiseslisting extends BaseController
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

        $data['error'] = '';
        $data['allData'] = array();
        $totalRows = 1;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPath('managedata');
        $this->session->set('JPSbackendFranchiesListing', currentFullUrl());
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

        $dataArray['url'] = apiBackendBaseUrl . '/franchises?skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['allData'] = $returnData['data']['data'];
            $totalRows = $returnData['data']['count'];
        endif;
         //print_r('<pre/>'); print_r($returnData); print_r( $data['allData']); die();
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

        $this->layouts->set_title('Franchise Listing');
        return $this->layouts->renderView('Master/Franchise/FranchiseList', $data);
    }

    public function addeditdata($editId = '')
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

        $data['error'] = '';
        $data['PERERROR'] = '';
        $data['editData'] = array();
        $data['editId'] = $editId;

        // print_r('<pre/>'); print_r($this->formInput->getVar()); die();

        if ($this->formInput->getVar('saveChanges')):
            $error = 'NO';

            //Set rules 
            $rules = [
                'name' => ['label' => 'name', 'rules' => 'required|min_length[3]'],
                'shortName' => ['label' => 'name', 'rules' => 'required|min_length[3]'],
                'contactPersonName' => ['label' => 'Contact Person Name', 'rules' => 'required|min_length[3]'],
                'email' => ['label' => 'Email', 'rules' => 'required|valid_email'],
                'phone' => ['label' => 'Mobile', 'rules' => 'required|min_length[10]'],
                'address' => ['label' => 'Address', 'rules' => 'required'],
                'state' => ['label' => 'State', 'rules' => 'required'],
                'district' => ['label' => 'District', 'rules' => 'required'],
                'city' => ['label' => 'City', 'rules' => 'required'],
                'pincode' => ['label' => 'Pincode', 'rules' => 'required'],
                //'sapcode' => ['label' => 'SAP Code', 'rules' => 'required'],
                'company' => ['label' => 'company', 'rules' => 'required|min_length[3]'],
            ];

            if (empty($editId)):
                $rules['newPassword'] = ['label' => 'Password', 'rules' => 'required|min_length[6]|max_length[25]'];
                $rules['confPassword'] = ['label' => 'Confirm Password', 'rules' => 'required|min_length[6]|matches[newPassword]'];
            endif;

            if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
                $rules['subscriptionFromDate'] = array('label' => 'Subscription From Date', 'rules' => 'required');
                $rules['subscriptionToDate'] = array('label' => 'Subscription To Date', 'rules' => 'required');
                $rules['gracePeriod'] = array('label' => 'Grace Period', 'rules' => 'required');
            endif;

            if ($this->formInput->getVar('structureLabelCount')):
                for ($pi = 2; $pi <= $this->formInput->getVar('structureLabelCount'); $pi++):
                    $rules['structure_' . $pi] = array('label' => 'Structure' . numberToString($pi, 'long'), 'rules' => 'required');
                endfor;
            endif;

            // print_r('<pre/>'); print_r($rules); die();

            if ($this->validate($rules) && $error == 'NO'):
                //print_r('<pre/>'); print_r($this->formInput->getVar()); die();
                $postField['name'] = $this->formInput->getVar('name');
                $postField['shortName'] = $this->formInput->getVar('shortName');
                $postField['latitude'] = $this->formInput->getVar('latitude') ?? null;
                $postField['longitude'] = $this->formInput->getVar('longitude') ?? null;
                $postField['contactPersonName'] = $this->formInput->getVar('contactPersonName');
                $postField['email'] = $this->formInput->getVar('email');
                $postField['phone'] = $this->formInput->getVar('phone');
                $postField['sapcode'] = $this->formInput->getVar('sapcode');

                if (!empty($this->formInput->getVar('confPassword'))):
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
                    'sms' => $this->formInput->getVar('smsAlert') ?? 0,
                    'email' => $this->formInput->getVar('emailAlert') ?? 0,
                    'notification' => $this->formInput->getVar('notificationAlert') ?? 0,
                ];
                $postField['alerts'] = $alerts;

                $subscriptionFromDate   =   '';
                if($this->formInput->getVar('subscriptionFromDate')){
                    $subscriptionFromDate1  =   explode("-",$this->formInput->getVar('subscriptionFromDate'));
                    $subscriptionFromDate   =   $subscriptionFromDate1[2]."-".$subscriptionFromDate1[1]."-".$subscriptionFromDate1[0];
                }
                $subscriptionToDate   =   '';
                if($this->formInput->getVar('subscriptionToDate')){
                    $subscriptionToDate1  =   explode("-",$this->formInput->getVar('subscriptionToDate'));
                    $subscriptionToDate   =   $subscriptionToDate1[2]."-".$subscriptionToDate1[1]."-".$subscriptionToDate1[0];
                }
                $subscription = [
                    'fromDate' => $subscriptionFromDate, //$this->formInput->getVar('subscriptionFromDate') ?? '',
                    'toDate' => $subscriptionToDate, //$this->formInput->getVar('subscriptionToDate') ?? '',
                    'gracePeriod' => $this->formInput->getVar('gracePeriod') ?? '',
                ];
                $postField['subscription'] = $subscription;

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

                // print_r('<pre/>'); print_r($postField); die();
                if (empty($editId)):
                    $PrawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $PdataArray['url'] = apiBackendBaseUrl . '/franchises';
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);

                    if ($PreturnData['statusCode'] == 201 && isset($PreturnData['data']['data'])):
                        $result = $PreturnData['data']['data'];

                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSbackendFranchiesListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                else:
                    $PrawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $PdataArray['url'] = apiBackendBaseUrl . '/franchises/update/' . $editId;
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);

                    if ($PreturnData['statusCode'] == 200 && isset($PreturnData['data']['data'])):
                        $result = $PreturnData['data']['data'];

                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSbackendFranchiesListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                endif;
            endif;
        endif;

        if ($editId):
            $dataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $editId;
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData'] = $returnData['data']['data'];
                if ($data['editData']['parentsDetails']):
                    $data['companyDetails'] = array();
                    $data['parentsDetails'] = array();
                    array_push($data['parentsDetails'], '0_____0');
                    array_push($data['parentsDetails'], '0_____0');
                    $pi = 0;
                    foreach ($data['editData']['parentsDetails'] as $parentsDetailsInfo):
                        if ($pi == 0):
                            array_push($data['companyDetails'], $parentsDetailsInfo['parentId']['_id'] . '_____' . $parentsDetailsInfo['parentLabel']);
                        else:
                            array_push($data['parentsDetails'], $parentsDetailsInfo['parentId']['_id'] . '_____' . $parentsDetailsInfo['parentLabel']);
                        endif;
                        $pi++;
                    endforeach;
                else:
                    $data['companyDetails'] = array();
                    $data['parentsDetails'] = array();
                endif;

                if (isset($returnData['data']['interlocks'])):
                    $data['interlocks'] = $returnData['data']['interlocks'];
                endif;
            else:
                $data['editData'] = array();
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

        $this->layouts->set_title('Add/edit Franchise Listing');
        return $this->layouts->renderView('Master/Franchise/AddeditFranchise', $data);
    }

    public function getDistrictByState()
    {
        $stateId = $this->formInput->getVar('state');
        $district = $this->formInput->getVar('district');

        $dataArray['url'] = apiBackendBaseUrl . '/districts/get-all/' . $stateId;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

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
            $html = '<div class="col-lg-4 col-md-6 col-12 structure-item"><div class="form-group"><label for="middle-name">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger">';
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
            $html = '<div class="col-lg-4 col-md-6 col-12 structure-item"><div class="form-group"><label for="middle-name">Structure ' . numberToString($parentData[1], 'long') . ' <span class="required">*</span></label><select name="structure_' . $currStructureLabel . '" id="structure_' . $currStructureLabel . '" class="form-control rounded required structureLabelTrigger"><option value="Default_____' . $currStructureLabel . '" selected="selected">Select Structure</option></select></div></div></div>';
        endif;
        echo $html;
        die;
    }

    public function changestatus($franId = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        $dataArray['url'] = apiBackendBaseUrl . '/franchises/update-status/' . $franId;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'POST';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSbackendFranchiesListing'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSbackendFranchiesListing'));
        endif;
    }

    public function deleteOwner($deleteId = '')
    {
        $authCheck = $this->LoginModel->authCheck('delete_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        $deleteModuleId = array('login_id' => $deleteId);
        $this->LoginModel->deleteDataToTable('login_mast', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_first_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_second_module_permission', $deleteModuleId);
        $this->LoginModel->deleteDataToTable('user_third_module_permission', $deleteModuleId);

        $this->session->setFlashdata('alert_success', lang('statictext.deleteSuccess'));
        return redirect()->to(session('backendCompanyOwnerData'));
    }

    // Product Pricing Related Functions
    public function manageproduct($franchiseId = '')
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        if (!$franchiseId):
            return redirect()->to(base_url('dashboard'));
        endif;


        $data['franchiseId'] = $franchiseId;
        $data['forAction'] = currentFullUrl();
        $data['error'] = '';
        $data['productArray'] = [];
        $data['frenchiseProductData'] = [];

        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $franchiseId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        // Fetching Master Products
        $productsDataArray['url'] = apiBackendBaseUrl . '/products';
        $productsDataArray['Authorization'] = $this->accessToken;
        $productsDataArray['postData'] = array();
        $productsDataArray['dataType'] = 'GET';

        $returnData = getDataFromAPI($productsDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['productData'] = $returnData['data']['data'];
        else:
            $data['productData'] = array();
        endif;

        $franchiseProductData['url'] = apiBackendBaseUrl . '/productPrices?franchiseId=' . $franchiseId;
        $franchiseProductData['Authorization'] = $this->accessToken;
        $franchiseProductData['postData'] = [];
        $franchiseProductData['dataType'] = 'GET';

        $returnData = getDataFromAPI($franchiseProductData);
        if ($returnData['statusCode'] == 200 && !empty($returnData['data']['data'])):
            $data['frenchiseProductData'] = $returnData['data']['data'];
        endif;

        // print_r('<pre/>'); print_r($data); die();


        if ($this->formInput->getVar('saveChanges')):

            $error = false;
            $pererror = true;
            $rules = [
                'TotalField' => ['label' => 'Total Field', 'rules' => 'required'],
                'TotalFieldCount' => ['label' => 'Total Field Count', 'rules' => 'required']
            ];

            $TotalFieldCount = $this->formInput->getVar('TotalFieldCount');
            if ($TotalFieldCount):
                for ($i = 1; $i <= $TotalFieldCount; $i++):
                    if ($this->formInput->getVar('productId_' . $i)):
                        $pererror = false;
                    endif;
                endfor;
                if ($pererror):
                    $error = true;
                endif;
            endif;

            // print_r('<pre/>'); print_r($this->formInput->getVar()); die($error);
            if ($this->validate($rules) && !$error):
                // print_r('<pre/>'); print_r($this->formInput->getVar()); die('Here');
                $firebaseDataArray = array();
                $TotalFieldCount = $this->formInput->getVar('TotalFieldCount');
                if ($TotalFieldCount):
                    for ($i = 1; $i <= $TotalFieldCount; $i++):
                        if ($this->formInput->getVar('productId_' . $i) && $this->formInput->getVar('price_' . $i) && $this->formInput->getVar('currency_' . $i)):

                            $postField['dataId'] = $this->formInput->getVar('product_table_id_' . $i);
                            $postField['franchise'] = $data['franchiseId'];
                            $postField['product'] = $this->formInput->getVar('productId_' . $i);
                            $postField['price'] = $this->formInput->getVar('price_' . $i);
                            $postField['currency'] = $this->formInput->getVar('currency_' . $i);
                            $postField['addUpdateType'] = 2;

                            // $firebaseData1Array['productId']      =   $postField['product_id'];
                            // $firebaseData1Array['productName']    =   $data['productArray'][$postField['product_id']];
                            // $firebaseData1Array['price']          =   $postField['price'];
                            // $firebaseData1Array['currency']       =   $postField['currency'];

                            // array_push($firebaseDataArray, $firebaseData1Array);

                            // print_r('<pre/>'); print_r($postField); die();

                            // Add Update Franchise Product Data
                            $saveProductPrice['url'] = apiBackendBaseUrl . '/productPrices/';
                            $saveProductPrice['Authorization'] = $this->accessToken;
                            $saveProductPrice['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                            $saveProductPrice['dataType'] = 'POST';

                            $returnData = getDataFromAPI($saveProductPrice);
                            if ($returnData['statusCode'] == 200):
                                $this->session->setFlashdata('alert_success', $returnData['message']);
                            else:
                                $this->session->setFlashdata('alert_error', $returnData['message']);
                            endif;
                        endif;
                    endfor;
                endif;

                //return redirect()->to(current_url());
                return redirect()->to(currentFullUrl());
            endif;
        endif;


        $this->layouts->set_title('Manage Franchise Product');
        return $this->layouts->renderView('Master/Franchise/Manageproduct', $data);
    }

    public function manageproductfranchiseuser($franchiseUserId = '')
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        if (!$franchiseUserId):
            return redirect()->to(base_url('dashboard'));
        endif;


        $data['franchiseId'] = "";
        $data['forAction'] = currentFullUrl();
        $data['error'] = '';
        $data['productArray'] = [];
        $data['frenchiseProductData'] = [];

        // Fetching Franchise User Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/userGroups/details/' . $franchiseUserId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $userGroupData = $returnData['data']['data'];

            if (count($userGroupData['parentsDetails']) > 0):
                $data['franchiseId'] = $userGroupData['parentsDetails'][count($userGroupData['parentsDetails']) - 1]['parentId'];
            endif;
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $data['franchiseId'];
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        // Fetching Master Products
        $productsDataArray['url'] = apiBackendBaseUrl . '/products';
        $productsDataArray['Authorization'] = $this->accessToken;
        $productsDataArray['postData'] = array();
        $productsDataArray['dataType'] = 'GET';

        $returnData = getDataFromAPI($productsDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['productData'] = $returnData['data']['data'];
        else:
            $data['productData'] = array();
        endif;

        $franchiseProductData['url'] = apiBackendBaseUrl . '/productPrices?franchiseId=' . $data['franchiseId'];
        $franchiseProductData['Authorization'] = $this->accessToken;
        $franchiseProductData['postData'] = [];
        $franchiseProductData['dataType'] = 'GET';

        $returnData = getDataFromAPI($franchiseProductData);
        if ($returnData['statusCode'] == 200 && !empty($returnData['data']['data'])):
            $data['frenchiseProductData'] = $returnData['data']['data'];
        endif;

        // print_r('<pre/>'); print_r($data); die();


        if ($this->formInput->getVar('saveChanges')):

            $error = false;
            $pererror = true;
            $rules = [
                'TotalField' => ['label' => 'Total Field', 'rules' => 'required'],
                'TotalFieldCount' => ['label' => 'Total Field Count', 'rules' => 'required']
            ];

            $TotalFieldCount = $this->formInput->getVar('TotalFieldCount');
            if ($TotalFieldCount):
                for ($i = 1; $i <= $TotalFieldCount; $i++):
                    if ($this->formInput->getVar('productId_' . $i)):
                        $pererror = false;
                    endif;
                endfor;
                if ($pererror):
                    $error = true;
                endif;
            endif;

            // print_r('<pre/>'); print_r($this->formInput->getVar()); die($error);
            if ($this->validate($rules) && !$error):
                // print_r('<pre/>'); print_r($this->formInput->getVar()); die('Here');
                $firebaseDataArray = array();
                $TotalFieldCount = $this->formInput->getVar('TotalFieldCount');
                if ($TotalFieldCount):
                    for ($i = 1; $i <= $TotalFieldCount; $i++):
                        if ($this->formInput->getVar('productId_' . $i) && $this->formInput->getVar('price_' . $i) && $this->formInput->getVar('currency_' . $i)):

                            $postField['dataId'] = $this->formInput->getVar('product_table_id_' . $i);
                            $postField['franchise'] = $data['franchiseId'];
                            $postField['product'] = $this->formInput->getVar('productId_' . $i);
                            $postField['price'] = $this->formInput->getVar('price_' . $i);
                            $postField['currency'] = $this->formInput->getVar('currency_' . $i);
                            $postField['addUpdateType'] = 2;

                            // $firebaseData1Array['productId']      =   $postField['product_id'];
                            // $firebaseData1Array['productName']    =   $data['productArray'][$postField['product_id']];
                            // $firebaseData1Array['price']          =   $postField['price'];
                            // $firebaseData1Array['currency']       =   $postField['currency'];

                            // array_push($firebaseDataArray, $firebaseData1Array);

                            // print_r('<pre/>'); print_r($postField); die();

                            // Add Update Franchise Product Data
                            $saveProductPrice['url'] = apiBackendBaseUrl . '/productPrices/';
                            $saveProductPrice['Authorization'] = $this->accessToken;
                            $saveProductPrice['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                            $saveProductPrice['dataType'] = 'POST';

                            $returnData = getDataFromAPI($saveProductPrice);
                            if ($returnData['statusCode'] == 200):
                                $this->session->setFlashdata('alert_success', $returnData['message']);
                            else:
                                $this->session->setFlashdata('alert_error', $returnData['message']);
                            endif;
                        endif;
                    endfor;
                endif;

                //return redirect()->to(current_url());
                return redirect()->to(currentFullUrl());
            endif;
        endif;


        $this->layouts->set_title('Manage Franchise Product');
        return $this->layouts->renderView('Master/Franchise/ManageProductFranchiseUser', $data);
    }

    public function removeFranchisePrice()
    {
        // $authCheck          =   $this->LoginModel->authCheck('delete_data');
        // if ($authCheck != 'success') return redirect()->to($authCheck);

        $id = $this->formInput->getVar('dataId');

        $dataArray['url'] = apiBackendBaseUrl . '/productPrices/delete/' . $id;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'DELETE';
        $returnData = getDataFromAPI($dataArray);

        return json_encode($returnData);
        exit;
    }

    public function managedispenser($franchiseId = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['franchiseId'] = $franchiseId;
        $data['error'] = '';
        $data['dispenserData'] = array();
        $data['productName'] = "Diesel";
        $rowsCount = 1;

        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $franchiseId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        // Fetching Product Details And Price
        $franchiseProductData['url'] = apiBackendBaseUrl . '/productPrices?franchiseId=' . $franchiseId;
        $franchiseProductData['Authorization'] = $this->accessToken;
        $franchiseProductData['postData'] = [];
        $franchiseProductData['dataType'] = 'GET';

        $returnData = getDataFromAPI($franchiseProductData);
        if ($returnData['statusCode'] == 200 && !empty($returnData['data']['data'])):
            $frenchiseProductData = $returnData['data']['data'];

            if (!empty($frenchiseProductData)):
                $data['productName'] = $frenchiseProductData[0]['product']['name'];
            endif;
        endif;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPathWithId('managedispenser');
        $this->session->set('JPSdispenserListing', currentFullUrl());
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

        $dataArray['url'] = apiBackendBaseUrl . '/dispensers?franchiseId=' . $franchiseId . '&skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        //echo '<pre>'; print_r($returnData); die;
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['dispenserData'] = $returnData['data']['data'];
            $rowsCount = $returnData['data']['count'];
        endif;

        #################  PAGINATION SECOND PART START HERE  #########################
        if ($rowsCount):
            $totalRows = $rowsCount;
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

        $this->layouts->set_title('Dispenser Listing');
        return $this->layouts->renderView('Master/Franchise/Managedispenser', $data);
    }

    public function addEditdispenser($editId = '', $franchiseId = '')
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        if (empty($franchiseId)):
            $data['franchiseId'] = $editId;
            $data['editId'] = '';
        else:
            $data['franchiseId'] = $franchiseId;
            $data['editId'] = $editId;
        endif;

        if (!$data['franchiseId']):
            return redirect()->to(base_url('dashboard'));
        endif;

        $data['frenchiseData'] = array();
        $data['companyData'] = array();
        $data['forAction'] = currentFullUrl();
        $data['error'] = '';
        $data['makeData'] = array();
        $data['tankData'] = array();
        $data['editData'] = array();
        $insertUserId = '';

        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $data['franchiseId'];
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;
        //echo '<pre>'; print_r($data['frenchiseData']); die;
        // Fetching Device Make For Dispenser
        $deviceMakeData['url'] = apiBackendBaseUrl . '/deviceMakes/get-all?useFor=' . DEVICE_MAKE_FOR['DISPENSER'];
        $deviceMakeData['Authorization'] = $this->accessToken;
        $deviceMakeData['postData'] = array();
        $deviceMakeData['dataType'] = 'GET';
        $deviceMakeResponse = getDataFromAPI($deviceMakeData);

        if ($deviceMakeResponse['statusCode'] == 200 && !empty($deviceMakeResponse['data']['data'])) {
            $data['makeData'] = $deviceMakeResponse['data']['data'];
        }

        if ($data['editId']):
            $dataArray['url'] = apiBackendBaseUrl . '/dispensers/details/' . $data['editId'];
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['editData'] = $returnData['data']['data'];
            endif;
        endif;

        if ($this->formInput->getVar('saveChanges')):
            $error = 'NO';
            //Set rules
            $rules['machineId'] = array('label' => 'Machine Id', 'rules' => 'required');
            $rules['bowserNo'] = array('label' => '>Sl No.', 'rules' => 'required');
            $rules['dispenserName'] = array('label' => 'Dispenser Name', 'rules' => 'required');
            $rules['make'] = array('label' => 'Make', 'rules' => 'required');
            $rules['pumpNo'] = array('label' => 'Pump No', 'rules' => 'required');
            $rules['nozzleNo'] = array('label' => 'Nozzle No', 'rules' => 'required');
            $rules['volumeThreshold'] = array('label' => 'Volume Threshold', 'rules' => 'required');

            $rules['name'] = array('label' => 'DSM Name', 'rules' => 'required');
            $rules['email'] = array('label' => 'DSM Email', 'rules' => 'required');
            $rules['phone'] = array('label' => 'DSM Mobile', 'rules' => 'required');

            if (empty($data['editId'])):
                $rules['newPassword'] = ['label'  => 'Password', 'rules'  => 'required|min_length[6]|max_length[25]'];
                $rules['confPassword'] = ['label'  => 'Confirm Password', 'rules'  => 'required|min_length[6]|matches[newPassword]'];
            endif;

            if ($this->validate($rules) && $error == 'NO'):
                $postField['franchise'] = $data['franchiseId'];
                $postField['machineId'] = $this->formInput->getVar('machineId');
                $postField['bowserNo'] = $this->formInput->getVar('bowserNo');
                $postField['dispenserName'] = $this->formInput->getVar('dispenserName');
                $postField['make'] = $this->formInput->getVar('make');
                $postField['pumpNo'] = $this->formInput->getVar('pumpNo');
                $postField['nozzleNo'] = $this->formInput->getVar('nozzleNo');
                $postField['volumeThreshold'] = $this->formInput->getVar('volumeThreshold');

                $postField['dsmId'] = $this->formInput->getVar('dsmId');
                $postField['name'] = $this->formInput->getVar('name');
                $postField['email'] = $this->formInput->getVar('email');
                $postField['phone'] = $this->formInput->getVar('phone');

                if (!empty($this->formInput->getVar('confPassword'))) :
                    $postField['password'] = $this->formInput->getVar('confPassword');
                endif;

                $parentIndex = 0;
                if($data['frenchiseData']['parentsDetails']){
                    foreach($data['frenchiseData']['parentsDetails'] as $parentsDetails){
                        $postField['parentsDetails'][$parentIndex] = array("parentId" => $parentsDetails['parentId']['_id'], "parentLabel" => $parentsDetails['parentLabel']);
                        $parentIndex++;
                    }
                }
                $postField['parentsDetails'][$parentIndex]  =   array("parentId"=>$data['frenchiseData']['_id'],"parentLabel"=> 22);

                $PrawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                if ($data['editId']):
                    $PdataArray['url'] = apiBackendBaseUrl . '/dispensers/update/' . $editId;
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);
                    
                    if ($PreturnData['statusCode'] == 200 && isset($PreturnData['data']['data'])):
                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSdispenserListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                else:
                    $PdataArray['url'] = apiBackendBaseUrl . '/dispensers';
                    $PdataArray['Authorization'] = $this->accessToken;
                    $PdataArray['postData'] = $PrawData;
                    $PdataArray['dataType'] = 'POST';
                    $PreturnData = getDataFromAPI($PdataArray);
                    
                    if ($PreturnData['statusCode'] == 201 && isset($PreturnData['data']['data'])):
                        $this->session->setFlashdata('alert_success', $PreturnData['message']);
                        return redirect()->to(session('JPSdispenserListing'));
                    else:
                        $data['error'] = $PreturnData['message'];
                    endif;
                endif;

                // return redirect()->to(session('backendCompanyBPClDataDispenserList'));
            endif;
        endif;

        $this->layouts->set_title('Add Dispenser');
        return $this->layouts->renderView('Master/Franchise/AddEditdispenser', $data);
    }

    public function changeDispenserStatus($id = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        $dataArray['url'] = apiBackendBaseUrl . '/dispensers/update-status/' . $id;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'POST';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSdispenserListing'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSdispenserListing'));
        endif;
    }

    public function manageasset($franchiseId = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $data['allData'] = array();
        $totalRows
            = 1;
        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $franchiseId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl = getCurrentControllerPathWithId('manageasset');
        $this->session->set('backendCompanyBPClDataAssetList', currentFullUrl());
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

        $dataArray['url'] = apiBackendBaseUrl . '/assets?franchiseId=' . $franchiseId . '&skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['assetData'] = $returnData['data']['data'];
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

        $data['downloadExcelURL'] = getCurrentControllerPathWithId('downloadData') . '?franchiseId=' . $franchiseId . '&type=excel';
        #################  PAGINATION SECOND PART END HERE  #########################

        $this->layouts->set_title('Manage Franchise Assets');
        return $this->layouts->renderView('Master/Franchise/Manageasset', $data);
    } // end of function

    public function addEditasset($franchiseId = '', $editId = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        if(!in_array(session('FRONT_USER_EMAIL'), SPECIAL_USER)):
            if ($editId):
                $authCheck = $this->LoginModel->authCheck('edit_data');
                if ($authCheck != 'success'):
                    return redirect()->to($authCheck);
                endif;
            else:
                $authCheck = $this->LoginModel->authCheck('add_data');
                if ($authCheck != 'success'):
                    return redirect()->to($authCheck);
                endif;
            endif;
        endif;

        $data['error'] = '';
        $data['PERERROR'] = '';
        $data['editData'] = array();
        $data['editId'] = $editId;
        $data['franchiseId'] = $franchiseId;
        $companyId = '';

        //   Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $franchiseId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);


        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;
        foreach ($data['frenchiseData']['parentsDetails'] as $frenParentDetail) {
            if ($frenParentDetail['parentLabel'] == 1) {
                $companyId = $frenParentDetail['parentId']['_id'];
            }
        }

        // die("test asset");
        if ($this->formInput->getVar('saveChanges')):
            $error = false;
            $rules = [
                'assetNo' => ['label' => 'Asset Id', 'rules' => 'required'],
                //'assetRegNo' => ['label' => 'Registration No', 'rules' => 'required'],
                'tagId' => ['label' => 'Tag Id', 'rules' => 'required'],
                'registrationYear' => ['label' => 'Registration Year', 'rules' => 'required|min_length[4]'],
                'assetType' => ['label' => 'Asset Type', 'rules' => 'required'],
                'vendorName' => ['label' => 'Vendor Name', 'rules' => 'permit_empty|min_length[3]'],
                'vendorEmail' => ['label' => 'Vendor Email', 'rules' => 'permit_empty|valid_email'],
                'vendorPhone' => ['label' => 'Vendor Phone', 'rules' => 'permit_empty|min_length[10]'],
                // 'dailyLimit' => ['label' => 'Daily Limit', 'rules' => 'required|min_length[2]'],
                // 'monthlyLimit' => ['label' => 'Monthly Limit', 'rules' => 'required|min_length[2]'],
                // 'adhocLimit' => ['label' => 'Adhoc Limit', 'rules' => 'required|min_length[2]'],
            ];
            if ($this->formInput->getVar('tagId')):
                $rules['tagId'] = array('label' => 'Tag Id', 'rules' => 'required');
            endif;
            
            if ($this->validate($rules)):
                
                $postField['assetNo'] = $this->formInput->getVar('assetNo');
                $postField['assetRegNo'] = $this->formInput->getVar('assetRegNo');
                $postField['tagId'] = $this->formInput->getVar('tagId');
                $postField['registrationYear'] = $this->formInput->getVar('registrationYear');
                $postField['assetType'] = $this->formInput->getVar('assetType');
                $postField['vendorName'] = $this->formInput->getVar('vendorName');
                $postField['vendorEmail'] = $this->formInput->getVar('vendorEmail');
                $postField['vendorPhone'] = $this->formInput->getVar('vendorPhone');
                // $postField['dailyLimit'] = $this->formInput->getVar('dailyLimit');
                // $postField['monthlyLimit'] = $this->formInput->getVar('monthlyLimit');
                // $postField['adhocLimit'] = $this->formInput->getVar('adhocLimit');
                $postField['franchise'] = $franchiseId;
                $postField['company'] = $companyId;

                // $files = $this->request->getFileMultiple('operatorImages');
                // print_r('<pre/>'); print_r($files);die("test images");
                $ImageLinks = array();

                if ($editId):
                    $dataArray['url'] = apiBackendBaseUrl . '/assets/update/' . $editId;
                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType'] = 'POST';
                    $returnData = getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['editData'] = $returnData['data']['data'];
                        // Go to Asset Listing Page

                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('backendCompanyBPClDataAssetList'));
                    else:
                        // Show asset error 

                        $data['error'] = $returnData['message'];
                    endif;
                else:

                    $dataArray['url'] = apiBackendBaseUrl . '/assets/';
                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType'] = 'POST';

                    $returnData = getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 201 && isset($returnData['data']['data'])):
                        $createdAsset = $returnData['data']['data'];

                        // Go to Asset Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('backendCompanyBPClDataAssetList'));
                    else:
                        // Show asset error 
                        $data['error'] = $returnData['message'];
                    endif;
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url'] = apiBackendBaseUrl . '/assets/details/' . $editId;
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

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Franchise Asset');
        return $this->layouts->renderView('Master/Franchise/AddEditasset', $data);
    }   // END OF FUNCTION

    public function changeAssetStatus($franchiseId = '', $id = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        if(!in_array(session('FRONT_USER_EMAIL'), SPECIAL_USER)):
            $authCheck = $this->LoginModel->authCheck('edit_data');
            if ($authCheck != 'success')
                return redirect()->to($authCheck);
        endif;

        

        $dataArray['url'] = apiBackendBaseUrl . '/assets/update-status/' . $id;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'POST';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):  
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('backendCompanyBPClDataAssetList'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('backendCompanyBPClDataAssetList'));
        endif;
    } // end of function

    public function downloadData()
    {

        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $reportData = array();
        
        ///////////start: fetch  data records //////////////

        if ($this->formInput->getVar('franchiseId')):
            $length = 100000;
            $pageOffset = 0;

            $franchiseId = '';
            if ($this->formInput->getVar('franchiseId')):
                $franchiseId = $this->formInput->getVar('franchiseId');
            endif;


            $dataArrayRep['url'] = apiBackendBaseUrl . '/assets?franchiseId=' . $franchiseId . '&skip=' . $pageOffset . '&limit=' . $length;
            $dataArrayRep['Authorization'] = $this->accessToken;
            $dataArrayRep['postData'] = array();
            $dataArrayRep['dataType'] = 'GET';

            $returnData = getDataFromAPI($dataArrayRep);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $reportData = $returnData['data']['data'];

                // Go to  franchisewise summary view Listing Page
                $this->session->setFlashdata('alert_success', $returnData['message']);
            else:
                // Show asset error 
                $data['error'] = $returnData['message'];
            endif;
        endif;
        ///////////end: fetch  data records //////////////


        if (!empty($reportData)) {
            $file_name = WRITEPATH . 'exports/assetDetails';
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            $letter = "A";
            $sheet->setCellValue($letter++ . '1', "Asset Id");
            $sheet->setCellValue($letter++ . '1', "Registration No");
            $sheet->setCellValue($letter++ . '1', "Tag Id");
            $sheet->setCellValue($letter++ . '1', "Asset Type");
            $sheet->setCellValue($letter++ . '1', "Vendor Name");
            $sheet->setCellValue($letter++ . '1', "Vendor Email");
            $sheet->setCellValue($letter++ . '1', "Vendor Phone");
            $sheet->setCellValue($letter++ . '1', "Status");

            $count = 2;
            foreach ($reportData as $row) {
                $letter = "A";
                $sheet->setCellValue($letter++ . '' . $count, $row['assetNo']);
                $sheet->setCellValue($letter++ . '' . $count, $row['assetRegNo']);
                $sheet->setCellValue($letter++ . '' . $count, "'".$row['tagId']);
                $sheet->setCellValue($letter++ . '' . $count, $row['assetType']);
                $sheet->setCellValue($letter++ . '' . $count, $row['vendorName']);
                $sheet->setCellValue($letter++ . '' . $count, $row['vendorEmail']);
                $sheet->setCellValue($letter++ . '' . $count, $row['vendorPhone']);
                $currStatus     =   "Active";
                if($assetInfo['status'] == '0'):
                    $currStatus     =   "Inactive";
                endif;
                $sheet->setCellValue($letter++ . '' . $count, $currStatus);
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

    } 

    public function manageprinter($franchiseId = '')
    {
        $authCheck = $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $data['allData'] = array();
        $data['franchiseId'] = $franchiseId;
        
        // Fetching Franchise Data
        $franchiseDataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $franchiseId;
        $franchiseDataArray['Authorization'] = $this->accessToken;
        $franchiseDataArray['postData'] = array();
        $franchiseDataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($franchiseDataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['frenchiseData'] = $returnData['data']['data'];
        else:
            return redirect()->to(base_url('dashboard'));
        endif;

        if ($this->formInput->getVar('saveChanges')):            
            $rules = [
                'address' => ['label'  => 'Address', 'rules'  => 'required'],
            ];
            
            if ($this->validate($rules)):
                
                $postField['printerAddress'] = $this->formInput->getVar('address');

                $dataArray['url'] = apiBackendBaseUrl . '/franchises/update-printer/' . $franchiseId;
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['dataType'] = 'POST';
                $returnData = getDataFromAPI($dataArray);

                if ($returnData['statusCode'] == 200):
                    $this->session->setFlashdata('alert_success', $returnData['message']);
                    return redirect()->to(currentFullUrl());
                else:
                    $this->session->setFlashdata('alert_error', $returnData['message']);
                    return redirect()->to(currentFullUrl());
                endif;
            endif;
        endif;
        
        $data['forAction'] = currentFullUrl();
        $this->layouts->set_title('Manage Printer Data');
        return $this->layouts->renderView('Master/Franchise/ManagePrinter', $data);
    } // end of function
}
