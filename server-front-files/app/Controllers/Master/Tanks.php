<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;

use \App\Models\LoginModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

//use function PHPSTORM_META\type;

class Tanks extends BaseController
{
  protected $LoginModel;
  protected $db;

  public function __construct()
  {
    $this->LoginModel  = new LoginModel();
    $this->db = \Config\Database::connect();
  }

  public function managedata($franchiseeId)
  {
    $authCheck          =   $this->LoginModel->authCheck('view_data');
    if ($authCheck != 'success') return redirect()->to($authCheck);
    $this->LoginModel->getPermissionType($data);

    // Default Data
    $data['tanks'] = [];

    // Fetch Tanks Data 
    if ($franchiseeId) {
      $tanks = $this->LoginModel->getMultipleDataFromTableWithJoin('tank_master', ['franchisee_id' => $franchiseeId], 'tank_master.*, product_master.name as product_name, product_master.short_name', 'product_master', 'tank_master.product_id = product_master.product_id');
      if (!empty($tanks)) :
        $data['tanks'] = $tanks;
      endif;

      $franchiseDetails = $this->LoginModel->getMultipleDataFromTableWithJoin('login_mast as franmas', ['franmas.login_id' => $franchiseeId], 'franmas.name as franchise_name, compmas.name as company_name', 'login_mast as compmas', 'franmas.mast_owner_id = compmas.login_id');
      if (!empty($franchiseDetails)) :
        $data['franchiseDetails'] = $franchiseDetails;
      endif;
    } else {
      // TODO: Throw Error if franchisee id is not provided.
    }


    $this->layouts->set_title('Tanks List | Testing Drishti');
    return $this->layouts->renderView('Master/Tanks/tanks', $data);
  }

  public function tankReceiveFuels($tankId = "")
  {
    // $authCheck          =   $this->LoginModel->authCheck('view_data');
    // if ($authCheck != 'success') return redirect()->to($authCheck);
    // $this->LoginModel->getPermissionType($data);

    // TODO: Handle Permission Check for Particular tank access for user

    // Default Value 
    $data['error'] = '';
    $data['tankDetails'] = [];
    $data['allData'] = [];
    $data['forAction'] = '';
    $data['page'] = '';
    $data['length'] = '';
    $data['search'] = '';
    $data['noOfContent'] = '';
    $data['paginationData'] = '';
    $getRowCount = 0;

    // Fetch Tanks Data 
    // die($tankId);

    #################  PAGINATION FIRST PART START HERE  #########################
    $paginationBaseUrl = getCurrentControllerPath('tankDetails');
    $this->session->set('tankReceiveFuels', currentFullUrl());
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

    if ($this->formInput->getVar('saveChanges') || $this->formInput->getVar('saveFlag')):
      //Set rules
      $startDate = $this->formInput->getVar('startDate');
      $endDate = $this->formInput->getVar('endDate');
      $todayDate = date('Y-m-d');

      $rules = [
        'startDate' => [
          'label' => 'Start Date',
          'rules' => 'required|less_than_end_date[' . $endDate . ']',
          'errors' => [
            'less_than_end_date' => 'Start Date and Time must be less than End Date',
          ],
        ],
        'endDate' => [
          'label' => 'End Date',
          'rules' => 'required|greater_than_start_date[' . $startDate . ']',
          'errors' => [
            'greater_than_start_date' => 'End Date and Time must be greater than Start Date'
          ],
        ],
      ];

      if ($this->validate($rules)):
        $skip = 0;
        if ($data['page'] > 0) {
          $skip = ($data['page'] - 1) * $data['length'];
        }

        $postField = [
          "tankId" => $tankId,
          "startDate" => $startDate,
          "endDate" => $endDate,
          "skip" => $skip,
          "limit" => $data['length']
        ];

        // print_r('<pre/>');
        // print_r($postField);
        // die();

        // Fetch Transactions Detailed Data
        $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/receiveFuelReports';
        $apiDataArray['Authorization'] = $this->accessToken;
        $apiDataArray['dataType'] = 'POST';
        $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
        $returnData = getDataFromAPI($apiDataArray);
        // print_r('<pre/>'); print_r($returnData); die('Transactions');

        $getRowCount = 0;
        if ($returnData['success'] && isset($returnData['data'])):
          $data['allData'] = $returnData['data']['data'];
          $getRowCount = $returnData['data']['totalCount'];
        endif;


        $data['downloadExcelURL'] = getCurrentTabPath('downloadReceiveFuelsData') . '?' . "startDate=" . $startDate . '&' . "endDate=" . $endDate;
      endif;
    endif;

    #################  PAGINATION SECOND PART START HERE  #########################
    if ($data['allData']):
      $totalRows = $getRowCount;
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

    $data['forAction'] = currentFullUrl();

    if ($tankId) {
      $dataArray = [];
      $dataArray['url'] = apiBackendBaseUrl . '/tanks/details/' . $tankId;
      $dataArray['Authorization'] = $this->accessToken;
      $dataArray['postData'] = array();
      $dataArray['dataType'] = 'GET';
      $returnData = getDataFromAPI($dataArray);

      if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
          $data['tankDetails'] = $returnData['data']['data'];

          
          $dataArray = [];
          $dataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $data['tankDetails']['franchise'];
          $dataArray['Authorization'] = $this->accessToken;
          $dataArray['postData'] = array();
          $dataArray['dataType'] = 'GET';
          $returnData = getDataFromAPI($dataArray);
          
          if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['franchiseDetails'] = $returnData['data']['data'];
          endif;
          // print_r('<pre/>'); print_r($data['franchiseDetails']); die();
      endif;
    } else {
      // TODO: Throw Error : Accesing withour any tank id...
    }


    $this->layouts->set_title('Tanks Receive Fuel | Testing Drishti');
    return $this->layouts->renderView('Master/Tanks/tankReceiveFuels', $data);
  }

