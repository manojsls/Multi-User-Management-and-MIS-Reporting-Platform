<?php

namespace App\Controllers\Accounts;

use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Login extends BaseController
{
    protected $LoginModel;

    public function __construct()
    {
        $this->LoginModel  = new LoginModel();
    }

    public function index()
    {
        if ($this->session->get('FRONT_USER_LOGGED_IN')) return redirect()->to($this->session->get('FRONT_USER_CURRENT_PATH') . '/dashboard');
        $data['error']                      =   '';


        /*-----------------------------------Login ---------------*/
        if ($this->formInput->getVar('loginFormSubmit')):
            //Set rules
            $rules = [
                'userEmail' => [
                    'label'  => 'email',
                    'rules'  => 'required|valid_email',
                    'errors' => [
                        'required' => 'All accounts must have {field} provided',
                    ],
                ],
                'userPassword' => [
                    'label'  => 'password',
                    'rules'  => 'required|min_length[1]',
                    'errors' => [
                        'required' => 'The {field} field is required.',
                        'min_length' => 'Your {field} is too short. minimum 6 digit',
                    ],
                ],
            ];

            if ($this->validate($rules)):
                $postField['email']                     =   $this->formInput->getVar('userEmail');
                $postField['password']                  =   $this->formInput->getVar('userPassword');

                $rawData                                =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['url']                       =   apiBackendBaseUrl . '/auth/login';
                $dataArray['postData']                  =   $rawData;
                $dataArray['dataType']                  =   'POST';
                $returnData                             =   getDataFromAPI($dataArray);
                
                $currCompanyId                          =   "";
                $currCompanyName                        =   "";
                $currCompanyContactPersonName           =   "";
                $currCompanyEmail                       =   "";
                $currCompanyPhone                       =   "";

                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    $userData                             =   $returnData['data']['user'];

                    if ($userData['status'] != STATUS['ACTIVE']):
                        $data['error']                  =   lang('statictext.accountBlocked');
                    else:
                        $accessToken = $returnData['data']['accessToken'];
                        $refreshToken = $returnData['data']['refreshToken'];

                        // $token                          =   trim($returnData['Authorization']);
                        $currentPath                    =   base_url();
                        $currentLogo                    =   $userData['logo'] ?? base_url('public/companylogo/thumb/d34d3553ba7c4addd7de4c6bf950189b.png');

                        if ($userData['userType'] == USER_TYPE['SUPER_ADMIN']['key']):
                            $stateId                    =   '';
                            $stateName                  =   '';
                            $districtId                 =   '';
                            $districtName               =   '';
                        else:
                            $addressData = $userData['address'];
                            $stateId                    =   $addressData['state']['_id'] ?? '';
                            $stateName                  =   $addressData['state']['name'] ?? '';
                            $districtId                 =   $addressData['district']['_id'] ?? '';
                            $districtName               =   $addressData['district']['name'] ?? '';
                        endif;

                        if ($userData['userType'] == USER_TYPE['STRUCTURE']['key'] || $userData['userType'] == USER_TYPE['FRANCHISE_CUSTOMER']['key'] || $userData['userType'] == USER_TYPE['USER_GROUP']['key']):
                            echo $currCompanyId              =   $userData['parentsDetails'][0]['parentId'];
                            $dataArray1['url']                   =   apiBackendBaseUrl . '/companies/details/' . $currCompanyId;
                            $dataArray1['Authorization']         =   $accessToken;
                            $dataArray1['postData']              =   array();
                            $dataArray1['dataType']              =   'GET';
                            $returnData1                         =   getDataFromAPI($dataArray1);
                            
                            if ($returnData1['statusCode'] == 200 && isset($returnData1['data']['data'])):
                                $data['companyData']             =   $returnData1['data']['data'];
                                $currCompanyId                   =   $data['companyData']['_id'];
                                $currCompanyName                 =   $data['companyData']['name'];
                                $currCompanyContactPersonName    =   $data['companyData']['contactPersonName'];
                                $currCompanyEmail                =   $data['companyData']['email'];
                                $currCompanyPhone                =   $data['companyData']['phone'];
                            endif;
                        endif;

                        $this->session->set(array(
                            'FRONT_USER_LOGGED_IN'           =>  true,
                            'FRONT_USER_STATE_ID'            =>  $stateId,
                            'FRONT_USER_STATE_NAME'          =>  $stateName,
                            'FRONT_USER_DISTRICT_ID'         =>  $districtId,
                            'FRONT_USER_DISTRICT_NAME'       =>  $districtName,
                            'FRONT_USER_ID'                  =>  $userData['_id'],
                            'FRONT_USER_NAME'                =>  $userData['name'],
                            'FRONT_USER_CONTACT_NAME'        =>  $userData['contactPersonName'] ?? '',
                            'FRONT_USER_EMAIL'               =>  $userData['email'],
                            'FRONT_USER_MOBILE'              =>  $userData['phone'],
                            'FRONT_USER_IMAGE'               =>  $currentLogo,
                            'FRONT_USER_USER_TYPE'           =>  $userData['userType'],
                            'FRONT_USER_OWN_LABEL'           =>  $userData['ownLabel'],
                            'FRONT_USER_USER_FOR'            =>  $userData['userFor'] ?? 0,
                            'FRONT_USER_SMS_ALERT'           =>  $userData['alerts']['sms'] ?? '',
                            'FRONT_USER_EMAIL_ALERT'         =>  $userData['alerts']['email'] ?? '',
                            'FRONT_USER_NOTIFICATION_ALERT'  =>  $userData['alerts']['notification'] ?? '',
                            'FRONT_USER_CURRENT_PATH'        =>  $currentPath,
                            'FRONT_USER_LAST_LOGIN'          =>  "",
                            // 'FRONT_USER_LAST_LOGIN'          =>  $userData['lastLoginDate'] . ' (' . $userData['lastLoginIp'] . ')',
                            'FRONT_USER_LOGIN_TOKEN'         =>  $accessToken,

                            'FRONT_USER_COMPANY_ID'         =>  $currCompanyId,
                            'FRONT_USER_COMPANY_Name'         =>  $currCompanyName,
                            'FRONT_USER_COMPANY_CONTACT_PERSON_NAME'         =>  $currCompanyContactPersonName,
                            'FRONT_USER_COMPANY_EMAIL'         =>  $currCompanyEmail,
                            'FRONT_USER_COMPANY_PHONE'         =>  $currCompanyPhone
                        ));

                        if ($userData['userType'] == USER_TYPE['DSM_USER']['key']){
                            $this->session->set(array(
                                'FRONT_DSM_COMPANY_ID'         =>  $userData['parentsDetails'][0]['parentId'],
                                'FRONT_DSM_FRANCHISE_ID'       =>  $userData['parentsDetails'][count($userData['parentsDetails'])-1]['parentId'],
                            ));
                        }

                        if ($this->formInput->getVar('rememberMe') == 'YES'):
                            setcookie('FRONT_USER_REMEMBER_EMAIL', $this->formInput->getVar('userEmail'), time() + 60 * 60 * 24 * 100, '/');
                            setcookie('FRONT_USER_REMEMBER_PASS', $this->formInput->getVar('userPassword'), time() + 60 * 60 * 24 * 100, '/');
                            setcookie('FRONT_USER_REMEMBER', 'YES', time() + 60 * 60 * 24 * 100, '/');
                        else:
                            setcookie('FRONT_USER_REMEMBER_EMAIL', '', time() - 60 * 60 * 24 * 100, '/');
                            setcookie('FRONT_USER_REMEMBER_PASS', '', time() - 60 * 60 * 24 * 100, '/');
                            setcookie('FRONT_USER_REMEMBER', 'NO', time() - 60 * 60 * 24 * 100, '/');
                        endif;

                        $this->session->setFlashdata('alert_success', lang('statictext.loginSuccessfull'));

                        $this->LoginModel->deleteDataToTable('user_login_token', ['user_id' => $userData['_id']]);

                        // Stroing Token Data into table
                        $tokenData = [
                            "user_id" => $userData['_id'], 
                            "token" => $accessToken,
                            "parentsDetails" => serialize($userData['parentsDetails']),
                            "positioParentsDetails" => "",
                            "user_password" => ""
                        ];

                        if ($userData['userType'] == USER_TYPE['USER_GROUP']['key']) {
                            // $userGroupPosition1              =   $returnData['response']['userData']['userGroupPosition'];
                            //  $tokenData["positioParentsDetails"] = serialize($userGroupPosition1['positioParentsDetails']);
                        }

                        $this->LoginModel->addDataToTable('user_login_token', $tokenData);

                        // Preserve Menu Data
                        if (isset($returnData['data']['userPermissions'])):
                            $menuData = $returnData['data']['userPermissions'];

                            $userId = $userData['_id'];
                            if ($userData['userType'] == USER_TYPE['SUPER_ADMIN']['key']):
                                $this->LoginModel->deleteDataToTable('user_module', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_first_module', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_second_module', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_third_module', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_fourth_module', ["user_id" => $userId]);

                                $NotPerModule = array('1');
                                if(PRESET_TYPE == "Keyboard"):
                                    array_push($NotPerModule,NOT_PER_MODULE['assetorders']);
                                endif;
                                
                                if (count($menuData) > 0):
                                    foreach ($menuData as $menuInfo):
                                        if (!in_array($menuInfo['moduleId'], $NotPerModule)):
                                            $moduleData = [
                                                'user_id'               => $userId,
                                                'module_id'             => $menuInfo['moduleId'],
                                                'module_name'           => $menuInfo['moduleName'],
                                                'module_display_name'   => $menuInfo['moduleDisplayName'],
                                                'module_orders'         => $menuInfo['moduleOrders'],
                                                'module_icone'          => $menuInfo['moduleIcone'] ?? '',
                                                'child_data'            => count($menuInfo['firstData']) > 0 ? 'Y' : 'N'
                                            ];
                                            $addedModuleId   =  $this->LoginModel->addDataToTable('user_module', $moduleData);
                                            if (count($menuInfo['firstData']) > 0 && $addedModuleId):
                                                $firstMenuData     =   $menuInfo['firstData'];
                                                foreach ($firstMenuData as $firstMenuInfo):
                                                    $firstModuleData = [
                                                        'user_id'               => $userId,
                                                        'local_main_module_id'  => $addedModuleId,
                                                        'main_module_id'        => $menuInfo['moduleId'],
                                                        'module_id'             => $firstMenuInfo['moduleId'],
                                                        'module_name'           => $firstMenuInfo['moduleName'],
                                                        'module_display_name'   => $firstMenuInfo['moduleDisplayName'],
                                                        'module_orders'         => $firstMenuInfo['moduleOrders'],
                                                        'child_data'            => count($firstMenuInfo['secondData']) > 0 ? 'Y' : 'N'
                                                    ];
                                                    $firstAddedModuleId   =  $this->LoginModel->addDataToTable('user_first_module', $firstModuleData);
                                                    if (count($firstMenuInfo['secondData']) > 0 && $firstAddedModuleId):
                                                        $secondMenuData     =   $firstMenuInfo['secondData'];
                                                        foreach ($secondMenuData as $secondMenuInfo):
                                                            $secondModuleData = [
                                                                'user_id'               => $userId,
                                                                'local_main_module_id'  => $addedModuleId,
                                                                'local_first_module_id' => $firstAddedModuleId,
                                                                'main_module_id'        => $menuInfo['moduleId'],
                                                                'first_module_id'       => $firstMenuInfo['moduleId'],
                                                                'module_id'             => $secondMenuInfo['moduleId'],
                                                                'module_name'           => $secondMenuInfo['moduleName'],
                                                                'module_display_name'   => $secondMenuInfo['moduleDisplayName'],
                                                                'module_orders'         => $secondMenuInfo['moduleOrders'],
                                                                'child_data'            => count($secondMenuInfo['thirdData']) > 0 ? 'Y' : 'N'
                                                            ];
                                                            $secondAddedModuleId   =  $this->LoginModel->addDataToTable('user_second_module', $secondModuleData);
                                                            if (count($secondMenuInfo['thirdData']) > 0 && $secondAddedModuleId):
                                                                $thirdMenuData     =   $secondMenuInfo['thirdData'];
                                                                foreach ($thirdMenuData as $thirdMenuInfo):
                                                                    $thirdModuleData = [
                                                                        'user_id'                  => $userId,
                                                                        'local_main_module_id'     => $addedModuleId,
                                                                        'local_first_module_id'    => $firstAddedModuleId,
                                                                        'local_second_module_id'   => $secondAddedModuleId,
                                                                        'main_module_id'           => $menuInfo['moduleId'],
                                                                        'first_module_id'          => $firstMenuInfo['moduleId'],
                                                                        'second_module_id'         => $secondMenuInfo['moduleId'],
                                                                        'module_id'                => $thirdMenuInfo['moduleId'],
                                                                        'module_name'              => $thirdMenuInfo['moduleName'],
                                                                        'module_display_name'      => $thirdMenuInfo['moduleDisplayName'],
                                                                        'module_orders'            => $thirdMenuInfo['moduleOrders'],
                                                                        'child_data'               => count($thirdMenuInfo['fourthData']) > 0 ? 'Y' : 'N'
                                                                    ];
                                                                    $thirdAddedModuleId   =  $this->LoginModel->addDataToTable('user_third_module', $thirdModuleData);
                                                                    if (count($thirdMenuInfo['fourthData']) > 0 && $thirdAddedModuleId):
                                                                        $fourthMenuData     =   $thirdMenuInfo['fourthData'];
                                                                        foreach ($fourthMenuData as $fourthMenuInfo):
                                                                            $fourthModuleData = [
                                                                                'user_id'                  => $userId,
                                                                                'local_main_module_id'     => $addedModuleId,
                                                                                'local_first_module_id'    => $firstAddedModuleId,
                                                                                'local_second_module_id'   => $secondAddedModuleId,
                                                                                'local_third_module_id'    => $thirdAddedModuleId,
                                                                                'main_module_id'           => $menuInfo['moduleId'],
                                                                                'first_module_id'          => $firstMenuInfo['moduleId'],
                                                                                'second_module_id'         => $secondMenuInfo['moduleId'],
                                                                                'third_module_id'          => $thirdMenuInfo['moduleId'],
                                                                                'module_id'                => $fourthMenuInfo['moduleId'],
                                                                                'module_name'              => $fourthMenuInfo['moduleName'],
                                                                                'module_display_name'      => $fourthMenuInfo['moduleDisplayName'],
                                                                                'module_orders'            => $fourthMenuInfo['moduleOrders']
                                                                            ];
                                                                            $fourthAddedModuleId   =  $this->LoginModel->addDataToTable('user_fourth_module', $fourthModuleData);
                                                                        endforeach;
                                                                    endif;
                                                                endforeach;
                                                            endif;
                                                        endforeach;
                                                    endif;
                                                endforeach;
                                            endif;
                                        endif;
                                    endforeach;
                                endif;
                            else:
                                $this->LoginModel->deleteDataToTable('user_module_permission', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_first_module_permission', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_second_module_permission', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_third_module_permission', ["user_id" => $userId]);
                                $this->LoginModel->deleteDataToTable('user_fourth_module_permission', ["user_id" => $userId]);
                                if (count($menuData) > 0):
                                    foreach ($menuData as $menuInfo):
                                        $moduleData = [
                                            'user_id'               => $userId,
                                            'module_id'             => $menuInfo['moduleId'],
                                            'module_name'           => $menuInfo['moduleName'],
                                            'module_display_name'   => $menuInfo['moduleDisplayName'],
                                            'module_orders'         => $menuInfo['moduleOrders'],
                                            'module_icone'          => $menuInfo['moduleIcone'],
                                            'view_data'             => $menuInfo['viewData'],
                                            'add_data'              => $menuInfo['addData'],
                                            'edit_data'             => $menuInfo['editData'],
                                            'delete_data'           => $menuInfo['deleteData'],
                                            'download_data'         => $menuInfo['downloadData'],
                                            'child_data'            => count($menuInfo['firstData']) > 0 ? 'Y' : 'N'
                                        ];
                                        $addedModuleId   =  $this->LoginModel->addDataToTable('user_module_permission', $moduleData);
                                        if (count($menuInfo['firstData']) > 0 && $addedModuleId):
                                            $firstMenuData     =   $menuInfo['firstData'];
                                            foreach ($firstMenuData as $firstMenuInfo):
                                                $firstModuleData = [
                                                    'user_id'               => $userId,
                                                    'local_main_module_id'  => $addedModuleId,
                                                    'main_module_id'        => $menuInfo['moduleId'],
                                                    'module_id'             => $firstMenuInfo['moduleId'],
                                                    'module_name'           => $firstMenuInfo['moduleName'],
                                                    'module_display_name'   => $firstMenuInfo['moduleDisplayName'],
                                                    'module_orders'         => $firstMenuInfo['moduleOrders'],
                                                    'view_data'             => $firstMenuInfo['viewData'],
                                                    'add_data'              => $firstMenuInfo['addData'],
                                                    'edit_data'             => $firstMenuInfo['editData'],
                                                    'delete_data'           => $firstMenuInfo['deleteData'],
                                                    'download_data'         => $firstMenuInfo['downloadData'],
                                                    'child_data'            => count($firstMenuInfo['secondData']) > 0 ? 'Y' : 'N'
                                                ];
                                                $firstAddedModuleId   =  $this->LoginModel->addDataToTable('user_first_module_permission', $firstModuleData);
                                                if (count($firstMenuInfo['secondData']) > 0 && $firstAddedModuleId):
                                                    $secondMenuData     =   $firstMenuInfo['secondData'];
                                                    foreach ($secondMenuData as $secondMenuInfo):
                                                        $secondModuleData = [
                                                            'user_id'               => $userId,
                                                            'local_main_module_id'  => $addedModuleId,
                                                            'local_first_module_id' => $firstAddedModuleId,
                                                            'main_module_id'        => $menuInfo['moduleId'],
                                                            'first_module_id'       => $firstMenuInfo['moduleId'],
                                                            'module_id'             => $secondMenuInfo['moduleId'],
                                                            'module_name'           => $secondMenuInfo['moduleName'],
                                                            'module_display_name'   => $secondMenuInfo['moduleDisplayName'],
                                                            'module_orders'         => $secondMenuInfo['moduleOrders'],
                                                            'view_data'             => $secondMenuInfo['viewData'],
                                                            'add_data'              => $secondMenuInfo['addData'],
                                                            'edit_data'             => $secondMenuInfo['editData'],
                                                            'delete_data'           => $secondMenuInfo['deleteData'],
                                                            'download_data'         => $secondMenuInfo['downloadData'],
                                                            'child_data'            => count($secondMenuInfo['thirdData']) > 0 ? 'Y' : 'N'
                                                        ];
                                                        $secondAddedModuleId   =  $this->LoginModel->addDataToTable('user_second_module_permission', $secondModuleData);
                                                        if (count($secondMenuInfo['thirdData']) > 0 && $secondAddedModuleId):
                                                            $thirdMenuData     =   $secondMenuInfo['thirdData'];
                                                            foreach ($thirdMenuData as $thirdMenuInfo):
                                                                $thirdModuleData = [
                                                                    'user_id'                  => $userId,
                                                                    'local_main_module_id'     => $addedModuleId,
                                                                    'local_first_module_id'    => $firstAddedModuleId,
                                                                    'local_second_module_id'   => $secondAddedModuleId,
                                                                    'main_module_id'           => $menuInfo['moduleId'],
                                                                    'first_module_id'          => $firstMenuInfo['moduleId'],
                                                                    'second_module_id'         => $secondMenuInfo['moduleId'],
                                                                    'module_id'                => $thirdMenuInfo['moduleId'],
                                                                    'module_name'              => $thirdMenuInfo['moduleName'],
                                                                    'module_display_name'      => $thirdMenuInfo['moduleDisplayName'],
                                                                    'module_orders'            => $thirdMenuInfo['moduleOrders'],
                                                                    'view_data'                => $thirdMenuInfo['viewData'],
                                                                    'add_data'                 => $thirdMenuInfo['addData'],
                                                                    'edit_data'                => $thirdMenuInfo['editData'],
                                                                    'delete_data'              => $thirdMenuInfo['deleteData'],
                                                                    'download_data'            => $thirdMenuInfo['downloadData'],
                                                                    'child_data'               => count($thirdMenuInfo['fourthData']) > 0 ? 'Y' : 'N'
                                                                ];
                                                                $thirdAddedModuleId   =  $this->LoginModel->addDataToTable('user_third_module_permission', $thirdModuleData);
                                                                if (count($thirdMenuInfo['fourthData']) > 0 && $thirdAddedModuleId):
                                                                    $fourthMenuData     =   $thirdMenuInfo['fourthData'];
                                                                    foreach ($fourthMenuData as $fourthMenuInfo):
                                                                        $fourthModuleData = [
                                                                            'user_id'                  => $userId,
                                                                            'local_main_module_id'     => $addedModuleId,
                                                                            'local_first_module_id'    => $firstAddedModuleId,
                                                                            'local_second_module_id'   => $secondAddedModuleId,
                                                                            'local_third_module_id'    => $thirdAddedModuleId,
                                                                            'main_module_id'           => $menuInfo['moduleId'],
                                                                            'first_module_id'          => $firstMenuInfo['moduleId'],
                                                                            'second_module_id'         => $secondMenuInfo['moduleId'],
                                                                            'third_module_id'          => $thirdMenuInfo['moduleId'],
                                                                            'module_id'                => $fourthMenuInfo['moduleId'],
                                                                            'module_name'              => $fourthMenuInfo['moduleName'],
                                                                            'module_display_name'      => $fourthMenuInfo['moduleDisplayName'],
                                                                            'module_orders'            => $fourthMenuInfo['moduleOrders'],
                                                                            'view_data'                => $fourthMenuInfo['viewData'],
                                                                            'add_data'                 => $fourthMenuInfo['addData'],
                                                                            'edit_data'                => $fourthMenuInfo['editData'],
                                                                            'delete_data'              => $fourthMenuInfo['deleteData'],
                                                                            'download_data'            => $fourthMenuInfo['downloadData']
                                                                        ];
                                                                        $fourthAddedModuleId   =  $this->LoginModel->addDataToTable('user_fourth_module_permission', $fourthModuleData);
                                                                    endforeach;
                                                                endif;
                                                            endforeach;
                                                        endif;
                                                    endforeach;
                                                endif;
                                            endforeach;
                                        endif;
                                    endforeach;
                                endif;
                            endif;
                        endif;

                        // die('Hello');

                        //if(isset($_COOKIE['FRONT_USER_REFERENCE_PAGES'])):
                        //    return redirect()->to(base_url('backend').$_COOKIE['FRONT_USER_REFERENCE_PAGES']);
                        //else: 

                        if ($userData['userType'] == USER_TYPE['DSM_USER']['key']){
                            return redirect()->to(base_url() . '/mis/sale/dispenserwise/detailedreportfordsm/managedata');
                        } else {
                            return redirect()->to(base_url() . '/dashboard');
                        }
                        
                    //endif;
                    endif;
                else:
                    $data['error']                      =   $returnData['message'];
                endif;
            endif;
        endif;

        $this->layouts->set_title('Login');
        return $this->layouts->renderView('Accounts/Login', $data);
    }

    function forgotPassword()
    {

        if ($this->session->get('FRONT_USER_LOGGED_IN')) return redirect()->to(base_url() . '/dashboard');

        $data['error']                      =   '';

        /*-----------------------------------Forgot password ---------------*/
        if ($this->formInput->getVar('recoverformSubmit')):
            //Set rules
            $rules = [
                'userEmail' => [
                    'label'  => 'email',
                    'rules'  => 'required|valid_email',
                    'errors' => [
                        'required' => 'All accounts must have {field} provided',
                    ],
                ]
            ];
            if ($this->validate($rules)):
                $postField['email']                     =   $this->formInput->getVar('userEmail');

                $resetPasswordURL = base_url('reset-password?email=' . base64_encode($postField['email']));
                $postField['changePasswordURL'] = $resetPasswordURL;
                // die($postField['changePasswordURL']);

                $rawData                                =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['url']                       =   apiBackendBaseUrl . '/auth/forget-password';
                $dataArray['postData']                  =   $rawData;
                $dataArray['dataType']                  =   'POST';
                $returnData                             =   getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    // $this->session->set('FRONT_USER_FORGOT_EMAIL', $postField['email']);

                    $this->session->setFlashdata('alert_success', lang('sendForgotpassMail'));
                    return redirect()->to($resetPasswordURL);
                else:
                    $data['error']                      =   $returnData['statusMessage'];
                endif;
            endif;
        endif;

        $this->layouts->set_title('Forgot Password');
        return $this->layouts->renderView('Accounts/ForgotPassword', $data);
    }

    function resetPassword()
    {
        if ($this->session->get('FRONT_USER_LOGGED_IN')) return redirect()->to(base_url() . '/dashboard');

        $data['error']                      =   '';

        // die('tesitng');

        /*-----------------------------------Forgot password ---------------*/
        if ($this->formInput->getVar('recoverformSubmit')):
            //Set rules
            $rules = [
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required'
                ],
                'currentOtp' => [
                    'label'  => 'OTP',
                    'rules'  => 'required|min_length[6]|max_length[6]'
                ],
                'newPassword' => [
                    'label'  => 'Password',
                    'rules'  => 'required|min_length[6]|max_length[25]'
                ],
                'confPassword' => [
                    'label'  => 'Confirm Password',
                    'rules'  => 'required|min_length[6]|matches[newPassword]'
                ]
            ];
            if ($this->validate($rules)):
                $postField['email']                  =   base64_decode($this->formInput->getVar('email'));
                $postField['otp']                      =   $this->formInput->getVar('currentOtp');
                $postField['newPassword']                  =   $this->formInput->getVar('newPassword');
                $postField['confPassword']                  =   $this->formInput->getVar('confPassword');

                $rawData                                =   json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['url']                       =   apiBackendBaseUrl . '/auth/change-password';
                // $dataArray['Authorization']             =   $this->session->get('FRONT_USER_FORGOT_TOKEN');
                $dataArray['postData']                  =   $rawData;
                $dataArray['dataType']                  =   'POST';
                $returnData                             =   getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    setcookie('FRONT_USER_REMEMBER_PASS', $this->formInput->getVar('confPassword'), time() + 60 * 60 * 24 * 100, '/');

                    $this->session->remove('FRONT_USER_FORGOT_EMAIL');

                    $this->session->setFlashdata('alert_success', $returnData['message']);
                    return redirect()->to(base_url() . '/');
                else:
                    $data['error']                      =   $returnData['message'];
                endif;
            endif;
            
        endif;

        $this->layouts->set_title('Reset Password');
        return $this->layouts->renderView('Accounts/ResetPassword', $data);
    }

    function tokenLogout()
    {
        setcookie('FRONT_USER_LOGIN_TOKEN', '', time() - 60 * 60 * 24 * 100, '/');
        setcookie('FRONT_USER_REFERENCE_PAGES', '', time() - 60 * 60 * 24 * 100, '/');

        $this->session->remove(array(
            'FRONT_USER_LOGGED_IN',
            'FRONT_USER_OILCOMPANY_ID',
            'FRONT_USER_OILCOMPANY_NAME',
            'FRONT_USER_COUNTRY_ID',
            'FRONT_USER_COUNTRY_NAME',
            'FRONT_USER_STATE_ID',
            'FRONT_USER_STATE_NAME',
            'FRONT_USER_DISTRICT_ID',
            'FRONT_USER_DISTRICT_NAME',
            'FRONT_USER_ID',
            'FRONT_USER_NAME',
            'FRONT_USER_CONTACT_NAME',
            'FRONT_USER_EMAIL',
            'FRONT_USER_MOBILE',
            'FRONT_USER_IMAGE',
            'FRONT_USER_USER_TYPE',
            'FRONT_USER_PARENT_DETAILS',
            'FRONT_USER_OWN_LABEL',
            'FRONT_USER_SMS_ALERT',
            'FRONT_USER_EMAIL_ALERT',
            'FRONT_USER_NOTIFICATION_ALERT',
            'FRONT_USER_CURRENT_PATH',
            'FRONT_USER_LAST_LOGIN',
            'FRONT_USER_LOGIN_TOKEN',
            'FRONT_USER_POSITION_CURRENT_ID',
            'FRONT_USER_POSITION_ID',
            'FRONT_USER_POSITION_NAME',
            'FRONT_USER_POSITION_CONTACT_NAME',
            'FRONT_USER_POSITION_EMAIL',
            'FRONT_USER_POSITION_LABEL',
            'FRONT_USER_POSITION_LABEL_NAME',
            'FRONT_USER_POSITION_STATUS',
            'FRONT_USER_POSITION_START_DATE',
            'FRONT_USER_COMPANY_ID',
            'FRONT_USER_COMPANY_Name',
            'FRONT_USER_COMPANY_CONTACT_PERSON_NAME',
            'FRONT_USER_COMPANY_EMAIL',
            'FRONT_USER_COMPANY_PHONE'
        ));

        return redirect()->to(base_url() . '/');
    }

    function logOut()
    {
        $dataArray['url'] = apiBackendBaseUrl . '/auth/logout';
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'POST';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData && $returnData['statusCode'] == 200):

            setcookie('FRONT_USER_LOGIN_TOKEN', '', time() - 60 * 60 * 24 * 100, '/');
            setcookie('FRONT_USER_REFERENCE_PAGES', '', time() - 60 * 60 * 24 * 100, '/');

            $this->session->remove(array(
                'FRONT_USER_LOGGED_IN',
                'FRONT_USER_OILCOMPANY_ID',
                'FRONT_USER_OILCOMPANY_NAME',
                'FRONT_USER_COUNTRY_ID',
                'FRONT_USER_COUNTRY_NAME',
                'FRONT_USER_STATE_ID',
                'FRONT_USER_STATE_NAME',
                'FRONT_USER_DISTRICT_ID',
                'FRONT_USER_DISTRICT_NAME',
                'FRONT_USER_ID',
                'FRONT_USER_NAME',
                'FRONT_USER_CONTACT_NAME',
                'FRONT_USER_EMAIL',
                'FRONT_USER_MOBILE',
                'FRONT_USER_IMAGE',
                'FRONT_USER_USER_TYPE',
                'FRONT_USER_PARENT_DETAILS',
                'FRONT_USER_OWN_LABEL',
                'FRONT_USER_SMS_ALERT',
                'FRONT_USER_EMAIL_ALERT',
                'FRONT_USER_NOTIFICATION_ALERT',
                'FRONT_USER_CURRENT_PATH',
                'FRONT_USER_LAST_LOGIN',
                'FRONT_USER_LOGIN_TOKEN',
                'FRONT_USER_POSITION_CURRENT_ID',
                'FRONT_USER_POSITION_ID',
                'FRONT_USER_POSITION_NAME',
                'FRONT_USER_POSITION_CONTACT_NAME',
                'FRONT_USER_POSITION_EMAIL',
                'FRONT_USER_POSITION_LABEL',
                'FRONT_USER_POSITION_LABEL_NAME',
                'FRONT_USER_POSITION_STATUS',
                'FRONT_USER_POSITION_START_DATE',
                'FRONT_USER_COMPANY_ID',
                'FRONT_USER_COMPANY_Name',
                'FRONT_USER_COMPANY_CONTACT_PERSON_NAME',
                'FRONT_USER_COMPANY_EMAIL',
                'FRONT_USER_COMPANY_PHONE'
            ));

            return redirect()->to(base_url() . '/');
        else:
            return redirect()->to(base_url() . '/token-logout');
        endif;
    }
}
