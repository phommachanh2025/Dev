<?php

namespace App\Notifications;

use App\Models\LeaveRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LeaveRequestRejectedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $leaveRequest;
    protected $rejectorName;
    protected $rejectionReason;

    /**
     * Create a new notification instance.
     */
    public function __construct(LeaveRequest $leaveRequest, string $rejectorName, ?string $rejectionReason = null)
    {
        $this->leaveRequest = $leaveRequest;
        $this->rejectorName = $rejectorName;
        $this->rejectionReason = $rejectionReason;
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
        $message = (new MailMessage)
            ->subject(t('Leave Request Rejected'))
            ->greeting(t('Hello') . ' ' . $notifiable->first_name . ',')
            ->line(t('Your leave request has been rejected.'))
            ->line(t('Leave Type') . ': ' . t($this->leaveRequest->leave_type))
            ->line(t('Start Date') . ': ' . $this->leaveRequest->start_date->format('d/m/Y'))
            ->line(t('End Date') . ': ' . $this->leaveRequest->end_date->format('d/m/Y'))
            ->line(t('Days') . ': ' . $this->leaveRequest->days)
            ->line(t('Rejected By') . ': ' . $this->rejectorName);

        if ($this->rejectionReason) {
            $message->line(t('Rejection Reason') . ': ' . $this->rejectionReason);
        }

        return $message
            ->action(t('View Details'), url('/leave-requests/' . $this->leaveRequest->id))
            ->line(t('If you have questions, please contact your manager.'));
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
            'rejected_by' => $this->rejectorName,
            'rejection_reason' => $this->rejectionReason,
            'message' => t('Your leave request has been rejected'),
        ];
    }
}
