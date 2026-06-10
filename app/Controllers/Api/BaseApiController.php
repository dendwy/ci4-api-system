<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class BaseApiController extends ResourceController
{
    /**
     * Send a formatted success response.
     *
     * @param mixed  $data
     * @param string $message
     * @param int    $statusCode
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    protected function sendResponse($data, string $message = 'Success', int $statusCode = 200)
    {
        return $this->respond([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $statusCode);
    }

    /**
     * Send a formatted error response.
     *
     * @param string $message
     * @param mixed  $errors
     * @param int    $statusCode
     *
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    protected function sendError(string $message = 'Error', $errors = null, int $statusCode = 400)
    {
        $response = [
            'success' => false,
            'message' => $message,
            'data'    => $errors ?: new \stdClass(),
        ];

        return $this->respond($response, $statusCode);
    }
}
