<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PerformanceReviewDueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $employee;
    protected $dueDate;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $employee, string $dueDate)
    {
        $this->employee = $employee;
        $this->dueDate = $dueDate;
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
            ->subject(t('Performance Review Due'))
            ->greeting(t('Hello') . ' ' . $notifiable->first_name . ',')
            ->line(t('You have a performance review to complete.'))
            ->line(t('Employee') . ': ' . $this->employee->first_name . ' ' . $this->employee->last_name)
            ->line(t('Department') . ': ' . ($this->employee->department->name ?? t('N/A')))
            ->line(t('Position') . ': ' . ($this->employee->position ?? t('N/A')))
            ->line(t('Due Date') . ': ' . $this->dueDate)
            ->action(t('Complete Review'), url('/performance-reviews'))
            ->line(t('Please complete the review before the due date.'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'employee_id' => $this->employee->id,
            'employee_name' => $this->employee->first_name . ' ' . $this->employee->last_name,
            'due_date' => $this->dueDate,
            'message' => t('Performance review due for') . ' ' . $this->employee->first_name . ' ' . $this->employee->last_name,
        ];
    }
}
