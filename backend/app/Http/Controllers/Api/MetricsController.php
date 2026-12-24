<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * Exposes application HTTP request metrics in Prometheus text exposition format.
 */
class MetricsController extends Controller
{
    public function index(): Response
    {
        $file = storage_path('framework/metrics/counters.json');
        $counters = [];

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded)) {
                $counters = $decoded;
            }
        }

        $lines = [
            '# HELP http_requests_total Total HTTP requests received by the Laravel application.',
            '# TYPE http_requests_total counter',
        ];

        ksort($counters);
        foreach ($counters as $key => $value) {
            [$method, $status, $route] = array_pad(explode('|', (string) $key, 3), 3, '');
            $lines[] = sprintf(
                'http_requests_total{method="%s",status="%s",route="%s"} %d',
                $this->escape($method),
                $this->escape($status),
                $this->escape($route),
                (int) $value
            );
        }

        $lines[] = '# HELP app_up Application process availability.';
        $lines[] = '# TYPE app_up gauge';
        $lines[] = 'app_up 1';
        $lines[] = '';

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
        ]);
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', '"', "\n"], ['\\\\', '\\"', '\\n'], $value);
    }
}
