<?php
/*
* Get current base path
*/
if (!function_exists('getCurrentControllerPath')) {
	function getCurrentControllerPath($postfixUrl=''){
		$functionArray 				=	array('/index.php/','/managedata','/addeditdata','/deletedata','/changestatus','/viewdata','/imageUpload','/imageDelete','/getdatabyajax', '/submitPreviewOrder', '/manageasset', '/logfiles'); 
		$current_url 	=	str_replace($functionArray,'/',current_url());
		return $current_url.$postfixUrl;
	}
}
if (!function_exists('getCurrentControllerPathWithId')) {
	function getCurrentControllerPathWithId($postfixUrlId=''){
		
		$functionArray 				=	array('/index.php/'); 
		
		$current_url 	=	str_replace($functionArray,'/',current_url());
		$functionArray2 				=	array('manageproduct','managetank','manageatg','managedispenser','managedsm','manageoperator','manageasset','managelock', '/logfiles'); 
		$current_url_Id 	=	str_replace($functionArray2,$postfixUrlId,$current_url);
		return $current_url_Id;
	}
}

/*
* Get current tab path
*/
if (!function_exists('getCurrentTabPath')) {
	function getCurrentTabPath($postfixUrl=''){
		$functionPreArray 				=	array('manageproduct','managetank','manageatg','managedispenser','managedsm','manageoperator','manageasset','managelock','manageprinter'
			, 'tankReceiveFuels', 'tankConsumptions', 'tankInventoryReports', 'tankAlertReports','manageorder'); 
		$current_url 	=	str_replace($functionPreArray,$postfixUrl,str_replace('/index.php/','/',current_url(true)));
		$current_url              =   explode('?',$current_url);
		return $current_url[0];
	}
}

/*
 * Get full url
 */
 if (!function_exists('currentFullUrl')) {
	function currentFullUrl()
	{   
		return str_replace('/index.php/','/',current_url(true));
	}
}

/*
* Get url segment for pagination*/
if (!function_exists('getUrlSegment')) {
	function getUrlSegment(){
		$currSegment['id']			=	0;
		$currSegment['data']		=	'';
		$currentControllerPath  	=	str_replace(base_url().'/index.php/','',current_url(true));
		switch($currentControllerPath):
			case 'master/company/companylisting/managedata':
				$currSegment['id'] 	= 	$_SERVER['SERVER_NAME']=='localhost'?6:6;
				break;
			case 'master/company/customerlisting/managedata':
				$currSegment['id'] 	= 	$_SERVER['SERVER_NAME']=='localhost'?6:6;
				break;
			default:
				$currSegment['id'] 	= 	0;
				break;
		endswitch;
		$uri = new \CodeIgniter\HTTP\URI(str_replace('/index.php/','/',current_url(true)));
        if($uri->getSegment($currSegment['id'])){
        	$currSegment['data']   	= 	$uri->getSegment($currSegment['id']);
        }
		return $currSegment;
	}
}

/*
 * json outPut
 */
if (!function_exists('arrayToJson')) {
	function arrayToJson($data=array()){
		return json_encode($data);
	}
}

/*
 * array outPut
 */
if (!function_exists('jsonToArray')) {
	function jsonToArray($data=''){
		return json_decode($data);
	}
}

/*
 * get data by API
 */
if (!function_exists('getDataFromAPI')) {
	function getDataFromAPI($dataArray=array()) {
		
		
	  	$curl = curl_init();
		if($dataArray['dataType'] == 'POST'):
			if(isset($dataArray['imagePost'])): 
				$headerArray 	=	array('Content-Type: multipart/form-data','Accept: application/json',);
			else:
				$headerArray 	=	array('Content-Type: application/json','Accept: application/json',);
			endif;
			if(isset($dataArray['Authorization'])): 
				array_push($headerArray,'Authorization: '.$dataArray['Authorization']);
			endif;
		else:
			if(isset($dataArray['Authorization'])): 
				$headerArray 	=	array('Authorization: '.$dataArray['Authorization'].'');
			else:
				$headerArray 	=	array('Content-Type: multipart/form-data', 'Accept: application/json',);
			endif;
		endif;
		if(isset($dataArray['postData'])): 
			$postFields = $dataArray['postData'];
		else:
			$postFields = array('company'=>'Syneergy');
		endif;
		
		curl_setopt_array($curl, array(
			CURLOPT_URL => $dataArray['url'],
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_HEADER=>true,
			//CURLOPT_ENCODING => '',
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 0,
			CURLOPT_FOLLOWLOCATION => true,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => $dataArray['dataType'],
			CURLOPT_POSTFIELDS =>$postFields,
			CURLOPT_HTTPHEADER => $headerArray,
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false
		  ));

		  $responseData = curl_exec($curl);
		if($responseData): 	
			$header_size  	= curl_getinfo($curl, CURLINFO_HEADER_SIZE);
			  
			$responseHeader = substr($responseData, 0, $header_size);
			$responseBody 	= substr($responseData, $header_size);

			$getAuthorization = explode('Authorization:',$responseHeader);
			if (isset($getAuthorization[1]) && !empty($getAuthorization[1])){
				$getAuthorization = explode('Content-Type:', $getAuthorization[1]);
			}

			curl_close($curl);

			if(isset($dataArray['printResponse'])): 
				echo '<pre>Print Response'; print_r($responseData); die; 
			endif;

			$responseData 		= 	jsonToArray($responseBody);
			$responseData 		= 	json_decode(json_encode($responseData),true);
			if (isset($getAuthorization[1]) && !empty($getAuthorization[1])){
				$responseData['Authorization'] 		=	$getAuthorization[0];
			}
			
			if(isset($responseData['responseCode']) && $responseData['responseCode'] == 401):	
				//return redirect()->to(base_url().'/token-logout');
				$currUri        =   new \CodeIgniter\HTTP\URI(str_replace('/index.php/','/',current_url(true)));
				if($currUri->getSegment(2) == 'customer'):
					header("Location: ".base_url('customer').'/token-logout'); die();
				else:
					header("Location: ".base_url().'/token-logout'); die();
				endif;
			endif;
			return $responseData;
		else:
			return false;
		endif;
	}
}