  public function downloadReceiveFuelsData($tankId)
  {

    if ($this->formInput->getVar('search')):
      $sValue = trim($this->formInput->getVar('search'));
      $data['search'] = $sValue;
    else:
      $data['search'] = '';
    endif;
    $startDate = $this->formInput->getVar('startDate');
    $endDate = $this->formInput->getVar('endDate');
    $todayDate = date('Y-m-d');

    $postField = [
      "tankId" => $tankId,
      "startDate" => $startDate,
      "endDate" => $endDate,
      "skip" => 0,
      "limit" => 0
    ];

    // print_r('<pre/>');
    // print_r($postField);
    // die();

    // Fetch Transactions Detailed Data
    $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/receiveFuelReports';
    $apiDataArray['Authorization'] = $this->accessToken;
    $apiDataArray['dataType'] = 'POST';
    $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
    $returnData = getDataFromAPI($apiDataArray);
    // print_r('<pre/>'); print_r($returnData); die('Transactions');

    if ($returnData['success'] && isset($returnData['data'])):
      $data['allData'] = $returnData['data']['data'];
    endif;


    if (!empty($data['allData'])) {
      $file_name = WRITEPATH . 'exports/tankReceiveFuels';
      $spreadsheet = new Spreadsheet();

      $spreadsheet->getProperties()
        ->setTitle("Tank Receive Fuel Report")
        ->setSubject("Tank Receive Fuel Report")
        ->setDescription("Tank Receive Fuel Report, generated by Testing Teletech.");

      $sheet = $spreadsheet->getActiveSheet();

      $sheet->setCellValue('A1', "Sno.");
      $sheet->setCellValue('B1', "Start DateTime");
      $sheet->setCellValue('C1', "End DateTime");
      $sheet->setCellValue('D1', "Product");
      $sheet->setCellValue('E1', "Initial Volume");
      $sheet->setCellValue('F1', "Receive Quantity");
      $sheet->setCellValue('G1', "Final Volume");


      $count = 2;
      foreach ($data['allData'] as $allDataInfo) {

        $sheet->setCellValue('A' . $count, ($count - 1));
        $sheet->setCellValue('B' . $count, date("Y-m-d H:i:s", strtotime($allDataInfo['receiveStartTime'])));
        $sheet->setCellValue('C' . $count, date("Y-m-d H:i:s", strtotime($allDataInfo['receiveEndTime'])));
        $sheet->setCellValue('D' . $count, $allDataInfo['product']['name']);
        $sheet->setCellValue('E' . $count, number_format($allDataInfo['initialVolume'], 2));
        $sheet->setCellValue('F' . $count, number_format($allDataInfo['receiveQuantity'], 2));
        $sheet->setCellValue('G' . $count, number_format($allDataInfo['currentVolume'], 2));

        $count++;
      }


      $fileType = $this->formInput->getVar('type');
      if ($fileType === "excel") {
        $file_name .= '.Xlsx';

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
        $dompdf->setOrientation('portrait');
        $dompdf->setPaperSize(9);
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

    // return redirect()->to(session('tankReceiveFuels'));
  }

  public function tankConsumptions($tankId = "")
  {
    // $authCheck          =   $this->LoginModel->authCheck('view_data');
    // if ($authCheck != 'success') return redirect()->to($authCheck);
    // $this->LoginModel->getPermissionType($data);


    // TODO: Handle Permission Check for Particular tank access for user

    // Default Value 
    $data['error'] = '';
    $data['tankDetails'] = [];
    $data['allData'] = [];
    $data['timeInterval'] = 15;
    $data['forAction'] = '';
    $data['page'] = '';
    $data['length'] = '';
    $data['search'] = '';
    $data['noOfContent'] = '';
    $data['paginationData'] = '';
    $getRowCount = 0;

    #################  PAGINATION FIRST PART START HERE  #########################
    $paginationBaseUrl = getCurrentControllerPath('tankConsumptions');
    $this->session->set('backendTankDetails', currentFullUrl());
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

      if ($this->formInput->getVar('timeInterval')):
        $data['timeInterval'] = $this->formInput->getVar('timeInterval');
        if (session('FRONT_PREV_TIME_INTERVAL') != $data['timeInterval']):
          $page = 1;
        endif;  
        
        $this->session->set('FRONT_PREV_TIME_INTERVAL', $data['timeInterval']);
      endif;

      $pageOffset = (($page - 1) * $length);
      $data['page'] = $page;
    else:
      $page = 0;
      $pageOffset = 0;
      $data['page'] = 1;
    endif;

    #################  PAGINATION FIRST PART END HERE  #########################

    if ($this->formInput->getVar('saveChanges') || $this->formInput->getVar('saveFlag')):
      //Set rules
      $startDate = $this->formInput->getVar('startDate');
      $endDate = $this->formInput->getVar('endDate');
      $todayDate = date('Y-m-d');

      $rules = [
        'startDate' => [
          'label' => 'Start Date',
          'rules' => 'required|less_than_end_date[' . $endDate . ']',
          'errors' => [
            'less_than_end_date' => 'Start Date and Time must be less than End Date',
          ],
        ],
        'endDate' => [
          'label' => 'End Date',
          'rules' => 'required|greater_than_start_date[' . $startDate . ']',
          'errors' => [
            'greater_than_start_date' => 'End Date and Time must be greater than Start Date'
          ],
        ],
      ];

      if ($this->validate($rules)):
        $skip = 0;
        if ($data['page'] > 0) {
          $skip = ($data['page'] - 1) * $data['length'];
        }

        $postField = [
          "tankId" => $tankId,
          "startDate" => $startDate,
          "endDate" => $endDate,
          "interval" => $data['timeInterval'],
          "skip" => $skip,
          "limit" => $data['length']
        ];

        // print_r('<pre/>');
        // print_r($postField);
          // die();

        // Fetch Transactions Detailed Data
        $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/consumptionReports';
        $apiDataArray['Authorization'] = $this->accessToken;
        $apiDataArray['dataType'] = 'POST';
        $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
        $returnData = getDataFromAPI($apiDataArray);

        if ($returnData['success'] && isset($returnData['data'])):
          $data['allData'] = $returnData['data']['data'];
          $getRowCount = $returnData['data']['totalCount'];
        endif;

        // Generating Download Url
        $data['downloadExcelURL'] = getCurrentTabPath('downloadCondumptionsReport') . '?' . "startDate=" . $startDate . '&' . "endDate=" . $endDate . "&timeInterval=" . $data['timeInterval'];
        // print_r('<pre/>'); print_r($data); die();
      endif;
    endif;

    #################  PAGINATION SECOND PART START HERE  #########################
    if ($data['allData']):
      $totalRows = $getRowCount;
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

    $data['forAction'] = currentFullUrl();

    // Fetch Tanks Data 
    // Fetch Tanks Data 
    if ($tankId) {
      $dataArray = [];
      $dataArray['url'] = apiBackendBaseUrl . '/tanks/details/' . $tankId;
      $dataArray['Authorization'] = $this->accessToken;
      $dataArray['postData'] = array();
      $dataArray['dataType'] = 'GET';
      $returnData = getDataFromAPI($dataArray);

      if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
          $data['tankDetails'] = $returnData['data']['data'];

          
          $dataArray = [];
          $dataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $data['tankDetails']['franchise'];
          $dataArray['Authorization'] = $this->accessToken;
          $dataArray['postData'] = array();
          $dataArray['dataType'] = 'GET';
          $returnData = getDataFromAPI($dataArray);
          
          if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['franchiseDetails'] = $returnData['data']['data'];
          endif;
          // print_r('<pre/>'); print_r($data['franchiseDetails']); die();
      endif;
    } else {
      // TODO: Throw Error : Accesing withour any tank id...
    }


    $this->layouts->set_title('Tanks Consumption | Testing Drishti');
    return $this->layouts->renderView('Master/Tanks/tankConsumptions', $data);
  }

  public function downloadCondumptionsReport($tankId)
  {
    if ($this->formInput->getVar('search')):
      $sValue = trim($this->formInput->getVar('search'));
      $data['search'] = $sValue;
    else:
      $data['search'] = '';
    endif;

    $startDate = $this->formInput->getVar('startDate');
    $endDate = $this->formInput->getVar('endDate');
    $timeInterval = $this->formInput->getVar('timeInterval');

    $postField = [
      "tankId" => $tankId,
      "startDate" => $startDate,
      "endDate" => $endDate,
      "interval" => $timeInterval,
      "skip" => 0,
      "limit" => 0
    ];

    // print_r('<pre/>');
    // print_r($postField);
      // die();

    // Fetch Transactions Detailed Data
    $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/consumptionReports';
    $apiDataArray['Authorization'] = $this->accessToken;
    $apiDataArray['dataType'] = 'POST';
    $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
    $returnData = getDataFromAPI($apiDataArray);

    if ($returnData['success'] && isset($returnData['data'])):
      $data['allData'] = $returnData['data']['data'];
    endif;

    if (!empty($data['allData'])) {
      $file_name = WRITEPATH . 'exports/tankConsumptions';
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();

      $sheet->setCellValue('A1', "Sno.");
      $sheet->setCellValue('B1', "DateTime");
      $sheet->setCellValue('C1', "Initial Volume");
      $sheet->setCellValue('D1', "Receive Quantity");
      $sheet->setCellValue('E1', "Final Volume");
      $sheet->setCellValue('F1', "Sell Quantity");

      $dateFormat = "Y-m-d H:i:00";
      if ($timeInterval == 60) {
          $dateFormat = "Y-m-d H:00:00";
      } else if ($timeInterval == 1440) {
          $dateFormat = "Y-m-d";
      }

      $count = 2;
      foreach ($data['allData'] as $allDataInfo) {
        $sellQuantity = $allDataInfo['initialVolume'] + $allDataInfo['totalReceiveQuantity'] - $allDataInfo['finalVolume'];
        if ($sellQuantity < 0.5) {
            $sellQuantity = 0;
        }

        $sheet->setCellValue('A' . $count, $count - 1);
        $sheet->setCellValue('B' . $count, date($dateFormat, strtotime($allDataInfo['_id']['timeBucket'])));
        $sheet->setCellValue('C' . $count, number_format($allDataInfo['initialVolume'], 2));
        $sheet->setCellValue('D' . $count, number_format($allDataInfo['totalReceiveQuantity'], 2));
        $sheet->setCellValue('E' . $count, number_format($allDataInfo['finalVolume'], 2));
        $sheet->setCellValue('F' . $count, number_format($sellQuantity, 2));
        $count++;
      }


      $fileType = $this->formInput->getVar('type');
      if ($fileType === "excel") {
        $file_name .= '.Xlsx';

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
        $dompdf->setOrientation('portrait');
        $dompdf->setPaperSize(9);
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

  public function tankInventoryReports($tankId="")
  {
    // $authCheck          =   $this->LoginModel->authCheck('view_data');
    // if ($authCheck != 'success') return redirect()->to($authCheck);
    // $this->LoginModel->getPermissionType($data);


    // TODO: Handle Permission Check for Particular tank access for user

    // Default Value 
    $data['error'] = '';
    $data['tankDetails'] = [];
    $data['allData'] = [];
    $data['timeInterval'] = 15;
    $data['forAction'] = '';
    $data['page'] = '';
    $data['length'] = '';
    $data['search'] = '';
    $data['noOfContent'] = '';
    $data['paginationData'] = '';

    #################  PAGINATION FIRST PART START HERE  #########################
    $paginationBaseUrl = getCurrentControllerPath('tankInventoryReports');
    $this->session->set('backendTankDetails', currentFullUrl());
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

      if ($this->formInput->getVar('timeInterval')):
        $data['timeInterval'] = $this->formInput->getVar('timeInterval');
        if (session('JPL_PREV_TIME_INTERVAL') != $data['timeInterval']):
          $page = 1;
        endif;  
        
        $this->session->set('JPL_PREV_TIME_INTERVAL', $data['timeInterval']);
      endif;

      $pageOffset = (($page - 1) * $length);
      $data['page'] = $page;
    else:
      $page = 0;
      $pageOffset = 0;
      $data['page'] = 1;
    endif;

    #################  PAGINATION FIRST PART END HERE  #########################

    if ($this->formInput->getVar('saveChanges') || $this->formInput->getVar('saveFlag')):
      //Set rules
      $startDate = $this->formInput->getVar('startDate');
      $endDate = $this->formInput->getVar('endDate');
      $todayDate = date('Y-m-d');

      $rules = [
        'startDate' => [
          'label' => 'Start Date',
          'rules' => 'required|less_than_end_date[' . $endDate . ']',
          'errors' => [
            'less_than_end_date' => 'Start Date and Time must be less than End Date',
          ],
        ],
        'endDate' => [
          'label' => 'End Date',
          'rules' => 'required|greater_than_start_date[' . $startDate . ']',
          'errors' => [
            'greater_than_start_date' => 'End Date and Time must be greater than Start Date'
          ],
        ],
      ];

      if ($this->validate($rules)):
        $skip = 0;
        if ($data['page'] > 0) {
          $skip = ($data['page'] - 1) * $data['length'];
        }

        $postField = [
          "tankId" => $tankId,
          "startDate" => $startDate,
          "endDate" => $endDate,
          "interval" => $data['timeInterval'],
          "skip" => $skip,
          "limit" => $data['length']
        ];

        // Fetch Transactions Detailed Data
        $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/inventryReports';
        $apiDataArray['Authorization'] = $this->accessToken;
        $apiDataArray['dataType'] = 'POST';
        $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
        $returnData = getDataFromAPI($apiDataArray);
        // print_r('<pre/>'); print_r($returnData); die('Transactions');

        $getRowCount = 0;
        if ($returnData['success'] && isset($returnData['data'])):
          $data['allData'] = $returnData['data']['data'];
          $getRowCount = $returnData['data']['totalCount'];
        endif;

        $data['downloadExcelURL'] = getCurrentTabPath('downloadInventryReport') . '?' . "startDate=" . $startDate . '&' . "endDate=" . $endDate . "&timeInterval=" . $data['timeInterval'];
      endif;
    endif;

    #################  PAGINATION SECOND PART START HERE  #########################
    if ($data['allData']):
      $totalRows = $getRowCount;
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

    $data['forAction'] = currentFullUrl();

    // Fetch Tanks Data 
    if ($tankId) {
      $dataArray = [];
      $dataArray['url'] = apiBackendBaseUrl . '/tanks/details/' . $tankId;
      $dataArray['Authorization'] = $this->accessToken;
      $dataArray['postData'] = array();
      $dataArray['dataType'] = 'GET';
      $returnData = getDataFromAPI($dataArray);

      if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
          $data['tankDetails'] = $returnData['data']['data'];

          
          $dataArray = [];
          $dataArray['url'] = apiBackendBaseUrl . '/franchises/details/' . $data['tankDetails']['franchise'];
          $dataArray['Authorization'] = $this->accessToken;
          $dataArray['postData'] = array();
          $dataArray['dataType'] = 'GET';
          $returnData = getDataFromAPI($dataArray);
          
          if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $data['franchiseDetails'] = $returnData['data']['data'];
          endif;
          // print_r('<pre/>'); print_r($data['franchiseDetails']); die();
      endif;
    } else {
      // TODO: Throw Error : Accesing withour any tank id...
    }


    $this->layouts->set_title('Tanks Inventory Reports | Testing Drishti');
    return $this->layouts->renderView('Master/Tanks/tankInventoryReports', $data);
  }

  public function downloadInventryReport($tankId)
  {
    if ($this->formInput->getVar('search')):
      $sValue = trim($this->formInput->getVar('search'));
      $data['search'] = $sValue;
    else:
      $data['search'] = '';
    endif;

    $startDate = $this->formInput->getVar('startDate');
    $endDate = $this->formInput->getVar('endDate');
    $timeInterval = trim($this->formInput->getVar('timeInterval'));

    $postField = [
      "tankId" => $tankId,
      "startDate" => $startDate,
      "endDate" => $endDate,
      "interval" => $timeInterval,
      "skip" => 0,
      "limit" => 0
    ];

    // Fetch Transactions Detailed Data
    $apiDataArray['url'] = apiBackendBaseUrl . '/tankReports/inventryReports';
    $apiDataArray['Authorization'] = $this->accessToken;
    $apiDataArray['dataType'] = 'POST';
    $apiDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
    $returnData = getDataFromAPI($apiDataArray);
    // print_r('<pre/>'); print_r($returnData); die('Transactions');

    if ($returnData['success'] && isset($returnData['data'])):
      $data['allData'] = $returnData['data']['data'];
    endif;

    $productName = "Diesel";
    if ($tankId) {
      $dataArray = [];
      $dataArray['url'] = apiBackendBaseUrl . '/tanks/details/' . $tankId;
      $dataArray['Authorization'] = $this->accessToken;
      $dataArray['postData'] = array();
      $dataArray['dataType'] = 'GET';
      $returnData = getDataFromAPI($dataArray);

      if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
          $tankDetails = $returnData['data']['data'];

          if ($tankDetails['product']):
            $productName = $tankDetails['product']['name'];
          endif;
      endif;
    }

    if (!empty($data['allData'])) {
      $file_name = WRITEPATH . 'exports/tankInventory';
      $spreadsheet = new Spreadsheet();
      $sheet = $spreadsheet->getActiveSheet();

      $sheet->setCellValue('A1', "Sno.");
      $sheet->setCellValue('B1', "DateTime");
      $sheet->setCellValue('C1', "Product");
      $sheet->setCellValue('D1', "Tank Capacity");
      $sheet->setCellValue('E1', "Volume");
      $sheet->setCellValue('F1', "Ullage");
      $sheet->setCellValue('G1', "Product Temprature");


      $count = 2;
      foreach ($data['allData'] as $allDataInfo) {
        $sheet->setCellValue('A' . $count, ($count - 1));
        $sheet->setCellValue('B' . $count, date("Y-m-d H:i:s", strtotime($allDataInfo['_id']['timeBucket'])));
        $sheet->setCellValue('C' . $count, $productName);
        $sheet->setCellValue('D' . $count, number_format($allDataInfo['capacity'], 2));
        $sheet->setCellValue('E' . $count, number_format($allDataInfo['volume'], 2));
        $sheet->setCellValue('F' . $count, number_format($allDataInfo['ullage'], 2));
        $sheet->setCellValue('G' . $count, $allDataInfo['productTempareture']);

        $count++;
      }


      $fileType = $this->formInput->getVar('type');
      if ($fileType === "excel") {
        $file_name .= '.Xlsx';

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
        $dompdf->setOrientation('portrait');
        $dompdf->setPaperSize(9);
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
}
