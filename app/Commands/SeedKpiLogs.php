<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\UserKpiMetricLogModel;

class SeedKpiLogs extends BaseCommand
{
    protected $group = 'Seeds';
    protected $name = 'seed:kpi-logs';
    protected $description = 'Insert sample KPI metric log events for a user across months (current and previous year).';

    public function run(array $params)
    {
        $userId = (int) (CLI::getOption('user') ?? 0);
        $curCount = (int) (CLI::getOption('current') ?? 12);
        $prevCount = (int) (CLI::getOption('prev') ?? 8);
        $doClear = (bool) CLI::getOption('clear');

        if ($userId <= 0) {
            CLI::error('Provide --user=<id>');
            return;
        }

        $keys = ['publication','research','citation','hindex','supervision','teaching','consultation','cpd','lnpt'];
        $db = \Config\Database::connect();
        $table = $db->table('user_kpi_metric_logs');

        if ($doClear) {
            $table->where('user_id', $userId)->delete();
            CLI::write('Cleared existing KPI logs for user ' . $userId, 'yellow');
        }

        $nowYear = (int) date('Y');
        $prevYear = $nowYear - 1;

        $this->seedYear($table, $userId, $keys, $nowYear, $curCount);
        $this->seedYear($table, $userId, $keys, $prevYear, $prevCount);

        CLI::write('Seeded KPI logs for user ' . $userId . ' (current=' . $curCount . ', prev=' . $prevCount . ')', 'green');
    }

    private function seedYear($table, int $userId, array $keys, int $year, int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $month = rand(1, 12);
            $day = rand(1, 28);
            $created = sprintf('%04d-%02d-%02d %02d:%02d:%02d', $year, $month, $day, rand(8, 20), rand(0, 59), rand(0, 59));
            $key = $keys[array_rand($keys)];
            $value = rand(0, 5);
            $note = 'Auto-seeded ' . $key . ' achievement';

            $table->insert([
                'user_id'    => $userId,
                'metric_key' => $key,
                'metric_value' => $value,
                'note'       => $note,
                'created_at' => $created,
                'updated_at' => $created,
            ]);
        }
    }
}
