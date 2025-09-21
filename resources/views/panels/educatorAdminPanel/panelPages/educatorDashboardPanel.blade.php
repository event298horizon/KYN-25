@extends('panels.educatorAdminPanel.panelLayout.adminPanelLayout')
@section('panel')
    <meta name="csrf-token" content="{{ csrf_token() }}">

    

    <div class="app-main__inner">
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 p-4 bg-white">
                    <h2 class="mb-2">Welcome, Educator!</h2>
                    <p class="text-muted">Here’s an overview of your dashboard. Manage your classes, assignments, and
                        announcements with ease.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Classes Widget -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <div class="card-body">
                        <i class="fas fa-chalkboard-teacher fa-3x mb-3 text-primary"></i>
                        <h5 class="card-title">Manage Classes</h5>
                        <p class="card-text text-muted">View and organize your classes efficiently.</p>
                        <a href="#" class="btn btn-primary btn-sm">Go to Classes</a>
                    </div>
                </div>
            </div>

            <!-- Assignments Widget -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <div class="card-body">
                        <i class="fas fa-tasks fa-3x mb-3 text-success"></i>
                        <h5 class="card-title">Assignments</h5>
                        <p class="card-text text-muted">Create, manage, and review assignments.</p>
                        <a href="#" class="btn btn-success btn-sm">Manage Assignments</a>
                    </div>
                </div>
            </div>

            <!-- Notifications Widget -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 p-3 text-center">
                    <div class="card-body">
                        <i class="fas fa-bell fa-3x mb-3 text-warning"></i>
                        <h5 class="card-title">Notifications</h5>
                        <p class="card-text text-muted">Stay up-to-date with recent activities.</p>
                        <a href="#" class="btn btn-warning btn-sm">View Notifications</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <!-- Recent Activities -->
            <div class="col-12">
                <div class="card shadow-sm border-0 p-4">
                    <h4 class="mb-3">Recent Activities</h4>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Class "Math 101" scheduled a new session.
                            <span class="badge badge-primary badge-pill">10 mins ago</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Assignment "History Essay" has been submitted.
                            <span class="badge badge-success badge-pill">30 mins ago</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            New announcement posted in "Science Club."
                            <span class="badge badge-warning badge-pill">1 hour ago</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>



@endsection
