<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserDocumentModel;
use App\Models\TrackSelectionModel;
use App\Models\PromotionApplicationModel;
use App\Models\ExternalEvaluatorModel;
use App\Models\UserKpiMetricLogModel;

class BackfillKpiLogs extends BaseCommand
{
    protected $group = 'Seeds';
    protected $name = 'backfill:kpi-logs';
    protected $description = 'Backfill KPI metric logs from real events; optionally add synthetic fill for empty months.';

    public function run(array $params)
    {
        $userId = (int) (CLI::getOption('user') ?? 0);
        $synthetic = (bool) CLI::getOption('synthetic');
        $clear = (bool) CLI::getOption('clear');

        if ($userId <= 0) {
            CLI::error('Provide --user=<id>');
            return;
        }

        $db = \Config\Database::connect();
        $table = $db->table('user_kpi_metric_logs');

        if ($clear) {
            $table->where('user_id', $userId)->delete();
            CLI::write('Cleared existing KPI logs for user ' . $userId, 'yellow');
        }

        $nowYear = (int) date('Y');
        $prevYear = $nowYear - 1;

        $buckets = [
            $prevYear => array_fill(0, 12, 0),
            $nowYear  => array_fill(0, 12, 0),
        ];

        $this->collectDocuments($buckets, $userId);
        $this->collectTrack($buckets, $userId);
        $this->collectApplication($buckets, $userId);
        $this->collectEvaluators($buckets, $userId);

        if ($synthetic) {
            $this->applySyntheticFill($buckets, $nowYear, $prevYear);
        }

        $this->persistBuckets($table, $buckets, $userId);

        CLI::write('Backfilled KPI logs for user ' . $userId . ($synthetic ? ' with synthetic fill' : ''), 'green');
    }

    private function collectDocuments(array &$buckets, int $userId): void
    {
        $model = new UserDocumentModel();
        $rows = $model->select('created_at')->where('user_id', $userId)->where('is_active', 1)->findAll();
        $this->addRowsToBuckets($buckets, $rows, 'created_at');
    }

    private function collectTrack(array &$buckets, int $userId): void
    {
        $model = new TrackSelectionModel();
        $row = $model->where('user_id', $userId)->first();
        if (!$row) return;
        $dates = [$row['applicant_date'] ?? null, $row['acknowledge_date'] ?? null, $row['updated_at'] ?? null];
        foreach ($dates as $d) {
            $this->addDateToBuckets($buckets, $d);
        }
    }

    private function collectApplication(array &$buckets, int $userId): void
    {
        $model = new PromotionApplicationModel();
        $row = $model->where('user_id', $userId)->first();
        if (!$row) return;
        if (($row['status'] ?? 'draft') !== 'draft') {
            $this->addDateToBuckets($buckets, $row['updated_at'] ?? $row['created_at'] ?? null);
        }
        if ((int)($row['passed_property_declaration'] ?? 0) === 1) {
            $this->addDateToBuckets($buckets, $row['updated_at'] ?? null);
        }
    }

    private function collectEvaluators(array &$buckets, int $userId): void
    {
        $model = new ExternalEvaluatorModel();
        $rows = $model->select('created_at')->where('user_id', $userId)->findAll();
        $this->addRowsToBuckets($buckets, $rows, 'created_at');
    }

    private function addRowsToBuckets(array &$buckets, array $rows, string $field): void
    {
        foreach ($rows as $r) {
            $this->addDateToBuckets($buckets, $r[$field] ?? null);
        }
    }

    private function addDateToBuckets(array &$buckets, $date): void
    {
        if (!$date) return;
        try {
            $t = \CodeIgniter\I18n\Time::parse($date);
            $year = (int) $t->format('Y');
            $monthIdx = (int) $t->format('n') - 1;
            if (isset($buckets[$year]) && $monthIdx >= 0 && $monthIdx < 12) {
                $buckets[$year][$monthIdx] += 1;
            }
        } catch (\Throwable $e) {
            // ignore parse errors
        }
    }

    private function applySyntheticFill(array &$buckets, int $nowYear, int $prevYear): void
    {
        foreach ($buckets as $year => &$months) {
            for ($i = 0; $i < 12; $i++) {
                // avoid future months for current year
                if ($year === $nowYear) {
                    $currentMonth = (int) date('n');
                    if ($i > $currentMonth - 1) break;
                }
                if ($months[$i] === 0) {
                    $months[$i] = 1; // minimal synthetic event
                }
            }
        }
        unset($months);
    }

    private function persistBuckets($table, array $buckets, int $userId): void
    {
        foreach ($buckets as $year => $months) {
            foreach ($months as $idx => $count) {
                if ($count <= 0) continue;
                $month = $idx + 1;
                // spread count into that month with deterministic days
                for ($k = 0; $k < $count; $k++) {
                    $day = min(28, 1 + $k);
                    $created = sprintf('%04d-%02d-%02d 10:00:00', $year, $month, $day);
                    $table->insert([
                        'user_id' => $userId,
                        'metric_key' => 'backfill',
                        'metric_value' => 1,
                        'note' => 'Backfill event',
                        'created_at' => $created,
                        'updated_at' => $created,
                    ]);
                }
            }
        }
    }
}
