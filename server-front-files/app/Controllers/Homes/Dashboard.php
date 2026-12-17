<?php

namespace App\Controllers\Homes;

use App\Controllers\BaseController;

use App\Models\LoginModel;

class Dashboard extends BaseController
{
    protected $LoginModel;
    protected $db;
    protected $json = [];

    public function __construct()
    {
        $this->LoginModel = new LoginModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['DSM_USER']['key']){
            return redirect()->to(base_url() . '/mis/sale/dispenserwise/detailedreportfordsm/managedata');
        }
        if (!($this->session->get('FRONT_USER_LOGGED_IN'))):
            $data['error'] = "Please Login First";
            $this->layouts->set_title('Bpcl | Login');
            return $this->layouts->renderView('Accounts/Login', $data);
        endif;

        // Default Data
        $data['error'] = '';
        $data['forAction'] = currentFullUrl();
        $data['dispensers'] = [];
        $data['tanks'] = [];
        $data['salesData'] = [];
        $data['recentTransactions'] = [];
        $data['initialGraphData'] = [];
        $data['companyId'] = null;
        $data['franchiseeId'] = null;

        $todayDate = date('Y-m-d');
        // $todayDate = date('2024-10-07');

        $companies = [];
        $franchisees = [];
        $selectedCompanyId = 0;
        $selectedFranchiseeId = 0;

        // Filter COmpany & Franchise Data According to Loggedin User Type
        if (session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $selectedCompanyId = session('FRONT_SELECTED_COMPANY');
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');

            $dataArray['url'] = apiBackendBaseUrl . '/companies/get-all';
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $companies = $returnData['data']['data'];
            endif;
        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['COMPANY']['key']):
            $selectedCompanyId = session('FRONT_USER_ID');
            $this->session->set(['FRONT_SELECTED_COMPANY' => $selectedCompanyId]);
            $selectedCompanyId = session('FRONT_SELECTED_COMPANY');
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');

