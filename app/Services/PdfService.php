<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public static function generateOfferLetter($candidate, $jobPosting, $salary, $startDate)
    {
        $data = [
            'candidate' => $candidate,
            'jobPosting' => $jobPosting,
            'salary' => $salary,
            'startDate' => $startDate,
            'generatedDate' => now()->format('Y-m-d')
        ];

        $pdf = Pdf::loadView('pdf.offer-letter', $data);
        return $pdf->download('offer-letter-' . $candidate->id . '.pdf');
    }

    public static function generateResignationLetterPdf($resignation)
    {
        $data = ['resignation' => $resignation];
        $pdf = Pdf::loadView('pdf.resignation-letter', $data);
        return $pdf->download('resignation-' . $resignation->id . '.pdf');
    }

    public static function generateSettlementReport($finalSettlement)
    {
        $data = ['settlement' => $finalSettlement];
        $pdf = Pdf::loadView('pdf.settlement-report', $data);
        return $pdf->download('settlement-' . $finalSettlement->id . '.pdf');
    }

    public static function generateRecruitmentReport($jobPosting)
    {
        $data = [
            'jobPosting' => $jobPosting,
            'totalApplications' => $jobPosting->applications()->count(),
            'approved' => $jobPosting->applications()->where('status', 'approved')->count(),
            'rejected' => $jobPosting->applications()->where('status', 'rejected')->count(),
            'pending' => $jobPosting->applications()->where('status', 'pending')->count(),
        ];

        $pdf = Pdf::loadView('pdf.recruitment-report', $data);
        return $pdf->download('recruitment-report-' . $jobPosting->id . '.pdf');
    }
}
