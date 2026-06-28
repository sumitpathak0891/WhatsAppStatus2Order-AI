<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Migrates uploaded files from the old location (storage/app/public/)
 * to the new location (public/storage/).
 *
 * Run once after deploying the symlink-free upload solution:
 *   php artisan images:migrate
 *
 * Safe to run multiple times — existing files are skipped.
 */
class MigrateImages extends Command
{
    protected $signature   = 'images:migrate
                                {--dry-run : Show what would be copied without making changes}
                                {--force   : Overwrite files that already exist in the destination}';

    protected $description = 'Migrate uploaded files from storage/app/public/ to public/storage/';

    public function handle(): int
    {
        $source      = storage_path('app/public');
        $destination = public_path('storage');
        $dryRun      = $this->option('dry-run');
        $force       = $this->option('force');

        if (!is_dir($source)) {
            $this->warn("Source directory does not exist: {$source}");
            $this->info('Nothing to migrate.');
            return self::SUCCESS;
        }

        // Ensure destination root exists
        if (!is_dir($destination)) {
            if (!$dryRun) {
                mkdir($destination, 0755, true);
            }
            $this->line("<fg=cyan>Created:</> {$destination}");
        }

        $this->info($dryRun ? '[DRY RUN] Scanning files...' : 'Migrating files...');
        $this->newLine();

        $copied  = 0;
        $skipped = 0;
        $failed  = 0;

        $files = File::allFiles($source);

        if (empty($files)) {
            $this->info('No files found in source directory.');
            return self::SUCCESS;
        }

        $bar = $this->output->createProgressBar(count($files));
        $bar->start();

        foreach ($files as $file) {
            $relativePath = $file->getRelativePathname();
            $destPath     = $destination . DIRECTORY_SEPARATOR . $relativePath;
            $destDir      = dirname($destPath);

            // Skip if already migrated (unless --force)
            if (file_exists($destPath) && !$force) {
                $skipped++;
                $bar->advance();
                continue;
            }

            if (!$dryRun) {
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0755, true);
                }

                if (!copy($file->getRealPath(), $destPath)) {
                    $this->newLine();
                    $this->error("Failed to copy: {$relativePath}");
                    $failed++;
                    $bar->advance();
                    continue;
                }
            }

            $copied++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total files found',    count($files)],
                [$dryRun ? 'Would copy' : 'Copied',  $copied],
                ['Skipped (already exist)', $skipped],
                ['Failed',               $failed],
            ]
        );

        if ($failed > 0) {
            $this->error("Migration completed with {$failed} error(s). Check permissions on {$destination}.");
            return self::FAILURE;
        }

        if ($dryRun) {
            $this->info("Dry run complete. Run without --dry-run to perform the migration.");
        } else {
            $this->info("Migration complete! Files are now served directly from public/storage/.");
            $this->line("<fg=cyan>Tip:</> You can safely keep the originals in storage/app/public/ as a backup,");
            $this->line("      or delete them to free disk space once you've verified everything works.");
        }

        return self::SUCCESS;
    }
}
