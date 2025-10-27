<?php
class Middleware
{

    public static function handleCORS(array $allowedOrigins)
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if (empty($allowedOrigins)) {
            header("Access-Control-Allow-Origin: *");
        } elseif (in_array($origin, $allowedOrigins)) {
            header("Access-Control-Allow-Origin: $origin");
            header("Access-Control-Allow-Credentials: true");
        }

        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Device-ID");
        header("Access-Control-Max-Age: 86400");

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    public static function allowMethods(array $methods)
    {
        $method = $_SERVER['REQUEST_METHOD'];
        if (!in_array($method, $methods)) {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit();
        }
        return $method;
    }

    public static function rateLimit($maxRequestsPerMinute = 60, $expiration = 60)
    {
        session_start();
        $rateLimitKey = 'rate_limit_' . $_SERVER['REMOTE_ADDR'];

        if (!isset($_SESSION[$rateLimitKey])) {
            $_SESSION[$rateLimitKey] = ['count' => 0, 'start_time' => time()];
        }
        $rateData = &$_SESSION[$rateLimitKey];
        $currentTime = time();

        if ($currentTime - $rateData['start_time'] > $expiration) {
            $rateData = ['count' => 0, 'start_time' => $currentTime];
        }

        $rateData['count']++;
        if ($rateData['count'] > $maxRequestsPerMinute) {
            http_response_code(429);
            die(json_encode(['error' => 'Rate limit exceeded.']));
        }
    }

    public static function sanitize($data)
    {
        if (is_array($data)) {
            foreach ($data as $key => $value) {
                $data[$key] = self::sanitize($value);
            }
            return $data;
        } else {
            return is_string($data) ? htmlspecialchars(strip_tags($data)) : ($data ?? '');
        }
    }
}
