<?php

namespace CodeIgniter\RESTful;

use App\Http\Controllers\Controller;
use CodeIgniter\HTTP\IncomingRequest;

class ResourceController extends Controller {
    protected $request;
    protected $model;

    public function __construct() {
        $this->request = new IncomingRequest(request());
        
        if (isset($this->modelName)) {
            $modelClass = $this->modelName;
            if (class_exists($modelClass)) {
                $this->model = new $modelClass();
            }
        }
    }

    protected function respond($data, $status = 200) {
        return response()->json($data, $status);
    }

    protected function respondCreated($data = null) {
        return response()->json($data ?: ['status' => 201, 'message' => 'Created'], 201);
    }

    protected function respondDeleted($data = null) {
        return response()->json($data ?: ['status' => 200, 'message' => 'Deleted'], 200);
    }

    protected function fail($message, $status = 400, $code = null, $customMessage = '') {
        $response = [
            'status' => $status,
            'error' => $status,
            'messages' => is_array($message) ? $message : ['error' => $message]
        ];
        return response()->json($response, $status);
    }

    protected function failUnauthorized($message = 'Unauthorized') {
        return $this->fail($message, 401);
    }

    protected function failNotFound($message = 'Not Found') {
        return $this->fail($message, 404);
    }

    protected function failValidationError($message = 'Bad Request') {
        return $this->fail($message, 400);
    }

    protected function failValidationErrors($message = 'Bad Request') {
        return $this->fail($message, 400);
    }
}
