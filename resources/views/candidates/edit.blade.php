@extends('layouts.app')

@section('title', 'Edit Candidate')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h1 class="h3 mb-4 text-gray-800">Edit Candidate</h1>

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
                    <form action="{{ route('candidates.update', $candidate->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" name="first_name" id="first_name" class="form-control @error('first_name') is-invalid @enderror" 
                                        value="{{ old('first_name', $candidate->first_name) }}" required>
                                    @error('first_name')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" name="last_name" id="last_name" class="form-control @error('last_name') is-invalid @enderror" 
                                        value="{{ old('last_name', $candidate->last_name) }}" required>
                                    @error('last_name')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                        value="{{ old('email', $candidate->email) }}" required>
                                    @error('email')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" 
                                        value="{{ old('phone', $candidate->phone) }}" required>
                                    @error('phone')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="location">Location <span class="text-danger">*</span></label>
                            <input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" 
                                value="{{ old('location', $candidate->location) }}" required>
                            @error('location')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="current_position">Current Position</label>
                                    <input type="text" name="current_position" id="current_position" class="form-control" 
                                        value="{{ old('current_position', $candidate->current_position) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="experience_years">Experience (Years)</label>
                                    <input type="number" name="experience_years" id="experience_years" class="form-control" 
                                        value="{{ old('experience_years', $candidate->experience_years) }}" min="0" step="1">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="qualification_level">Qualification Level <span class="text-danger">*</span></label>
                                    <select name="qualification_level" id="qualification_level" class="form-control @error('qualification_level') is-invalid @enderror" required>
                                        <option value="">Select Qualification</option>
                                        <option value="High School" {{ old('qualification_level', $candidate->qualification_level) === 'High School' ? 'selected' : '' }}>High School</option>
                                        <option value="Bachelor" {{ old('qualification_level', $candidate->qualification_level) === 'Bachelor' ? 'selected' : '' }}>Bachelor</option>
                                        <option value="Master" {{ old('qualification_level', $candidate->qualification_level) === 'Master' ? 'selected' : '' }}>Master</option>
                                        <option value="PhD" {{ old('qualification_level', $candidate->qualification_level) === 'PhD' ? 'selected' : '' }}>PhD</option>
                                    </select>
                                    @error('qualification_level')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="source">Source <span class="text-danger">*</span></label>
                                    <select name="source" id="source" class="form-control @error('source') is-invalid @enderror" required>
                                        <option value="">Select Source</option>
                                        <option value="Job board" {{ old('source', $candidate->source) === 'Job board' ? 'selected' : '' }}>Job Board</option>
                                        <option value="Referral" {{ old('source', $candidate->source) === 'Referral' ? 'selected' : '' }}>Referral</option>
                                        <option value="Direct" {{ old('source', $candidate->source) === 'Direct' ? 'selected' : '' }}>Direct</option>
                                        <option value="LinkedIn" {{ old('source', $candidate->source) === 'LinkedIn' ? 'selected' : '' }}>LinkedIn</option>
                                    </select>
                                    @error('source')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="summary">Professional Summary</label>
                            <textarea name="summary" id="summary" class="form-control" rows="3">{{ old('summary', $candidate->summary) }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="skills">Skills</label>
                            <textarea name="skills" id="skills" class="form-control" rows="3" placeholder="Separate skills with comma">{{ old('skills', $candidate->skills) }}</textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="new" {{ old('status', $candidate->status) === 'new' ? 'selected' : '' }}>New</option>
                                <option value="screening" {{ old('status', $candidate->status) === 'screening' ? 'selected' : '' }}>Screening</option>
                                <option value="shortlisted" {{ old('status', $candidate->status) === 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                <option value="interviewed" {{ old('status', $candidate->status) === 'interviewed' ? 'selected' : '' }}>Interviewed</option>
                                <option value="offered" {{ old('status', $candidate->status) === 'offered' ? 'selected' : '' }}>Offered</option>
                                <option value="hired" {{ old('status', $candidate->status) === 'hired' ? 'selected' : '' }}>Hired</option>
                                <option value="rejected" {{ old('status', $candidate->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="resume_path">Resume</label>
                                    <input type="file" name="resume_path" id="resume_path" class="form-control" accept=".pdf,.doc,.docx">
                                    @if($candidate->resume_path)
                                        <small class="text-muted">Current: <a href="{{ asset('storage/' . $candidate->resume_path) }}" target="_blank">View Resume</a></small>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="portfolio_url">Portfolio URL</label>
                                    <input type="url" name="portfolio_url" id="portfolio_url" class="form-control" 
                                        value="{{ old('portfolio_url', $candidate->portfolio_url) }}" placeholder="https://example.com">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Update Candidate</button>
                            <a href="{{ route('candidates.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
