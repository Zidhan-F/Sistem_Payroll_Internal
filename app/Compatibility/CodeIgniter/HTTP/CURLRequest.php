<?php

namespace CodeIgniter\HTTP;

use Illuminate\Support\Facades\Http;

class CURLRequest {
    public function request($method, $url, $options = []) {
        $headers = $options['headers'] ?? [];
        $json = $options['json'] ?? [];
        
        $pending = Http::withHeaders($headers);
        $method = strtolower($method);
        
        if ($method === 'post') {
            $laravelResponse = $pending->post($url, $json);
        } elseif ($method === 'get') {
            $laravelResponse = $pending->get($url, $json);
        } else {
            $laravelResponse = $pending->send($method, $url, ['json' => $json]);
        }
        
        return new Response($laravelResponse);
    }
}

class Response {
    protected $laravelResponse;

    public function __construct($laravelResponse) {
        $this->laravelResponse = $laravelResponse;
    }

    public function getStatusCode() {
        return $this->laravelResponse->status();
    }

    public function getBody() {
        return $this->laravelResponse->body();
    }
}
