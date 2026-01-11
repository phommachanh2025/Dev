<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkAnniversaryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $employee;
    protected $yearsOfService;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $employee, int $yearsOfService)
    {
        $this->employee = $employee;
        $this->yearsOfService = $yearsOfService;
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
            ->subject(t('Congratulations on Your Work Anniversary!'))
            ->greeting(t('Congratulations') . ' ' . $this->employee->first_name . '!')
            ->line(t('Today marks') . ' ' . $this->yearsOfService . ' ' . t('years of service with KPG.'))
            ->line(t('Your dedication and contributions have been invaluable to our organization.'))
            ->line(t('We are grateful to have you as part of our team.'))
            ->line(t('Thank you for your commitment and hard work.'))
            ->line(t('Here\'s to many more successful years together!'))
            ->line(t('Best regards, The KPG Team'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'employee_id' => $this->employee->id,
            'employee_name' => $this->employee->first_name . ' ' . $this->employee->last_name,
            'years_of_service' => $this->yearsOfService,
            'message' => $this->employee->first_name . ' ' . t('celebrates') . ' ' . $this->yearsOfService . ' ' . t('years with KPG'),
        ];
    }
}
