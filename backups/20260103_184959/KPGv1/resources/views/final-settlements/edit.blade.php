@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h1 class="h3 mb-4">ແກ້ໄຂຕົກລົງສິ້ນສຸດ</h1>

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
            <form action="{{ route('final-settlements.update', $finalSettlement) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="settlement_date" class="form-label">ວັນທີ່ຕົກລົງ <span class="text-danger">*</span></label>
                        <input type="date" name="settlement_date" id="settlement_date" class="form-control @error('settlement_date') is-invalid @enderror" 
                               value="{{ old('settlement_date', $finalSettlement->settlement_date->format('Y-m-d')) }}" required>
                        @error('settlement_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <h6 class="mb-3">ລາຍລະອຽດເງິນ</h6>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="basic_salary" class="form-label">ເງິນເດືອນພື້ນຖານ <span class="text-danger">*</span></label>
                        <input type="number" name="basic_salary" id="basic_salary" class="form-control @error('basic_salary') is-invalid @enderror" 
                               step="0.01" value="{{ old('basic_salary', $finalSettlement->basic_salary) }}" required>
                        @error('basic_salary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="allowances" class="form-label">ເບິ່ງຕື່ມ</label>
                        <input type="number" name="allowances" id="allowances" class="form-control @error('allowances') is-invalid @enderror" 
                               step="0.01" value="{{ old('allowances', $finalSettlement->allowances) }}">
                        @error('allowances')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="outstanding_leave_payout" class="form-label">ວັນຫຼາບຄົ້ງຄາງ</label>
                        <input type="number" name="outstanding_leave_payout" id="outstanding_leave_payout" class="form-control" 
                               step="0.01" value="{{ old('outstanding_leave_payout', $finalSettlement->outstanding_leave_payout) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="gratuity" class="form-label">ໂບນັດ</label>
                        <input type="number" name="gratuity" id="gratuity" class="form-control" 
                               step="0.01" value="{{ old('gratuity', $finalSettlement->gratuity) }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="deductions" class="form-label">ຕັດຫຼຸ້</label>
                        <input type="number" name="deductions" id="deductions" class="form-control" 
                               step="0.01" value="{{ old('deductions', $finalSettlement->deductions) }}">
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>ລວມທັງໝົດ:</strong> 
                    <span class="float-end" id="total_payout">{{ number_format($finalSettlement->total_payout, 2) }}</span>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> ບັນທຶກ
                    </button>
                    <a href="{{ route('resignations.show', $finalSettlement->resignation) }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> ກັບຄືນ
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function updateTotal() {
        const basic = parseFloat(document.getElementById('basic_salary').value) || 0;
        const allowances = parseFloat(document.getElementById('allowances').value) || 0;
        const leave = parseFloat(document.getElementById('outstanding_leave_payout').value) || 0;
        const gratuity = parseFloat(document.getElementById('gratuity').value) || 0;
        const deductions = parseFloat(document.getElementById('deductions').value) || 0;
        
        const total = basic + allowances + leave + gratuity - deductions;
        document.getElementById('total_payout').textContent = total.toFixed(2);
    }
    
    document.getElementById('basic_salary').addEventListener('input', updateTotal);
    document.getElementById('allowances').addEventListener('input', updateTotal);
    document.getElementById('outstanding_leave_payout').addEventListener('input', updateTotal);
    document.getElementById('gratuity').addEventListener('input', updateTotal);
    document.getElementById('deductions').addEventListener('input', updateTotal);
    
    updateTotal();
</script>
@endsection
