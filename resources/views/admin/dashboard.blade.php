@extends('admin.layout')

@section('header', 'Overview Dashboard')

@section('content')

<div class="row g-4 mb-5">
    <!-- Stat Card 1 -->
    <div class="col-xl-3 col-md-6">
        <div class="card p-4 border-bottom border-primary border-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-muted fw-bold text-uppercase mb-0">Total Projects</h6>
                <div class="bg-primary text-white rounded p-2"><i class="fa-solid fa-building"></i></div>
            </div>
            <h2 class="fw-bolder mb-0 text-dark">24</h2>
        </div>
    </div>
    
    <!-- Stat Card 2 -->
    <div class="col-xl-3 col-md-6">
        <div class="card p-4 border-bottom border-warning border-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-muted fw-bold text-uppercase mb-0">Active Services</h6>
                <div class="bg-warning text-dark rounded p-2"><i class="fa-solid fa-cubes"></i></div>
            </div>
            <h2 class="fw-bolder mb-0 text-dark">6</h2>
        </div>
    </div>
    
    <!-- Stat Card 3 -->
    <div class="col-xl-3 col-md-6">
        <div class="card p-4 border-bottom border-info border-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="text-muted fw-bold text-uppercase mb-0">New Messages</h6>
                <div class="bg-info text-white rounded p-2"><i class="fa-solid fa-envelope"></i></div>
            </div>
            <h2 class="fw-bolder mb-0 text-dark">12</h2>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card p-4 h-100">
            <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Recent Contact Messages</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong class="d-block">John Doe</strong>
                                <small class="text-muted">john@example.com</small>
                            </td>
                            <td>Equipment Inquiry - Diggers</td>
                            <td class="text-muted">Today, 10:23 AM</td>
                            <td><button class="btn btn-sm btn-outline-primary fw-bold">View</button></td>
                        </tr>
                        <tr>
                            <td>
                                <strong class="d-block">ACME Corp</strong>
                                <small class="text-muted">contact@acme.inc</small>
                            </td>
                            <td>Civil Construction RFP</td>
                            <td class="text-muted">Yesterday</td>
                            <td><button class="btn btn-sm btn-outline-primary fw-bold">View</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4 h-100 bg-primary text-white">
            <h5 class="fw-bold mb-4 text-warning"><i class="fa-solid fa-bolt me-2"></i> Quick Actions</h5>
            <div class="d-grid gap-3">
                <button class="btn btn-light text-primary text-start fw-bold p-3 shadow-sm hover-lift"><i class="fa-solid fa-plus me-3 text-warning"></i> Add New Project</button>
                <button class="btn btn-light text-primary text-start fw-bold p-3 shadow-sm hover-lift"><i class="fa-solid fa-plus me-3 text-warning"></i> Add New Service</button>
                <button class="btn btn-light text-primary text-start fw-bold p-3 shadow-sm hover-lift"><i class="fa-solid fa-cog me-3 text-warning"></i> Update Settings</button>
            </div>
        </div>
    </div>
</div>

@endsection
