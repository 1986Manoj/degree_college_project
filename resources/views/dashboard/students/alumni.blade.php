@extends('layouts.dashboardapp')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="pd-20 card-box mb-30 shadow-sm">
    <div class="pb-20">
        <table class="table hover data-table-export nowrap stripe" id="alumniTable">
            <thead>
                <tr class="bg-light text-uppercase">
                    <th class="table-plus datatable-nosort">Student Identity</th>
                    <th>Class</th>
                    <th>Father Name</th>
                    <th>Gender/Category</th>
                    <th>Contact No</th>
                    <th class="datatable-nosort text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                @php
                    $fullName = getFullName($student->first_name, $student->middle_name, $student->last_name);
                    $dueFees = $student->curr_session_due_fees ?? 0;
                @endphp
                <tr>
                    <td class="table-plus">
                        <div class="name-avatar d-flex align-items-center">
                            <div class="avatar mr-3">
                                <img src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}" class="border-radius-100 shadow-sm border" width="50" height="50">
                            </div>
                            <div class="txt">
                                <div class="weight-600 font-16 text-dark">{{ $fullName }}</div>
                                <small class="text-muted"><i class="fa fa-id-badge"></i> {{ $student->roll_no }}</small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge badge-pill badge-outline-primary px-3">{{ $student->schoolClass->class_name }}</span></td>
                    <td>{{ $student->father_name }}</td>
                    <td>
                        <small><i class="fa {{ $student->gender === 'M' ? 'fa-mars text-blue' : 'fa-venus text-danger' }}"></i> {{ $student->gender === 'M' ? 'Male' : 'Female' }}</small><br>
                        <small class="text-muted">{{ $student->category }}</small>
                    </td>
                    <td><a href="tel:{{ $student->father_contact }}" class="text-blue"><i class="fa fa-phone"></i> {{ $student->father_contact }}</a></td>
                    <td class="text-right">
                        <div class="dropdown">
                            <a class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle text-secondary" href="#" role="button" data-toggle="dropdown">
                                <i class="dw dw-more"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list shadow border-0">
                                <a class="dropdown-item" href="{{ url($client . '/students') }}/{{ $student->roll_no }}"><i class="dw dw-eye"></i> View Profile</a>
                               {{-- <a class="dropdown-item" href="{{ route('showStudentProfile', ['client' => $client, 'id' => $student->roll_no]) }}">
                                    <i class="dw dw-eye"></i> New View Profile
                                </a> --}}
                                {{-- <a class="dropdown-item view-dues-trigger" href="javascript:void(0)"
                                   data-roll="{{ $student->roll_no }}" data-name="{{ $fullName }}"
                                   data-class="{{ $student->schoolClass->class_name }}"
                                   data-section="{{ $student->section ?? 'A' }}"
                                   data-father="{{ $student->father_name }}">
                                    <i class="dw dw-money-2 text-primary"></i> Student Fee Ledger
                                </a> --}}
                                <a href="javascript:void(0)" class="dropdown-item tc-validation-trigger" data-due="{{ $dueFees }}" data-name="{{ $fullName }}"
                                   data-url="{{ route('transferCertificate', ['client' => $client, 'id' => $student->roll_no]) }}">
                                    <i class="dw dw-certificate"></i> Issue TC
                                </a>
                                <div class="dropdown-divider"></div>
                                <button type="button" class="dropdown-item text-danger confirm-delete-btn" data-id="{{ $student->id }}" data-name="{{ $fullName }}">
                                    <i class="dw dw-delete-3"></i> Delete
                                </button>
                                <form id="delete-form-{{ $student->id }}" action="{{ route('student.destroy', ['client' => $client, 'id' => $student->id]) }}" method="POST" style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="duesModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" style="color:white;">Student Fee Ledger</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-3 bg-light py-3 no-print mx-0 rounded border">
                    <div class="col-md-5"><label class="weight-600">From Month</label><select class="form-control" id="fromMonth"></select></div>
                    <div class="col-md-5"><label class="weight-600">To Month</label><select class="form-control" id="toMonth"></select></div>
                    <div class="col-md-2"><label>&nbsp;</label><button class="btn btn-primary btn-block" onclick="applyMonthFilter()">Filter</button></div>
                </div>

                <div id="printableArea">

                    <div class="row mb-3 px-2">
                        <div class="col-md-12">
                            <div class="p-3 border rounded bg-white shadow-sm" style="border-left: 5px solid #1b00ff !important;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1"><strong>Student:</strong> <span id="modalStudentName" class="text-primary font-weight-bold"></span></p>
                                        <p class="mb-1"><strong>Father:</strong> <span id="modalFatherName"></span></p>
                                    </div>
                                    <div class="col-md-6 text-md-right">
                                        <p class="mb-1"><strong>Roll No:</strong> <span id="modalRollNo"></span></p>
                                        <p class="mb-1"><strong>Class:</strong> <span id="modalClassSection"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="summary-print-row mb-4">
                        <table class="table table-bordered text-center mb-0">
                            <tr class="bg-light">
                                <th width="25%">Total Actual</th>
                                <th width="25%">Total Discount</th>
                                <th width="25%">Total Paid</th>
                                <th width="25%">Balance Due</th>
                            </tr>
                            <tr>
                                <td id="headerActual" class="font-20 weight-700">₹0.00</td>
                                <td id="headerDiscount" class="font-20 weight-700 text-info">₹0.00</td>
                                <td id="headerPaid" class="font-20 weight-700 text-success">₹0.00</td>
                                <td id="headerDue" class="font-20 weight-700 text-danger">₹0.00</td>
                            </tr>
                        </table>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-light text-center">
                                <tr>
                                    <th>Month</th>
                                    <th>Fee Type</th>
                                    <th>Status</th>
                                    <th>DOS</th>
                                    <th class="text-right">Actual</th>
                                    <th class="text-right">Discount</th>
                                    <th class="text-right">Paid</th>
                                    <th class="text-right">Due</th>
                                </tr>
                            </thead>
                            <tbody id="apiTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printFeeReport()"><i class="fa fa-print"></i> Print Statement</button>
            </div>
        </div>
    </div>
