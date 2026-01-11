<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmployeeBirthdayNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $employee;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $employee)
    {
        $this->employee = $employee;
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
            ->subject(t('Happy Birthday!'))
            ->greeting(t('Happy Birthday') . ' ' . $this->employee->first_name . '!')
            ->line(t('The entire team at KPG wishes you a wonderful birthday!'))
            ->line(t('We appreciate all your hard work and dedication.'))
            ->line(t('May this year bring you success, happiness, and prosperity.'))
            ->line(t('Best wishes from the KPG Family!'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'employee_id' => $this->employee->id,
            'employee_name' => $this->employee->first_name . ' ' . $this->employee->last_name,
            'message' => t('Happy Birthday') . ' ' . $this->employee->first_name . '!',
        ];
    }
}
