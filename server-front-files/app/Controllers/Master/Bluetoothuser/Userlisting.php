<?php

namespace App\Controllers\Master\Bluetoothuser;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Userlisting extends BaseController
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
        $paginationBaseUrl                  =   currentFullUrl();
        $this->session->set('JPSbackendBluetoothUserData', currentFullUrl());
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

        $dataArray['url']                   =   apiBluetoothUserBaseUrl . '?skip=' . $pageOffset . '&limit=' . $length;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'GET';
        $returnData                         =   getDataFromAPI($dataArray);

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

        $this->layouts->set_title('Bluetooth Users Listing');
        return $this->layouts->renderView('Master/Bluetoothuser/Userlisting', $data);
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
                'name' => ['label'  => 'name', 'rules'  => 'required|min_length[3]'],
                'phone' => ['label'  => 'Mobile', 'rules'  => 'required|min_length[10]'],
                'checkLoginTrigerTime' => ['label'  => 'Check Login Time', 'rules'  => 'required']
            ];

            if (empty($editId)) :
                $rules['newPassword'] = ['label'  => 'Password', 'rules'  => 'required|min_length[6]|max_length[25]'];
                $rules['confPassword'] = ['label'  => 'Confirm Password', 'rules'  => 'required|min_length[6]|matches[newPassword]'];
            endif;

            if ($this->validate($rules) && !$error):
                // die('No Error');

                $postField['name'] = $this->formInput->getVar('name');
                $postField['phone'] = $this->formInput->getVar('phone');

                if (!empty($this->formInput->getVar('confPassword'))) :
                    $postField['password'] = $this->formInput->getVar('confPassword');
                endif;
                
                $postField['checkLoginTrigerTime'] = $this->formInput->getVar('checkLoginTrigerTime');

                $insertUserId = '';
                if ($editId) :
                    $dataArray['url']                   =   apiBluetoothUserBaseUrl . '/update/' . $editId;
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
                    $postField['loginStatus']           =   0;
                    $dataArray['url']                   =   apiBluetoothUserBaseUrl;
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

                if (empty($data['error'])):
                    return redirect()->to(session('JPSbackendBluetoothUserData'));
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url']                   =   apiBluetoothUserBaseUrl . '/details/' . $editId;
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

        $this->layouts->set_title('Add/edit Bluetooth Users Listing');
        return $this->layouts->renderView('Master/Bluetoothuser/Addeditdata', $data);
    }   // END OF FUNCTION

    public function changestatus($changeStatusId = '', $statusType = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']               = apiBluetoothUserBaseUrl . '/update-status/' . $changeStatusId;
        $dataArray['Authorization']     = $this->accessToken;
        $dataArray['postData']          = array();
        $dataArray['dataType']          = 'POST';
        $returnData                     = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):  
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        endif;
    }

    public function makeuserlogout($changeStatusId = '', $statusType = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']               = apiBluetoothUserBaseUrl . '/update-login/' . $changeStatusId;
        $dataArray['Authorization']     = $this->accessToken;
        $dataArray['postData']          = array();
        $dataArray['dataType']          = 'POST';
        $returnData                     = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):  
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        endif;
    }

    public function makeappbuttondissable($changeStatusId = '', $statusType = '')
    {
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']               = apiBluetoothUserBaseUrl . '/updates-app-button-status/' . $changeStatusId;
        $dataArray['Authorization']     = $this->accessToken;
        $dataArray['postData']          = array();
        $dataArray['dataType']          = 'POST';
        $returnData                     = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):  
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserData'));
        endif;
    }

    public function logfiles()
    {  
        $authCheck          =   $this->LoginModel->authCheck('view_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);
        $this->LoginModel->getPermissionType($data);

        $data['error'] = '';
        $data['allData'] = array();
        $rowsCount = 0;

        #################  PAGINATION FIRST PART START HERE  #########################
        $paginationBaseUrl                  =   currentFullUrl();
        $this->session->set('JPSbackendBluetoothUserLofFilesData', currentFullUrl());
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

        if ($this->formInput->getVar('saveChanges')):
            $error = false;
            $startDate = '';
            $endDate = '';

            //Set rules
            $startDate1 = explode("-",$this->formInput->getVar('startDate'));
            $endDate1 = explode("-",$this->formInput->getVar('endDate'));
            $todayDate = date('Y-m-d');

            $startDate   =   $startDate1[2]."-".$startDate1[1]."-".$startDate1[0];
            $endDate   =   $endDate1[2]."-".$endDate1[1]."-".$endDate1[0];

            $rules = [
                'user' => ['label' => 'DSM', 'rules' => 'required'],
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
                $userId = $this->formInput->getVar('user');
                $dataArray['url'] = apiBluetoothUserBaseUrl . '/logFile?userId='. $userId .'&startDate=' . $startDate . '&endDate=' . $endDate . '&skip=' . $pageOffset . '&limit=' . $length;
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = array();
                $dataArray['dataType'] = 'GET';

                $returnData = getDataFromAPI($dataArray);

                if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                    $data['allData'] = $returnData['data']['data'];
                    $rowsCount = $returnData['data']['count'];

                    // Go to asset wise detail Listing Page
                    //$this->session->setFlashdata('alert_success', $returnData['message']);
                else:
                    // Show asset error 
                    $data['error'] = $returnData['message'];
                endif;
            else:
                $data['error'] = "field is empty";
            endif;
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

        // Get All users List
        $dataArray['url'] = apiBluetoothUserBaseUrl . '/get-all';
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['usersData'] = $returnData['data']['data'];
        else:
            $data['usersData'] = array();
        endif;

        $this->layouts->set_title('Log Files Listing');
        return $this->layouts->renderView('Master/Bluetoothuser/Logfileslisting', $data);
    }

    public function downloadFile($fileName = null)
    {
      if ($fileName) {
          $filePath = imageBaseUrl . '' . str_replace('_', '/', $fileName); // adjust this path to your file location
          $fileName = str_replace('_', '/', $fileName); 
          $fileName = basename($fileName);

           // Fetch the file content from remote server
          $fileContent = @file_get_contents($filePath);

          if ($fileContent === false) {
              return redirect()->back()->with('error', 'File not found or cannot be accessed.');
          }

          // Set the correct response headers and force download
          return $this->response
              ->setHeader('Content-Type', 'application/octet-stream')
              ->setHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"')
              ->setHeader('Content-Length', strlen($fileContent))
              ->setBody($fileContent);
        } else {
            return redirect()->back()->with('error', 'File not found.');
        }
    }

    public function changeCurrentDateLogStatus($changeStatusId = '')
    {   
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']               = apiBluetoothUserBaseUrl . '/update-log-file-status/' . $changeStatusId;
        $dataArray['Authorization']     = $this->accessToken;
        $dataArray['postData']          = array();
        $dataArray['dataType']          = 'POST';
        $returnData                     = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):  
            //$this->session->setFlashdata('alert_success', $returnData['message']);
            $this->session->setFlashdata('alert_success', "Preparing current log files. Please check after some time");
            return redirect()->to(session('JPSbackendBluetoothUserLofFilesData'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSbackendBluetoothUserLofFilesData'));
        endif;
    }
}