</div>

<script>
let rawApiResponse = null;
let currentStudent = {};
const monthsOrder = ["April", "May", "June", "July", "August", "September", "October", "November", "December", "January", "February", "March"];

$(window).on('load', function() {
    if (!$.fn.DataTable.isDataTable('#alumniTable')) {
        $('#alumniTable').DataTable({ responsive: true, autoWidth: false });
    }

    $(document).on('click', '.tc-validation-trigger', function() {

        let due = parseFloat($(this).data('due'));
        if (due > 0) {
            Swal.fire({ icon: 'error', title: 'Action Denied', text: `Please clear ₹${due.toFixed(2)} before issuing TC.` });
        } else { window.location.href = $(this).data('url'); }
    });

    $(document).on('click', '.view-dues-trigger', function() {
        currentStudent = {
            roll: $(this).data('roll'),
            name: $(this).data('name'),
            class: $(this).data('class'),
            section: $(this).data('section'),
            father: $(this).data('father')
        };

        // Update UI placeholders in Modal
        $('#modalStudentName').text(currentStudent.name);
        $('#modalFatherName').text(currentStudent.father);
        $('#modalRollNo').text(currentStudent.roll);
        $('#modalClassSection').text(currentStudent.class + ' (' + currentStudent.section + ')');


        $('#apiTableBody').html('<tr><td colspan="8" class="text-center">Processing...</td></tr>');
        $('#duesModal').modal('show');
        $.get(`https://sniic.in/api/student_info/{{$client}}?roll_no=${currentStudent.roll}`, function(res) {
            rawApiResponse = res.student_info.Monthly_summary;
            populateMonthDropdowns();
            renderTable("April", "March");
        });
    });

    $(document).on('click', '.confirm-delete-btn', function() {
        let id = $(this).data('id');
        let name = $(this).data('name');
        Swal.fire({
            title: 'Are you sure?',
            text: `Delete ${name} permanently?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33'
        }).then((result) => { if (result.isConfirmed) { $(`#delete-form-${id}`).submit(); } });
    });
});

function populateMonthDropdowns() {
    let opts = ''; monthsOrder.forEach(m => { opts += `<option value="${m}">${m}</option>`; });
    $('#fromMonth').html(opts).val("April"); $('#toMonth').html(opts).val("March");
}

function applyMonthFilter() { renderTable($('#fromMonth').val(), $('#toMonth').val()); }

/**
 * Enhanced Status Logic:
 * Paid: Due 0
 * Pending: Due is equal to Actual
 * Partial: Payment or Discount exists but Dues remain
 */
function getStatusBadge(actual, paid, due) {
    let act = parseFloat(actual) || 0;
    let d = parseFloat(due) || 0;

    if (d <= 0) return '<span class="badge badge-success">PAID</span>';
    if (d === act) return '<span class="badge badge-danger">PENDING</span>';
    return '<span class="badge badge-warning text-white" style="background-color:#f39c12">PARTIAL</span>';
}

function renderTable(start, end) {
    if (!rawApiResponse) return;
    let html = '';
    let totals = { actual: 0, disc: 0, paid: 0, due: 0 };
    let sIdx = monthsOrder.indexOf(start), eIdx = monthsOrder.indexOf(end);
    if(sIdx > eIdx) [sIdx, eIdx] = [eIdx, sIdx];

    for (let i = sIdx; i <= eIdx; i++) {
        let m = monthsOrder[i], data = rawApiResponse[m];
        if(!data) continue;

        if (data.monthlyFeesBreakdown && data.monthlyFeesBreakdown.length > 0) {
            let isFirst = true;
            data.monthlyFeesBreakdown.forEach(item => {
                let act = parseFloat(item.actual_fees || 0);
                let p = parseFloat(item.paid_amount || 0);
                let disc = parseFloat(item.discount || 0);
                let d = act - (p + disc);
                if(d < 0) d = 0;

                html += `<tr>
                    <td>${isFirst ? '<b>'+m+'</b>' : ''}</td>
                    <td>${item.fees_type}</td>
                    <td class="text-center">${getStatusBadge(act, p, d)}</td>
                    <td class="text-center">${item.dos || '-'}</td>
                    <td class="text-right">₹${act.toFixed(2)}</td>
                    <td class="text-right text-info">₹${disc.toFixed(2)}</td>
                    <td class="text-right text-success">₹${p.toFixed(2)}</td>
                    <td class="text-right text-danger">₹${d.toFixed(2)}</td>
                </tr>`;

                totals.actual += act;
                totals.disc += disc;
                totals.paid += p;
                totals.due += d;
                isFirst = false;
            });
        } else {
            // Fallback for empty months (Pending)
            let act = parseFloat(data.totalFees || 0);
            let p = parseFloat(data.totalPaidFees || 0);
            let disc = parseFloat(data.totalDiscountFees || 0);
            let d = act - (p + disc);
            if(d < 0) d = 0;

            html += `<tr class="table-light">
                <td><b>${m}</b></td>
                <td>Monthly Fees</td>
                <td class="text-center">${getStatusBadge(act, p, d)}</td>
                <td class="text-center">-</td>
                <td class="text-right">₹${act.toFixed(2)}</td>
                <td class="text-right text-info">₹${disc.toFixed(2)}</td>
                <td class="text-right text-success">₹${p.toFixed(2)}</td>
                <td class="text-right text-danger">₹${d.toFixed(2)}</td>
            </tr>`;

            totals.actual += act;
            totals.paid += p;
            totals.disc += disc;
            totals.due += d;
        }
    }
    $('#apiTableBody').html(html);
    $('#headerActual').text(`₹${totals.actual.toFixed(2)}`);
    $('#headerDiscount').text(`₹${totals.disc.toFixed(2)}`);
    $('#headerPaid').text(`₹${totals.paid.toFixed(2)}`);
    $('#headerDue').text(`₹${totals.due.toFixed(2)}`);
}

function printFeeReport() {
    const content = document.getElementById('printableArea').innerHTML;
    const logoUrl = "{{ asset(getSchoolLogo($client)) }}";
    const win = window.open('', '_blank');
    win.document.write(`
        <html><head><link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <style>
            @media print { .no-print { display: none; } }
            body { padding: 30px; font-size: 11px; color: #333; }
            .school-header { display: flex; align-items: center; border-bottom: 2px solid #1b00ff; padding-bottom: 10px; margin-bottom: 15px; }
            .header-text { text-align: center; flex-grow: 1; margin-right: 70px; }
            .info-box { background: #f8f9fa !important; padding: 10px; border: 1px solid #ddd; margin-bottom: 15px; }
            .sig { margin-top: 50px; float: right; width: 200px; text-align: center; border-top: 1px solid #000; font-weight: bold; }
        </style></head><body>
        <div class="school-header">
             <img src="${logoUrl}" style="height:70px; width:70px; border-radius:10px; object-fit:contain;">
             <div class="header-text">
                <h2 class="mb-0">{{ getSchoolName($client)}}</h2>
                <p class="mb-0 font-weight-bold">STUDENT FEE ACCOUNT STATEMENT</p>
                <small>Session: {{getCurrentSession()}} | Date: ${new Date().toLocaleDateString()}</small>
             </div>
        </div>

        ${content}
        <div class="sig">Authorized Signature</div>
        </body></html>
    `);
    win.document.close();
    setTimeout(() => { win.focus(); win.print(); }, 700);
}
</script>
@endsection
