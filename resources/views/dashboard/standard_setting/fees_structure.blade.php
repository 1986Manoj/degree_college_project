@extends('layouts.dashboardapp')

@section('content')
@php
    $selectedFeesSetup  = session('selectedFeesSetup') ?? null;
@endphp

<style>
    /* Modern Dashboard UI */
    .custom-card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: #fff; margin-bottom: 30px; overflow: hidden; }
    .card-header-gradient { background: linear-gradient(45deg, #1e3a8a, #3b82f6); color: white; padding: 1.5rem; border: none; }
    .section-label { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: #475569; letter-spacing: 1px; border-left: 4px solid #3b82f6; padding-left: 10px; margin: 25px 0 15px; }

    /* Strict Downward Dropdowns Fix */
    .bootstrap-select .dropdown-menu { margin-top: 5px !important; top: 100% !important; bottom: auto !important; }
    .dropup .dropdown-menu, .allow-upwards .dropdown-menu { bottom: auto !important; top: 100% !important; margin-bottom: 0 !important; }

    /* Table Styling */
    .table-modern thead th { background-color: #f8fafc; text-transform: uppercase; font-size: 0.65rem; color: #64748b; padding: 15px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
    .table-modern tbody td { padding: 12px 15px; vertical-align: middle; font-size: 0.8rem; color: #334155; border-bottom: 1px solid #f1f5f9; }
    .table-modern tbody tr:hover { background-color: #f1f5f9; transition: 0.2s; }

    /* Form & Badges */
    .badge-soft { padding: 5px 10px; border-radius: 6px; font-weight: 600; font-size: 10px; }
    .badge-soft-success { background: #dcfce7; color: #15803d; }
    .badge-soft-primary { background: #e0f2fe; color: #0369a1; }
    .form-control { border-radius: 8px; border: 1px solid #d1d5db; padding: 10px; height: auto; }
    .form-control:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }

    .hidden-column { display: none !important; }
    .filter-box { background: #f8fafc; border-radius: 10px; padding: 20px; margin-bottom: 20px; border: 1px solid #e2e8f0; }
    .btn-modern { border-radius: 8px; font-weight: 600; padding: 10px 25px; transition: 0.3s; }
</style>

<div class="container-fluid">
    <div class="card custom-card">
        <div class="card-header card-header-gradient d-flex justify-content-between align-items-center">
            <h4 class="text-white h4 mb-0"><i class="dw dw-settings mr-2"></i> Fees Configuration Setup</h4>
            <span class="badge badge-light px-3 py-2 text-primary font-weight-bold">Status: {{ $selectedFeesSetup ? 'Editing Mode' : 'New Entry' }}</span>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ url("{$client}/feessetup") }}">
                @csrf
                <input type="hidden" name="slug" value="{{$selectedFeesSetup ? $selectedFeesSetup->slug : ''}}" required>

                @if(session('success')) <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div> @endif
                @if(session('error')) <div class="alert alert-danger border-0 shadow-sm mb-4">{{ session('error') }}</div> @endif

                <div class="section-label">General Information</div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Fees Name</label>
                        <input type="text" name="fees_name" value="{{$selectedFeesSetup ? $selectedFeesSetup->fees_name : ''}}" class="form-control" placeholder="e.g. Admission Fee">
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Fees Type</label>
                        <select name="fees_type" class="form-control">
                            @foreach($feestypes as $fees)
                            <option value="{{$fees->fees_slug}}" {{ $selectedFeesSetup && $selectedFeesSetup->fees_type == $fees->fees_slug ? 'selected' : '' }}>{{$fees->fees_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold text-primary">Student Type</label>
                        <select name="student_type" class="form-control font-weight-bold border-primary">
                            <option value="ALL" {{ $selectedFeesSetup && $selectedFeesSetup->student_type == 'ALL' ? 'selected' : '' }}>ALL</option>
                            <option value="NEW" {{ $selectedFeesSetup && $selectedFeesSetup->student_type == 'NEW' ? 'selected' : '' }}>NEW</option>
                            <option value="OLD" {{ $selectedFeesSetup && $selectedFeesSetup->student_type == 'OLD' ? 'selected' : '' }}>OLD</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Session</label>
                        <select name="session" class="form-control">
                            @foreach($sessions as $session)
                            <option value="{{$session['value']}}" {{ $selectedFeesSetup && $selectedFeesSetup->session == $session['value'] ? 'selected' : '' }}>{{$session['label']}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="section-label">Applicability Scope</div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Course</label>
                        <select name="course_id" id="course_id" class="form-control">
                            <option value="">Select Course</option>
                            <option value="ALL" {{ ($selectedFeesSetup && $selectedFeesSetup->course_id == 'ALL') ? 'selected' : '' }}>ALL</option>
                            @if(isset($courses))
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ ($selectedFeesSetup && $selectedFeesSetup->course_id == $course->id) ? 'selected' : '' }}>{{ $course->course_name }} ({{ $course->course_short }})</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Year</label>
                        <select name="year" id="year" class="form-control">
                            @for($i = 1; $i <= 4; $i++)
                                <option value="{{ $i }}" {{ $selectedFeesSetup && $selectedFeesSetup->year == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Medium</label>
                        <select name="medium" class="form-control">
                            <option value="ALL" {{ ($selectedFeesSetup && $selectedFeesSetup->medium == 'ALL') ? 'selected' : '' }}>ALL</option>
                            @foreach($mediums as $medium)
                            <option value="{{$medium['value']}}" {{ $selectedFeesSetup && $selectedFeesSetup->medium == $medium['value'] ? 'selected' : '' }}>{{$medium['label']}}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- <div class="col-md-3">
                        <label class="small font-weight-bold">Stream</label>
                        <select name="stream" class="form-control">
                            @foreach(config('constants.STREAM') as $stream)
                            <option value="{{$stream['value']}}" {{ $selectedFeesSetup && $selectedFeesSetup->stream == $stream['value'] ? 'selected' : '' }}>{{$stream['label']}}</option>
                            @endforeach
                        </select>
                    </div> --}}

                       <div class="col-md-3">
                        <label class="small font-weight-bold text-primary">Fees Amount (₹)</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text bg-primary text-white font-weight-bold border-0">₹</span></div>
                            <input type="number" name="general_fees" value="{{$selectedFeesSetup ? $selectedFeesSetup->general_fees : ''}}" class="form-control font-weight-bold" required>
                        </div>
                    </div>
                </div>

                <div class="section-label">Pricing & Rules</div>
                <div class="row mb-4">

                    <div class="col-md-3">
                        <label class="small font-weight-bold">Show on Receipt</label>
                        <select name="show_on_receipt" class="form-control">
                            @foreach(config('constants.YES_NO_OPTION', []) as $item)
                            <option value='{{$item['value']}}' {{ $selectedFeesSetup && $selectedFeesSetup->show_on_receipt == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Active Status</label>
                        <select name="active_status" class="form-control">
                            @foreach(config('constants.YES_NO_OPTION', []) as $item)
                            <option value='{{$item['value']}}' {{ $selectedFeesSetup && $selectedFeesSetup->active_status == $item['value'] ? 'selected' : '' }}>{{$item['label']}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small font-weight-bold">Description</label>
                        <input type="text" name="description" value="{{$selectedFeesSetup ? $selectedFeesSetup->description : ''}}" class="form-control">
                    </div>
                    </div>
        </div>

                <div class="text-right">
                    <button type="submit" class="btn btn-primary btn-modern shadow-sm"><i class="fa fa-save mr-2"></i> Save Configuration</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card custom-card">
        <div class="card-header bg-white p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h4 class="h5 font-weight-bold text-dark mb-0">Fees Management Records</h4>
                <div class="d-flex" style="gap: 10px;">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                            <i class="fa fa-columns"></i> Columns
                        </button>
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow-lg" style="min-width: 250px;">
                            @php $tableCols = ['Fees Name', 'Fees Type', 'Course', 'Year', 'Stu. Type', 'Medium', 'Amount', 'Receipt', 'Status', 'Session']; @endphp
                            @foreach($tableCols as $idx => $name)
                            <div class="custom-control custom-checkbox mb-2">
                                <input type="checkbox" class="custom-control-input col-toggle" id="col{{$idx}}" data-column="{{$idx}}" checked>
                                <label class="custom-control-label small" for="col{{$idx}}">{{$name}}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <button onclick="exportReportPDF()" class="btn btn-danger btn-sm shadow-sm"><i class="fa fa-file-pdf-o mr-1"></i> Export PDF</button>
                </div>
            </div>

            <div class="filter-box mt-3">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="font-weight-bold text-muted xsmall mb-1">FILTER BY YEAR</label>
                        <select id="fClass" class="form-control form-control-sm" onchange="runLiveFilters()">
                            <option value="">All Years</option>
                            @for($i = 1; $i <= 4; $i++) <option value="{{$i}}">{{$i}}</option> @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="font-weight-bold text-muted xsmall mb-1">FILTER BY SESSION</label>
                        <select id="fSession" class="form-control form-control-sm" onchange="runLiveFilters()">
                                <option value="">All Sessions</option>
                                @foreach($sessions as $s) <option value="{{$s['label']}}" {{ getCurrentSession() == $s['value'] ? 'selected' : '' }}>{{$s['label']}}</option> @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 text-right">
                        <span class="badge badge-light p-2 border shadow-sm" id="recCount">Showing: {{ count($feesSetups) }} records</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern mb-0" id="feesTable">
                    <thead>
                        <tr>
                            <th>Fees Name</th>
                            <th>Fees Type</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Stu. Type</th>
                            <th>Medium</th>
                            <th>Amount</th>
                            <th>Receipt</th>
                            <th>Status</th>
                            <th>Session</th>
                            <th class="text-right pr-4">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($feesSetups as $fees)
                        <tr class="data-row">
                            <td class="font-weight-bold text-dark">{{ $fees->fees_name }}</td>
                            <td><span class="badge badge-light border shadow-sm">{{ $fees->fees_type }}</span></td>
                            <td class="font-weight-bold">{{ $fees->course_id === 'ALL' ? 'ALL' : (optional($fees->course)->course_short ?? $fees->course) }}</td>
                            <td class="row-class">{{ $fees->year }}</td>
                            <td><span class="badge badge-info shadow-sm" style="font-size: 9px;">{{ $fees->student_type ?? 'ALL' }}</span></td>
                            <td>{{ $fees->medium }}</td>
                            <td class="font-weight-bold text-primary">₹{{ number_format($fees->general_fees, 0) }}</td>
                            <td>{{ $fees->show_on_receipt }}</td>
                            <td>
                                @if($fees->active_status == 'YES')
                                    <span class="badge-soft badge-soft-success">ACTIVE</span>
                                @else
                                    <span class="badge badge-light text-muted" style="font-size: 9px;">INACTIVE</span>
                                @endif
                            </td>
                            <td class="row-session">{{ $fees->session }}</td>
                            <td class="text-right pr-4">
                                <a href="{{ route('edit_fees_setup', ['client' => $client, 'slug' => $fees->slug]) }}" class="btn btn-sm btn-light border rounded-circle text-primary"><i class="fa fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
    // 1. Live Filtering
    document.addEventListener('DOMContentLoaded', function() {
        runLiveFilters();
    });

    function runLiveFilters() {
        let classVal = document.getElementById('fClass').value.toLowerCase();
        let sessionVal = document.getElementById('fSession').value.toLowerCase();
        let rows = document.querySelectorAll('.data-row');
        let count = 0;

        rows.forEach(row => {
            let rowC = row.querySelector('.row-class').innerText.toLowerCase();
            let rowS = row.querySelector('.row-session').innerText.toLowerCase();
            let match = (classVal === "" || rowC.includes(classVal)) && (sessionVal === "" || rowS.includes(sessionVal));
            row.style.display = match ? "" : "none";
            if(match) count++;
        });
                            document.getElementById('recCount').innerText = `Showing: ${count} records`;
    }

    // 2. Column Visibility Toggle
    document.querySelectorAll('.col-toggle').forEach(cb => {
        cb.addEventListener('change', function() {
            let idx = this.dataset.column;
            document.querySelectorAll('#feesTable tr').forEach(row => {
                let cell = row.children[idx];
                if(this.checked) cell.classList.remove('hidden-column');
                else cell.classList.add('hidden-column');
            });
        });
    });

    // 3. Strict Downward Dropdowns (jQuery fix for Bootstrap)
    $('.dropdown').on('show.bs.dropdown', function () {
        $(this).find('.dropdown-menu').css({ 'top': '100%', 'bottom': 'auto' });
    });

    // 4. PDF Export (A3 Landscape for 12 Columns)
    function exportReportPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF('l', 'mm', 'a3');
        doc.setFontSize(16);
        doc.text("Fees Configuration Detailed List", 14, 15);

        let activeIdx = [];
        document.querySelectorAll('.col-toggle:checked').forEach(c => activeIdx.push(parseInt(c.dataset.column)));

        doc.autoTable({
            html: '#feesTable',
            startY: 25,
            columns: activeIdx.map(i => ({ header: document.querySelectorAll('#feesTable th')[i].innerText, dataKey: i })),
            didParseCell: function(data) {
                if (data.section === 'body' && data.cell.text[0].includes('₹')) {
                    data.cell.text[0] = data.cell.text[0].replace('₹', 'Rs. ');
                }
            },
            headStyles: { fillColor: [30, 58, 138] },
            styles: { fontSize: 7.5, cellPadding: 2 }
        });

        doc.save("Fees_Configuration_Report.pdf");
    }

</script>

@endsection
