<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;
use Exception;

class BackupService
{
    private static $backupDir = 'backups';

    /**
     * Create a database backup with encryption
     *
     * @param string|null $description
     * @return array
     */
    public static function createBackup($description = null)
    {
        try {
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$timestamp}.sql";
            $encryptedFilename = "backup_{$timestamp}.sql.enc";

            // Store backups outside web root for security
            $backupPath = storage_path('app/private/backups');

            // Create backups directory if not exists with secure permissions
            if (!is_dir($backupPath)) {
                mkdir($backupPath, 0700, true);
            }

            $filepath = $backupPath . '/' . $filename;
            $encryptedPath = $backupPath . '/' . $encryptedFilename;

            // Get current database connection
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");

            // Create backup based on database driver
            if ($driver === 'mysql') {
                $result = self::createMySQLBackup($filepath, $connection);
            } elseif ($driver === 'pgsql') {
                $result = self::createPostgreSQLBackup($filepath, $connection);
            } else {
                throw new Exception("Unsupported database driver: {$driver}");
            }

            if (!$result || !file_exists($filepath)) {
                throw new Exception('Backup file creation failed');
            }

            // Encrypt the backup file
            $encrypted = self::encryptBackupFile($filepath, $encryptedPath);

            // Delete unencrypted file for security
            if ($encrypted && file_exists($filepath)) {
                unlink($filepath);
            }

            $finalPath = $encrypted ? $encryptedPath : $filepath;
            $finalFilename = $encrypted ? $encryptedFilename : $filename;

            Log::info('Database backup created successfully', [
                'filename' => $finalFilename,
                'size' => filesize($finalPath),
                'encrypted' => $encrypted
            ]);

            return [
                'success' => true,
                'filename' => $finalFilename,
                'path' => $finalPath,
                'size' => filesize($finalPath),
                'timestamp' => $timestamp,
                'description' => $description,
                'encrypted' => $encrypted,
                'created_at' => now()
            ];

        } catch (Exception $e) {
            Log::error('Backup creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => 'Backup creation failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create MySQL backup using Process facade (secure)
     *
     * @param string $filepath
     * @param string $connection
     * @return bool
     */
    private static function createMySQLBackup($filepath, $connection)
    {
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");
        $host = config("database.connections.{$connection}.host");
        $port = config("database.connections.{$connection}.port", 3306);

        // Use Laravel Process with environment variables (secure)
        $result = Process::env([
            'MYSQL_PWD' => $password
        ])->run([
            'mysqldump',
            '-h', $host,
            '-P', (string)$port,
            '-u', $username,
            '--single-transaction',
            '--quick',
            '--lock-tables=false',
            $database
        ], function (string $type, string $output) use ($filepath) {
            if ($type === 'out') {
                file_put_contents($filepath, $output, FILE_APPEND);
            }
        });

        return $result->successful();
    }

    /**
     * Create PostgreSQL backup using Process facade (secure)
     *
     * @param string $filepath
     * @param string $connection
     * @return bool
     */
    private static function createPostgreSQLBackup($filepath, $connection)
    {
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");
        $host = config("database.connections.{$connection}.host");
        $port = config("database.connections.{$connection}.port", 5432);

        // Use Laravel Process with environment variables (secure)
        $result = Process::env([
            'PGPASSWORD' => $password
        ])->run([
            'pg_dump',
            '-h', $host,
            '-p', (string)$port,
            '-U', $username,
            '-F', 'c',
            '-f', $filepath,
            $database
        ]);

        return $result->successful();
    }

    /**
     * Encrypt backup file using OpenSSL
     *
     * @param string $sourcePath
     * @param string $destinationPath
     * @return bool
     */
    private static function encryptBackupFile($sourcePath, $destinationPath)
    {
        try {
            // Get encryption key from config or generate one
            $encryptionKey = config('app.backup_encryption_key', config('app.key'));

            if (empty($encryptionKey)) {
                Log::warning('No encryption key available, skipping encryption');
                return false;
            }

            // Read the file content
            $data = file_get_contents($sourcePath);

            // Generate IV
            $iv = random_bytes(16);

            // Encrypt the data
            $encryptedData = openssl_encrypt(
                $data,
                'AES-256-CBC',
                $encryptionKey,
                0,
                $iv
            );

            if ($encryptedData === false) {
                return false;
            }

            // Prepend IV to encrypted data
            $finalData = $iv . $encryptedData;

            // Write encrypted file
            file_put_contents($destinationPath, $finalData);

            return true;

        } catch (Exception $e) {
            Log::error('Backup encryption failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Restore database from backup
     *
     * @param string $filename
     * @return array
     */
    public static function restoreBackup($filename)
    {
        try {
            $backupPath = storage_path('app/private/backups');
            $filepath = $backupPath . '/' . $filename;

            if (!file_exists($filepath)) {
                throw new Exception('Backup file not found');
            }

            // Check if file is encrypted
            $isEncrypted = str_ends_with($filename, '.enc');
            $tempPath = null;

            if ($isEncrypted) {
                // Decrypt to temporary file
                $tempPath = $backupPath . '/temp_restore_' . time() . '.sql';
                $decrypted = self::decryptBackupFile($filepath, $tempPath);

                if (!$decrypted) {
                    throw new Exception('Failed to decrypt backup file');
                }

                $filepath = $tempPath;
            }

            // Get current database connection
            $connection = config('database.default');
            $driver = config("database.connections.{$connection}.driver");

            // Restore based on database driver
            if ($driver === 'mysql') {
                $result = self::restoreMySQLBackup($filepath, $connection);
            } elseif ($driver === 'pgsql') {
                $result = self::restorePostgreSQLBackup($filepath, $connection);
            } else {
                throw new Exception("Unsupported database driver: {$driver}");
            }

            // Clean up temporary file
            if ($tempPath && file_exists($tempPath)) {
                unlink($tempPath);
            }

            if ($result) {
                Log::info('Database restored successfully', ['filename' => $filename]);

                return [
                    'success' => true,
                    'message' => 'Database restored successfully',
                    'timestamp' => now()
                ];
            }

            throw new Exception('Restore operation failed');

        } catch (Exception $e) {
            Log::error('Restore failed', [
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Restore failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Restore MySQL backup using Process facade (secure)
     *
     * @param string $filepath
     * @param string $connection
     * @return bool
     */
    private static function restoreMySQLBackup($filepath, $connection)
    {
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");
        $host = config("database.connections.{$connection}.host");
        $port = config("database.connections.{$connection}.port", 3306);

        // Read SQL file content
        $sqlContent = file_get_contents($filepath);

        // Use Laravel Process with environment variables (secure)
        $result = Process::env([
            'MYSQL_PWD' => $password
        ])->input($sqlContent)->run([
            'mysql',
            '-h', $host,
            '-P', (string)$port,
            '-u', $username,
            $database
        ]);

        return $result->successful();
    }

    /**
     * Restore PostgreSQL backup using Process facade (secure)
     *
     * @param string $filepath
     * @param string $connection
     * @return bool
     */
    private static function restorePostgreSQLBackup($filepath, $connection)
    {
        $database = config("database.connections.{$connection}.database");
        $username = config("database.connections.{$connection}.username");
        $password = config("database.connections.{$connection}.password");
        $host = config("database.connections.{$connection}.host");
        $port = config("database.connections.{$connection}.port", 5432);

        // Use Laravel Process with environment variables (secure)
        $result = Process::env([
            'PGPASSWORD' => $password
        ])->run([
            'pg_restore',
            '-h', $host,
            '-p', (string)$port,
            '-U', $username,
            '-d', $database,
            '-c',
            $filepath
        ]);

        return $result->successful();
    }

    /**
     * Decrypt backup file using OpenSSL
     *
     * @param string $sourcePath
     * @param string $destinationPath
     * @return bool
     */
    private static function decryptBackupFile($sourcePath, $destinationPath)
    {
        try {
            $encryptionKey = config('app.backup_encryption_key', config('app.key'));

            if (empty($encryptionKey)) {
                Log::error('No encryption key available for decryption');
                return false;
            }

            // Read encrypted file
            $encryptedData = file_get_contents($sourcePath);

            // Extract IV (first 16 bytes)
            $iv = substr($encryptedData, 0, 16);
            $data = substr($encryptedData, 16);

            // Decrypt the data
            $decryptedData = openssl_decrypt(
                $data,
                'AES-256-CBC',
                $encryptionKey,
                0,
                $iv
            );

            if ($decryptedData === false) {
                return false;
            }

            // Write decrypted file
            file_put_contents($destinationPath, $decryptedData);

            return true;

        } catch (Exception $e) {
            Log::error('Backup decryption failed', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * List all available backups
     *
     * @return array
     */
    public static function listBackups()
    {
        try {
            $backupPath = storage_path('app/private/backups');

            if (!is_dir($backupPath)) {
                return [];
            }

            $backups = [];
            $files = scandir($backupPath, SCANDIR_SORT_DESCENDING);

            foreach ($files as $file) {
                if (str_starts_with($file, 'backup_') &&
                    (str_contains($file, '.sql') || str_ends_with($file, '.enc'))) {
                    $filepath = $backupPath . '/' . $file;
                    $backups[] = [
                        'filename' => $file,
                        'size' => filesize($filepath),
                        'size_readable' => self::formatBytes(filesize($filepath)),
                        'encrypted' => str_ends_with($file, '.enc'),
                        'created_at' => filemtime($filepath),
                        'created_at_readable' => date('Y-m-d H:i:s', filemtime($filepath))
                    ];
                }
            }

            return $backups;

        } catch (Exception $e) {
            Log::error('Failed to list backups', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Delete a backup file
     *
     * @param string $filename
     * @return array
     */
    public static function deleteBackup($filename)
    {
        try {
            // Validate filename to prevent directory traversal
            if (str_contains($filename, '..') || str_contains($filename, '/')) {
                throw new Exception('Invalid filename');
            }

            $backupPath = storage_path('app/private/backups');
            $filepath = $backupPath . '/' . $filename;

            if (!file_exists($filepath)) {
                throw new Exception('Backup file not found');
            }

            if (unlink($filepath)) {
                Log::info('Backup deleted', ['filename' => $filename]);

                return [
                    'success' => true,
                    'message' => 'Backup deleted successfully'
                ];
            }

            throw new Exception('Failed to delete file');

        } catch (Exception $e) {
            Log::error('Failed to delete backup', [
                'filename' => $filename,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Failed to delete backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Schedule automatic backups (called from Laravel scheduler)
     *
     * @return array
     */
    public static function scheduleAutomaticBackups()
    {
        $description = 'Automatic daily backup - ' . now()->format('Y-m-d');
        $result = self::createBackup($description);

        // Auto-cleanup old backups (keep last 30 days)
        if ($result['success']) {
            self::cleanupOldBackups(30);
        }

        return $result;
    }

    /**
     * Cleanup old backup files
     *
     * @param int $daysToKeep
     * @return int Number of deleted files
     */
    public static function cleanupOldBackups($daysToKeep = 30)
    {
        try {
            $backupPath = storage_path('app/private/backups');

            if (!is_dir($backupPath)) {
                return 0;
            }

            $cutoffTime = now()->subDays($daysToKeep)->timestamp;
            $deletedCount = 0;
            $files = scandir($backupPath);

            foreach ($files as $file) {
                if (str_starts_with($file, 'backup_')) {
                    $filepath = $backupPath . '/' . $file;

                    if (filemtime($filepath) < $cutoffTime) {
                        if (unlink($filepath)) {
                            $deletedCount++;
                            Log::info('Old backup deleted', [
                                'filename' => $file,
                                'age_days' => now()->diffInDays(filemtime($filepath))
                            ]);
                        }
                    }
                }
            }

            return $deletedCount;

        } catch (Exception $e) {
            Log::error('Backup cleanup failed', ['error' => $e->getMessage()]);
            return 0;
        }
    }

    /**
     * Format bytes to human readable format
     *
     * @param int $bytes
     * @param int $precision
     * @return string
     */
    private static function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
