<?php

namespace Config;

use CodeIgniter\HTTP\CURLRequest;

class Services {
    public static function curlrequest() {
        return new CURLRequest();
    }
}
