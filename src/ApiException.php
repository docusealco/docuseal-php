<?php

namespace Docuseal;

use Exception;

class ApiException extends Exception {
    private $statusCode;
    private $responseBody;

    public function __construct($statusCode, $responseBody) {
        parent::__construct("API Error $statusCode: $responseBody", $statusCode);

        $this->statusCode = $statusCode;
        $this->responseBody = $responseBody;
    }

    public function getStatusCode() {
        return $this->statusCode;
    }

    public function getResponseBody() {
        return $this->responseBody;
    }
}
