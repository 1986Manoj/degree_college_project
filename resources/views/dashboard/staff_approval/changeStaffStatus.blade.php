@extends('layouts.dashboardapp')
@php
    $schoolId = request()->segment(3);
@endphp

@section('content')
    <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-30">
            <div class="card-box height-100-p overflow-hidden">
                <div class="profile-tab height-100-p">
                    <div class="tab height-100-p">
                        <ul class="nav nav-tabs customtab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#pendingStaff" role="tab">Pending For Approval</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#approvedStaff" role="tab">Approved Employee</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#inactiveStaff" role="tab">IN Active Employee</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <!-- Timeline Tab start -->
                            <div class="tab-pane fade show active" id="pendingStaff" role="tabpanel">
                                @include('dashboard.staff_approval.show_pending_staff', [])
                            </div>
                            <!-- Timeline Tab End -->
                            <!-- Tasks Tab start -->
                            <div class="tab-pane fade height-100-p" id="approvedStaff" role="tabpanel">
                                @include('dashboard.staff_approval.show_approved_staff', ['activeStaff'])
                            </div>
                            <!-- Setting Tab End -->
                            <!-- Setting Tab start -->
                            <div class="tab-pane fade height-100-p" id="inactiveStaff" role="tabpanel">
                                @include('dashboard.staff_approval.in_active_staff', [])
                            </div>
                            <!-- Setting Tab End -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
