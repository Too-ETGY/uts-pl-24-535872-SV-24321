<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Records HTTP request counters for Prometheus exposition.
 * Stores aggregated counters in a local JSON file using exclusive file locking.
 * No user input, credentials, or tokens are stored.
 */
class RecordMetrics
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $path = $request->path();
        if (str_starts_with($path, 'metrics') || str_starts_with($path, 'api/metrics')) {
            return $response;
        }

        $key = implode('|', [
            $request->method(),
            (string) $response->getStatusCode(),
            $this->normalizePath($path),
        ]);

        $this->increment($key);

        return $response;
    }

    private function normalizePath(string $path): string
    {
        $segments = explode('/', $path);

        return implode('/', array_map(function (string $segment): string {
            if (ctype_digit($segment)) {
                return ':id';
            }

            return $segment;
        }, $segments));
    }

    private function increment(string $key): void
    {
        $dir = storage_path('framework/metrics');
        if (! is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $file = $dir.'/counters.json';
        $fp = @fopen($file, 'c+');

        if (! $fp) {
            return;
        }

        try {
            flock($fp, LOCK_EX);
            rewind($fp);
            $contents = stream_get_contents($fp);
            $counters = json_decode((string) $contents, true);
            if (! is_array($counters)) {
                $counters = [];
            }
            $counters[$key] = ($counters[$key] ?? 0) + 1;
            rewind($fp);
            ftruncate($fp, 0);
            fwrite($fp, json_encode($counters));
            fflush($fp);
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}
