<?php
namespace App\Services;

/**
 * ExternalDashboardService
 *
 * Fetches JSON data from an external endpoint and caches it to reduce requests.
 * Expected JSON shape (example):
 * {
 *   "gradeData": {"DS52":10,"DS54":3,"VK7":1},
 *   "pending_applications": 5,
 *   "fetched_at": "2025-12-03T12:00:00Z"
 * }
 */
class ExternalDashboardService
{
    protected string $cacheFile;
    protected int $cacheTtl;

    public function __construct()
    {
        $this->cacheFile = WRITEPATH . 'cache' . DIRECTORY_SEPARATOR . 'external_dashboard.json';
        $this->cacheTtl = (int) getenv('EXTERNAL_DASHBOARD_CACHE_TTL') ?: 300; // seconds
    }

    /**
     * Get external data (cached). Returns ['data' => array, 'fetched_at' => timestamp]
     */
    public function getExternalData(): array
    {
        // If cache exists and is fresh, return it
        if (is_file($this->cacheFile)) {
            $meta = stat($this->cacheFile);
            if ($meta && (time() - $meta['mtime'] <= $this->cacheTtl)) {
                $json = file_get_contents($this->cacheFile);
                $decoded = json_decode($json, true);
                if (is_array($decoded)) {
                    return $decoded;
                }
            }
        }

        // Otherwise, fetch from remote
        $url = getenv('EXTERNAL_DASHBOARD_API_URL') ?: '';
        if (empty($url)) {
            return ['data' => [], 'fetched_at' => null, 'source' => 'none'];
        }

        $apiKey = getenv('EXTERNAL_DASHBOARD_API_KEY') ?: null;

        $opts = ['http' => ['method' => 'GET', 'timeout' => 5, 'header' => "User-Agent: mykpi-track-v7\r\n"]];
        if ($apiKey) {
            $opts['http']['header'] .= "Authorization: Bearer {$apiKey}\r\n";
        }

        try {
            $context = stream_context_create($opts);
                $payload = @file_get_contents($url, false, $context);
            if ($payload === false) {
                return ['data' => [], 'fetched_at' => null, 'source' => 'remote-failed'];
            }

            $decoded = json_decode($payload, true);
            if (is_array($decoded)) {
                $out = ['data' => $decoded, 'fetched_at' => date('c'), 'source' => 'remote-json'];
                // Save to cache (best effort)
                @file_put_contents($this->cacheFile, json_encode($out));
                return $out;
            }
                // If payload looks like CSV (published Google Sheet), parse it
                if (strpos($payload, "\n") !== false) {
                    $lines = array_map('rtrim', explode("\n", trim($payload)));
                    $rows = array_map('str_getcsv', $lines);
                    if (count($rows) >= 1) {
                        $headers = array_map(function($h){ return strtolower(trim($h)); }, $rows[0]);
                        $dataRows = [];
                        for ($i = 1; $i < count($rows); $i++) {
                            $row = $rows[$i];
                            $assoc = [];
                            foreach ($headers as $idx => $h) {
                                $assoc[$h] = $row[$idx] ?? null;
                            }
                            $dataRows[] = $assoc;
                        }

                        // Normalize into expected structure where possible
                        $gradeData = [];
                        $pending = 0;
                        foreach ($dataRows as $r) {
                            // If sheet has columns 'grade' and 'count'
                            if (isset($r['grade']) && (isset($r['count']) || isset($r['value']))) {
                                $cnt = (int) ($r['count'] ?? $r['value'] ?? 0);
                                $g = strtoupper(preg_replace('/[^A-Z0-9]/','', (string)$r['grade']));
                                if ($g === '') $g = 'other';
                                $gradeData[$g] = ($gradeData[$g] ?? 0) + $cnt;
                            }
                            // If sheet has a 'status' and 'count' pair, aggregate pending
                            if (isset($r['status']) && isset($r['count'])) {
                                if (strtolower(trim($r['status'])) === 'pending') $pending += (int)$r['count'];
                            }
                            // If sheet has a direct 'pending_applications' column (single-row sheet)
                            if (isset($r['pending_applications'])) {
                                $pending += (int)$r['pending_applications'];
                            }
                        }

                        $normalized = ['gradeData' => $gradeData, 'pending_applications' => $pending, 'rows' => $dataRows];
                        $out = ['data' => $normalized, 'fetched_at' => date('c'), 'source' => 'remote-csv'];
                        @file_put_contents($this->cacheFile, json_encode($out));
                        return $out;
                    }
                }

                // If we get here the payload couldn't be interpreted
                return ['data' => [], 'fetched_at' => null, 'source' => 'invalid-payload'];
        } catch (\Exception $e) {
            // On error, try to return existing cache if any
            if (is_file($this->cacheFile)) {
                $json = file_get_contents($this->cacheFile);
                $decoded = json_decode($json, true);
                if (is_array($decoded)) return $decoded;
            }
            return ['data' => [], 'fetched_at' => null, 'source' => 'error'];
        }
    }
}
