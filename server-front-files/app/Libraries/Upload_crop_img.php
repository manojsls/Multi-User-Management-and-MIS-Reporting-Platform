<?php 
namespace App\Libraries;

class Upload_crop_img
{
	// hold CI intance
	private $CI;

	public function __construct()
	{
		//parent::__construct();
		//$this->CI = & get_instance();
	}

	function _upload_image($file_name='',$tmp_name='',$type='',$newfilename='',$subfolder='')
	{ 
		$img_properties			=	$this->_get_image_path_by_referance_and_id($type,$subfolder);
		if(!is_array($img_properties)) die("Please Set Image Properties For Upload Path ,Allowed Types ,Max Size etc. In Array Form");

		if($newfilename):
			$file_name	 		= 	$newfilename;
		else:
			$file_name	 		= 	time().sanitizedFilename($file_name);
		endif;
		
		if(move_uploaded_file($tmp_name, $img_properties['original']['path'].$file_name)): 

			// //For creating original nails perfect size Start,.......
			// if(isset($img_properties['original']['perfect'])):
			// 	$this->_create_resized_image($file_name,$img_properties['perfect']);
			// endif;

			// //For creating original nails medium size Start,...
			// if(isset($img_properties['original']['medium'])):
			// 	$this->_create_resized_image($file_name,$img_properties['medium']);
			// endif;

			// //For creating thumb nails Start,.......
			// if(isset($img_properties['original']['thumb'])):
			// 	$this->_create_resized_image($file_name,$img_properties['thumb']);
			// endif;

			$imagefolder   = isset($img_properties['thumb']['path'])?$img_properties['thumb']['path']:(isset($img_properties['medium']['path'])?$img_properties['medium']['path']:$img_properties['original']['path']);
			return str_replace(fileFCPATH,fileBaseUrl,$imagefolder).$file_name;
		else:
			return 'UPLODEERROR';
		endif;
	}

	function _upload_canvas_image($image_data='',$image_name='',$type='',$subfolder='')
	{ 
		$img_properties			=	$this->_get_image_path_by_referance_and_id($type,$subfolder);
		if(!is_array($img_properties)) die("Please Set Image Properties For Upload Path ,Allowed Types ,Max Size etc. In Array Form");

		if($image_data && $image_name && $img_properties):	
			$photo_name		=	str_replace('./','',$img_properties['original']['path'].$image_name);
			/* Decoding image */
			$image_uri 		=  	substr($image_data,strpos($image_data,",")+1);
			$binary 		= 	base64_decode($image_uri);
			/* Opening image */
			//header('Content-Type: bitmap; charset=utf-8');
			$file 			= 	fopen ($photo_name,'wb');
			/* Writing to server */
			fwrite($file,$binary, strlen($binary));
			/* Closing image file */
			fclose($file);
			if(file_exists($photo_name)):
				//For creating original nails perfect size Start,.......
				if($img_properties['original']['perfect']):
					$this->_create_resized_image($image_name,$img_properties['perfect']);
				endif;
				//For creating original nails medium size Start,...
				if($img_properties['original']['medium']):
					$this->_create_resized_image($image_name,$img_properties['medium']);
				endif;

				//For creating thumb nails Start,.......
				if($img_properties['original']['thumb']):
					$this->_create_resized_image($image_name,$img_properties['thumb']);
				endif;

				//$imagefolder   = $img_properties['thumb']['path']?$img_properties['thumb']['path']:($img_properties['medium']['path']?$img_properties['medium']['path']:($img_properties['perfect']['path']?$img_properties['perfect']['path']:$img_properties['original']['path']));
				$imagefolder   = $img_properties['original']['path'];
				//return base_url().$imagefolder.$image_name;
				//return $imagefolder.$image_name;
				return str_replace(fileFCPATH,'',$imagefolder).$image_name;
			else:
				return false;
			endif;
		endif;
	}
	
