<?php

namespace CodeIgniter\HTTP;

class IncomingRequest {
    protected $laravelRequest;

    public function __construct($laravelRequest) {
        $this->laravelRequest = $laravelRequest;
    }

    public function getJSON($assoc = false) {
        $content = $this->laravelRequest->getContent();
        return json_decode($content, $assoc);
    }

    public function getGet($key = null) {
        if ($key === null) {
            return $this->laravelRequest->query();
        }
        return $this->laravelRequest->query($key);
    }

    public function getPost($key = null) {
        if ($key === null) {
            return $this->laravelRequest->post();
        }
        return $this->laravelRequest->post($key);
    }

    public function getVar($key = null) {
        if ($key === null) {
            return $this->laravelRequest->all();
        }
        return $this->laravelRequest->input($key);
    }

    public function getHeaderLine($name) {
        return $this->laravelRequest->header($name) ?: '';
    }
}
