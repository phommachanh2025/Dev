# 📋 Queue Workers Configuration Guide - ERP Khamphay
## ຄູ່ມືການຕັ້ງຄ່າ Queue Workers

**Version:** 1.0
**Date:** January 12, 2026
**Author:** Claude Sonnet 4.5

---

## 📖 Table of Contents

1. [Overview](#overview)
2. [Why Use Queue Workers](#why-use-queue-workers)
3. [Architecture](#architecture)
4. [Database Configuration](#database-configuration)
5. [Queue Configuration](#queue-configuration)
6. [Creating Jobs](#creating-jobs)
7. [Dispatching Jobs](#dispatching-jobs)
8. [Running Queue Workers](#running-queue-workers)
9. [Supervisor Setup (Production)](#supervisor-setup-production)
10. [Monitoring & Debugging](#monitoring--debugging)
11. [Best Practices](#best-practices)
12. [Troubleshooting](#troubleshooting)

---

## Overview

Queue workers allow the ERP system to handle time-consuming tasks in the background without blocking user requests. This improves application performance and user experience.

### What's Configured

- ✅ **Queue Configuration** (`config/queue.php`)
- ✅ **Database Driver** (Using MySQL for job storage)
- ✅ **Failed Jobs Table** (For tracking failures)
- ✅ **Job Batches Table** (For batch processing)
- ✅ **Supervisor Configuration** (For production deployment)

---

## Why Use Queue Workers

### Use Cases in ERP Khamphay

1. **Email Notifications**
   - ການສົ່ງອີເມລຍືນຍັນການລົງທະບຽນ (Registration confirmation emails)
   - ການແຈ້ງເຕືອນການອະນຸມັດ (Approval notifications)
   - ການສົ່ງລາຍງານປະຈຳເດືອນ (Monthly reports)

2. **Report Generation**
   - ການສ້າງລາຍງານເງິນເດືອນ (Payroll report generation)
   - ການສ້າງລາຍງານການເຂົ້າວຽກ (Attendance reports)
   - ການສົ່ງອອກ Excel/PDF (Excel/PDF exports)

3. **Data Processing**
   - ການນຳເຂົ້າຂໍ້ມູນຈຳນວນຫລາຍ (Bulk data imports)
   - ການຄຳນວນເງິນເດືອນ (Payroll calculations)
   - ການສຳຮອງຂໍ້ມູນ (Database backups)

4. **Notifications**
   - ການແຈ້ງເຕືອນກ່ອນຄົບກຳນົດ (Deadline reminders)
   - ການແຈ້ງເຕືອນວັນເກີດພະນັກງານ (Birthday notifications)
   - ການແຈ້ງເຕືອນສັນຍາໃກ້ຫມົດອາຍຸ (Contract expiration alerts)

### Benefits

- 🚀 **Faster Response Times** - User requests complete immediately
- 💪 **Better Reliability** - Failed jobs can be retried automatically
- 📊 **Scalability** - Handle thousands of jobs efficiently
- 🔄 **Asynchronous Processing** - Multiple jobs run simultaneously
- 📝 **Job Tracking** - Monitor job status and failures

---

## Architecture

```
┌─────────────────┐         ┌──────────────────┐
│   User Request  │────────▶│  Laravel App     │
└─────────────────┘         └──────────────────┘
                                     │
                                     │ dispatch()
                                     ▼
                            ┌──────────────────┐
                            │   Jobs Table     │
                            │   (MySQL DB)     │
                            └──────────────────┘
                                     │
                                     │ work()
                                     ▼
                            ┌──────────────────┐
                            │  Queue Worker    │
                            │  (Background)    │
                            └──────────────────┘
                                     │
                    ┌────────────────┼────────────────┐
                    ▼                ▼                ▼
              ┌──────────┐    ┌──────────┐    ┌──────────┐
              │ Send     │    │ Generate │    │ Process  │
              │ Email    │    │ Report   │    │ Data     │
              └──────────┘    └──────────┘    └──────────┘
```

---

## Database Configuration

### Tables Created

1. **`jobs`** - Stores pending jobs
   ```sql
   - id (bigint)
   - queue (varchar)
   - payload (longtext)
   - attempts (tinyint)
   - reserved_at (int)
   - available_at (int)
   - created_at (int)
   ```

2. **`failed_jobs`** - Stores failed jobs for investigation
   ```sql
   - id (bigint)
   - uuid (varchar)
   - connection (text)
   - queue (text)
   - payload (longtext)
   - exception (longtext)
   - failed_at (timestamp)
   ```

3. **`job_batches`** - For batch job processing
   ```sql
   - id (varchar)
   - name (varchar)
   - total_jobs (int)
   - pending_jobs (int)
   - failed_jobs (int)
   - failed_job_ids (longtext)
   - options (mediumtext)
   - cancelled_at (int)
   - created_at (int)
   - finished_at (int)
   ```

### Verify Tables

```bash
php artisan migrate:status
```

---

## Queue Configuration

### `.env` Settings

```env
QUEUE_CONNECTION=database
QUEUE_TABLE=jobs
QUEUE_NAME=default
QUEUE_RETRY_AFTER=90
```

### Configuration Options

| Setting | Value | Description |
|---------|-------|-------------|
| `QUEUE_CONNECTION` | `database` | Uses MySQL to store jobs |
| `QUEUE_TABLE` | `jobs` | Table name for job storage |
| `QUEUE_NAME` | `default` | Default queue name |
| `QUEUE_RETRY_AFTER` | `90` | Seconds before retrying failed job |

### Multiple Queues (Advanced)

You can use different queues for different priorities:

```env
# High priority - emails, notifications
QUEUE_HIGH=high

# Normal priority - reports
QUEUE_DEFAULT=default

# Low priority - cleanup tasks
QUEUE_LOW=low
```

---

## Creating Jobs

### Generate a Job Class

```bash
php artisan make:job SendWelcomeEmail
```

This creates: `app/Jobs/SendWelcomeEmail.php`

### Example Job: Send Welcome Email

```php
<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $user;
    public $tries = 3;        // Retry 3 times if failed
    public $timeout = 120;    // Timeout after 2 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)
            ->send(new WelcomeMail($this->user));
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        // Log error, notify admin, etc.
        \Log::error('Failed to send welcome email', [
            'user_id' => $this->user->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
```

### Example Job: Generate Monthly Report

```php
<?php

namespace App\Jobs;

use App\Models\Employee;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateMonthlyReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $month;
    public $year;
    public $tries = 2;
    public $timeout = 600; // 10 minutes for large reports

    public function __construct($month, $year)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function handle(): void
    {
        // Generate report logic here
        $employees = Employee::with(['attendances', 'leaves', 'payrolls'])
            ->get();

        // Process data, generate PDF/Excel
        // ...
    }
}
```

---

## Dispatching Jobs

### Basic Dispatch

```php
use App\Jobs\SendWelcomeEmail;
use App\Models\User;

// In your controller or service
$user = User::find(1);
SendWelcomeEmail::dispatch($user);
```

### Delayed Dispatch

```php
// Send email after 10 minutes
SendWelcomeEmail::dispatch($user)->delay(now()->addMinutes(10));
```

### Specific Queue

```php
// Dispatch to high-priority queue
SendWelcomeEmail::dispatch($user)->onQueue('high');
```

### Chain Jobs

```php
use Illuminate\Support\Facades\Bus;

Bus::chain([
    new ProcessPayroll($month),
    new GeneratePayrollReport($month),
    new SendPayrollEmails($month),
])->dispatch();
```

### Batch Jobs

```php
use Illuminate\Bus\Batch;
use Illuminate\Support\Facades\Bus;

$batch = Bus::batch([
    new SendWelcomeEmail($user1),
    new SendWelcomeEmail($user2),
    new SendWelcomeEmail($user3),
])->then(function (Batch $batch) {
    // All jobs completed successfully
})->catch(function (Batch $batch, \Throwable $e) {
    // First batch job failure detected
})->finally(function (Batch $batch) {
    // The batch has finished executing
})->dispatch();
```

---

## Running Queue Workers

### Development (Local)

Start a queue worker manually:

```bash
php artisan queue:work
```

### Options

```bash
# Work specific queue
php artisan queue:work --queue=high,default,low

# Process only 10 jobs then exit
php artisan queue:work --max-jobs=10

# Process jobs for 1 hour then exit
php artisan queue:work --max-time=3600

# Sleep 3 seconds when no jobs available
php artisan queue:work --sleep=3

# Retry failed jobs 3 times
php artisan queue:work --tries=3

# Timeout individual jobs after 90 seconds
php artisan queue:work --timeout=90
```

### Daemon Mode (Recommended)

```bash
# Run continuously in background
php artisan queue:work --daemon
```

**Important:** When running in daemon mode, you must restart the worker after code changes:

```bash
php artisan queue:restart
```

---

## Supervisor Setup (Production)

Supervisor keeps queue workers running 24/7 and automatically restarts them if they crash.

### 1. Install Supervisor (Ubuntu/Debian)

```bash
sudo apt-get install supervisor
```

### 2. Copy Configuration

```bash
sudo cp supervisor-queue-worker.conf /etc/supervisor/conf.d/erp-kpg-worker.conf
```

### 3. Edit Configuration

Edit `/etc/supervisor/conf.d/erp-kpg-worker.conf`:

```ini
[program:erp-kpg-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/erp-kpg/artisan queue:work database --sleep=3 --tries=3 --max-time=3600 --timeout=90
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/erp-kpg/storage/logs/worker.log
stopwaitsecs=3600
```

**Configuration Explained:**

- `process_name` - Unique name for each process
- `command` - Full command to run queue worker
- `autostart=true` - Start automatically on boot
- `autorestart=true` - Restart if crashes
- `user=www-data` - Run as web server user
- `numprocs=2` - Run 2 worker processes
- `stdout_logfile` - Log file location
- `stopwaitsecs=3600` - Wait 1 hour before killing job

### 4. Update Supervisor

```bash
# Reload configuration
sudo supervisorctl reread
sudo supervisorctl update

# Start workers
sudo supervisorctl start erp-kpg-worker:*
```

### 5. Verify Workers Running

```bash
sudo supervisorctl status erp-kpg-worker:*
```

Expected output:
```
erp-kpg-worker:erp-kpg-worker_00   RUNNING   pid 12345, uptime 0:01:23
erp-kpg-worker:erp-kpg-worker_01   RUNNING   pid 12346, uptime 0:01:23
```

### 6. Supervisor Commands

```bash
# Check status
sudo supervisorctl status

# Stop all workers
sudo supervisorctl stop erp-kpg-worker:*

# Start all workers
sudo supervisorctl start erp-kpg-worker:*

# Restart all workers
sudo supervisorctl restart erp-kpg-worker:*

# Restart after code deployment
php artisan queue:restart
```

---

## Monitoring & Debugging

### Check Pending Jobs

```bash
# Count jobs in queue
php artisan queue:monitor database
```

```sql
-- Or query directly
SELECT COUNT(*) FROM jobs WHERE queue = 'default';
```

### View Failed Jobs

```bash
# List all failed jobs
php artisan queue:failed
```

Output:
```
+------+-------+-------+------------+---------------+
| ID   | Queue | Class | Failed At  | Error         |
+------+-------+-------+------------+---------------+
| 1    | high  | Send  | 2 hours ago| SMTP error   |
+------+-------+-------+------------+---------------+
```

### Retry Failed Jobs

```bash
# Retry specific job
php artisan queue:retry 1

# Retry all failed jobs
php artisan queue:retry all

# Retry jobs from last hour
php artisan queue:retry --range=1-100
```

### Forget Failed Jobs

```bash
# Delete specific failed job
php artisan queue:forget 1

# Delete all failed jobs
php artisan queue:flush
```

### Real-time Monitoring

```bash
# Watch queue in real-time
watch -n 1 'echo "Pending: $(mysql -u root -p hrm_laos -e \"SELECT COUNT(*) FROM jobs\" -N)" && echo "Failed: $(mysql -u root -p hrm_laos -e \"SELECT COUNT(*) FROM failed_jobs\" -N)"'
```

### Check Worker Logs

```bash
# View worker output
tail -f storage/logs/worker.log

# View Laravel logs
tail -f storage/logs/laravel.log
```

---

## Best Practices

### 1. Job Design

✅ **DO:**
- Keep jobs small and focused
- Make jobs idempotent (safe to run multiple times)
- Use type hints for better error detection
- Implement `failed()` method for cleanup

❌ **DON'T:**
- Don't pass entire Eloquent collections (serialize IDs instead)
- Don't perform multiple unrelated tasks in one job
- Don't use closures for queued jobs (use job classes)

### 2. Error Handling

```php
public function handle(): void
{
    try {
        // Job logic
    } catch (\Exception $e) {
        // Log error
        \Log::error('Job failed', [
            'job' => static::class,
            'error' => $e->getMessage(),
        ]);

        // Re-throw to mark job as failed
        throw $e;
    }
}
```

### 3. Retry Strategy

```php
// Exponential backoff
public $backoff = [60, 120, 300]; // Retry after 1min, 2min, 5min

// Or calculate dynamically
public function backoff(): int
{
    return $this->attempts() * 60; // 1min, 2min, 3min...
}
```

### 4. Rate Limiting

```php
use Illuminate\Support\Facades\Redis;

public function handle(): void
{
    Redis::throttle('key')
        ->allow(10)           // 10 jobs
        ->every(60)           // per 60 seconds
        ->then(function () {
            // Job logic
        }, function () {
            // Release job back to queue
            return $this->release(10);
        });
}
```

### 5. Memory Management

```php
// Clear model cache periodically
Employee::chunk(100, function ($employees) {
    foreach ($employees as $employee) {
        // Process employee
    }
    unset($employees); // Free memory
});
```

---

## Troubleshooting

### Problem: Jobs Not Processing

**Symptoms:** Jobs stay in `jobs` table but never execute

**Solutions:**

1. Check if queue worker is running:
   ```bash
   ps aux | grep "queue:work"
   ```

2. Check queue connection in `.env`:
   ```env
   QUEUE_CONNECTION=database  # Not 'sync'
   ```

3. Start queue worker:
   ```bash
   php artisan queue:work
   ```

### Problem: Jobs Fail Immediately

**Symptoms:** Jobs move to `failed_jobs` table instantly

**Solutions:**

1. Check error in `failed_jobs.exception` column:
   ```sql
   SELECT exception FROM failed_jobs ORDER BY failed_at DESC LIMIT 1;
   ```

2. Common causes:
   - Missing required parameters
   - Database connection issues
   - Class not found (autoload issue)
   - Timeout too short

3. Fix and retry:
   ```bash
   php artisan queue:retry all
   ```

### Problem: Worker Stops After Code Changes

**Symptoms:** Worker processes old code after deployment

**Solutions:**

1. Restart workers after deployment:
   ```bash
   php artisan queue:restart
   ```

2. Or using Supervisor:
   ```bash
   sudo supervisorctl restart erp-kpg-worker:*
   ```

### Problem: Out of Memory

**Symptoms:** Worker crashes with "Allowed memory size exhausted"

**Solutions:**

1. Process jobs in chunks:
   ```php
   Employee::chunk(100, function ($employees) {
       // Process 100 at a time
   });
   ```

2. Set memory limit:
   ```bash
   php artisan queue:work --memory=512  # 512MB limit
   ```

3. Restart worker periodically:
   ```bash
   php artisan queue:work --max-jobs=100  # Restart after 100 jobs
   ```

### Problem: Supervisor Won't Start

**Symptoms:** `supervisorctl status` shows FATAL state

**Solutions:**

1. Check configuration syntax:
   ```bash
   sudo supervisorctl reread
   ```

2. Check file permissions:
   ```bash
   sudo chown -R www-data:www-data /var/www/erp-kpg/storage
   ```

3. Check log file path exists:
   ```bash
   sudo mkdir -p /var/www/erp-kpg/storage/logs
   sudo touch /var/www/erp-kpg/storage/logs/worker.log
   ```

4. View supervisor logs:
   ```bash
   sudo tail -f /var/log/supervisor/supervisord.log
   ```

---

## Example Use Cases for ERP Khamphay

### 1. Send Leave Request Approval Email

```php
// app/Jobs/SendLeaveApprovalEmail.php
class SendLeaveApprovalEmail implements ShouldQueue
{
    public function __construct(
        public LeaveRequest $leaveRequest,
        public bool $approved
    ) {}

    public function handle(): void
    {
        $employee = $this->leaveRequest->employee;

        Mail::to($employee->email)
            ->send(new LeaveApprovalMail(
                $this->leaveRequest,
                $this->approved
            ));
    }
}

// Dispatch in LeaveRequestController
public function approve(LeaveRequest $leaveRequest)
{
    $leaveRequest->update(['status' => 'approved']);

    SendLeaveApprovalEmail::dispatch($leaveRequest, true);

    return redirect()->back()->with('success', 'Leave request approved');
}
```

### 2. Generate Payroll Report

```php
// app/Jobs/GeneratePayrollReport.php
class GeneratePayrollReport implements ShouldQueue
{
    public $timeout = 600; // 10 minutes

    public function __construct(
        public int $month,
        public int $year
    ) {}

    public function handle(): void
    {
        $payrolls = Payroll::whereMonth('pay_date', $this->month)
            ->whereYear('pay_date', $this->year)
            ->with(['employee.department'])
            ->get();

        $pdf = PDF::loadView('reports.payroll', [
            'payrolls' => $payrolls,
            'month' => $this->month,
            'year' => $this->year,
        ]);

        $filename = "payroll-{$this->year}-{$this->month}.pdf";
        Storage::put("reports/{$filename}", $pdf->output());

        // Notify admin
        Mail::to('hr@kpg.com')->send(
            new PayrollReportGenerated($filename)
        );
    }
}

// Dispatch
GeneratePayrollReport::dispatch($month, $year);
```

### 3. Bulk Import Employees

```php
// app/Jobs/ImportEmployees.php
class ImportEmployees implements ShouldQueue
{
    public function __construct(
        public string $filePath
    ) {}

    public function handle(): void
    {
        Excel::import(new EmployeesImport, $this->filePath);

        // Clean up temp file
        Storage::delete($this->filePath);
    }
}

// Controller
public function import(Request $request)
{
    $path = $request->file('file')->store('imports');

    ImportEmployees::dispatch($path);

    return redirect()->back()
        ->with('success', 'Import started. You will be notified when complete.');
}
```

---

## Security Considerations

### 1. Job Authorization

Always verify permissions in job handle method:

```php
public function handle(): void
{
    // Verify employee still has permission
    if (!$this->user->hasPermission('view-reports')) {
        throw new \Exception('User no longer authorized');
    }

    // Continue with job
}
```

### 2. Sensitive Data

Avoid storing sensitive data in job payload:

```php
// ❌ BAD: Stores password in jobs table
new ProcessUser($user->password);

// ✅ GOOD: Only store ID, fetch fresh data
new ProcessUser($user->id);
```

### 3. Rate Limiting

Prevent abuse with rate limiting:

```php
Redis::throttle('send-emails')
    ->allow(100)
    ->every(60)
    ->then(/* ... */);
```

---

## Next Steps

1. ✅ Queue system configured
2. ⏳ Create job classes for common tasks
3. ⏳ Deploy Supervisor in production
4. ⏳ Set up monitoring/alerting
5. ⏳ Create scheduled jobs (cron)

---

## Additional Resources

- [Laravel Queue Documentation](https://laravel.com/docs/11.x/queues)
- [Supervisor Documentation](http://supervisord.org/configuration.html)
- [Laravel Horizon](https://laravel.com/docs/11.x/horizon) - Advanced queue monitoring

---

## Support

If you encounter issues with queue workers:

1. Check logs: `storage/logs/worker.log`
2. Review failed jobs: `php artisan queue:failed`
3. Check database: `SELECT * FROM jobs LIMIT 10`
4. Test manually: `php artisan queue:work --once`

---

**Document Version:** 1.0
**Last Updated:** January 12, 2026
**Maintained By:** ERP Khamphay Development Team

🤖 *Generated with [Claude Code](https://claude.com/claude-code)*
