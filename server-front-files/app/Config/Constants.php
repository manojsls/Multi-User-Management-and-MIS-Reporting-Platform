<?php

/*
 | --------------------------------------------------------------------
 | App Namespace
 | --------------------------------------------------------------------
 |
 | This defines the default Namespace that is used throughout
 | CodeIgniter to refer to the Application directory. Change
 | this constant to change the namespace that all application
 | classes should use.
 |
 | NOTE: changing this will require manually modifying the
 | existing namespaces of App\* namespaced-classes.
 */
defined('APP_NAMESPACE') || define('APP_NAMESPACE', 'App');

/*
 | --------------------------------------------------------------------------
 | Composer Path
 | --------------------------------------------------------------------------
 |
 | The path that Composer's autoload file is expected to live. By default,
 | the vendor folder is in the Root directory, but you can customize that here.
 */
defined('COMPOSER_PATH') || define('COMPOSER_PATH', ROOTPATH . 'vendor/autoload.php');

/*
 |--------------------------------------------------------------------------
 | Timing Constants
 |--------------------------------------------------------------------------
 |
 | Provide simple ways to work with the myriad of PHP functions that
 | require information to be in seconds.
 */
defined('SECOND') || define('SECOND', 1);
defined('MINUTE') || define('MINUTE', 60);
defined('HOUR')   || define('HOUR', 3600);
defined('DAY')    || define('DAY', 86400);
defined('WEEK')   || define('WEEK', 604800);
defined('MONTH')  || define('MONTH', 2592000);
defined('YEAR')   || define('YEAR', 31536000);
defined('DECADE') || define('DECADE', 315360000);

/*
 | --------------------------------------------------------------------------
 | Exit Status Codes
 | --------------------------------------------------------------------------
 |
 | Used to indicate the conditions under which the script is exit()ing.
 | While there is no universal standard for error codes, there are some
 | broad conventions.  Three such conventions are mentioned below, for
 | those who wish to make use of them.  The CodeIgniter defaults were
 | chosen for the least overlap with these conventions, while still
 | leaving room for others to be defined in future versions and user
 | applications.
 |
 | The three main conventions used for determining exit status codes
 | are as follows:
 |
 |    Standard C/C++ Library (stdlibc):
 |       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
 |       (This link also contains other GNU-specific conventions)
 |    BSD sysexits.h:
 |       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
 |    Bash scripting:
 |       http://tldp.org/LDP/abs/html/exitcodes.html
 |
 */
defined('EXIT_SUCCESS')        || define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          || define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         || define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   || define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  || define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') || define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     || define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       || define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      || define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      || define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code

defined('SHOW_NO_OF_DATA')      OR  define('SHOW_NO_OF_DATA', 25); // show no of data in table

defined('MAIL_FROM_MAIL')      OR define('MAIL_FROM_MAIL', 'manoj.kumar@gmail.in'); 
defined('MAIL_SITE_FULL_NAME') OR define('MAIL_SITE_FULL_NAME', 'Fuels Management'); 

defined('CURRENT_COUNTRY_ID') OR define('CURRENT_COUNTRY_ID', '6465bb270cbef2e76f65c334'); 


$version    =   'v1/';
if($_SERVER['SERVER_NAME']=='localhost'):
    $imageBaseUrl                                   = 'http://localhost:3333/';

    $apiBackendBaseUrl                              =   'http://localhost:3333/api/'. $version .'backend';
    $apiBluetoothUserBaseUrl                        =   'http://localhost:3333/api/'. $version .'bluetoothuser';
    
    $fileBaseUrl                                    =   'http://'.$_SERVER['HTTP_HOST'].'/front-files';
    $fileFCPATH                                     =   $_SERVER['DOCUMENT_ROOT'].'/front-files';

else: 
    $imageBaseUrl                                   =   'http://127.0.0.1:3333/';                               

    $apiBackendBaseUrl                              =   'http://127.0.0.1:3333/api/'. $version .'backend';
    $apiBluetoothUserBaseUrl                        =   'http://127.0.0.1:3333/api/'. $version .'bluetoothuser';

    // $fileBaseUrl                                    =   'https://'.$_SERVER['HTTP_HOST'].'/index.php';
    // $fileFCPATH                                     =   $_SERVER['DOCUMENT_ROOT'];
    $fileBaseUrl                                    =   'https://'.$_SERVER['HTTP_HOST'].'';
    $fileFCPATH                                     =   $_SERVER['DOCUMENT_ROOT'].'';

