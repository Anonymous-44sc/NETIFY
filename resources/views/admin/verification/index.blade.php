@extends('admin.layout.app')

@section('title', 'User Verifications')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h3 mb-0 text-white">Pending Verifications</h2>
</div>

<div class="row">
    <div class="col-12">
        <div class="admin-table">
            <div class="p-4 border-bottom">
                <h5 class="fw-semibold mb-0">Documents Awaiting Review</h5>
            </div>
            
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Document Type</th>
                        <th>Submitted On</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                    A
                                </div>
                                <div>
                                    <div class="fw-semibold text-white">Anonymous</div>
                                    <div class="text-muted small">unverified@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>KTP / ID Card</td>
                        <td class="text-muted">Today, 08:30 AM</td>
                        <td><span class="badge badge-warning">Pending Review</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-eye"></i> View</button>
                            <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Approve</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                    K
                                </div>
                                <div>
                                    <div class="fw-semibold text-white">Kevin Hart</div>
                                    <div class="text-muted small">kevin@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>Proof of Address</td>
                        <td class="text-muted">Yesterday, 14:15 PM</td>
                        <td><span class="badge badge-warning">Pending Review</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-eye"></i> View</button>
                            <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Approve</button>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center me-3" style="width: 36px; height: 36px;">
                                    J
                                </div>
                                <div>
                                    <div class="fw-semibold text-white">Jennifer Connelly</div>
                                    <div class="text-muted small">jen.c@example.com</div>
                                </div>
                            </div>
                        </td>
                        <td>Selfie with ID</td>
                        <td class="text-muted">2 Days Ago</td>
                        <td><span class="badge badge-warning">Pending Review</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-eye"></i> View</button>
                            <button class="btn btn-sm btn-primary"><i class="bi bi-check-lg"></i> Approve</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
