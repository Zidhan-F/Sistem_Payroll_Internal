<?php

namespace CodeIgniter\HTTP;

class ControllerResponse {
    protected $statusCode = 200;
    protected $headers = [];

    public function setJSON($data) {
        return response()->json($data, $this->statusCode)->withHeaders($this->headers);
    }

    public function setStatusCode($code) {
        $this->statusCode = $code;
        return $this;
    }

    public function setHeader($name, $value) {
        $this->headers[$name] = $value;
        return $this;
    }
}
