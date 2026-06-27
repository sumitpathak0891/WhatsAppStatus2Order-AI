<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SystemInfoController extends Controller
{
    public function index(): View
    {
        $info = [
            'laravel_version' => app()->version(),
            'php_version'     => PHP_VERSION,
            'mysql_version'   => $this->getMysqlVersion(),
            'app_env'         => config('app.env'),
            'app_debug'       => config('app.debug'),
            'timezone'        => config('app.timezone'),
            'storage_usage'   => $this->getStorageUsage(),
            'queue_driver'    => config('queue.default'),
            'cache_driver'    => config('cache.default'),
            'session_driver'  => config('session.driver'),
            'mail_driver'     => config('mail.default'),
            'disk_free'       => $this->getDiskFree(),
        ];

        return view('settings.system', compact('info'));
    }

    private function getMysqlVersion(): string
    {
        try {
            return DB::select('SELECT VERSION() as version')[0]->version ?? 'Unknown';
        } catch (\Exception) {
            return 'Unknown';
        }
    }

    private function getStorageUsage(): string
    {
        $bytes = 0;
        $path  = storage_path('app/public');

        if (is_dir($path)) {
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $file) {
                $bytes += $file->getSize();
            }
        }

        return $this->formatBytes($bytes);
    }

    private function getDiskFree(): string
    {
        $free = disk_free_space(storage_path());
        return $this->formatBytes($free);
    }

    private function formatBytes(float|int $bytes): string
    {
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 2) . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 2) . ' KB';
        return $bytes . ' B';
    }
}
