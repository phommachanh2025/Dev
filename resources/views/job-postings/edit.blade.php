@extends('layouts.app')

@section('title', 'Edit Job Posting')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="h3 mb-4 text-gray-800">Edit Job Posting</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('job-postings.update', $jobPosting->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="title">Job Title <span class="text-danger">*</span></label>
                                    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" 
                                        value="{{ old('title', $jobPosting->title) }}" required>
                                    @error('title')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="department">Department <span class="text-danger">*</span></label>
                                    <select name="department" id="department" class="form-control @error('department') is-invalid @enderror" required>
                                        <option value="">Select Department</option>
                                        <option value="IT" {{ old('department', $jobPosting->department) === 'IT' ? 'selected' : '' }}>IT</option>
                                        <option value="Human Resources" {{ old('department', $jobPosting->department) === 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                                        <option value="Sales" {{ old('department', $jobPosting->department) === 'Sales' ? 'selected' : '' }}>Sales</option>
                                        <option value="Marketing" {{ old('department', $jobPosting->department) === 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                        <option value="Operations" {{ old('department', $jobPosting->department) === 'Operations' ? 'selected' : '' }}>Operations</option>
                                        <option value="Finance" {{ old('department', $jobPosting->department) === 'Finance' ? 'selected' : '' }}>Finance</option>
                                        <option value="Business" {{ old('department', $jobPosting->department) === 'Business' ? 'selected' : '' }}>Business</option>
                                    </select>
                                    @error('department')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="position_type">Position Type <span class="text-danger">*</span></label>
                                    <select name="position_type" id="position_type" class="form-control @error('position_type') is-invalid @enderror" required>
                                        <option value="">Select Position Type</option>
                                        <option value="Full-time" {{ old('position_type', $jobPosting->position_type) === 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                        <option value="Part-time" {{ old('position_type', $jobPosting->position_type) === 'Part-time' ? 'selected' : '' }}>Part-time</option>
                                        <option value="Contract" {{ old('position_type', $jobPosting->position_type) === 'Contract' ? 'selected' : '' }}>Contract</option>
                                    </select>
                                    @error('position_type')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="vacancy_count">Vacancy Count <span class="text-danger">*</span></label>
                                    <input type="number" name="vacancy_count" id="vacancy_count" class="form-control @error('vacancy_count') is-invalid @enderror" 
                                        value="{{ old('vacancy_count', $jobPosting->vacancy_count) }}" min="1" required>
                                    @error('vacancy_count')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                rows="4" required>{{ old('description', $jobPosting->description) }}</textarea>
                            @error('description')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="requirements">Requirements</label>
                            <textarea name="requirements" id="requirements" class="form-control" rows="4">{{ old('requirements', $jobPosting->requirements) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="salary_min">Minimum Salary</label>
                                    <input type="number" name="salary_min" id="salary_min" class="form-control @error('salary_min') is-invalid @enderror" 
                                        value="{{ old('salary_min', $jobPosting->salary_min) }}" step="0.01">
                                    @error('salary_min')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="salary_max">Maximum Salary</label>
                                    <input type="number" name="salary_max" id="salary_max" class="form-control @error('salary_max') is-invalid @enderror" 
                                        value="{{ old('salary_max', $jobPosting->salary_max) }}" step="0.01">
                                    @error('salary_max')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="posted_date">Posted Date <span class="text-danger">*</span></label>
                                    <input type="date" name="posted_date" id="posted_date" class="form-control @error('posted_date') is-invalid @enderror" 
                                        value="{{ old('posted_date', $jobPosting->posted_date->format('Y-m-d')) }}" required>
                                    @error('posted_date')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="closing_date">Closing Date</label>
                                    <input type="date" name="closing_date" id="closing_date" class="form-control @error('closing_date') is-invalid @enderror" 
                                        value="{{ old('closing_date', $jobPosting->closing_date?->format('Y-m-d')) }}">
                                    @error('closing_date')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="active" {{ old('status', $jobPosting->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="closed" {{ old('status', $jobPosting->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                                <option value="archived" {{ old('status', $jobPosting->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Job Posting</button>
                            <a href="{{ route('job-postings.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
