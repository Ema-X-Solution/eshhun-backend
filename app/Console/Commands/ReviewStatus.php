<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * One look at the store-review bypass: is it on, for whom, and is it actually
 * written in .env rather than only in a cached config.
 *
 * Reading .env as a file matters here: config('app.review_mode') is what the
 * bypass uses, but a config cache can keep an old value after someone edits
 * .env, and that is exactly the trap this prints.
 */
class ReviewStatus extends Command
{
    protected $signature = 'review:status';

    protected $description = 'Show whether the review bypass is on, which accounts it covers, and whether it is set in .env';

    public function handle()
    {
        $mode = config('app.review_mode') === true ? 'on' : 'off';

        $accounts = config('app.review_accounts', []);
        $accounts = is_array($accounts) ? array_values(array_filter($accounts)) : [];

        $this->line('review_mode: ' . $mode);
        $this->line('review_accounts: ' . (empty($accounts) ? '(none)' : implode(',', $accounts)));

        $env = $this->envKeys();
        $this->line('env: REVIEW_MODE=' . ($env['REVIEW_MODE'] ? 'present' : 'missing')
            . ' REVIEW_ACCOUNTS=' . ($env['REVIEW_ACCOUNTS'] ? 'present' : 'missing'));

        return 0;
    }

    /**
     * Which of the two keys exist in .env as written on disk.
     */
    protected function envKeys()
    {
        $found = ['REVIEW_MODE' => false, 'REVIEW_ACCOUNTS' => false];
        $path = base_path('.env');

        if (!is_readable($path)) {
            return $found;
        }

        foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $line = trim($line);

            foreach (array_keys($found) as $key) {
                if (strpos($line, $key . '=') === 0) {
                    $found[$key] = true;
                }
            }
        }

        return $found;
    }
}
