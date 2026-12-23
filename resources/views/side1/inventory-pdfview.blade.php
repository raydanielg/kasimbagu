@extends('side1.layout')

@section('title', 'Inventory Management & Stock Verification Division | Kasimbagu Consultancy Agency')
@section('description', 'View the Kasimbagu Inventory Management & Stock Verification Division profile. Learn about physical stock taking, asset verification, inventory reconciliation, and audit support services.')

@section('content')
<style>
    body { background: #0a1c38; }
</style>
<div class="container-fluid py-4" style="min-height:100vh;background:linear-gradient(140deg,#0a1c38 0%,#112644 60%,#0e2040 100%);">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="rounded-3 overflow-hidden" style="background:rgba(255,255,255,0.03);border:1px solid rgba(201,153,58,0.2);box-shadow:0 20px 60px rgba(0,0,0,0.4);">
                <div style="height:calc(100vh - 100px);">
                    <iframe src="{{ asset('kasimbagu-inventory-division-profile.pdf') }}"
                            style="width:100%;height:100%;border:none;"
                            title="Kasimbagu Inventory Management & Stock Verification Division Profile">
                    </iframe>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="{{ asset('kasimbagu-inventory-division-profile.pdf') }}" download
                   class="btn btn-lg rounded-0 px-5 fw-bold text-dark"
                   style="background:rgba(201,153,58,0.15);border:1px solid rgba(201,153,58,0.4);color:var(--gold);">
                    <i class="bi bi-download me-2"></i>Download Division Profile
                </a>
                <a href="{{ route('consultacy') }}#contact" class="btn btn-lg rounded-0 px-5 fw-bold text-dark ms-3" style="background:var(--gold);">
                    <i class="bi bi-chat-dots me-2"></i>Contact Us
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
