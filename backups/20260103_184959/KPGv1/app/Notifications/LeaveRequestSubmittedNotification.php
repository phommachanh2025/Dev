<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $leaveRequest;

    /**
     * Create a new notification instance.
     */
    public function __construct(LeaveRequest $leaveRequest)
    {
        $this->leaveRequest = $leaveRequest;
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
            ->subject(t('Leave Request Submitted'))
            ->greeting(t('Hello') . ' ' . $notifiable->first_name . ',')
            ->line(t('A new leave request has been submitted and requires your approval.'))
            ->line(t('Employee') . ': ' . $this->leaveRequest->employee->first_name . ' ' . $this->leaveRequest->employee->last_name)
            ->line(t('Leave Type') . ': ' . t($this->leaveRequest->leave_type))
            ->line(t('Start Date') . ': ' . $this->leaveRequest->start_date->format('d/m/Y'))
            ->line(t('End Date') . ': ' . $this->leaveRequest->end_date->format('d/m/Y'))
            ->line(t('Days') . ': ' . $this->leaveRequest->days)
            ->line(t('Reason') . ': ' . $this->leaveRequest->reason)
            ->action(t('Review Request'), url('/leave-requests/' . $this->leaveRequest->id))
            ->line(t('Thank you for your attention to this matter.'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'employee_name' => $this->leaveRequest->employee->first_name . ' ' . $this->leaveRequest->employee->last_name,
            'leave_type' => $this->leaveRequest->leave_type,
            'start_date' => $this->leaveRequest->start_date->format('Y-m-d'),
            'end_date' => $this->leaveRequest->end_date->format('Y-m-d'),
            'days' => $this->leaveRequest->days,
            'message' => t('New leave request from') . ' ' . $this->leaveRequest->employee->first_name . ' ' . $this->leaveRequest->employee->last_name,
        ];
    }
}
