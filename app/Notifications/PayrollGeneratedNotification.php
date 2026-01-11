<?php

namespace App\Notifications;

use App\Models\Payroll;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayrollGeneratedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $payroll;

    /**
     * Create a new notification instance.
     */
    public function __construct(Payroll $payroll)
    {
        $this->payroll = $payroll;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject(t('Payroll Generated for') . ' ' . $this->payroll->month . '/' . $this->payroll->year)
            ->greeting(t('Hello') . ' ' . $notifiable->first_name . ',')
            ->line(t('Your payroll for the period has been generated.'))
            ->line(t('Month/Year') . ': ' . $this->payroll->month . '/' . $this->payroll->year)
            ->line(t('Basic Salary') . ': ' . number_format($this->payroll->basic_salary, 0, ',', '.') . ' ' . t('LAK'))
            ->line(t('Allowances') . ': ' . number_format($this->payroll->allowances, 0, ',', '.') . ' ' . t('LAK'))
            ->line(t('Deductions') . ': ' . number_format($this->payroll->deductions, 0, ',', '.') . ' ' . t('LAK'))
            ->line(t('Net Salary') . ': ' . number_format($this->payroll->net_salary, 0, ',', '.') . ' ' . t('LAK'))
            ->action(t('View Payslip'), url('/payroll/' . $this->payroll->id))
            ->line(t('Thank you for your hard work!'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'payroll_id' => $this->payroll->id,
            'month' => $this->payroll->month,
            'year' => $this->payroll->year,
            'net_salary' => $this->payroll->net_salary,
            'message' => t('Payroll generated for') . ' ' . $this->payroll->month . '/' . $this->payroll->year,
        ];
    }
}
