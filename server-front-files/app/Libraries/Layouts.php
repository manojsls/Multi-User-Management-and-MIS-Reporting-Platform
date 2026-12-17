<?php 
namespace App\Libraries;

class Layouts
{
	private $layout_title = NULL;

	private $layout_keyword = NULL;

	private $layout_description = NULL;

	private $parser;
	private $router;
	
	public function __construct()
	{  
		$this->parser = \Config\Services::parser();
		$this->router = \Config\Services::router();
	}

	public function renderView($view_name, $params=array(), $viewtype='')
	{			
		$params['BASE_URL']				= 	base_url();
		$params['FULL_SITE_URL']		= 	base_url();
		$params['ASSET_URL']			= 	base_url().'assets/';
		$params['ASSET_INCLUDE_URL']	= 	base_url().'assets/';

		$params['CURRENT_CLASS']		= 	end(explode('\\',$this->router->controllerName()));
		$params['CURRENT_METHOD']		= 	$this->router->methodName();

		$PATH_TO_CONTROLLER 			= 	explode($params['CURRENT_METHOD'],str_replace('/index.php/','/',current_url(true)));
		$params['PATH_TO_CONTROLLER']	= 	$PATH_TO_CONTROLLER[0];
		
		$params['title'] 				= 	$this->layout_title?$this->layout_title:'BPCL || Home';
		$params['description']			= 	$this->layout_description;
		$params['keyword'] 				= 	$this->layout_keyword;

		if($viewtype == 'onlyview'):
			echo view($view_name,$params);
		else:
			return view($view_name,$params);
		endif;
	}

	/**
     * Set page title
     *
     * @param $title
     */
    public function set_title($title)
	{
		$this->layout_title = $title;
		return $this;
	}
	
	/**
     * Set page description
     *
     * @param $description
     */
    public function set_description($description)
	{
		$this->layout_description = $description;
		return $this;
	}
	
	/**
     * Set page keyword
     *
     * @param $keyword
     */
    public function set_keyword($keyword)
	{
		$this->layout_keyword = $keyword;
		return $this;
	}
}