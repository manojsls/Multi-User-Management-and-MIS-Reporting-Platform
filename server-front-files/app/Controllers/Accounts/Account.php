<?php
namespace App\Controllers\Accounts;
use App\Controllers\BaseController;

use \App\Models\LoginModel;

class Account extends BaseController
{
    protected $LoginModel;

    public function __construct()
    {
        $this->LoginModel = new LoginModel();
    }


    public function profile()
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);

        $data['error'] = '';
        $data['profileData'] = array();

        /*-----------------------------------Update Profile ---------------*/
        if (!empty($this->formInput->getVar('saveChanges'))):

            $rules = [
                'name' => [
                    'label' => 'name',
                    'rules' => 'required|min_length[3]'
                ],
                'contactPersonName' => [
                    'label' => 'Contact Person Name',
                    'rules' => 'required|min_length[3]'
                ],
                'phone' => [
                    'label' => 'Mobile',
                    'rules' => 'required|min_length[10]'
                ]
            ];
            if ($this->validate($rules)):

                $postField['name'] = $this->formInput->getVar('name');
                $postField['contactPersonName'] = $this->formInput->getVar('contactPersonName');
                $postField['phone'] = $this->formInput->getVar('phone');

                $dataArray['url'] = apiBackendBaseUrl . '/auth/update-profile';
                $dataArray['Authorization'] = $this->accessToken;
                $dataArray['postData'] = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['dataType'] = 'POST';
                $returnData = getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    // print_r('<pre/>'); print_r($returnData); die();
                    $this->session->set(array(
                        'FRONT_USER_NAME' => $postField['name'],
                        'FRONT_USER_CONTACT_NAME' => $postField['contactPersonName'] ?? '',
                        'FRONT_USER_MOBILE' => $postField['phone']
                    ));

                    $this->session->setFlashdata('alert_success', $returnData['message']);
                else:
                    $data['error'] = $returnData['message'];
                endif;
            endif;
        endif;
        /*-----------------------------------Get Profile ---------------*/



        $dataArray['url'] = apiBackendBaseUrl . '/auth/current-user';
        $dataArray['Authorization'] = $this->accessToken;
        $dataArray['postData'] = [];
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);
        if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
            // print_r('<pre/>'); print_r($returnData); die();

            $userData = $returnData['data'];

            $data['profileData'] = [
                "name" => $userData['name'],
                "useremail" => $userData['email'],
                "contact_num" => $userData['phone'],
                "contact_person" => $userData['contactPersonName'] ?? ''
            ];
        else:
            $data['error'] = $returnData['message'];
        endif;

        $this->layouts->set_title('Profile');
        return $this->layouts->renderView('Accounts/Profile', $data);
    }   // END OF FUNCTION 



    function changeProfilePassword()
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $data['error'] = '';

        /*-----------------------------------Change password ---------------*/
        if ($this->formInput->getVar('saveChanges')):
            //Set rules

            $rules = [
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required|valid_email'
                ],
            ];
            if ($this->validate($rules)):
                $postField['email'] = $this->formInput->getVar('email');

                $resetPasswordURL = base_url('reset-password?email=' . base64_encode($postField['email']));
                $changePasswordURL = base_url('change-password?email=' . base64_encode($postField['email']));
                $postField['changePasswordURL'] = $resetPasswordURL;
                // die($postField['email']);

                $rawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['url'] = apiBackendBaseUrl . '/auth/forget-password';
                $dataArray['postData'] = $rawData;
                $dataArray['dataType'] = 'POST';
                $returnData = getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    // $this->session->set('FRONT_USER_FORGOT_EMAIL', $postField['email']);

                    $this->session->setFlashdata('alert_success', lang('sendForgotpassMail'));
                    return redirect()->to($changePasswordURL);
                else:
                    $data['error'] = $returnData['message'];
                endif;
            endif;
        endif;

        $this->layouts->set_title('Change Password');
        return $this->layouts->renderView('Accounts/ChangeProfilePass', $data);
    }   // END OF FUNCTION

    function changePassword()
    {
        $authCheck = $this->LoginModel->authCheck();
        if ($authCheck != 'success')
            return redirect()->to($authCheck);
        $data['error'] = '';

        /*-----------------------------------Change password ---------------*/
        if ($this->formInput->getVar('saveChanges')):
            //Set rules

            $rules = [
                'email' => [
                    'label' => 'Email',
                    'rules' => 'required'
                ],
                'currentOtp' => [
                    'label' => 'OTP',
                    'rules' => 'required|min_length[6]|max_length[6]'
                ],
                'newPassword' => [
                    'label' => 'Password',
                    'rules' => 'required|min_length[6]|max_length[25]'
                ],
                'confPassword' => [
                    'label' => 'Confirm Password',
                    'rules' => 'required|min_length[6]|matches[newPassword]'
                ]
            ];
            if ($this->validate($rules)):
                $postField['email'] = base64_decode($this->formInput->getVar('email'));
                $postField['otp'] = $this->formInput->getVar('currentOtp');
                $postField['newPassword'] = $this->formInput->getVar('newPassword');
                $postField['confPassword'] = $this->formInput->getVar('confPassword');

                $rawData = json_encode($postField, JSON_UNESCAPED_SLASHES);
                $dataArray['url'] = apiBackendBaseUrl . '/auth/change-password';
                // $dataArray['Authorization']             =   $this->session->get('FRONT_USER_FORGOT_TOKEN');
                $dataArray['postData'] = $rawData;
                $dataArray['dataType'] = 'POST';
                $returnData = getDataFromAPI($dataArray);
                if ($returnData['statusCode'] == 200 && isset($returnData['data'])):
                    setcookie('FRONT_USER_REMEMBER_PASS', $this->formInput->getVar('confPassword'), time() + 60 * 60 * 24 * 100, '/');

                    $this->session->remove('FRONT_USER_FORGOT_EMAIL');

                    $this->session->setFlashdata('alert_success', $returnData['message']);
                    return redirect()->to(base_url() . '/dashboard');
                else:
                    $data['error'] = $returnData['message'];
                endif;
            endif;
        endif;

        $this->layouts->set_title('Change Password');
        return $this->layouts->renderView('Accounts/ChangePassword', $data);
    }   // END OF FUNCTION
}
