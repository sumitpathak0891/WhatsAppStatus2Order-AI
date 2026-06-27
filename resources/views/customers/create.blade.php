@extends('layouts.admin')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('customers.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Back</a>
    <h4 class="mb-0 fw-700">Add New Customer</h4>
</div>

<div class="row justify-content-center">
<div class="col-lg-7">
<form method="POST" action="{{ route('customers.store') }}">
@csrf
<div class="card">
    <div class="card-header"><i class="bi bi-person-fill me-2 text-primary"></i>Customer Details</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-500">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-500">Phone <span class="text-danger">*</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required placeholder="+91 98765 43210">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-500">WhatsApp Number</label>
                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" class="form-control" placeholder="Same as phone if same">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-500">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label fw-500">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-500">City</label>
                <input type="text" name="city" value="{{ old('city') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-500">State</label>
                <input type="text" name="state" value="{{ old('state') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-500">Pincode</label>
                <input type="text" name="pincode" value="{{ old('pincode') }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label fw-500">Landmark</label>
                <input type="text" name="landmark" value="{{ old('landmark') }}" class="form-control" placeholder="Near, opposite, etc.">
            </div>
        </div>
    </div>
    <div class="card-footer bg-white">
        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Save Customer</button>
        <a href="{{ route('customers.index') }}" class="btn btn-light ms-2">Cancel</a>
    </div>
</div>
</form>
</div>
</div>

@endsection
