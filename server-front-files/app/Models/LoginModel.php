<?php

namespace App\Models;

use CodeIgniter\Model;


class LoginModel extends Model
{
    public static $ADMIN_GROUP = 1;
    public static $SUPERADMIN_GROUP = 2;
    public static $OWNER_GROUP = 3;
    public static $RETAIL_GROUP = 4;
    public static $CUSTOMER_GROUP = 5;
    public static $DUTY_MANAGER_GROUP = 5001;
    public static $LOCATION_MASTER_GROUP = 5002;
    public static $AGENT_MASTER_GROUP = 5003;

    public static $CUSTOMER_WISE_DETAILED = 1;
    public static $CUSTOMER_WISE_SUMMARY = 2;
    public static $DISPENSER_WISE_DETAILED = 3;
    public static $DISPENSER_WISE_SUMMARY = 4;

    /* * *********************************************************************
     * * Function name : addDataToTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for add Data To Table
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function addDataToTable($tableName='',$data=array())
    {
        $db = \Config\Database::connect();
        $insertObj = $db->table($tableName);
        $insertObj->insert($data);
        return $db->insertID();
    }   // END OF FUNCTION
    
    /* * *********************************************************************
     * * Function name : getSingleDataFromTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Single Data From Table
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getSingleDataFromTable($tableName='',$where=array())
    {
        $db = \Config\Database::connect();
        $returData =  $db->table($tableName)->select('*')->where($where)->get()->getRowArray();
        if($returData):
            return $returData;
        else:
            return false;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getUserTokenFromTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get User Token From Table
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getUserTokenFromTable()
    {
        $db = \Config\Database::connect();
        if(session('FRONT_USER_USER_TYPE') == 'Super User'):
            return "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9";
        else:
            $where = ["user_id" => session('FRONT_USER_ID')];
            $returData = $db->table('user_login_token')->select('token')->where($where)->get()->getRowArray();
            if($returData):
                return $returData['token'];
            else:
                return false;
            endif;
        endif;

    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getUserParentdetails
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get User parent details
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getUserParentDetails()
    {  
        $db = \Config\Database::connect();  
        $where = ["user_id" => session('FRONT_USER_ID')]; 
        $returData = $db->table('user_login_token')->select('parentsDetails')->where($where)->get()->getRowArray();
        if($returData):
            return $returData['parentsDetails'];
        else:
            return false;
        endif;

    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getPositioParentsDetails
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Position parent details
     * * Date : 23 DECEMBER 2023
     * * **********************************************************************/
    public function getPositioParentsDetails()
    {  
        $db = \Config\Database::connect();  
        $where = ["user_id" => session('FRONT_USER_ID')]; 
        $returData = $db->table('user_login_token')->select('positioParentsDetails')->where($where)->get()->getRowArray();
        if($returData):
            return $returData['positioParentsDetails'];
        else:
            return false;
        endif;

    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getUserPasswordFromTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get User Password From Table
     * * Date : 08 JANUARY 2023
     * * **********************************************************************/
    public function getUserPasswordFromTable()
    {  
        $db = \Config\Database::connect();  
        $where = ["user_id" => session('FRONT_USER_ID')]; 
        $returData = $db->table('user_login_token')->select('user_password')->where($where)->get()->getRowArray();
        if($returData):
            return $returData['user_password'];
        else:
            return false;
        endif;

    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getUserParentIdsInArray
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get User parent ids
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getUserParentIdsInArray()
    {
        $db = \Config\Database::connect();
        $returnArray        =   array();
        $where = ["user_id" => session('FRONT_USER_ID')];
        $returData = $db->table('user_login_token')->select('parentsDetails')->where($where)->get()->getRowArray();
        if($returData && $returData['parentsDetails']):
            foreach(unserialize($returData['parentsDetails']) as $parentsDetails):
                array_push($returnArray,$parentsDetails['parentId']['_id'].'_____'.$parentsDetails['parentId']['ownLabel']);
            endforeach;
        endif;
        array_push($returnArray,session('FRONT_USER_ID').'_____'.session('FRONT_USER_OWN_LABEL'));
        return $returnArray;

    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getMultipleDataFromTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Mulltiple Data From Table
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getMultipleDataFromTable($tableName='',$where=array())
    {
        $db = \Config\Database::connect();
        $returData =  $db->table($tableName)->select('*')->where($where)->get()->getResultArray();
        if($returData):
            return $returData;
        else:
            return false;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : deleteDataToTable
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for delete Data To Table
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function deleteDataToTable($tableName='',$where=array())
    {
        $db = \Config\Database::connect();
        $db->table($tableName)->where($where)->delete();
        return true;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : authCheck
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for auth Check
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function authCheck($showType='')
    { 
        $session = \Config\Services::session();
        if(session('FRONT_USER_ID') == ""):  
            setcookie('FRONT_USER_REFERENCE_PAGES',uri_string(),time()+60*60*24*5,'/');
            return base_url().'/logout';
        else:    
            if($showType==''):  
                return 'success';
            elseif($this->checkPermission($showType)):   
                return 'success';
            else: 
                $session->setFlashdata('alert_warning',lang('accessDenied'));
                return session('FRONT_USER_CURRENT_PATH').'/dashboard';
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : authCheckLogin
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for auth Check
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function authCheckLogin()
    { 
        $session = \Config\Services::session();
        if(session('FRONT_USER_ID') == ""):  
            setcookie('FRONT_USER_REFERENCE_PAGES',uri_string(),time()+60*60*24*5,'/');
            return base_url().'/logout';
        else:    
            return 'success';
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : checkPermission
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for check Permission
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function checkPermission($showType='')
    {  
        $db = \Config\Database::connect();
        $router = \Config\Services::router();
        $returnType             =   0;
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $returnType         =   1;
        else: 
            $currentClass           =   end(explode('\\',$router->controllerName()));

            $MMselectFields         =   "id,view_data,add_data,edit_data,delete_data";
            $MMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
            $MModuleData            =   $db->table('user_module_permission')->select($MMselectFields)->where($MMwhere)->get()->getRowArray();
            if($MModuleData): 
                if($MModuleData[$showType] == 'Y'):
                    $returnType     =   1;
                endif;
            else: 
                $FMselectFields         =   "id,view_data,add_data,edit_data,delete_data";
                $FMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
                $FModuleData            =   $db->table('user_first_module_permission')->select($FMselectFields)->where($FMwhere)->get()->getRowArray();
                if($FModuleData):  
                    if($FModuleData[$showType] == 'Y'):
                        $returnType     =   1;
                    endif;
                else:  
                    $SMselectFields         =   "id,view_data,add_data,edit_data,delete_data";
                    $SMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
                    $SModuleData            =   $db->table('user_second_module_permission')->select($SMselectFields)->where($SMwhere)->get()->getRowArray();
                    if($SModuleData): 
                        if($SModuleData[$showType] == 'Y'):
                            $returnType     =   1;
                        endif;
                    else:   
                        $TMselectFields         =   "id,view_data,add_data,edit_data,delete_data";
                        $TMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass)];
                        $TModuleData            =   $db->table('user_third_module_permission')->select($TMselectFields)->where($TMwhere)->get()->getRowArray();
                        if($TModuleData): 
                            if($TModuleData[$showType] == 'Y'):
                                $returnType     =   1;
                            endif;
                        else:
                            $FOMselectFields         =   "id,view_data,add_data,edit_data,delete_data";
                            $FOMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass)];
                            $FOModuleData            =   $db->table('user_fourth_module_permission')->select($FOMselectFields)->where($FOMwhere)->get()->getRowArray();
                            if($FOModuleData): 
                                if($FOModuleData[$showType] == 'Y'):
                                    $returnType     =   1;
                                endif;
                            endif;
                        endif;
                    endif;
                endif;
            endif;
        endif;
        return $returnType==1?true:false;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getPermissionType
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for cget Permission Type
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getPermissionType(&$data)
    {  
        $db = \Config\Database::connect();
        $router = \Config\Services::router();
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):
            $data['view_data']      =   'Y';
            $data['add_data']       =   'Y';
            $data['edit_data']      =   'Y';
            $data['delete_data']    =   'Y';
            $data['download_data']  =   'Y';
        else: 
            $currentClass           =   end(explode('\\',$router->controllerName()));

            $MMselectFields         =   "id,view_data,add_data,edit_data,delete_data,download_data";
            $MMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
            $MModuleData            =   $db->table('user_module_permission')->select($MMselectFields)->where($MMwhere)->get()->getRowArray();
            if($MModuleData):
                $data['view_data']      =   $MModuleData['view_data'];
                $data['add_data']       =   $MModuleData['add_data'];
                $data['edit_data']      =   $MModuleData['edit_data'];
                $data['delete_data']    =   $MModuleData['delete_data'];
                $data['download_data']  =   $MModuleData['download_data'];
            else:
                $FMselectFields         =   "id,view_data,add_data,edit_data,delete_data,download_data";
                $FMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
                $FModuleData            =   $db->table('user_first_module_permission')->select($FMselectFields)->where($FMwhere)->get()->getRowArray();
                if($FModuleData):
                    $data['view_data']      =   $FModuleData['view_data'];
                    $data['add_data']       =   $FModuleData['add_data'];
                    $data['edit_data']      =   $FModuleData['edit_data'];
                    $data['delete_data']    =   $FModuleData['delete_data'];
                    $data['download_data']  =   $FModuleData['download_data'];
                else:
                    $SMselectFields         =   "id,view_data,add_data,edit_data,delete_data,download_data";
                    $SMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass), "child_data" => 'N'];
                    $SModuleData            =   $db->table('user_second_module_permission')->select($SMselectFields)->where($SMwhere)->get()->getRowArray();
                    if($SModuleData):
                        $data['view_data']      =   $SModuleData['view_data'];
                        $data['add_data']       =   $SModuleData['add_data'];
                        $data['edit_data']      =   $SModuleData['edit_data'];
                        $data['delete_data']    =   $SModuleData['delete_data'];
                        $data['download_data']  =   $SModuleData['download_data'];
                    else:
                        $TMselectFields         =   "id,view_data,add_data,edit_data,delete_data,download_data";
                        $TMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass)];
                        $TModuleData            =   $db->table('user_third_module_permission')->select($TMselectFields)->where($TMwhere)->get()->getRowArray();
                        if($TModuleData):
                            $data['view_data']      =   $TModuleData['view_data'];
                            $data['add_data']       =   $TModuleData['add_data'];
                            $data['edit_data']      =   $TModuleData['edit_data'];
                            $data['delete_data']    =   $TModuleData['delete_data'];
                            $data['download_data']  =   $TModuleData['download_data'];
                        else:
                            $FOMselectFields         =   "id,view_data,add_data,edit_data,delete_data,download_data";
                            $FOMwhere                =   ["user_id" => session('FRONT_USER_ID'), "module_name" => strtolower($currentClass)];
                            $FOModuleData            =   $db->table('user_fourth_module_permission')->select($FOMselectFields)->where($FOMwhere)->get()->getRowArray();
                            if($FOModuleData):
                                $data['view_data']      =   $FOModuleData['view_data'];
                                $data['add_data']       =   $FOModuleData['add_data'];
                                $data['edit_data']      =   $FOModuleData['edit_data'];
                                $data['delete_data']    =   $FOModuleData['delete_data'];
                                $data['download_data']  =   $FOModuleData['download_data'];
                            endif;
                        endif;
                    endif;
                endif;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getMenuModule  
     * * Developed By : Manoj Kumar
     * * Purpose  : This is get menu module
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    function getMenuModule()
    {   
        $db = \Config\Database::connect(); 
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):  
            $where = ["user_id" => session('FRONT_USER_ID')];
            $returData =  $db->table('user_module')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        else: 
            $where = ["user_id" => session('FRONT_USER_ID')];
            $returData =  $db->table('user_module_permission')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFirstMenuModule  
     * * Developed By : Manoj Kumar
     * * Purpose  : This is get first menu module
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    function getFirstMenuModule($local_main_module_id='',$main_module_id='')
    {   
        $db = \Config\Database::connect(); 
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):  
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id];
            $returData =  $db->table('user_first_module')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        else: 
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id];
            $returData =  $db->table('user_first_module_permission')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getSecondMenuModule  
     * * Developed By : Manoj Kumar
     * * Purpose  : This is get second menu module
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    function getSecondMenuModule($local_main_module_id='',$main_module_id='',$local_first_module_id='',$first_module_id='')
    {   
        $db = \Config\Database::connect(); 
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):  
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id];
            $returData =  $db->table('user_second_module')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        else: 
           $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id];
            $returData =  $db->table('user_second_module_permission')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getThirdMenuModule  
     * * Developed By : Manoj Kumar
     * * Purpose  : This is get third menu module
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    function getThirdMenuModule($local_main_module_id='',$main_module_id='',$local_first_module_id='',$first_module_id='',$local_second_module_id='',$second_module_id='')
    {   
       $db = \Config\Database::connect(); 
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):  
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id, "local_second_module_id" => $local_second_module_id, "second_module_id" => $second_module_id];
            $returData =  $db->table('user_third_module')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        else: 
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id, "local_second_module_id" => $local_second_module_id, "second_module_id" => $second_module_id];
            $returData =  $db->table('user_third_module_permission')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFourthMenuModule  
     * * Developed By : Manoj Kumar
     * * Purpose  : This is get fourth menu module
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    function getFourthMenuModule($local_main_module_id='',$main_module_id='',$local_first_module_id='',$first_module_id='',$local_second_module_id='',$second_module_id='',$local_third_module_id='',$third_module_id='')
    {   
       $db = \Config\Database::connect(); 
        if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key']):  
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id, "local_second_module_id" => $local_second_module_id, "second_module_id" => $second_module_id, "local_third_module_id" => $local_third_module_id, "third_module_id" => $third_module_id];
            $returData =  $db->table('user_fourth_module')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        else: 
            $where = ["user_id" => session('FRONT_USER_ID'), "local_main_module_id" => $local_main_module_id, "main_module_id" => $main_module_id, "local_first_module_id" => $local_first_module_id, "first_module_id" => $first_module_id, "local_second_module_id" => $local_second_module_id, "second_module_id" => $second_module_id, "local_third_module_id" => $local_third_module_id, "third_module_id" => $third_module_id];
            $returData =  $db->table('user_fourth_module_permission')->select('*')->where($where)->get()->getResultArray();  
            if($returData): 
                return $returData;
            else:
                return false;
            endif;
        endif;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getStructureAddedList
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Structure Added List
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getStructureAddedList($currParntData="",$currLabelData="",$currStructureId='')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____', $currParntData);
        $currStructureLabel                      =   ($parentData[1]+1);

        if($currStructureId):
            $currStructureId                     =   $currStructureId;
        else:
            $currStructureId                     =   'ffdhffhsft94343kh435435454fjkldf';
        endif;

        $structureData = [];

        $dataArray['url'] = apiBackendBaseUrl . '/structures/get-all?parentId='.$parentData[0].'&parentLabel='. $parentData[1] .'&ownLabel='. $currStructureLabel;
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        // print_r('<pre/>'); print_r($returnData); die();
        
        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $structureData = $returnData['data']['data'];
        endif;

        $html   =   '';
        if($structureData):
            foreach($structureData as $structureInfo):
                if($structureInfo['_id'] != $currStructureId): 
                    if($structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $currLabelData): $select = 'selected="selected"'; else: $select = ''; endif;
                    $html .='<option value="'.$structureInfo['_id'].'_____'.$structureInfo['ownLabel'].'"  '.$select.'>'.$structureInfo["name"].'</option>';
                endif;
            endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getStructureAddedListForFranchise
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Structure Added List
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getStructureAddedListForFranchise($currParntData="",$currLabelData="")
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currParntData);
        $currStructureLabel                      =   ($parentData[1]+1);

        $dataStructureArray['url']               =   apiBackendBaseUrl.'common/get-structure/'.$parentData[0].'/'.$parentData[1].'/'.$currStructureLabel;
        $dataStructureArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataStructureArray['postData']          =   array();
        $dataStructureArray['dataType']          =   'GET';
        $returnStructureData                     =   getDataFromAPI($dataStructureArray);   
        if($returnStructureData['responseCode'] == 200 && isset($returnStructureData['response']['result'])):
            $structureData                       =   $returnStructureData['response']['result'];
        else:
            $structureData                       =   array();
        endif;  

        if(session('FRONT_USER_USER_TYPE') == 'User Group' && session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_POSITION_LABEL') == 1):
            $CURRENT_USER_ID                     =   session('FRONT_USER_POSITION_ID');
            $CURRENT_USER_LABEL                  =   session('FRONT_USER_POSITION_LABEL');
        elseif(session('FRONT_USER_USER_TYPE') == 'User Group' && session('FRONT_USER_OWN_LABEL') == 23 && session('FRONT_USER_POSITION_LABEL') >= 2 && session('FRONT_USER_POSITION_LABEL') <= 21):
            $CURRENT_USER_ID                     =   session('FRONT_USER_POSITION_ID');
            $CURRENT_USER_LABEL                  =   session('FRONT_USER_POSITION_LABEL');
        else:
            $CURRENT_USER_ID                     =   session('FRONT_USER_ID');
            $CURRENT_USER_LABEL                  =   session('FRONT_USER_OWN_LABEL');
        endif;

        $html   =   '';
        if($structureData):
            $cULabelIds                          =   $this->getUserParentIdsInArray();
            foreach($structureData as $structureInfo):
                //if(session('FRONT_USER_USER_TYPE') == USER_TYPE['SUPER_ADMIN']['key'] || session('FRONT_USER_USER_TYPE') == 'Company' || (session('FRONT_USER_USER_TYPE') == 'User Group' &&  in_array($structureInfo['_id'].'_____'.$structureInfo['ownLabel'],$cULabelIds) || $structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $CURRENT_USER_ID.'_____'.$CURRENT_USER_LABEL)):
                    if($structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $currLabelData): $select = 'selected="selected"'; else: $select = ''; endif;
                    $html .='<option value="'.$structureInfo['_id'].'_____'.$structureInfo['ownLabel'].'"  '.$select.'>'.$structureInfo["name"].'</option>';
                //endif;
            endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getStructureAddedListForGroupUser
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Structure Added List
     * * Date : 28 SEPTEMBER 2023
     * * **********************************************************************/
    public function getStructureAddedListForGroupUser($currParntData="",$currLabelData="")
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currParntData);
        $currStructureLabel                      =   ($parentData[1]+1);

        $dataStructureArray['url']               =   apiBackendBaseUrl.'common/get-structure/'.$parentData[0].'/'.$parentData[1].'/'.$currStructureLabel;
        $dataStructureArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataStructureArray['postData']          =   array();
        $dataStructureArray['dataType']          =   'GET';
        $returnStructureData                     =   getDataFromAPI($dataStructureArray);   
        if($returnStructureData['responseCode'] == 200 && isset($returnStructureData['response']['result'])):
            $structureData                       =   $returnStructureData['response']['result'];
        else:
            $structureData                       =   array();
        endif;  

        $html   =   '';
        if($structureData):
            foreach($structureData as $structureInfo):
                if($structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $currLabelData): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$structureInfo['_id'].'_____'.$structureInfo['ownLabel'].'"  '.$select.'>'.$structureInfo["name"].'</option>';
            endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFranchiseForGroupUser
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get franchise Added List
     * * Date : 02 march 2025
     * * **********************************************************************/
    public function getFranchiseForGroupUser($currLabelData="",$frenchiseArray=[])
    {
        $parentData                              =   explode('_____',$currLabelData);

        $dataArray['url'] = apiBackendBaseUrl . '/franchises/get-all?parentId=' . $parentData[0] . '&parentLabel=' . $parentData[1] . '&ownLabel=' . 22;
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $frenchiseData = $returnData['data']['data'];
        else: 
            $frenchiseData = array();
        endif;

        $html   =   '';
        if($frenchiseData):
            $i=1;foreach($frenchiseData as $frenchiseInfo):
                if(in_array($frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'],$frenchiseArray))
                : $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'].'"  '.$select.'>'.$frenchiseInfo["name"].'</option>';
            $i++;endforeach;
        endif;

        return $html;
    }   // END OF FUNCTION
    public function getDispenserForFranchise($currFranchiseData=[],$currDispData="")
    {
        if(!empty($currFranchiseData)):
        $parentData                              =   explode('_____',$currFranchiseData[0]);

        $dataArray['url'] = apiBackendBaseUrl . '/dispensers/get-all?franchiseId=' . $parentData[0];
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $dispenserData = $returnData['data']['data'];
        else: 
            $dispenserData = array();
        endif;
        $html   =   '';
        if($dispenserData):
            $i=1;foreach($dispenserData as $dispenserInfo): 
                if($dispenserInfo['_id'] == $currDispData)
                : $select = 'selected="selected"'; else: $select = ''; endif;
                $html .= '<option value="' . $dispenserInfo['_id'] . '"  ' . $select . '>' . $dispenserInfo["bowserNo"] . '</option>';
             $i++;endforeach;
        endif;

        return $html;
    endif;
    }   // END OF FUNCTION
    public function getProductForFranchise($currProductData="")
    {
        $dataArray['url'] = apiBackendBaseUrl . '/products/get-all';
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $productData = $returnData['data']['data'];
        else: 
            $productData = array();
        endif;
        $html   =   '';
        if($productData):
            $i=1;foreach($productData as $productInfo):
                if($productInfo['_id'] == $currProductData)
                : $select = 'selected="selected"'; else: $select = ''; endif;
                $html .= '<option value="' . $productInfo['_id'] . '"  ' . $select . '>' . $productInfo["name"] . '</option>';
             $i++;endforeach;
        endif;

        return $html;
    }   // END OF FUNCTION
    public function getTankForFranchise($currFranchiseData=[], $currTankData="")
    {
        if(!empty($currFranchiseData)):
        $franchiseData = explode('_____', $currFranchiseData[0]);
        $franchiseId = $franchiseData[0];

        $dataArray['url'] = apiBackendBaseUrl . '/tanks/get-all/?franchiseId=' . $franchiseId;
        $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
        $dataArray['postData'] = array();
        $dataArray['dataType'] = 'GET';
        $returnData = getDataFromAPI($dataArray);

        if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
            $tankData = $returnData['data']['data'];
        else: 
            $tankData = array();
        endif;
        $html   =   '';
        if($tankData):
            $i=1;foreach($tankData as $tankInfo):
                if($tankInfo['_id'] == $currTankData)
                : $select = 'selected="selected"'; else: $select = ''; endif;
                $html .= '<option value="' . $tankInfo['_id'] . '"  ' . $select . '>' . $tankInfo["tankName"] . '</option>';
             $i++;endforeach;
        endif;

        return $html;
    endif;
    }   // END OF FUNCTION
    public function getDsmForFranchise($currFranchiseData=[],$currDsmData="")
    {
        if(!empty($currFranchiseData)):
            $parentData                              =   explode('_____',$currFranchiseData[0]);
            $dataArray['url'] = apiBackendBaseUrl . '/dsm/get-all?franchise=' . $parentData[0];
            $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
    
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $dsmData = $returnData['data']['data'];
            else: 
                $dsmData = array();
            endif;
            $html   =   '';
            if($dsmData):
                $i=1;foreach($dsmData as $dsmInfo):
                    if($dsmInfo['_id'] == $currDsmData)
                    : $select = 'selected="selected"'; else: $select = ''; endif;
                    $html .= '<option value="' . $dsmInfo['_id'] . '"  ' . $select . '>' . $dsmInfo["name"] . '</option>';
                 $i++;endforeach;
            endif;
    
            return $html;
        endif;
       
    }   // END OF FUNCTION
    public function getAssetForFranchise($currFranchiseData=[],$currAssetData="")
    {
        if(!empty($currFranchiseData)):
            $parentData                              =   explode('_____',$currFranchiseData[0]);
            $dataArray['url'] = apiBackendBaseUrl . '/assets/get-all?franchise=' . $parentData[0];
            $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
    
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $assetData = $returnData['data']['data'];
            else: 
                $assetData = array();
            endif;
            $html   =   '';
            if($assetData):
                $i=1;foreach($assetData as $assetInfo):
                    if($assetInfo['_id'] == $currAssetData)
                    : $select = 'selected="selected"'; else: $select = ''; endif;
                    $html .= '<option value="' . $assetInfo['_id'] . '"  ' . $select . '>' . $assetInfo["assetNo"] . '</option>';
                 $i++;endforeach;
            endif;
    
            return $html;
        endif;
       
    }   // END OF FUNCTION

    public function getVendorForFranchise($currFranchiseData=[],$currAssetData="")
    {
        if(!empty($currFranchiseData)):
            $parentData                              =   explode('_____',$currFranchiseData[0]);
            $dataArray['url'] = apiBackendBaseUrl . '/assets/get-all-vendors?franchise=' . $parentData[0];
            $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
    
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $assetData = $returnData['data']['data'];
            else: 
                $assetData = array();
            endif;
            $html   =   '';
            if($assetData):
                $i=1;foreach($assetData as $assetInfo):
                    if($assetInfo['vendorEmail'] == $currAssetData)
                    : $select = 'selected="selected"'; else: $select = ''; endif;
                    $html .= '<option value="' . $assetInfo['vendorEmail'] . '"  ' . $select . '>' . $assetInfo["vendorName"] . '('. $assetInfo["vendorEmail"] .')</option>';
                 $i++;endforeach;
            endif;
    
            return $html;
        endif;
       
    }   // END OF FUNCTION

    public function getTemplateFieldName($tempFieldId="")
    {
            $dataArray['url'] = apiBackendBaseUrl . '/templateData/templateFieldDetails/' . $tempFieldId;
            $dataArray['Authorization'] = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');
            $dataArray['postData'] = array();
            $dataArray['dataType'] = 'GET';
            $returnData = getDataFromAPI($dataArray);
    
            if ($returnData['statusCode'] == 200 && isset($returnData['data']['data'])):
                $templateFieldData = $returnData['data']['data'];
            else: 
                $templateFieldData = array();
            endif;
            $templateFieldName   =   '';
            if(!empty($templateFieldData)):

                $templateFieldName = $templateFieldData['fieldDisplayName'];
            else:

            endif;
            return $templateFieldName;
    
       
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getStructureAddedListForGroupUserForReport
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Structure Added List
     * * Date : 21 DECEMBER 2023
     * * **********************************************************************/
    public function getStructureAddedListForGroupUserForReport($currParntData="",$currLabelData='')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currParntData);
        $currStructureLabel                      =   ($parentData[1]+1);

        $dataStructureArray['url']               =   apiBackendBaseUrl.'mis/get-structure/'.$parentData[0].'/'.$parentData[1].'/'.$currStructureLabel;
        $dataStructureArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataStructureArray['postData']          =   array();
        $dataStructureArray['dataType']          =   'GET';
        $returnStructureData                     =   getDataFromAPI($dataStructureArray);   
        if($returnStructureData['responseCode'] == 200 && isset($returnStructureData['response']['result'])):
            $structureData                       =   $returnStructureData['response']['result'];
        else:
            $structureData                       =   array();
        endif;  

        $html   =   '';
        if($structureData):
            foreach($structureData as $structureInfo):
                if($structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $currLabelData): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$structureInfo['_id'].'_____'.$structureInfo['ownLabel'].'"  '.$select.'>'.$structureInfo["name"].'</option>';
            endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFranchiseAddedListForGroupUserForReport
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get franchise Added List
     * * Date : 21 DECEMBER 2023
     * * **********************************************************************/
    public function getFranchiseAddedListForGroupUserForReport($currLabelData="",$frenchiseId='')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currLabelData);

        $dataFranchiseArray['url']               =   apiBackendBaseUrl.'mis/get-frenchise/'.$parentData[0].'/'.$parentData[1];
        $dataFranchiseArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataFranchiseArray['postData']          =   array();
        $dataFranchiseArray['dataType']          =   'GET';
        $returnFranchiseData                     =   getDataFromAPI($dataFranchiseArray);   
       if($returnFranchiseData['responseCode'] == 200 && isset($returnFranchiseData['response']['result'])):
            $frenchiseData                       =   $returnFranchiseData['response']['result'];
        else:
            $frenchiseData                       =   array();
        endif;

        $html   =   '';
        if($frenchiseData):
            $i=1;foreach($frenchiseData as $frenchiseInfo):
                if($frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'] == $frenchiseId): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'].'"  '.$select.'>'.$frenchiseInfo["name"].'</option>';
            $i++;endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFranchiseDispenserAddedListForGroupUserForReport
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get franchise dispenser Added List
     * * Date : 29 DECEMBER 2023
     * * **********************************************************************/
    public function getFranchiseDispenserAddedListForGroupUserForReport($frenchiseId='',$dispenserId='')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$frenchiseId);

        $dataDispenserArray['url']               =   apiBackendBaseUrl.'mis/get-dispenser/'.$parentData[0].'/'.$parentData[1];
        $dataDispenserArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataDispenserArray['postData']          =   array();
        $dataDispenserArray['dataType']          =   'GET';
        $returnDispenserData                     =   getDataFromAPI($dataDispenserArray);   
       if($returnDispenserData['responseCode'] == 200 && isset($returnDispenserData['response']['result'])):
            $dispenserData                       =   $returnDispenserData['response']['result'];
        else:
            $dispenserData                       =   array();
        endif;

        $html   =   '';
        if($dispenserData):
            $i=1;foreach($dispenserData as $dispenserInfo):
                if($dispenserInfo['_id'] == $dispenserId): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$dispenserInfo['_id'].'"  '.$select.'>'.$dispenserInfo["name"].' - '.$dispenserInfo["slno"].'</option>';
            $i++;endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFranchiseProductAddedListForGroupUserForReport
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get franchise dispenser Added List
     * * Date : 29 DECEMBER 2023
     * * **********************************************************************/
    public function getFranchiseProductAddedListForGroupUserForReport($frenchiseId='',$productId='')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$frenchiseId);

        $dataProductArray['url']                 =   apiBackendBaseUrl.'mis/get-product/'.$parentData[0].'/'.$parentData[1];
        $dataProductArray['Authorization']       =   $this->getUserTokenFromTable();
        $dataProductArray['postData']            =   array();
        $dataProductArray['dataType']            =   'GET';
        $returnProductData                       =   getDataFromAPI($dataProductArray);   
       if($returnProductData['responseCode'] == 200 && isset($returnProductData['response']['result'])):
            $productData                         =   $returnProductData['response']['result'];
        else:
            $productData                         =   array();
        endif;

        $html   =   '';
        if($productData):
            $i=1;foreach($productData as $productInfo):
                if($productInfo['productId']['_id'] == $productId): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$productInfo['productId']['_id'].'"  '.$select.'>'.$productInfo['productId']["name"].' - '.$productInfo['productId']["shortName"].'</option>';
            $i++;endforeach;
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getStructureAddedListForGroupUserForAssets
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get Structure Added List
     * * Date : 12 JANUARY 2024
     * * **********************************************************************/
    public function getStructureAddedListForGroupUserForAssets($currParntData='',$currLabelData='',$lastChild='No')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currParntData);
        $currStructureLabel                      =   ($parentData[1]+1);

        $dataStructureArray['url']               =   apiBackendBaseUrl.'mis/get-structure/'.$parentData[0].'/'.$parentData[1].'/'.$currStructureLabel;
        $dataStructureArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataStructureArray['postData']          =   array();
        $dataStructureArray['dataType']          =   'GET';
        $returnStructureData                     =   getDataFromAPI($dataStructureArray);   
        if($returnStructureData['responseCode'] == 200 && isset($returnStructureData['response']['result'])):
            $structureData                       =   $returnStructureData['response']['result'];
        else:
            $structureData                       =   array();
        endif;  

        $html   =   '';
        if($structureData):
            if($parentData[1] == 1):
                $reqFields      =   'required';
            else:
                $reqFields      =   '';
            endif;
            $html .= '<div class="col-sm-3 currStructureParent"><label>Structure '. numberToString($parentData[1],'long') .'</label><select name="structure_'.$currStructureLabel.'" id="structure_'.$currStructureLabel.'" class="form-control '.$reqFields.' structureLabelTrigger">';
            $html .= '<option value="">Select Structure</option>';
            foreach($structureData as $structureInfo):
                if($structureInfo['_id'].'_____'.$structureInfo['ownLabel'] == $currLabelData): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$structureInfo['_id'].'_____'.$structureInfo['ownLabel'].'"  '.$select.'>'.$structureInfo["name"].'</option>';
            endforeach;
            $html .= '</select></div>';
            if($lastChild == 'Yes'):
                $html .= $this->getStructureAddedListForGroupUserForAssets($currLabelData,'0_____0','No');
            endif;
        else:
            $html .= $this->getFranchiseAddedListForGroupUserForAssets($currParntData,$currLabelData,$lastChild);
        endif;
        return $html;
    }   // END OF FUNCTION

    /* * *********************************************************************
     * * Function name : getFranchiseAddedListForGroupUserForAssets
     * * Developed By : Manoj Kumar
     * * Purpose  : This function used for get franchise Added List
     * * Date : 12 JANUARY 2024
     * * **********************************************************************/
    public function getFranchiseAddedListForGroupUserForAssets($currLabelData='',$frenchiseId='',$lastChild='No')
    {
        $db = \Config\Database::connect();
        $parentData                              =   explode('_____',$currLabelData);

        $dataFranchiseArray['url']               =   apiBackendBaseUrl.'mis/get-frenchise/'.$parentData[0].'/'.$parentData[1];
        $dataFranchiseArray['Authorization']     =   $this->getUserTokenFromTable();
        $dataFranchiseArray['postData']          =   array();
        $dataFranchiseArray['dataType']          =   'GET';
        $returnFranchiseData                     =   getDataFromAPI($dataFranchiseArray);   
       if($returnFranchiseData['responseCode'] == 200 && isset($returnFranchiseData['response']['result'])):
            $frenchiseData                       =   $returnFranchiseData['response']['result'];
        else:
            $frenchiseData                       =   array();
        endif;

        $html   =   '';
        if($frenchiseData):
            $html .= '<div class="col-sm-3 currFranchiseParent"><label>Franchise</label><select name="franchiseId" id="franchiseId" class="form-control">';
            $html .= '<option value="">Select Frenchise</option>';
            $i=1;
            foreach($frenchiseData as $frenchiseInfo):
                if($frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'] == $frenchiseId): $select = 'selected="selected"'; else: $select = ''; endif;
                $html .='<option value="'.$frenchiseInfo['_id'].'_____'.$frenchiseInfo['ownLabel'].'"  '.$select.'>'.$frenchiseInfo["name"].'</option>';
            $i++;
            endforeach;
            $html .= '</select></div>';
        endif;
        return $html;
    }   // END OF FUNCTION

    public function getTemplateFieldData($templateId='')
    {
        $db = \Config\Database::connect();
        $templateIdInfo                             =   $templateId;

        $dataTemp['url']               =   apiBackendBaseUrl.'/templateData/templateFieldDetails/' . $templateIdInfo;
        $dataTemp['Authorization']     =   $this->getUserTokenFromTable();
        $dataTemp['postData']          =   array();
        $dataTemp['dataType']          =   'GET';
        $returnTempData                     =   getDataFromAPI($dataTemp);   
       if($returnTempData['statusCode'] == 200 && isset($returnTempData['data']['data'])):
            $templateData                       =   $returnTempData['data']['data'];
        else:
            $templateData                       =   array();
        endif;

       
        
        return $templateData;
    }   // END OF FUNCTION

   
}