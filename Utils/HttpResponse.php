<?php
namespace Utils;
use React\Http\Message\Response;
use Exception;

class HttpResponse {
    public static function success($data = [], int $status = 200): Response
    {
        return new Response(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode(['success' => true, 'data' => $data])
        );
    }
    

    public static function error(Exception $exception, int $status = 500,$body=[]): Response
    {
        $responseBody = [
            'success' => false,
            'error' => $exception->getMessage(),
        ];

        // Optionally include more details in development mode
        if (APP_ENV === 'development') {
            $responseBody['exception'] = [
                'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'requestBody' => $body,

            ];
        }

        return new Response(
            $status,
            ['Content-Type' => 'application/json'],
            json_encode($responseBody),
        );
    }

    public static function notFound(string $message = 'Resource not found'): Response
    {
        return self::error(new \Exception($message), 404);
    }

    public static function badRequest(string $message = 'Bad request',$body=[]): Response
    {
        return self::error(new \Exception($message), 400 ,$body);
    }
    public static function unauthorized(string $message = 'Unauthorized'): Response
    {
        return self::error(new \Exception($message), 404 );
    }
}