endif;


defined('CI_BASESEURL') || define('CI_BASESEURL', $fileBaseUrl.'/');


defined('deviceType')                               OR  define('deviceType','Web');
defined('fileBaseUrl')                              OR  define('fileBaseUrl',str_replace("/index.php","",$fileBaseUrl));
defined('fileFCPATH')                               OR  define('fileFCPATH',$fileFCPATH);
defined('apiBackendBaseUrl')                        OR  define('apiBackendBaseUrl',$apiBackendBaseUrl);
defined('apiBluetoothUserBaseUrl')                  OR  define('apiBluetoothUserBaseUrl',$apiBluetoothUserBaseUrl);
defined('imageBaseUrl ')                            OR  define('imageBaseUrl',$imageBaseUrl );

defined('APP_NAME') OR define('APP_NAME', 'Comport');


// Define Contants

$PRESET_TYPE    =   "Keyboard";     // Order / Keyboard

if($PRESET_TYPE == "Order"){
    $franchiseName  =   "Franchise";
    $dispenserName  =   "Dispenser";
} else {
    $franchiseName  =   "Project";
    $dispenserName  =   "Bowser";
}

// Permission module
$NOT_PER_MODULE     = [
    "assetorders" => "3000000000",
    "generalsettings" => "9000000000"
];

// USER TYPES
$USER_TYPE = [
    'SUPER_ADMIN' => [
        'key' => 0,
        'name' => 'Super Admin'
    ],
    'COMPANY' => [
        'key' => 1,
        'name' => 'Company'
    ],
    'STRUCTURE' => [
        'key' => 2,
        'name' => 'Structure'
    ],
    'FRANCHISE_CUSTOMER' => [
        'key' => 3,
        'name' => $franchiseName
    ],
    'USER_GROUP' => [
        'key' => 4,
        'name' => 'Users'
    ],
     'DSM_USER' => [
        'key' => 5,
        'name' => 'DSM'
    ],
];

$DEVICE_TYPES = [
    'ATG' => 1,
    'DISPENSER' => 2,
    'DISPENSER_ATG' => 3,
    'DISPENSER_TWO_ATG' => 4
];

$DEVICE_MAKE_FOR = [
    'ATG' => 'ATG',
    'DISPENSER' => 'Dispenser',
];

// User For
$USER_FOR = [
    'COMPANY' => [
        'key' => 1,
        'name' => 'Company'
    ],
    'STRUCTURE' => [
        'key' => 2,
        'name' => 'Structure'
    ],
    'FRANCHISE' => [
        'key' => 3,
        'name' => $franchiseName
    ],
];

// User Status 
$STATUS = [
    'INACTIVE' => 0,
    'ACTIVE' => 1,
    'BANNED' => 2,
    'DELETED' => 3
];

// Calibration Status
$CALIBRATION_STATUS = [
    0 => "Jazz",
    5 => "Pop",
    10 => "Dance",
    20 => "Vocal"
];

$CALIBRATION_STATUS_COLOR = [
    0 => "#f8c8f3",
    5 => "#F8D6AA",
    10 => "#D7F0B8",
    11 => "#c3ba77",
    20 => "#90dde8"
];


// Special Users 
$SPECIAL_USER = [
    'abc@gmail.com'
];

defined('USER_TYPE') OR define('USER_TYPE', $USER_TYPE);
defined('USER_FOR') OR define('USER_FOR', $USER_FOR);
defined('STATUS') OR define('STATUS', $STATUS);
defined('SPECIAL_USER') OR define('SPECIAL_USER', $SPECIAL_USER);
defined('DEVICE_TYPES') OR define('DEVICE_TYPES', $DEVICE_TYPES);
defined('DEVICE_MAKE_FOR') OR define('DEVICE_MAKE_FOR', $DEVICE_MAKE_FOR);
defined('CALIBRATION_STATUS') OR define('CALIBRATION_STATUS', $CALIBRATION_STATUS);
defined('CALIBRATION_STATUS_COLOR') OR define('CALIBRATION_STATUS_COLOR', $CALIBRATION_STATUS_COLOR);

defined('PRESET_TYPE') OR define('PRESET_TYPE', $PRESET_TYPE);   // Order / Keyboard
defined('franchise_Name') OR define('franchise_Name', $franchiseName);
defined('dispenser_Name') OR define('dispenser_Name', $dispenserName);
defined('NOT_PER_MODULE') OR define('NOT_PER_MODULE', $NOT_PER_MODULE);