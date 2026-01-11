@extends('layouts.app')

@section('title', $jobPosting->title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0 text-gray-800">{{ $jobPosting->title }}</h1>
        </div>
        <div class="col-md-4 text-right">
            @can('update', $jobPosting)
                <a href="{{ route('job-postings.edit', $jobPosting->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            @endcan
            <a href="{{ route('job-postings.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Job Details</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Department:</strong> {{ $jobPosting->department }}</p>
                            <p><strong>Position Type:</strong> {{ $jobPosting->position_type }}</p>
                            <p><strong>Vacancy Count:</strong> {{ $jobPosting->vacancy_count }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Status:</strong> 
                                @if($jobPosting->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($jobPosting->status === 'closed')
                                    <span class="badge bg-danger">Closed</span>
                                @else
                                    <span class="badge bg-secondary">Archived</span>
                                @endif
                            </p>
                            <p><strong>Posted Date:</strong> {{ $jobPosting->posted_date->format('M d, Y') }}</p>
                            <p><strong>Closing Date:</strong> {{ $jobPosting->closing_date?->format('M d, Y') ?? 'Not specified' }}</p>
                        </div>
                    </div>

                    <hr>

                    <h6 class="font-weight-bold mb-2">Description</h6>
                    <p>{{ $jobPosting->description }}</p>

                    <h6 class="font-weight-bold mb-2">Requirements</h6>
                    <p>{{ $jobPosting->requirements ?? 'Not specified' }}</p>

                    @if($jobPosting->salary_min || $jobPosting->salary_max)
                        <h6 class="font-weight-bold mb-2">Salary Range</h6>
                        <p>
                            {{ $jobPosting->currency }} {{ number_format($jobPosting->salary_min) }} - {{ number_format($jobPosting->salary_max) }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Applications</h6>
                </div>
                <div class="card-body">
                    <p class="text-center">
                        <strong class="h4">{{ $jobPosting->applications()->count() }}</strong>
                        <br>Total Applications
                    </p>
                    <hr>
                    <p>
                        <strong>New:</strong> 
                        <span class="badge bg-info">{{ $jobPosting->applications()->where('status', 'applied')->count() }}</span>
                    </p>
                    <p>
                        <strong>Screening:</strong> 
                        <span class="badge bg-warning">{{ $jobPosting->applications()->where('status', 'screening')->count() }}</span>
                    </p>
                    <p>
                        <strong>Interview:</strong> 
                        <span class="badge bg-primary">{{ $jobPosting->applications()->where('status', 'interview')->count() }}</span>
                    </p>
                    <p>
                        <strong>Offer:</strong> 
                        <span class="badge bg-success">{{ $jobPosting->applications()->where('status', 'offer')->count() }}</span>
                    </p>
                    <p>
                        <strong>Rejected:</strong> 
                        <span class="badge bg-danger">{{ $jobPosting->applications()->where('status', 'rejected')->count() }}</span>
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Created By</h6>
                </div>
                <div class="card-body">
                    <p>
                        <strong>{{ $jobPosting->createdBy->full_name }}</strong><br>
                        <small class="text-muted">{{ $jobPosting->created_at->format('M d, Y \a\t g:i A') }}</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Applications</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jobPosting->applications as $application)
                            <tr>
                                <td>
                                    <strong>{{ $application->candidate->first_name }} {{ $application->candidate->last_name }}</strong><br>
                                    <small class="text-muted">{{ $application->candidate->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($application->status) }}</span>
                                </td>
                                <td>{{ $application->applied_date->format('M d, Y') }}</td>
                                <td>
                                    @if($application->interview_rating)
                                        @for($i = 0; $i < $application->interview_rating; $i++)
                                            <i class="fas fa-star text-warning"></i>
                                        @endfor
                                    @else
                                        <em class="text-muted">-</em>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('job-applications.show', $application->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No applications yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
