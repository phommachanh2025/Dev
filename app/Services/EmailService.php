<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use App\Models\User;

class EmailService
{
    public static function sendApplicationConfirmation($candidate, $jobPosting)
    {
        Mail::send('emails.application-confirmation', [
            'candidate' => $candidate,
            'jobPosting' => $jobPosting
        ], function ($message) use ($candidate) {
            $message->to($candidate->email)
                    ->subject('Application Received');
        });
    }

    public static function sendInterviewScheduled($jobApplication, $interviewDate)
    {
        Mail::send('emails.interview-scheduled', [
            'candidate' => $jobApplication->candidate,
            'jobPosting' => $jobApplication->jobPosting,
            'interviewDate' => $interviewDate
        ], function ($message) use ($jobApplication) {
            $message->to($jobApplication->candidate->email)
                    ->subject('Interview Scheduled');
        });
    }

    public static function sendOfferLetter($candidate, $jobPosting, $salary)
    {
        Mail::send('emails.offer-letter', [
            'candidate' => $candidate,
            'jobPosting' => $jobPosting,
            'salary' => $salary
        ], function ($message) use ($candidate) {
            $message->to($candidate->email)
                    ->subject('Job Offer');
        });
    }

    public static function sendRejection($candidate, $jobPosting)
    {
        Mail::send('emails.rejection', [
            'candidate' => $candidate,
            'jobPosting' => $jobPosting
        ], function ($message) use ($candidate) {
            $message->to($candidate->email)
                    ->subject('Application Status Update');
        });
    }

    public static function notifyHrTeam($subject, $data, $templatePath)
    {
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Mail::send($templatePath, $data, function ($message) use ($admin, $subject) {
                $message->to($admin->email)
                        ->subject($subject);
            });
        }
    }
}
