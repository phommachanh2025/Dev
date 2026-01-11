<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestApprovedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $leaveRequest;
    protected $approverName;

    /**
     * Create a new notification instance.
     */
    public function __construct(LeaveRequest $leaveRequest, string $approverName)
    {
        $this->leaveRequest = $leaveRequest;
        $this->approverName = $approverName;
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
            ->subject(t('Leave Request Approved'))
            ->greeting(t('Hello') . ' ' . $notifiable->first_name . ',')
            ->line(t('Good news! Your leave request has been approved.'))
            ->line(t('Leave Type') . ': ' . t($this->leaveRequest->leave_type))
            ->line(t('Start Date') . ': ' . $this->leaveRequest->start_date->format('d/m/Y'))
            ->line(t('End Date') . ': ' . $this->leaveRequest->end_date->format('d/m/Y'))
            ->line(t('Days') . ': ' . $this->leaveRequest->days)
            ->line(t('Approved By') . ': ' . $this->approverName)
            ->action(t('View Details'), url('/leave-requests/' . $this->leaveRequest->id))
            ->line(t('Enjoy your time off!'));
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray($notifiable): array
    {
        return [
            'leave_request_id' => $this->leaveRequest->id,
            'leave_type' => $this->leaveRequest->leave_type,
            'start_date' => $this->leaveRequest->start_date->format('Y-m-d'),
            'end_date' => $this->leaveRequest->end_date->format('Y-m-d'),
            'days' => $this->leaveRequest->days,
            'approved_by' => $this->approverName,
            'message' => t('Your leave request has been approved'),
        ];
    }
}