/*
 * Extract file name from path
 */
if (!function_exists('extractFileName')) {
	function extractFileName($filePath) {
		$pattern = '/\/([^\/]+)-\d+-\d+\.txt$/';
		if (preg_match($pattern, $filePath, $matches)) {
			return $matches[1];
		}
		return null;
	}
}

/*
 * Get All fields for template
 */
if (!function_exists('getFields')) {
	function getFields() {
		$fields = [
			'fueling_date' => 'Fueling Date',
			'fueling_time' => 'Fueling Time',
			'fueling_start_time' => 'Fueling Start Time',
			'fueling_stop_time' => 'Fueling Stop Time',
			'amount' => 'Total Amount',
			'quantity' => 'Dispense Quantity',
			'transaction_number' => 'Transaction Number',
			'franchisee_name' => 'Franchisee Name',
			'dispenser_name' => 'Dispenser Name',
			'pump_id' => 'Pump Id',
			'tank_id' => 'Tank Id',
			'dsm_name' => 'DSM Name',
			'price' => 'Unit Price',
			'initial_totalizer' => 'Initial Totalizer',
			'final_totalizer' => 'Final Totalizer',
			'vehicle_number' => 'Vehicle No',
		];
	
		return $fields;
	}
}

/*
 * Get field name by display name
 */
if (!function_exists('getFieldName')) {
	function getFieldName($displayName) {
		$fields = getFields();
	
		return $fields[$displayName];
	}
}



/*
 * Convert UTC Time to Indian Time
 */
if (!function_exists('convertUTCtoIndianTime')) {
	function convertUTCtoIndianTime($utcDateTime) {
		$utc  =   new DateTime($utcDateTime, new DateTimeZone('UTC'));
      	$utc->setTimezone(new DateTimeZone('Asia/Calcutta'));
      	return $utc->format('Y-m-d H:i:s');
	}
}


/*
 * Get Company Type Name
 */
if (!function_exists('getCompanyType')) {
	function getCompanyType($key) {
		foreach (COMPANY_TYPE as $item) {
			if ($item['key'] == $key) {
				return $item['name'];
			}
		}
		return null;
	}
}

/*
 * Get Company Type Name
 */
if (!function_exists('getUserFor')) {
	function getUserFor($key) {
		foreach (USER_FOR as $item) {
			if ($item['key'] == $key) {
				return $item['name'];
			}
		}
		return null;
	}
}

/*
 * Get Order Status
 */
if (!function_exists('getOrderStatus')) {
	function getOrderStatus($value) {
		$status = "";

		switch($value){
			case 0:
				$status = 'Cancelled';
				break;
			
			case 1:
				$status = 'Active';
				break;
			
			case 2:
				$status = 'Delivered';
				break;
			
			default:
				$status = 'Active';
		}

		return $status;
	}
}


/*
 * show Number to String
 */
if (!function_exists('numberToString')) {
	function numberToString($bumber='1',$type='long') {
		$structureArray	=	array(array("short"=>"1st","long"=>"First"),		
							  array("short"=>"2nd","long"=>"Second"),
							  array("short"=>"3rd","long"=>"Third"),
							  array("short"=>"4th","long"=>"Fourth"),
							  array("short"=>"5th","long"=>"Fifth"),
							  array("short"=>"6th","long"=>"Sixth"),
							  array("short"=>"7th","long"=>"Seventh"),
							  array("short"=>"8th","long"=>"Eighth"),
							  array("short"=>"9th","long"=>"Ninth"),
							  array("short"=>"10th","long"=>"Tenth"),
							  array("short"=>"11th","long"=>"Eleventh"),
							  array("short"=>"12th","long"=>"Twelfth"),
							  array("short"=>"13th","long"=>"Thirteenth"),
							  array("short"=>"14th","long"=>"Fourteenth"),
							  array("short"=>"15th","long"=>"Fifteenth"),
							  array("short"=>"16th","long"=>"Sixteenth"),
							  array("short"=>"17th","long"=>"Seventeenth"),
							  array("short"=>"18th","long"=>"Eighteenth"),
							  array("short"=>"19th","long"=>"Nineteenth"),
							  array("short"=>"20th","long"=>"Twentieth")			
							 );	
		return $structureArray[$bumber-1][$type];
	}
}