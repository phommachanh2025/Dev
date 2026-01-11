@extends('layouts.app')

@section('title', 'Job Application')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('job-applications.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Application Details</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Candidate</h6>
                            <p>
                                <strong>{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}</strong><br>
                                <a href="mailto:{{ $application->candidate->email }}">{{ $application->candidate->email }}</a><br>
                                <a href="tel:{{ $application->candidate->phone }}">{{ $application->candidate->phone }}</a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="font-weight-bold">Job Position</h6>
                            <p>
                                <strong>{{ $application->jobPosting->title }}</strong><br>
                                Department: {{ $application->jobPosting->department }}<br>
                                Type: {{ $application->jobPosting->position_type }}
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span></p>
                            <p><strong>Applied Date:</strong> {{ $application->applied_date->format('M d, Y') }}</p>
                            <p><strong>Application Notes:</strong><br>{{ $application->application_notes ?? 'No notes' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Interview Date:</strong> {{ $application->interview_date?->format('M d, Y') ?? 'Not scheduled' }}</p>
                            <p><strong>Interview Rating:</strong> 
                                @if($application->interview_rating)
                                    @for($i = 0; $i < $application->interview_rating; $i++)
                                        <i class="fas fa-star text-warning"></i>
                                    @endfor
                                @else
                                    <em class="text-muted">Not rated</em>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($application->interview_feedback)
                        <hr>
                        <h6 class="font-weight-bold">Interview Feedback</h6>
                        <p>{{ $application->interview_feedback }}</p>
                    @endif

                    @if($application->offered_salary)
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Offered Salary:</strong> {{ $application->jobPosting->currency }} {{ number_format($application->offered_salary) }}</p>
                                <p><strong>Offer Date:</strong> {{ $application->offer_date?->format('M d, Y') ?? 'Not offered' }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Offer Expiry:</strong> {{ $application->offer_expiry?->format('M d, Y') ?? 'No expiry' }}</p>
                                <p><strong>Offer Status:</strong> 
                                    @if($application->offer_status)
                                        <span class="badge bg-{{ $application->offer_status === 'accepted' ? 'success' : ($application->offer_status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($application->offer_status) }}
                                        </span>
                                    @else
                                        <em class="text-muted">Pending</em>
                                    @endif
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    @can('update', $application)
                        <form action="{{ route('job-applications.update-status', $application->id) }}" method="POST" class="mb-3">
                            @csrf
                            <div class="form-group mb-2">
                                <label for="status" class="form-label">Update Status</label>
                                <select name="status" id="status" class="form-control form-control-sm">
                                    <option value="applied" {{ $application->status === 'applied' ? 'selected' : '' }}>Applied</option>
                                    <option value="screening" {{ $application->status === 'screening' ? 'selected' : '' }}>Screening</option>
                                    <option value="interview" {{ $application->status === 'interview' ? 'selected' : '' }}>Interview</option>
                                    <option value="offer" {{ $application->status === 'offer' ? 'selected' : '' }}>Offer</option>
                                    <option value="hired" {{ $application->status === 'hired' ? 'selected' : '' }}>Hired</option>
                                    <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary w-100">Update Status</button>
                        </form>
                    @endcan

                    <a href="{{ route('candidates.show', $application->candidate->id) }}" class="btn btn-sm btn-info w-100 mb-2">
                        <i class="fas fa-user"></i> View Candidate
                    </a>
                    <a href="{{ route('job-postings.show', $application->jobPosting->id) }}" class="btn btn-sm btn-info w-100">
                        <i class="fas fa-briefcase"></i> View Job
                    </a>
                </div>
            </div>

            @if($application->reviewed_by)
                <div class="card shadow">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Review Info</h6>
                    </div>
                    <div class="card-body">
                        <p>
                            <strong>Reviewed By:</strong><br>
                            {{ $application->reviewer->full_name }}<br>
                            <small class="text-muted">{{ $application->reviewed_date->format('M d, Y') }}</small>
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
