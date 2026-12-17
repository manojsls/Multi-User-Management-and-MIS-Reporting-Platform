<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Libraries\Layouts;
use App\Libraries\Upload_crop_img;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = [];

    protected $layouts;
    protected $session;
    protected $encrypter;
    protected $validation;
    protected $formRequest;
    protected $pager;
    protected $crop_image;
    protected $formInput;

    protected $accessToken;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        //Load services
        $this->session = \Config\Services::session();
        $this->encrypter = \Config\Services::encrypter();
        helper(['form','url','cookie','common','general']);    
        $this->formInput = \Config\Services::request();
        $this->pager = \Config\Services::pager();
        $this->validation = \config\services::validation();

        //Load library
        $this->layouts = new Layouts();
        $this->crop_image = new Upload_crop_img();

        // Preload any models, libraries, etc, here.
        $this->accessToken = 'Bearer '. session('FRONT_USER_LOGIN_TOKEN');

        // E.g.: $this->session = \Config\Services::session();

    }
}
