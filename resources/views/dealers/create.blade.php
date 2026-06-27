@extends('layouts.admin')
@section('title', isset($dealer) ? 'Edit Dealer' : 'Add Dealer')
@section('page-title', isset($dealer) ? 'Edit Dealer' : 'Add Dealer')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('dealers.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h4 class="mb-0 fw-700">{{ isset($dealer) ? 'Edit: ' . $dealer->name : 'Add New Dealer' }}</h4>
</div>

<form method="POST" action="{{ isset($dealer) ? route('dealers.update', $dealer) : route('dealers.store') }}">
@csrf
@if(isset($dealer)) @method('PUT') @endif

<div class="row g-4">
<div class="col-lg-8">

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-person-badge-fill me-2 text-primary"></i>Dealer Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-500">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $dealer->name ?? '') }}"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $dealer->phone ?? '') }}"
                           class="form-control @error('phone') is-invalid @enderror" required>
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $dealer->whatsapp_number ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Email</label>
                    <input type="email" name="email" value="{{ old('email', $dealer->email ?? '') }}" class="form-control">
                </div>
                <div class="col-12">
                    <label class="form-label fw-500">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $dealer->address ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-500">City</label>
                    <input type="text" name="city" value="{{ old('city', $dealer->city ?? '') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-500">State</label>
                    <input type="text" name="state" value="{{ old('state', $dealer->state ?? '') }}" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-500">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $dealer->pincode ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">GST Number</label>
                    <input type="text" name="gst_number" value="{{ old('gst_number', $dealer->gst_number ?? '') }}" class="form-control" placeholder="22AAAAA0000A1Z5">
                </div>
                <div class="col-12">
                    <label class="form-label fw-500">Notes</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Internal notes about this dealer…">{{ old('notes', $dealer->notes ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="bi bi-bank me-2 text-success"></i>Bank Details</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-500">Account Holder Name</label>
                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $dealer->bank_account_name ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Account Number</label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $dealer->bank_account_number ?? '') }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">IFSC Code</label>
                    <input type="text" name="bank_ifsc" value="{{ old('bank_ifsc', $dealer->bank_ifsc ?? '') }}" class="form-control" placeholder="SBIN0001234">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-500">Bank Name</label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $dealer->bank_name ?? '') }}" class="form-control">
                </div>
            </div>
        </div>
    </div>

</div>
<div class="col-lg-4">
    <div class="card">
        <div class="card-body">
            <button type="submit" class="btn btn-primary w-100 mb-2">
                <i class="bi bi-check-lg me-1"></i>{{ isset($dealer) ? 'Save Changes' : 'Add Dealer' }}
            </button>
            <a href="{{ route('dealers.index') }}" class="btn btn-light w-100">Cancel</a>
        </div>
    </div>
</div>
</div>
</form>

@endsection
