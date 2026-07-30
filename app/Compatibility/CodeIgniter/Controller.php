<?php

namespace CodeIgniter;

use App\Http\Controllers\Controller as LaravelController;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\ControllerResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class Controller extends LaravelController {
    protected $request;
    protected $response;
    protected $helpers = [];

    public function __construct() {
        $this->request = new IncomingRequest(request());
        $this->response = new ControllerResponse();
    }

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger) {
        // Standard CodeIgniter method
    }
}
