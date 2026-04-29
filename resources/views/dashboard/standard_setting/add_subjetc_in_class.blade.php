@extends('layouts.dashboardapp')

@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<style>
    :root {
        --primary-indigo: #4f46e5;
        --card-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.1);
    }

    body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }

    .sticky-sidebar {
        position: sticky;
        top: 20px;
        height: calc(100vh - 40px);
    }

    .custom-scroll {
        overflow-y: auto;
        height: calc(100vh - 280px);
        padding-right: 5px;
    }

    /* List Items Styling */
    .list-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 15px;
        margin-bottom: 8px;
        cursor: grab;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.2s;
    }

    .list-item:hover {
        border-color: var(--primary-indigo);
        background: #f8fafc;
    }

    .handle { cursor: grab; color: #cbd5e1; padding: 10px; }

    /* Drop Zone Area */
    .drop-zone {
        min-height: 450px;
        background: #fff;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        padding: 20px;
    }

    .count-badge {
        background: var(--primary-indigo);
        color: white;
        padding: 2px 8px;
        border-radius: 20px;
        font-size: 11px;
    }

    .allocated-history-item {
        padding: 12px;
        border-radius: 8px;
        background: #fff;
        margin-bottom: 8px;
        border: 1px solid #e2e8f0;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
    }

    .allocated-history-item.active {
        background: #eef2ff;
        border-color: var(--primary-indigo);
        border-left: 5px solid var(--primary-indigo);
    }

    .filter-card {
        background: #fff;
        border-radius: 12px;
        border-top: 4px solid var(--primary-indigo);
        box-shadow: var(--card-shadow);
    }
</style>

<div class="container-fluid py-4">
    <form action="{{ route('storeClassSubjectAllocation', ['client' => $client]) }}" method="POST" id="mainForm">
        @csrf

        <div class="card filter-card mb-4 shadow-sm">
            <div class="card-body p-3">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="small fw-bold text-muted">SELECT TARGET CLASSES (IDs BASED)</label>
                        <select name="classes[]" id="class-selector" class="selectpicker form-control" multiple data-live-search="true" data-container="body" required>
                            @foreach($schoolclasses as $class)
                                <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7 text-end">
                        <button type="submit" class="btn btn-dark rounded-pill px-5 fw-bold shadow-sm">Save Allotment</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3">
                <div class="sticky-sidebar">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-muted small text-uppercase">Allocated History</span>
                            <button type="button" class="btn btn-sm btn-light rounded-circle" onclick="loadHistory()"><i class="fas fa-sync-alt"></i></button>
                        </div>
                        <div class="card-body p-2 bg-light custom-scroll" style="height: calc(100vh - 120px);">
                            <div id="allocated-classes-list"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="sticky-sidebar">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="card-header bg-white py-3 border-bottom">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold text-muted small text-uppercase">Pool <span class="count-badge" id="pool-count">0</span></span>
                            </div>
                            <div class="row g-1 mb-2">
                                <div class="col-6">
                                    <select id="streamFilter" class="form-control form-control-sm">
                                        <option value="">All Streams</option>
                                        <option value="ART">ART</option>
                                        <option value="SCIENCE">SCIENCE</option>
                                        <option value="COMMERCE">COMMERCE</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <input type="text" id="searchSub" class="form-control form-control-sm" placeholder="Search...">
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary w-100 fw-bold shadow-sm py-2" onclick="moveAllVisibleToWorkspace()">
                                Move Filtered Subjects <i class="fas fa-angle-double-right ms-1"></i>
                            </button>
                        </div>
                        <div class="card-body p-2 bg-light custom-scroll" id="subject-pool">
                            @foreach($subjects as $subject)
                            <div class="list-item shadow-sm"
                                 data-code="{{ $subject->subject_code }}"
                                 data-name="{{ $subject->subject_name }}"
                                 data-stream="{{ $subject->stream }}"
                                 data-type="{{ $subject->subject_type }}">
                                <div>
                                    <span class="d-block fw-bold small text-dark">{{ $subject->subject_name }} <span class="text-primary" style="font-size: 10px;">({{ $subject->subject_type }})</span></span>
                                    <small class="text-muted fw-bold" style="font-size: 10px;">{{ $subject->subject_code }}</small>
                                </div>
                                <i class="fas fa-grip-vertical handle"></i>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted small text-uppercase">Selected <span class="count-badge" id="selected-count">0</span></span>
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 11px;" onclick="removeAllFromWorkspace()">Clear All</button>
                    </div>
                    <div class="card-body">
                        <div id="drop-zone" class="drop-zone d-flex flex-column gap-2">
                            <div class="text-center py-5 empty-msg">
                                <i class="fas fa-hand-holding fa-2x text-muted opacity-25 mb-3"></i>
                                <h6 class="text-muted fw-bold">Drag Subjects Here</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
    const clientSlug = "{{ $client }}";
    const poolEl = document.getElementById('subject-pool');
    const workspaceEl = document.getElementById('drop-zone');

    document.addEventListener('DOMContentLoaded', function() {

        // --- POOL INITIALIZATION ---
        new Sortable(poolEl, {
            group: 'subjects-shared',
            animation: 150,
            handle: '.handle',
            onEnd: updateCounters
        });

        // --- WORKSPACE INITIALIZATION ---
        new Sortable(workspaceEl, {
            group: 'subjects-shared',
            animation: 150,
            onAdd: function (evt) {
                const item = evt.item;
                const code = item.getAttribute('data-code');
                const name = item.getAttribute('data-name');
                const type = item.getAttribute('data-type') || '';

                // UI Transformation for Workspace
                item.innerHTML = `
                    <div class="w-100 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold small text-primary">${name} ${type ? `<span class="text-muted" style="font-size: 10px;">(${type})</span>` : ''}</span><br>
                            <small class="text-muted">${code}</small>
                        </div>
                        <input type="hidden" name="subjects[]" value="${code}">
                        <i class="fas fa-times-circle text-danger" style="cursor:pointer" onclick="returnToPool(this)"></i>
                    </div>
                `;
                updateCounters();
            },
            onRemove: updateCounters
        });

        loadHistory();
        updateCounters();
    });

    // Return item to pool
    function returnToPool(btn) {
        const item = btn.closest('.list-item');
        const code = item.getAttribute('data-code');
        const name = item.getAttribute('data-name');
        const type = item.getAttribute('data-type') || '';

        item.innerHTML = `
            <div>
                <span class="d-block fw-bold small text-dark">${name} ${type ? `<span class="text-primary" style="font-size: 10px;">(${type})</span>` : ''}</span>
                <small class="text-muted fw-bold" style="font-size: 10px;">${code}</small>
            </div>
            <i class="fas fa-grip-vertical handle"></i>
        `;

        poolEl.appendChild(item);
        runFilters(); // Wapas pool me aane par current filter search apply karein
        updateCounters();
    }

    function updateCounters() {
        const poolCount = poolEl.querySelectorAll('.list-item').length;
        const selectedCount = workspaceEl.querySelectorAll('.list-item').length;

        document.getElementById('pool-count').innerText = poolCount;
        document.getElementById('selected-count').innerText = selectedCount;

        document.querySelector('.empty-msg').style.display = selectedCount > 0 ? 'none' : 'block';
    }

    // Filter Logic
    function runFilters() {
        const streamVal = document.getElementById('streamFilter').value.toLowerCase();
        const searchVal = document.getElementById('searchSub').value.toLowerCase();

        document.querySelectorAll('#subject-pool .list-item').forEach(item => {
            const stream = item.getAttribute('data-stream').toLowerCase();
            const text = item.textContent.toLowerCase();
            const matchStream = streamVal === "" || stream === streamVal;
            const matchSearch = text.includes(searchVal);
            item.style.display = (matchStream && matchSearch) ? 'flex' : 'none';
        });
    }

    // Move all visible/filtered items from pool to workspace
    function moveAllVisibleToWorkspace() {
        const visibleItems = Array.from(poolEl.querySelectorAll('.list-item')).filter(item => item.style.display !== 'none');

        visibleItems.forEach(item => {
            const code = item.getAttribute('data-code');
            const name = item.getAttribute('data-name');
            const type = item.getAttribute('data-type') || '';

            item.innerHTML = `
                <div class="w-100 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small text-primary">${name} ${type ? `<span class="text-muted" style="font-size: 10px;">(${type})</span>` : ''}</span><br>
                        <small class="text-muted">${code}</small>
                    </div>
                    <input type="hidden" name="subjects[]" value="${code}">
                    <i class="fas fa-times-circle text-danger" style="cursor:pointer" onclick="returnToPool(this)"></i>
                </div>
            `;
            item.style.display = ''; // Reset display property taaki selected zone me hide na rahe
            workspaceEl.appendChild(item);
        });
        updateCounters();
    }

    // Remove all items from workspace back to pool
    function removeAllFromWorkspace() {
        const items = Array.from(workspaceEl.querySelectorAll('.list-item'));
        items.forEach(item => returnToPool(item.querySelector('.fa-times-circle')));
    }

    document.getElementById('streamFilter').addEventListener('change', runFilters);
    document.getElementById('searchSub').addEventListener('keyup', runFilters);

    // --- HISTORY LOAD (IDs BASED) ---
    function loadHistory() {
        fetch(`/${clientSlug}/getAllocatedClasses`)
            .then(res => res.json())
            .then(data => {
                const list = document.getElementById('allocated-classes-list');
                list.innerHTML = data.map(item => `
                    <div class="allocated-history-item shadow-sm" onclick="patchData(event, '${item.class_id}')">
                        <i class="fas fa-folder text-primary me-2"></i> ${item.class_name}
                    </div>
                `).join('');
            });
    }

    // --- PATCH DATA (IDs BASED) ---
    function patchData(event, classId) {
        document.querySelectorAll('.allocated-history-item').forEach(el => el.classList.remove('active'));
        event.currentTarget.classList.add('active');

        // Select matching class in dropdown
        $('#class-selector').selectpicker('val', [classId]);

        workspaceEl.innerHTML = '<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-2x text-muted"></i></div>';

        fetch(`/${clientSlug}/getClassAllocationDetails?class_id=${classId}`)
            .then(res => res.json())
            .then(data => {
                workspaceEl.innerHTML = '';
                Object.values(data).forEach(group => {
                    group.subjects.forEach(sub => {
                        // Remove from pool if existing there
                        const existingInPool = poolEl.querySelector(`[data-code="${sub.subject_slug}"]`);
                        if(existingInPool) existingInPool.remove();

                        const div = document.createElement('div');
                        div.className = 'list-item shadow-sm';
                        div.setAttribute('data-code', sub.subject_slug);
                        div.setAttribute('data-name', sub.subject_name);
                        const subType = sub.subject_type || '';
                        div.setAttribute('data-type', subType);
                        div.innerHTML = `
                            <div class="w-100 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold small text-primary">${sub.subject_name} ${subType ? `<span class="text-muted" style="font-size: 10px;">(${subType})</span>` : ''}</span><br>
                                    <small class="text-muted">${sub.subject_slug}</small>
                                </div>
                                <input type="hidden" name="subjects[]" value="${sub.subject_slug}">
                                <i class="fas fa-times-circle text-danger" style="cursor:pointer" onclick="returnToPool(this)"></i>
                            </div>
                        `;
                        workspaceEl.appendChild(div);
                    });
                });
                updateCounters();
            });
    }

    document.addEventListener('DOMContentLoaded', loadHistory);
</script>
@endsection
