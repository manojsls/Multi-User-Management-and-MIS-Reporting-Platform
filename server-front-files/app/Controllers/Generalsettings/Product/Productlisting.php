<?php

namespace App\Controllers\Generalsettings\Product;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Productlisting extends BaseController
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
        $this->session->set('JPSgeneralSettingsProductListing', currentFullUrl());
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
        $dataArray['url']                   =   apiBackendBaseUrl . '/products?skip=' . $pageOffset . '&limit=' . $length;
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

        $this->layouts->set_title('Products Listing');
        return $this->layouts->renderView('GeneralSettings/Products/ProductList', $data);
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
                'shortName' => ['label'  => 'Short Name', 'rules'  => 'required'],
                'colorCode' => ['label'  => 'Color Code', 'rules'  => 'required'],
            ];

            if ($this->validate($rules)):
                // die('No Error');

                $postField['name'] = $this->formInput->getVar('name');
                $postField['shortName'] = $this->formInput->getVar('shortName');
                $postField['colorCode'] = $this->formInput->getVar('colorCode');
                $postField['description'] = $this->formInput->getVar('description');

                if ($editId) :
                    $dataArray['url']                   =   apiBackendBaseUrl . '/products/update/' . $editId;
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);
                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $data['editData'] = $returnData['data']['data'];
                        
                        // Go to Product Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSgeneralSettingsProductListing'));
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                else :

                    $dataArray['url']                   =   apiBackendBaseUrl . '/products';
                    $dataArray['Authorization']         =   $this->accessToken;
                    $dataArray['postData']              =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                    $dataArray['dataType']              =   'POST';
                    $returnData                         =   getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 201 && isset($returnData['data']['data'])):
                        $createdUser = $returnData['data']['data'];

                        // Go to Product Listing Page
                        $this->session->setFlashdata('alert_success', $returnData['message']);
                        return redirect()->to(session('JPSgeneralSettingsProductListing'));
                    else:
                        $data['error'] = $returnData['message'];
                    endif;
                endif;
            endif;
        endif;

        if ($editId):
            // Fetch Company Details
            $dataArray['url']                   =   apiBackendBaseUrl . '/products/details/' . $editId;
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

        $this->layouts->set_title('Add/edit Product Listing');
        return $this->layouts->renderView('GeneralSettings/Products/AddeditProduct', $data);
    }   // END OF FUNCTION

   
    public function changestatus($id = '')
    {
        
        $authCheck = $this->LoginModel->authCheck('edit_data');
        if ($authCheck != 'success') return redirect()->to($authCheck);

        $dataArray['url']                   =   apiBackendBaseUrl . '/products/update-status/' . $id;
        $dataArray['Authorization']         =   $this->accessToken;
        $dataArray['postData']              =   array();
        $dataArray['dataType']              =   'POST';
        $returnData                         =   getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200):
            $this->session->setFlashdata('alert_success', $returnData['message']);
            return redirect()->to(session('JPSgeneralSettingsProductListing'));
        else:
            $this->session->setFlashdata('alert_error', $returnData['message']);
            return redirect()->to(session('JPSgeneralSettingsProductListing'));
        endif;
    }

    public function manageimagedata()
    {
        if ($this->formInput->getVar('saveChanges')) :
            if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) :
                $tmpfile            =   $_FILES['logo']['tmp_name'];
                $filetype           =   $_FILES['logo']['type'];
                $fileName           =   basename($_FILES['logo']['name']);
                $fileNameCmps       =   explode(".", $fileName);
                $fileExtension      =   strtolower(end($fileNameCmps));
                $newFileName        =   $_FILES['logo']['name'];//md5(time() . $fileName) . '.' . $fileExtension;
                $uploadFilesPath    =   $this->crop_image->_upload_image($fileName, $tmpfile, 'companylogos', $newFileName, '');
                echo $uploadFilesPath; die;
            endif;
        endif;

        $this->layouts->set_title('Products Listing');
        return $this->layouts->renderView('GeneralSettings/Products/Productnamage', $data);
    }
}