	function _upload_image_from_app($file_name='',$tmp_name='',$newfilename='',$type='',$subfolder='')
	{ 
		$img_properties			=	$this->_get_image_path_by_referance_and_id($type,$subfolder);
		if(!is_array($img_properties)) die("Please Set Image Properties For Upload Path ,Allowed Types ,Max Size etc. In Array Form");

		if($newfilename):
			$file_name	 		= 	sanitizedFilename($newfilename);
		else:
			$file_name	 		= 	time().sanitizedFilename($file_name);
		endif;

		if(move_uploaded_file($tmp_name, $img_properties['original']['path'].$file_name)): 
			/*
			//For creating original nails perfect size Start,.......
			if($img_properties['original']['perfect']):
				$this->_create_resized_image($file_name,$img_properties['perfect']);
			endif;
			//For creating original nails medium size Start,...
			if($img_properties['original']['medium']):
				$this->_create_resized_image($file_name,$img_properties['medium']);
			endif;

			//For creating thumb nails Start,.......
			if($img_properties['original']['thumb']):
				$this->_create_resized_image($file_name,$img_properties['thumb']);
			endif;

			$imagefolder   = $img_properties['thumb']['path']?$img_properties['thumb']['path']:($img_properties['medium']['path']?$img_properties['medium']['path']:($img_properties['perfect']['path']?$img_properties['perfect']['path']:$img_properties['original']['path']));
			//return fileBaseUrl.str_replace(fileFCPATH,'',$imagefolder).$file_name;
			return str_replace(fileFCPATH,'',$imagefolder).$file_name;
			*/

			$imagefolder   		= 	$img_properties['original']['path'];
			//return fileBaseUrl.str_replace(fileFCPATH,'',$imagefolder).$file_name;
			//return str_replace(fileFCPATH,'',$imagefolder).$file_name;
			return $imagefolder;
		else:
			return 'UPLODEERROR';
		endif;
	}

	function _create_resized_image($fileName='',$img_properties='') {
		$imageCrop = \Config\Services::image();
		$imageCrop->withFile($img_properties['source_path'].$fileName)
	    ->resize($img_properties['max_width'], $img_properties['max_height'], true, 'height')
	    ->save($img_properties['path'].$fileName);
	}

	function watermarking($fileName='',$img_properties='')
    {
        $imageWatermark = \Config\Services::image();
        $imageWatermark->withFile($img_properties['source_path'].$fileName)
	    ->text('Manoj Kumar', [
	        'color'      => '#fff',
	        'opacity'    => 0.5,
	        'withShadow' => true,
	        'hAlign'     => 'center',
	        'vAlign'     => 'bottom',
	        'fontSize'   => 20,
	    ])
	    ->save($img_properties['path'].$fileName);
    }

	function _delete_image($imagename='')
	{  
		if(!strpos($imagename,'logo.png') && !strpos($imagename,'com-soon.jpg')):
			$thumbpath		=	str_replace(fileBaseUrl,fileFCPATH,trim($imagename));
			$originalpath	=	str_replace('thumb/','',$thumbpath);
			//echo $thumbpath.'---'.$originalpath; die;
			$perfectpath	=	str_replace('thumb/','perfect/',$thumbpath);
			$mediumpath		=	str_replace('thumb/','medium/',$thumbpath); 
			if(file_exists($originalpath)):
				@unlink($originalpath);
			endif;
			if(file_exists($perfectpath)):
				@unlink($perfectpath);
			endif;
			if(file_exists($mediumpath)):
				@unlink($mediumpath);
			endif;
			if(file_exists($thumbpath)):
				@unlink($thumbpath);
			endif;
		endif;
		return true;
	}
	
	function _delete_original_image($imagename='')
	{  
		if(!strpos($imagename,'logo.png') && !strpos($imagename,'com-soon.jpg')):
			$imagepath		=	str_replace(fileBaseUrl,fileFCPATH,$imagename);
			$originalpath	=	str_replace('thumb/','',$imagepath);
			if(file_exists($originalpath)):
				@unlink($originalpath);
			endif;
		endif;
		return true;
	}

	function _get_image_path_by_referance_and_id($type='',$subfolder='')	
	{	
		$data	=	array();
		switch($type):
			case 'companylogo':
				$data['original']	= 	array("path"=>fileFCPATH."/public/companylogo/","allowed_types"=>"gif|jpg|png","max_size"=>"20000","max_width"=>"","max_height"=>"", "thumb"=>true);//Original
				$data['thumb']		= 	array("path"=>fileFCPATH."/public/companylogo/thumb/","allowed_types"=>"gif|jpg|png","source_path"=>fileFCPATH."/public/companylogo/","max_width"=>"100","max_height"=>"50");//Thumb
				//$this->_check_directory($data['thumb']['path']);
			case 'companylogos':
				$data['original']	= 	array("path"=>"/var/www/html/drishti_FRONT_comport/","allowed_types"=>"gif|jpg|png","max_size"=>"20000","max_width"=>"","max_height"=>"", "thumb"=>true);//Original
			break;
		endswitch;
		return $data;
	}
	
	function _check_directory($path='')
	{
		$patharray	=	explode('/',$path);
		$dirpath	=	"./public";
		for($i=2; $i < count($patharray); $i++):
			$oldmask = umask(0);
			$dirpath	=	$dirpath.'/'.$patharray[$i];
			if (!file_exists(FCPATH.$dirpath)):
				@mkdir(FCPATH.$dirpath, 0775, true);
				umask($oldmask);
			endif;
		endfor;
		return true;
	}
}