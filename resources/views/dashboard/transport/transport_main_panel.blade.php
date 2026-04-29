@extends('layouts.dashboardapp')

@section('content')
<div class="container-fluid">

    {{-- Notification Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-check-circle-o mr-2 fa-lg"></i>
                <strong>Success!</strong> &nbsp; {{ session('success') }}
            </div>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa fa-exclamation-triangle mr-2"></i>
                {{ session('error') }}
            </div>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        {{-- Left Column: Route List --}}
        <div class="col-xl-4 col-lg-5 col-md-12 mb-30">
            <div class="pd-20 card-box height-100-p shadow-sm border-0">
                <div class="d-flex justify-content-between align-items-center mb-20">
                    <h4 class="h5 mb-0 text-dark">Transport Routes</h4>
                    <a href="{{ route('showMainPanel', ['client' => $client]) }}" class="btn btn-sm btn-primary shadow-sm">
                        <i class="fa fa-plus"></i> Add New
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table hover">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 font-12 text-uppercase">Route Info</th>
                                <th class="border-0 font-12 text-uppercase text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($routes as $item)
                            @php
                                // HIGHLIGHT LOGIC: Compare both route name and session from URL
                                $isSelected = (isset($selectedRout) && $selectedRout == $item['route'] && request('session') == $item['session']);
                            @endphp
                            <tr class="{{ $isSelected ? 'table-active-route' : '' }}">
                                <td class="align-middle">
                                    <div class="d-flex flex-column">
                                        <span class="font-weight-bold {{ $isSelected ? 'text-primary' : 'text-dark' }} mb-1">
                                            <i class="fa fa-road mr-2"></i>{{ $item['route'] }}
                                            @if($isSelected)
                                                <span class="badge badge-primary ml-2 animate-pulse">Editing</span>
                                            @endif
                                        </span>
                                        <small class="text-muted">
                                            <i class="fa fa-calendar-o mr-1"></i> Session: {{ $item['session'] ?? 'N/A' }}
                                        </small>
                                    </div>
                                </td>
                                <td class="text-right align-middle">
                                    <div class="btn-group btn-group-sm">
                                        {{-- Edit Link --}}
                                        <a href="{{ route('updateRoute', ['client' => $client, 'slug' => $item['route'], 'session' => $item['session']]) }}" 
                                           class="btn {{ $isSelected ? 'btn-primary' : 'btn-outline-info' }}" title="Edit Stoppages">
                                            <i class="fa fa-edit"></i>
                                        </a>

                                        {{-- Duplicate Button --}}
                                        <button type="button" class="btn btn-outline-secondary ml-1 btn-duplicate" 
                                                title="Duplicate Route" 
                                                data-toggle="modal" 
                                                data-target="#duplicateModal"
                                                data-route="{{ $item['route'] }}"
                                                data-session="{{ $item['session'] }}">
                                            <i class="fa fa-copy"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Tabs Panel --}}
        <div class="col-xl-8 col-lg-7 col-md-12 mb-30">
            <div class="card-box height-100-p overflow-hidden shadow-sm border-0">
                <div class="profile-tab height-100-p">
                    <div class="tab height-100-p">
                        <ul class="nav nav-tabs customtab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#add_route" role="tab">
                                    {{ isset($selectedRout) && $selectedRout ? 'Edit Route' : 'Add Route' }}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#masterview" role="tab">Stoppages</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#add_vehicle" role="tab">Vehicles</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="add_route" role="tabpanel">
                                <div class="pd-20">
                                    @include('dashboard.transport.add_route', [
                                        'selectedStopages' => $selectedStopages,
                                        'selectedRout' => $selectedRout
                                    ])
                                </div>
                            </div>
                            <div class="tab-pane fade" id="masterview" role="tabpanel">
                                <div class="pd-20">
                                    @include('dashboard.transport.master_view', ['allStopages' => $allStopages])
                                </div>
                            </div>
                            <div class="tab-pane fade" id="add_vehicle" role="tabpanel">
                                <div class="pd-20">
                                    @include('dashboard.transport.add_vehicle')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Duplicate Route Modal --}}
<div class="modal fade" id="duplicateModal" tabindex="-1" role="dialog" aria-labelledby="duplicateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="duplicateModalLabel">Duplicate Route Entries</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('duplicateRoute', ['client' => $client]) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="weight-600">Route to Copy</label>
                        <input type="text" id="modal_route_display" class="form-control" readonly style="background-color: #f8f9fa;">
                        <input type="hidden" name="old_route_name" id="modal_route_input">
                    </div>
                    
                    <div class="form-group">
                        <label class="weight-600">Source Session (Copying From)</label>
                        <input type="text" id="modal_session_display" class="form-control" readonly style="background-color: #f8f9fa;">
                        <input type="hidden" name="old_session" id="modal_session_input">
                    </div>

                    <div class="form-group">
                        <label class="weight-600">Target Session (Creating Into) <span class="text-danger">*</span></label>
                        <input type="text" name="new_session" class="form-control" value="2026-2027" readonly>
                        <small class="text-muted">This duplicates stoppages from the source session into 2026-2027.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Confirm & Duplicate</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('.btn-duplicate').on('click', function() {
            var routeName = $(this).data('route');
            var sessionName = $(this).data('session');
            
            $('#modal_route_display').val(routeName);
            $('#modal_route_input').val(routeName);
            $('#modal_session_display').val(sessionName);
            $('#modal_session_input').val(sessionName);
        });
    });
</script>

<style>
    /* HIGHLIGHT STYLES */
    .table-active-route {
        background-color: #f0f7ff !important;
        border-left: 5px solid #007bff;
        box-shadow: inset 0 0 10px rgba(0,123,255,0.05);
    }
    
    .animate-pulse {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.6; }
        100% { opacity: 1; }
    }

    /* GENERAL STYLES */
    .card-box { border-radius: 10px; border: 1px solid #f0f0f0; }
    .nav-tabs.customtab .nav-link { border: none; padding: 15px 20px; color: #6c757d; }
    .nav-tabs.customtab .nav-link.active { border-bottom: 3px solid #007bff; color: #007bff; font-weight: bold; background: none; }
    .table thead th { border-top: none; padding: 12px; background-color: #fbfbfb; }
    .btn-outline-info:hover { background-color: #17a2b8; color: #fff; }
    .btn-outline-secondary:hover { background-color: #6c757d; color: #fff; }
    .modal-content { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    .weight-600 { font-weight: 600; }
</style>
@endsection