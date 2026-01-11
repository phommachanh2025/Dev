@extends('layouts.app')

@section('title', $candidate->first_name . ' ' . $candidate->last_name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-0 text-gray-800">{{ $candidate->first_name }} {{ $candidate->last_name }}</h1>
        </div>
        <div class="col-md-4 text-right">
            @can('update', $candidate)
                <a href="{{ route('candidates.edit', $candidate->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            @endcan
            <a href="{{ route('candidates.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contact Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Email:</strong> <a href="mailto:{{ $candidate->email }}">{{ $candidate->email }}</a></p>
                            <p><strong>Phone:</strong> <a href="tel:{{ $candidate->phone }}">{{ $candidate->phone }}</a></p>
                            <p><strong>Location:</strong> {{ $candidate->location }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Current Position:</strong> {{ $candidate->current_position ?? 'Not specified' }}</p>
                            <p><strong>Experience:</strong> {{ $candidate->experience_years ?? '-' }} years</p>
                            <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($candidate->status) }}</span></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Professional Details</h6>
                </div>
                <div class="card-body">
                    <p><strong>Qualification Level:</strong> {{ $candidate->qualification_level }}</p>
                    <p><strong>Source:</strong> {{ ucfirst($candidate->source) }}</p>

                    @if($candidate->summary)
                        <h6 class="font-weight-bold mt-3 mb-2">Summary</h6>
                        <p>{{ $candidate->summary }}</p>
                    @endif

                    @if($candidate->skills)
                        <h6 class="font-weight-bold mt-3 mb-2">Skills</h6>
                        <p>
                            @foreach(explode(',', $candidate->skills) as $skill)
                                <span class="badge bg-secondary">{{ trim($skill) }}</span>
                            @endforeach
                        </p>
                    @endif
                </div>
            </div>

            @if($candidate->resume_path || $candidate->portfolio_url)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Documents</h6>
                    </div>
                    <div class="card-body">
                        @if($candidate->resume_path)
                            <p>
                                <strong>Resume:</strong> 
                                <a href="{{ asset('storage/' . $candidate->resume_path) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-download"></i> Download
                                </a>
                            </p>
                        @endif
                        @if($candidate->portfolio_url)
                            <p>
                                <strong>Portfolio:</strong> 
                                <a href="{{ $candidate->portfolio_url }}" target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-external-link-alt"></i> Visit
                                </a>
                            </p>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Applications</h6>
                </div>
                <div class="card-body">
                    <p class="text-center">
                        <strong class="h4">{{ $candidate->applications()->count() }}</strong>
                        <br>Total Applications
                    </p>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dates</h6>
                </div>
                <div class="card-body">
                    <p>
                        <strong>Created:</strong><br>
                        <small class="text-muted">{{ $candidate->created_at->format('M d, Y \a\t g:i A') }}</small>
                    </p>
                    <p>
                        <strong>Updated:</strong><br>
                        <small class="text-muted">{{ $candidate->updated_at->format('M d, Y \a\t g:i A') }}</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Job Applications</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Job Position</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Applied Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($candidate->applications as $application)
                            <tr>
                                <td><strong>{{ $application->jobPosting->title }}</strong></td>
                                <td>{{ $application->jobPosting->department }}</td>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst($application->status) }}</span>
                                </td>
                                <td>{{ $application->applied_date->format('M d, Y') }}</td>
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
