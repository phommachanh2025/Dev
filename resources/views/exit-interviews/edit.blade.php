@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h1 class="h3 mb-4">ແກ້ໄຂສາກສອບອອກ</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('exit-interviews.update', $exitInterview) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="interview_date" class="form-label">ວັນທີ່ສາກສອບ <span class="text-danger">*</span></label>
                        <input type="date" name="interview_date" id="interview_date" class="form-control @error('interview_date') is-invalid @enderror" 
                               value="{{ old('interview_date', $exitInterview->interview_date->format('Y-m-d')) }}" required>
                        @error('interview_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="overall_experience" class="form-label">ປະສົບການໂດຍລວມ</label>
                    <select name="overall_experience" id="overall_experience" class="form-control">
                        <option value="">-- ທໍາອິດ --</option>
                        <option value="excellent" @selected(old('overall_experience', $exitInterview->overall_experience) == 'excellent')>ດີມາກ</option>
                        <option value="good" @selected(old('overall_experience', $exitInterview->overall_experience) == 'good')>ດີ</option>
                        <option value="average" @selected(old('overall_experience', $exitInterview->overall_experience) == 'average')>ປະມານ</option>
                        <option value="poor" @selected(old('overall_experience', $exitInterview->overall_experience) == 'poor')>ບໍ່ດີ</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="feedback" class="form-label">ຄໍາເຫັນ</label>
                    <textarea name="feedback" id="feedback" class="form-control" rows="4">{{ old('feedback', $exitInterview->feedback) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="suggestions" class="form-label">ຂໍ້ສະເຫນີ</label>
                    <textarea name="suggestions" id="suggestions" class="form-control" rows="4">{{ old('suggestions', $exitInterview->suggestions) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="would_rehire" class="form-label">ກົ່ວໜ້າຮ້ອຍ?</label>
                    <textarea name="would_rehire" id="would_rehire" class="form-control" rows="3">{{ old('would_rehire', $exitInterview->would_rehire) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> ບັນທຶກ
                    </button>
                    <a href="{{ route('resignations.show', $exitInterview->resignation) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> ກັບຄືນ
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