            $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $selectedCompanyId . '&parentLabel=1&ownLabel=22';
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);

            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $franchisees = $returnData['data']['data'];
            endif;

        elseif (session('FRONT_USER_USER_TYPE') == USER_TYPE['USER_GROUP']['key'] && session('FRONT_USER_USER_FOR') != 0):
            $userFor = session('FRONT_USER_USER_FOR');
            $userGroupDetails = null;
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');

            $dataArray['url'] = apiBackendBaseUrl . '/userGroups/details/' . session('FRONT_USER_ID');
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $userGroupDetails = $returnData['data']['data'];
            endif;

            if ($userGroupDetails):
                $lastParentDetails = $userGroupDetails['parentsDetails'][count($userGroupDetails['parentsDetails']) - 1];
                
                if ($userFor == USER_FOR['FRANCHISE']['key']):
                    $selectedFranchiseeId = $lastParentDetails['parentId'];
                else:
                    if ($userFor == USER_FOR['COMPANY']['key']):
                        $selectedCompanyId = $lastParentDetails['parentId'];
                    elseif ($userFor == USER_FOR['STRUCTURE']['key']):
                        $selectedCompanyId = $userGroupDetails['parentsDetails'][0]['parentId'];
                    endif;

                    $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $lastParentDetails['parentId'] . '&parentLabel=' . $lastParentDetails['parentLabel'] . '&ownLabel=22';
                    $dataArray['Authorization'] = $this->accessToken;
                    $dataArray['postData'] = array();
                    $dataArray['dataType'] = 'GET';
                    $returnData = getDataFromAPI($dataArray);

                    if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                        $franchisees = $returnData['data']['data'];
                    endif;
                endif;
            endif;
        endif;

        $data['companies'] = $companies;
        $data['franchisees'] = $franchisees;

        if ($selectedCompanyId):
            $data['companyId'] = $selectedCompanyId;
        endif;

        if ($selectedFranchiseeId):
            $data['franchiseeId'] = $selectedFranchiseeId;
        endif;


        if ($selectedFranchiseeId):
            // die($selectedFranchiseeId);
            // Fetch Dispenser Data
            $dataArray = [];
            $dataArray['url'] = apiBackendBaseUrl . '/dispensers/get-all?franchiseId=' . $selectedFranchiseeId;
            $dataArray['Authorization'] = $this->accessToken;
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);

            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $data['dispensers'] = $returnData['data']['data'];
            endif;

            // TODO: Fetch Default Data for Graph 
            // TODO: Save Device type into session when updating selected franchise and company 
            if ('ATG' == session('FRONT_DEVICE_TYPE')):
                // if (!empty($tanks)):
                //     $yesterdayDate = date('Y-m-d', strtotime("-1 day"));

                //     $data['salesData'] = $this->getTankWiseDataATGUpdated($tanks, $yesterdayDate);
                //     $data['receiveData'] = $this->getTankWiseDataATGUpdated($tanks, $todayDate);
                // else:
                //     $data['saleData'] = [];
                //     $data['receiveData'] = [];
                // endif;

                // Default 1 week Graph Data
                $data['label'] = [];
                $data['total_sell'] = [];
                $data['total_receive'] = [];

                $fromDate = date("Y-m-d", strtotime("-1 week"));
                $todayDate = date('Y-m-d');

                // $result = $this->getATGRecordsUpdated($fromDate, $todayDate);
                $result = [];
                if (!empty($result)):
                    $transactionData = [];
                    foreach ($result as $row):
                        $transactionData['label'][] = $row['label'];
                        $transactionData['total_sell'][] = $row['sell_quantity'];
                        $transactionData['total_receive'][] = $row['receive_quantity'];
                    endforeach;

                    if (!empty($transactionData)):
                        $data['label'] = $transactionData['label'];
                        $data['total_sell'] = $transactionData['total_sell'];
                        $data['total_receive'] = $transactionData['total_receive'];
                    endif;
                endif;
            else:
                $todayDate = date('Y-m-d');
                // $todayDate = date('2025-03-03');
                $salesFormField['franchiseId'] = $selectedFranchiseeId;
                $salesFormField['transactionDate'] = $todayDate;

                // Get Sales Data
                $tankDataArray['url'] = apiBackendBaseUrl . '/dashboard/salesData/';
                $tankDataArray['Authorization'] = $this->accessToken;
                $tankDataArray['dataType'] = 'POST';
                $tankDataArray['postData'] = json_encode($salesFormField, JSON_UNESCAPED_UNICODE);
                $returnData = getDataFromAPI($tankDataArray);
                
                if ($returnData['success'] && isset($returnData['data'])):
                    $data['salesData'] = $returnData['data']['data'];
                endif;
                
                // Get Recent Transactions
                $postField['franchiseId'] = $selectedFranchiseeId;
                $postField['limit'] = 50;
                $postField['skip'] = 0;
                $tankDataArray['url'] = apiBackendBaseUrl . '/dashboard/recentTransactions';
                $tankDataArray['Authorization'] = $this->accessToken;
                $tankDataArray['dataType'] = 'POST';
                $tankDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_UNICODE);
                $returnData = getDataFromAPI($tankDataArray);

                if ($returnData['success'] && isset($returnData['data'])):
                    $data['recentTransactions'] = $returnData['data']['data'];
                endif;

                // Todo: Get Dashboard Graph Data
                $fromDate = date("Y-m-d", strtotime("-1 week"));
                $todayDate = date('Y-m-d');
                
                $data['initialGraphData'] = $this->getProductTransactionRecords($fromDate, $todayDate, $selectedFranchiseeId);

            endif;
        endif;

        if ('ATG' == session('FRONT_DEVICE_TYPE')):
            $this->layouts->set_title('Dashboard');
            return $this->layouts->renderView('Homes/DashboardATG', $data);
        else: 
            $this->layouts->set_title('Dashboard');
            return $this->layouts->renderView('Homes/Dashboard', $data);
        endif;
    }

    public function atg()
    {
        if (!($this->session->get('FRONT_USER_LOGGED_IN'))):
            $data['error'] = "Please Login First";
            $this->layouts->set_title('Bpcl | Login');
            return $this->layouts->renderView('Accounts/Login', $data);
        endif;

        // Default Data
        $data['error'] = '';
        $data['forAction'] = currentFullUrl();
        $data['pumps'] = [];
        $data['tanks'] = [];
        $data['salesData'] = [];
        $data['companyId'] = null;
        $data['franchiseeId'] = null;

        $todayDate = date('Y-m-d');
        // $todayDate = date('2024-10-07');

        $login_id = session('FRONT_LOGIN_ID');
        $group_id = session('FRONT_GROUP_ID');

        $companies = [];
        $franchisees = [];
        $selectedCompanyId = 0;
        $selectedFranchiseeId = 0;
        if ($group_id == 4):
            $selectedCompanyId = session('FRONT_MAST_OWNER_ID');
            $selectedFranchiseeId = $login_id;
            // Selected Company / Franchisee Details
            $this->session->set(['FRONT_SELECTED_COMPANY' => $selectedCompanyId]);
            $this->session->set(['FRONT_SELECTED_FRANCHISEE' => $selectedFranchiseeId]);
            $selectedCompanyId = session('FRONT_SELECTED_COMPANY');
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');
        elseif ($group_id == 3):
            $selectedCompanyId = $login_id;
            // Selected Company / Franchisee Details
            $this->session->set(['FRONT_SELECTED_COMPANY' => $selectedCompanyId]);
            $selectedCompanyId = session('FRONT_SELECTED_COMPANY');
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');
            $franchisees = $this->LoginModel->getMultipleDataFromTable('login_mast', ['mast_owner_id' => $login_id], 'login_id, name');
        elseif ($group_id == 2):
            // Selected Company / Franchisee Details
            $selectedCompanyId = session('FRONT_SELECTED_COMPANY');
            $selectedFranchiseeId = session('FRONT_SELECTED_FRANCHISEE');
            $companies = $this->LoginModel->getMultipleDataFromTable('login_mast', ['group_id' => 3], 'login_id, name');
        endif;


        $data['companies'] = $companies;
        $data['franchisees'] = $franchisees;

        if ($selectedCompanyId):
            $data['companyId'] = $selectedCompanyId;
        endif;

        if ($selectedFranchiseeId):
            $data['franchiseeId'] = $selectedFranchiseeId;
        endif;


        if ($selectedCompanyId && $selectedFranchiseeId):
            // Tanks Data
            $tanks = $this->LoginModel->getMultipleDataFromTableWithJoin('tank_master', ['franchisee_id' => $selectedFranchiseeId], 'tank_master.*, product_master.name as product_name, product_master.short_name', 'product_master', 'tank_master.product_id = product_master.product_id');
            if (!empty($tanks)):
                $data['tanks'] = $tanks;
            endif;

            // TODO: Fetch Default Data for Graph 
            if ('ATG' == session('FRONT_DEVICE_TYPE')):
                if (!empty($tanks)):
                    $yesterdayDate = date('Y-m-d', strtotime("-1 day"));

                    $data['salesData'] = $this->getTankWiseDataATGUpdated($tanks, $yesterdayDate);
                    $data['receiveData'] = $this->getTankWiseDataATGUpdated($tanks, $todayDate);
                else:
                    $data['saleData'] = [];
                    $data['receiveData'] = [];
                endif;

                // Default 1 week Graph Data
                $data['label'] = [];
                $data['total_sell'] = [];
                $data['total_receive'] = [];

                $fromDate = date("Y-m-d", strtotime("-1 week"));
                $todayDate = date('Y-m-d');

                $result = $this->getATGRecordsUpdated($fromDate, $todayDate);
                if (!empty($result)):
                    $transactionData = [];
                    foreach ($result as $row):
                        $transactionData['label'][] = $row['label'];
                        $transactionData['total_sell'][] = $row['sell_quantity'];
                        $transactionData['total_receive'][] = $row['receive_quantity'];
                    endforeach;

                    if (!empty($transactionData)):
                        $data['label'] = $transactionData['label'];
                        $data['total_sell'] = $transactionData['total_sell'];
                        $data['total_receive'] = $transactionData['total_receive'];
                    endif;
                endif;
            else:
                if (!empty($tanks)):
                    $salesData = [];
                    foreach ($tanks as $tank):
                        // Today Sales Data 
                        $salesSql = "SELECT COUNT(id) AS total_transactions, SUM(quantity) as total_quantity, SUM(amount) AS total_amount, Date(fueling_stop_time) as transaction_date FROM `transaction_master` where Date(fueling_stop_time) = '" . $todayDate . "' AND franchisee_id = " . $selectedFranchiseeId . " AND product_id = " . $tank['product_id'];

                        $productSales = $this->db->query($salesSql)->getResultArray();

                        if (!empty($productSales)):
                            $productSale = $productSales[0];
                            $saleInfo = [
                                'total_transactions' => $productSale['total_transactions'] ?? 0,
                                'total_quantity' => $productSale['total_quantity'] ?? 0,
                                'total_amount' => $productSale['total_amount'] ?? 0,
                                'transaction_date' => $productSale['transaction_date'] ?? date('Y-m-d'),
                                'product_name' => $tank['product_name'],
                                'short_name' => $tank['short_name']
                            ];

                            array_push($salesData, $saleInfo);
                        endif;

                    endforeach;

                    if (!empty($salesData)):
                        $total_quantity = 0;
                        $total_transactions = 0;

                        foreach ($salesData as $salesInfo):
                            $total_quantity += $salesInfo['total_quantity'];
                            $total_transactions += $salesInfo['total_transactions'];
                        endforeach;

                        $finalSalesData = [];
                        foreach ($salesData as $salesInfo):
                            if ($salesInfo['total_transactions'] == 0):
                                $salesInfo['transaction_percentage'] = 0;
                                $salesInfo['quantity_percentage'] = 0;
                            else:
                                $salesInfo['transaction_percentage'] = round($salesInfo['total_transactions'] * 100 / $total_transactions);
                                $salesInfo['quantity_percentage'] = round($salesInfo['total_quantity'] * 100 / $total_quantity);
                            endif;

                            array_push($finalSalesData, $salesInfo);
                        endforeach;

                        $data['salesData'] = $finalSalesData;
                    endif;
                endif;

                // Default 1 week Graph Data
                $data['label'] = [];
                $data['total_amt'] = [];
                $data['total_qty'] = [];

                $firstDayOfYear = mktime(0, 0, 0, 1, 1, date("Y"));
                $firstDayOfYear = date("Y-m-d", $firstDayOfYear);

                $fromDate = date("Y-m-d", strtotime("-1 week"));
                $todayDate = date('Y-m-d');

                $result = $this->getProductTransactionRecords($fromDate, $todayDate);
                if (!empty($result)):

                    $transactionData = [];
                    foreach ($result as $row):
                        $transactionData['label'][] = $row['label'];
                        $transactionData['total_amt'][] = $row['total_amount'];
                        $transactionData['total_qty'][] = $row['total_qty'];
                    endforeach;

                    if (!empty($transactionData)):
                        $data['label'] = $transactionData['label'];
                        $data['total_amt'] = $transactionData['total_amt'];
                        $data['total_qty'] = $transactionData['total_qty'];
                    endif;
                endif;
            endif;
        endif;

        $this->layouts->set_title('Dashboard');
        return $this->layouts->renderView('Homes/DashboardATG', $data);
    }

    public function setDashboardData()
    {
        if (!($this->session->get('FRONT_USER_LOGGED_IN'))):
            $data['error'] = "Please Login First";
            $this->layouts->set_title('Bpcl | Login');
            return $this->layouts->renderView('Accounts/Login', $data);
        endif;

        $selectedCompanyId = $this->formInput->getVar('company');
        $selectedFranchiseeId = $this->formInput->getVar('franchisee');

        if ($selectedCompanyId):
            $this->session->set(['FRONT_SELECTED_COMPANY' => $selectedCompanyId]);
        endif;

        if ($selectedFranchiseeId):
            $this->session->set(['FRONT_SELECTED_FRANCHISEE' => $selectedFranchiseeId]);
        endif;

        // Returning back to previous URL
        return redirect()->to(base_url('/dashboard'));
    }

    public function getTankWiseDataATGUpdated($tanks, $transactionDate)
    {
        $salesDataATG = [];
        foreach ($tanks as $tank):
            $saleInfo = [
                'initial_volume' => 0,
                'final_volume' => 0,
                'receive_quantity' => 0,
                'sell_quantity' => 0,
                'transaction_date' => $transactionDate,
                'product_name' => $tank['product_name'],
                'short_name' => $tank['short_name']
            ];

            // $sqlQuery = "WITH volume_data AS (
            //     SELECT 
            //         DATE(rt.receive_date) AS report_date,
            //         rt.volume,
            //         rt.receive_time,
            //         ROW_NUMBER() OVER (PARTITION BY rt.receive_date ORDER BY rt.receive_time ASC) AS rn_asc,
            //         ROW_NUMBER() OVER (PARTITION BY rt.receive_date ORDER BY rt.receive_time DESC) AS rn_desc
            //     FROM receive_tank_details rt
            //     WHERE rt.tank_id = " . $tank['tank_id'] . "
            //       AND rt.receive_date = '" . $transactionDate . "'
            // ),
            // receive_quantity_data AS (
            //     SELECT 
            //         DATE(rf.receive_end_time) AS report_date,
            //         SUM(rf.receive_quantity) AS receive_quantity
            //     FROM receive_fuel_master rf
            //     WHERE rf.tank_id = ". $tank['tank_id'] ."
            //       AND Date(rf.receive_end_time) = '". $transactionDate ."' 
            //     GROUP BY DATE(rf.receive_end_time)
            // )
            // SELECT
            //     vd.report_date AS transaction_date,
            //     (SELECT volume FROM volume_data WHERE report_date = vd.report_date AND rn_asc = 1) AS initial_volume,
            //     (SELECT volume FROM volume_data WHERE report_date = vd.report_date AND rn_desc = 1) AS final_volume,
            //     rqd.receive_quantity
            // FROM 
            //     (SELECT DISTINCT report_date FROM volume_data) vd
            // LEFT JOIN receive_quantity_data rqd
            //     ON rqd.report_date = vd.report_date
            // ORDER BY vd.report_date";

            $sqlQuery = "SELECT 
                vd.report_date as transaction_date,

                (SELECT rt.volume 
                FROM receive_tank_details rt
                WHERE rt.tank_id = " . $tank['tank_id'] . "
                AND DATE(rt.receive_date) = vd.report_date
                ORDER BY rt.receive_time ASC
                LIMIT 1) AS initial_volume,
                
                (SELECT rt.volume 
                FROM receive_tank_details rt
                WHERE rt.tank_id = " . $tank['tank_id'] . "
                AND DATE(rt.receive_date) = vd.report_date
                ORDER BY rt.receive_time DESC
                LIMIT 1) AS final_volume,

                (SELECT SUM(rf.receive_quantity) 
                FROM receive_fuel_master rf
                WHERE rf.tank_id = " . $tank['tank_id'] . "
                AND DATE(rf.receive_end_time) = vd.report_date) AS receive_quantity
            FROM 
                (SELECT DISTINCT DATE(rt.receive_date) AS report_date 
                FROM receive_tank_details rt
                WHERE rt.tank_id = " . $tank['tank_id'] . "
                AND rt.receive_date = '" . $transactionDate . "') vd
            ORDER BY vd.report_date";

            // echo $sqlQuery;
            // die();

            $transactions = $this->db->query($sqlQuery)->getResultArray();
            if (!empty($transactions)) {
                $transactionData = $transactions[0];

                $sellQuantity = $transactionData['initial_volume'] + $transactionData['receive_quantity'] - $transactionData['final_volume'];
                if ($sellQuantity < 0):
                    $sellQuantity = 0;
                endif;

                $saleInfo = [
                    'initial_volume' => $transactionData['initial_volume'],
                    'final_volume' => $transactionData['final_volume'],
                    'receive_quantity' => $transactionData['receive_quantity'],
                    'sell_quantity' => $sellQuantity,
                    'transaction_date' => $transactionDate,
                    'product_name' => $tank['product_name'],
                    'short_name' => $tank['short_name']
                ];
            }

            array_push($salesDataATG, $saleInfo);
        endforeach;

        $finalSalesDataATG = [];
        if (!empty($salesDataATG)):
            $totalSellQuantity = 0;
            $totalReceiveQuantity = 0;
            foreach ($salesDataATG as $salesInfo):
                $totalReceiveQuantity += $salesInfo['receive_quantity'];
                $totalSellQuantity += $salesInfo['sell_quantity'];
            endforeach;

            foreach ($salesDataATG as $salesInfo):
                if ($salesInfo['receive_quantity'] == 0):
                    $salesInfo['receive_percentage'] = 0;
                else:
                    $salesInfo['receive_percentage'] = round($salesInfo['receive_quantity'] * 100 / $totalReceiveQuantity);
                endif;

                if ($salesInfo['sell_quantity'] == 0):
                    $salesInfo['sell_percentage'] = 0;
                else:
                    $salesInfo['sell_percentage'] = round($salesInfo['sell_quantity'] * 100 / $totalSellQuantity);
                endif;

                array_push($finalSalesDataATG, $salesInfo);
            endforeach;
        endif;

        return $finalSalesDataATG;
    }

    public function getFranchiseeByCompany()
    {
        $companyId = $this->formInput->getVar('company');
        $franchiseId = $this->formInput->getVar('franchisee');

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
            $html = '<option value="">Select Project</option>';
            foreach ($franchiseData as $franchiseInfo):
                $select = '';
                if ($franchiseId == $franchiseInfo['_id']):
                    $select = 'selected="selected"';
                endif;

                $html .= '<option value="' . $franchiseInfo['_id'] . '"  ' . $select . '>' . $franchiseInfo["name"] . '</option>';
            endforeach;
        else:
            $html = '<option value="">Select Project</option>';
        endif;

        echo $html;
        die;
    }

    public function transactionGraphData()
    {
        $startDate = $this->formInput->getVar('startDate');
        $endDate = $this->formInput->getVar('endDate');
        $selectedFranchiseId = session('FRONT_SELECTED_FRANCHISEE');

        $result = $this->getProductTransactionRecords($startDate, $endDate, $selectedFranchiseId);

        if (!empty($result)) {
            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'Success';
            $this->json['transaction_data'] = $result;
        } else {

            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'No Data Found';
            $this->json['transaction_data'] = null;
        }

        $this->writeJson();
    }

    public function atgGraphData()
    {
        $startDate = $this->formInput->getVar('startDate');
        $endDate = $this->formInput->getVar('endDate');

        $result = $this->getATGRecordsUpdated($startDate, $endDate);
        if (!empty($result)) {
            $transactionData = [];
            foreach ($result as $row) {
                $transactionData['label'][] = $row['label'];
                $transactionData['total_sell'][] = $row['sell_quantity'];
                $transactionData['total_receive'][] = $row['receive_quantity'];
            }

            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'Success';
            $this->json['transaction_data'] = $transactionData;
        } else {

            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'No Data Found';
            $this->json['transaction_data'] = null;
        }

        $this->writeJson();
    }

    private function getProductTransactionRecords($startDate, $endDate, $franchiseId)
    {
        $transactionData = [];

        $postField = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'franchiseId' => $franchiseId
        ];

        $tankDataArray['url'] = apiBackendBaseUrl . '/dashboard/getTransactionsGraphData';
        $tankDataArray['Authorization'] = $this->accessToken;
        $tankDataArray['dataType'] = 'POST';
        $tankDataArray['postData'] = json_encode($postField, JSON_UNESCAPED_UNICODE);
        $returnData = getDataFromAPI($tankDataArray);
        // print_r('<pre/>'); print_r($returnData); die('Tanks');

        if ($returnData['success'] && isset($returnData['data'])):
            $graphData = $returnData['data']['data'];

            if (!empty($graphData)):
                foreach ($graphData as $row):
                    $transactionData['label'][] = date("d-m-Y", strtotime($row['_id']['timeBucket']));
                    $transactionData['totalAmount'][] = $row['totalAmount'];
                    $transactionData['totalQuantity'][] = $row['totalQuantity'];
                endforeach;
            else:
                $transactionData['label'] = [];
                $transactionData['totalAmount'] = [];
                $transactionData['totalQuantity'] = [];
            endif;
        endif;

        return $transactionData;
    }


    private function getATGRecordsUpdated($startDate, $endDate)
    {
        // $todayDate = date('Y-m-d');
        // if ($endDate == $todayDate) {
        //     $endDate = date('Y-m-d', strtotime("-1 day"));
        // }

        $franchiseeId = session('FRONT_SELECTED_FRANCHISEE') ?? 0;

        // Building Date condition 
        $dateCondition = '';
        if (strcmp($startDate, $endDate) == 0):
            $dateCondition .= " AND DATE(`receive_date`) = '" . $startDate . "'";
        else:
            $dateCondition .= " AND DATE(`receive_date`) BETWEEN '$startDate' AND '$endDate'";
        endif;

        // TODO: Format Data on weekly basis and Monthly basis
        $sqlQuery = "SELECT 
            vd.report_date,
            DATE_FORMAT(vd.report_date, '%W-%d') as label,

            (SELECT rt.volume 
            FROM receive_tank_details rt
            WHERE rt.franchisee_id = " . $franchiseeId . "
            AND DATE(rt.receive_date) = vd.report_date
            ORDER BY rt.receive_time ASC
            LIMIT 1) AS initial_volume,
            
            (SELECT rt.volume 
            FROM receive_tank_details rt
            WHERE rt.franchisee_id = " . $franchiseeId . "
            AND DATE(rt.receive_date) = vd.report_date
            ORDER BY rt.receive_time DESC
            LIMIT 1) AS final_volume,

            (SELECT SUM(rf.receive_quantity) 
            FROM receive_fuel_master rf
            WHERE rf.franchisee_id = " . $franchiseeId . "
            AND DATE(rf.receive_end_time) = vd.report_date) AS receive_quantity
        FROM 
            (SELECT DISTINCT DATE(rt.receive_date) AS report_date 
            FROM receive_tank_details rt
            WHERE rt.franchisee_id = " . $franchiseeId . "
            AND rt.receive_date >= '" . $startDate . "' 
            AND rt.receive_date <= '" . $endDate . "') vd
        ORDER BY vd.report_date";

        // Building Data Formatting and Group condtions
        // $selectLebel = "";
        // $rtGroupCondition = "";
        // $rfCondition = "";
        // $rfGroupCondition = "";
        // if (date('Y', strtotime($startDate)) == date('Y', strtotime($endDate)) && date('F', strtotime($startDate)) == date('F', strtotime($endDate))) {
        //     $selectLebel = " DATE_FORMAT(receive_date, '%W-%d') as label, ";
        //     $rtGroupCondition = " GROUP BY DAY(rt.receive_date) ORDER BY rt.receive_date ";

        //     $rfCondition = " AND Date(rf.receive_end_time) = rt.receive_date ";
        //     $rfGroupCondition = " GROUP BY DAY(rf.receive_end_time) ";
        // } else {
        //     $selectLebel = " DATE_FORMAT(receive_date, '%b-%Y') as label, ";
        //     $rtGroupCondition = " GROUP BY MONTH(rt.receive_date) ORDER BY rt.receive_date ";

        //     $rfCondition = " AND YEAR(rf.receive_end_time) = YEAR(rt.receive_date) AND MONTH(rf.receive_end_time) = MONTH(rt.receive_date) ";
        //     $rfGroupCondition = " GROUP BY MONTH(rf.receive_end_time) ";
        // }

        // $sql = "SELECT receive_date, " . $selectLebel;
        // $sql .= " (SELECT volume from receive_tank_details where franchisee_id = rt.franchisee_id AND receive_date = rt.receive_date ORDER BY receive_time ASC LIMIT 1 ) as initial_volume, ";
        // $sql .= " (SELECT volume from receive_tank_details where franchisee_id = rt.franchisee_id AND receive_date = rt.receive_date ORDER BY receive_time DESC LIMIT 1) as final_volume, ";
        // $sql .= " (SELECT SUM(rf.receive_quantity) as total_received from receive_fuel_master as rf WHERE franchisee_id = rt.franchisee_id " . $rfCondition . " " . $rfGroupCondition . ") as receive_quantity ";

        // $sql .= " FROM receive_tank_details AS rt where 1 " . $where_condition . " " . $dateCondition . " " . $rtGroupCondition;

        // echo $sqlQuery; die();

        $res = $this->db->query($sqlQuery)->getResultArray();

        $result = [];
        if (!empty($res)):
            foreach ($res as $productSale):
                $sellQuantity = $productSale['initial_volume'] + $productSale['receive_quantity'] - $productSale['final_volume'];
                if ($sellQuantity < 0):
                    $sellQuantity = 0;
                endif;

                $saleInfo = [
                    'initial_volume' => $productSale['initial_volume'],
                    'final_volume' => $productSale['final_volume'],
                    'receive_quantity' => $productSale['receive_quantity'] ?? 0,
                    'sell_quantity' => $sellQuantity,
                    'transaction_date' => $productSale['report_date'],
                    'label' => $productSale['label'] ?? "",
                ];

                array_push($result, $saleInfo);
            endforeach;
        endif;

        return $result;
    }

    public function tansactionDatabyDate()
    {
        $currentDate = $this->formInput->getVar('currentDate');

        $currentDate = date('Y-m-d', strtotime($currentDate));

        $customerData = array();
        if (session('FRONT_GROUP_ID') == LoginModel::$RETAIL_GROUP):
            $customerData = array('group_id' => LoginModel::$RETAIL_GROUP, 'login_id' => session('FRONT_LOGIN_ID'));
        elseif (session('FRONT_GROUP_ID') == LoginModel::$OWNER_GROUP):
            $customerData = array('group_id' => LoginModel::$RETAIL_GROUP, 'mast_owner_id' => session('FRONT_LOGIN_ID'));
        endif;

        $franchisees = [];
        if (session('FRONT_GROUP_ID') != LoginModel::$SUPERADMIN_GROUP) {
            $franchisees = $this->LoginModel->getMultipleDataFromTable('login_mast', $customerData, "login_id, name");
        }

        $franchiseIds = [];
        if (!empty($franchisees)) {
            foreach ($franchisees as $franchisee) {
                array_push($franchiseIds, $franchisee['login_id']);
            }
        }

        $builder = $this->db->table('transaction_master');
        $builder->select("COUNT(`local_id`) as total_transactions, SUM(`amount`) as total_amount, SUM(`quantity`) as total_qty");
        $builder->where('DATE(fueling_stop_time)', $currentDate);

        if (!empty($franchiseIds)) {
            $builder->whereIn('franchisee_id', $franchiseIds);
        }

        $result = $builder->get()->getResultArray();

        // echo $this->db->getLastQuery(); die();

        if (!empty($result)) {
            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'Success';
            $this->json['transaction_data'] = $result;
        } else {

            $this->json['success'] = true;
            $this->json['status_code'] = 200;
            $this->json['public_msg'] = 'No Data Found';
            $this->json['transaction_data'] = null;
        }

        $this->writeJson();
    }

    public function writeJson()
    {
        echo json_encode(array('data' => $this->json));
        exit;
    }
}
