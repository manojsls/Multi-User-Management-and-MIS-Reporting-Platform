<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Assetorders extends BaseController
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
        $data['companyData'] = array();
        $data['companyId'] = '';
        $data['franchiseData'] = array();
        $data['franchiseId'] = '';


        $rowsCount = 0;

        // Filter COmpany & Franchise Data According to Loggedin User Type
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $dataArray['url']                   =   apiBackendBaseUrl . '/companies/get-all';
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['companyData']               =   $returnData['data']['data'];
            endif;
        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['COMPANY']['key']):
            $data['companyId'] = session('FRONT_USER_ID');

        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') != 0):
            $userFor = session('FRONT_USER_USER_FOR');
            $userGroupDetails = null;

            $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups/details/' . session('FRONT_USER_ID');
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $userGroupDetails               =   $returnData['data']['data'];
            endif;

            if ($userGroupDetails):
                $lastParentDetails = $userGroupDetails['parentsDetails'][count($userGroupDetails['parentsDetails']) - 1];
                if ($userFor == USER_FOR['COMPANY']['key']):
                    $data['companyId'] = $lastParentDetails['parentId'];
                elseif ($userFor == USER_FOR['STRUCTURE']['key']):
                    
                    $dataArray['url']                   =   apiBackendBaseUrl . '/franchises/get-all?parentId=' . $lastParentDetails['parentId'] . '&parentLabel='. $lastParentDetails['parentLabel'] .'&ownLabel=22';
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   array();
                    $dataArray['dataType']              =   'GET';
                    $returnData                         =   getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['franchiseData'] = $returnData['data']['data'];
                    endif;
                elseif($userFor == USER_FOR['FRANCHISE']['key']):
                    $data['franchiseId'] = $lastParentDetails['parentId'];
                endif;
            endif;
        endif;


        #################  PAGINATION FIRST PART START HERE  #########################
        // $paginationBaseUrl                  =   getCurrentControllerPath('listOwner');
        $paginationBaseUrl                  =   currentFullUrl();
        $this->session->set('JPSbackendAssetOrderListing', currentFullUrl());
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
        $companyId = $data['companyId'];
        if ($this->formInput->getVar('company')):
            $companyId = $this->formInput->getVar('company');
        endif;

        $franchiseId = $data['franchiseId'];
        if (!empty($data['franchiseData'])) {
            $franchiseId = $data['franchiseData'][0]['_id'];
        }

        if ($this->formInput->getVar('franchise')):
            $franchiseId = $this->formInput->getVar('franchise');
        endif;

        $assetId = $this->formInput->getVar('asset');

        $dataArray['url'] = apiBackendBaseUrl . '/assetOrders?companyId=' . $companyId . '&franchiseId=' . $franchiseId . '&assetId=' . $assetId . '&skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['allData'] = $returnData['data']['data'];
            $totalRows = $returnData['data']['count'];
        endif;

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

        $this->layouts->set_title('Asset Orders Listing');
        return $this->layouts->renderView('Master/Assetorders/Assetorderlist', $data);
    }

    public function addeditorder($editId = '')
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

        $this->session->set('FRONT_ASSET_ORDER_URL', currentFullUrl());

        $data['error'] =   '';
        $data['PERERROR'] = '';
        $data['companyData'] = array();
        $data['companyId'] = '';
        $data['franchiseData'] = array();
        $data['franchiseId'] = '';
        $data['assetOrdersData'] = [];
        $data['assetsData'] = [];
        $data['ordersData'] = [];

        // print_r('<pre/>'); print_r($this->formInput->getVar()); die("Form Input");

        // Filter COmpany & Franchise Data According to Loggedin User Type
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $dataArray['url']                   =   apiBackendBaseUrl . '/companies/get-all';
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['companyData']               =   $returnData['data']['data'];
            endif;
        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['COMPANY']['key']):
            $data['companyId'] = session('FRONT_USER_ID');

        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') != 0):
            $userFor = session('FRONT_USER_USER_FOR');
            $userGroupDetails = null;

            $dataArray['url']                   =   apiBackendBaseUrl . '/userGroups/details/' . session('FRONT_USER_ID');
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $userGroupDetails               =   $returnData['data']['data'];
            endif;

            if ($userGroupDetails):
                $lastParentDetails = $userGroupDetails['parentsDetails'][count($userGroupDetails['parentsDetails']) - 1];
                if ($userFor == USER_FOR['COMPANY']['key']):
                    $data['companyId'] = $lastParentDetails['parentId'];
                elseif ($userFor == USER_FOR['STRUCTURE']['key']):
                    
                    $dataArray['url']                   =   apiBackendBaseUrl . '/franchises/get-all?parentId=' . $lastParentDetails['parentId'] . '&parentLabel='. $lastParentDetails['parentLabel'] .'&ownLabel=22';
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   array();
                    $dataArray['dataType']              =   'GET';
                    $returnData                         =   getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['franchiseData'] = $returnData['data']['data'];
                    endif;
                elseif($userFor == USER_FOR['FRANCHISE']['key']):
                    $data['franchiseId'] = $lastParentDetails['parentId'];
                endif;
            endif;
        endif;

        $companyId = $data['companyId'];
        if ($this->formInput->getVar('company')):
            $companyId = $this->formInput->getVar('company');
        endif;

        $franchiseId = $data['franchiseId'];
        if (!empty($data['franchiseData'])) {
            $franchiseId = $data['franchiseData'][0]['_id'];
        }

        if ($this->formInput->getVar('franchise')):
            $franchiseId = $this->formInput->getVar('franchise');
        endif;

        $deliveryDate = $this->formInput->getVar('deliveryDate');

        $this->session->set('FRONT_ASSET_PREVIEW_COMPANY', $companyId);
        $this->session->set('FRONT_ASSET_PREVIEW_FRANCHISE', $franchiseId);
        $this->session->set('FRONT_ASSET_PREVIEW_DELIVERY_DATE', $deliveryDate);

        
        if (!empty(session('FRONT_ASSET_PREVIEW_DATA'))):
            $orderSessionData = session('FRONT_ASSET_PREVIEW_DATA');
            // print_r('<pre/>'); print_r($orderSessionData); print_r(json_decode($orderSessionData)); die("SubmitPreviewData");
            $data['ordersData'] = json_decode($orderSessionData, true);

            $this->session->set('FRONT_ASSET_PREVIEW_DATA', '');

        elseif (($franchiseId || $companyId) && $deliveryDate):
            $assetIds = [];

            // Fetch Asset Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/assetOrders/get-all/?company='.$companyId."&franchise=".$franchiseId."&deliveryDate=".$deliveryDate;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['assetOrdersData']               =   $returnData['data']['data'];

                // print_r('<pre/>'); print_r($data['assetOrdersData']); die();

                foreach($data['assetOrdersData'] as $assetOrder):
                    array_push($assetIds, $assetOrder['asset']['_id']);
                endforeach;
            endif;

            // print_r('<pre/>'); print_r($data['assetOrdersData']); die();
            // print_r('<pre/>'); print_r($assetIds); die();
            
            $assetIdsStr = implode(',', $assetIds);
            
            $dataArray['url']                   =   apiBackendBaseUrl . '/assets/get-all/?company='.$companyId."&franchise=".$franchiseId."&ignoreAssetWithIds=".$assetIdsStr;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['assetsData']               =   $returnData['data']['data'];
            endif;
            
            // print_r('<pre/>'); print_r($data['assetsData']); die();
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Asset Order Listing');
        return $this->layouts->renderView('Master/Assetorders/addeditorder', $data);
    }

    public function submitPreviewOrder() {        
        $orderData = $this->formInput->getVar('orderData');
        $finalOrders = [];

        if (!empty($orderData)):
            foreach($orderData as $assetNo => $order):
                $order['assetNo'] = $assetNo;
                array_push($finalOrders, $order);
            endforeach;
        endif;

        $this->session->set('FRONT_ASSET_PREVIEW_DATA', json_encode($finalOrders));

        $foraction = getCurrentControllerPath('previewAssetOrders');
        echo json_encode(['status' => true, 'redirectURL' => $foraction]); die();
    }

    public function previewAssetOrders() {
        $data['error'] = '';

        $orderSessionData = session('FRONT_ASSET_PREVIEW_DATA');
        // print_r('<pre/>'); print_r($orderSessionData); print_r(json_decode($orderSessionData)); die("SubmitPreviewData");
        $orderData = json_decode($orderSessionData, true);

        $finalOrders = [];
        if (!empty($orderData)):
            foreach($orderData as $order):
                if (!empty($order['quantity'])):
                    array_push($finalOrders, $order);
                endif;
            endforeach;
        endif;

        $data['ordersData'] = $finalOrders;

        $data['forAction'] = currentFullUrl();
        
        $this->layouts->set_title('Preview Asset Orders');
        return $this->layouts->renderView('Master/Assetorders/previeworders', $data);
    }

    public function submitAssetOrders() {        
        $orderData = $this->formInput->getVar('orderData');
        
        if (empty($orderData)) {
            echo json_encode(['status' => false, 'message' => 'Invalid Payload Passed!!']); die();
        }

        $finalOrders = [];
        foreach($orderData as $assetNo => $order):
            $order['assetNo'] = $assetNo;
            array_push($finalOrders, $order);
        endforeach;

        $postField['franchise'] = session('FRONT_ASSET_PREVIEW_FRANCHISE');
        $postField['company'] = session('FRONT_ASSET_PREVIEW_COMPANY');
        $postField['deliveryDate'] = session('FRONT_ASSET_PREVIEW_DELIVERY_DATE');
        $postField['ordersData'] = $finalOrders;

        // print_r('<pre/>'); print_r($postField); die();

        $apiUrl = apiBackendBaseUrl . '/assetOrders/bulk-update';

        $dataArray['url']                   =   $apiUrl;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
        $dataArray['dataType']              =   'POST';
        $returnData                         =   getDataFromAPI($dataArray);

        $success = false;
        $message = '';
        if ($returnData['statusCode'] == 200):
            $success = true;
            $message = $returnData['message'];

            $this->session->set('FRONT_ASSET_PREVIEW_COMPANY', '');
            $this->session->set('FRONT_ASSET_PREVIEW_FRANCHISE', '');
            $this->session->set('FRONT_ASSET_PREVIEW_DELIVERY_DATE', '');
            $this->session->set('FRONT_ASSET_PREVIEW_DATA', '');
        else:
            $message = $returnData['message'];
        endif;
        
        $foraction = session('JPSbackendAssetOrderListing');
        echo json_encode(['status' => $success, 'message'=> $message, 'redirectURL' => $foraction]); die();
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
        $data['companyData'] = array();
        $data['companyId'] = '';
        $data['editId'] = $editId;

        if ($this->formInput->getVar('saveChanges')) :
            $error = false;
            $rules = [
                'company' => ['label'  => 'Company', 'rules'  => 'required'],
                'franchise' => ['label'  => 'Franchise', 'rules'  => 'required'],
                'asset' => ['label'  => 'Asset', 'rules'  => 'required'],
                'quantity' => ['label'  => 'Quantity', 'rules'  => 'required'],
                'deliveryDate' => ['label'  => 'Delivery Date', 'rules'  => 'required'],
            ];

            if ($this->validate($rules)):
                $postField['company'] = $this->formInput->getVar('company');
                $postField['franchise'] = $this->formInput->getVar('franchise');
                $postField['asset'] = $this->formInput->getVar('asset');
                $postField['quantity'] = $this->formInput->getVar('quantity');
                $postField['deliveryDate'] = $this->formInput->getVar('deliveryDate');

                $apiUrl = '';
                if ($editId) :
                    $apiUrl = apiBackendBaseUrl . '/assetOrders/update/' . $editId;
                else :
                    $apiUrl = apiBackendBaseUrl . '/assetOrders';
                endif;

                $dataArray['url']                   =   $apiUrl;
                $dataArray['Authorization']         =   $this->accessToken;
                $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['dataType']              =   'POST';
                $returnData                         =   getDataFromAPI($dataArray);

                if (($returnData['statusCode'] == 201 || $returnData['statusCode'] == 200) && isset($returnData['data']['data'])):
                    // Go to Company Listing Page
                    $this->session->setFlashdata('alert_success', $returnData['message']);
                else:
                    $data['error'] = $returnData['message'];
                endif;

                if (empty($data['error'])):
                    return redirect()->to(session('JPSbackendAssetOrderListing'));
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Asset Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/assetOrders/details/' . $editId;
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

        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $dataArray['url']                   =   apiBackendBaseUrl . '/companies/get-all';
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   array();
            $dataArray['dataType']              =   'GET';
            $returnData                         =   getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['companyData']               =   $returnData['data']['data'];
            endif;
        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['COMPANY']['key']):
            $data['companyId'] = session('FRONT_USER_ID');

        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') != 0):
            $userFor = session('FRONT_USER_USER_FOR');
            if ($userFor == USER_FOR['COMPANY']):

            endif;

        // $data['company'] = session('FRONT_USER_USER_TPE')..;
        endif;

        $data['forAction'] = currentFullUrl();

        $this->layouts->set_title('Add/edit Asset Order Listing');
        return $this->layouts->renderView('Master/Assetorders/Addeditdata', $data);
    }

    public function getFranchiseByCompany()
    {
        $companyId = $this->formInput->getVar('companyId');
        $franchiseId = $this->formInput->getVar('franchiseId');

        $dataArray['url']                   =   apiBackendBaseUrl . '/franchises/get-all?parentId=' . $companyId . '&parentLabel=1&ownLabel=22';
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();

        $franchiseData = [];
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $franchiseData = $returnData['data']['data'];
        endif;


        if ($franchiseData):
            $html = '<option value="">Select Customer</option>';
            foreach ($franchiseData as $franchiseInfo):
                $select = '';
                if ($franchiseId == $franchiseInfo['_id']):
                    $select = 'selected="selected"';
                endif;

                $html .= '<option value="' . $franchiseInfo['_id'] . '"  ' . $select . '>' . $franchiseInfo["name"] . '</option>';
            endforeach;
        else:
            $html = '<option value="">Select Customer</option>';
        endif;

        echo $html;
        die;
    }

    public function getAssetByFranchise()
    {
        $franchiseId = $this->formInput->getVar('franchiseId');
        $assetId = $this->formInput->getVar('assetId');

        $dataArray['url']                   =   apiBackendBaseUrl . '/assets/get-all?franchise=' . $franchiseId;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);


        $assetData = [];
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $assetData = $returnData['data']['data'];
        endif;


        // print_r('<pre/>'); print_r($assetInfo); die();
        if ($assetData):
            $html = '<option value="">Select Asset</option>';
            foreach ($assetData as $assetInfo):
                $select = '';
                if ($assetId == $assetInfo['_id']):
                    $select = 'selected="selected"';
                endif;

                $html .= '<option value="' . $assetInfo['_id'] . '"  ' . $select . '>' . $assetInfo["assetNo"] . '</option>';
            endforeach;
        else:
            $html = '<option value="">Select Asset</option>';
        endif;

        echo $html;
        die;
    }

    public function cancelOrder()
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        // Write logic to cancel the Order
        $rules = [
            'orderId' => ['label'  => 'Order Id', 'rules'  => 'required'],
            'remarks' => ['label'  => 'Remarks', 'rules'  => 'required'],
        ];

        if ($this->validate($rules)):
            $orderId = $this->formInput->getVar('orderId');
            $postField['remarks'] = $this->formInput->getVar('remarks');

            $dataArray['url']                   =   apiBackendBaseUrl . '/assetOrders/cancel/' . $orderId;
            $dataArray['Authorization']         =   $this->accessToken;
            $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
            $dataArray['dataType']              =   'POST';
            $returnData                         =   getDataFromAPI($dataArray);

            // print_r('<pre/>'); print_r($returnData); die();

            echo json_encode($returnData);
            die;
        else:
            echo json_encode(['statusCode' => 400, 'message' => 'Something went wrong while cancelling order']);
            die;
        endif;
    }
}
