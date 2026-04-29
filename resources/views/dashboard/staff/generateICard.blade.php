@extends('layouts.dashboardapp')

@section('content')
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --logo-top: 0px;
            --logo-left: 0px;
            --logo-size: 60px;
            --name-top: 0px;
            --name-left: 0px;

            --photo-width: 110px;
            --photo-height: 110px;

            --school-font-family: 'Poppins', sans-serif;
            --school-font-size: 16px;
            --school-font-color: #1a365d;

            --content-font-family: 'Poppins', sans-serif;
            --content-font-size: 13px;
            --content-font-color: #1a202c;
            --label-font-color: #4a5568;

            --card-width: 340px;
            --card-height: 550px;
            --wrapper-width: 50%;
            --bg-size: cover;
            --watermark-size: 150px;
            --watermark-opacity: 0.1;
            --watermark-display: none;
            --watermark-top: 0px;
            --watermark-left: 0px;
        }

        /* ================= MODERN UI STYLES ================= */
        body { background-color: #f4f7f6; }
        .setup-panel {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }
        .setup-section {
            background: #f8fafc;
            border-radius: 1rem;
            padding: 1.25rem;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.25rem;
            transition: all 0.2s ease;
        }
        .setup-section:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        }
        .modern-card {
            background: #ffffff;
            border-radius: 1.25rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.04);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }
        .bg-image-selector {
            border-radius: 0.75rem;
            transition: all 0.2s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border: 3px solid transparent;
        }
        .bg-image-selector:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(0,0,0,0.12);
        }
        .bg-image-selector.active {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
        }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .form-control-sm, .form-select-sm { border-radius: 0.5rem; border: 1px solid #cbd5e1; padding: 0.4rem 0.75rem; }
        .form-control-color { padding: 0.25rem; border-radius: 0.5rem; height: 35px; cursor: pointer; }
        .btn-modern { border-radius: 0.5rem; font-weight: 500; transition: all 0.2s ease; }
        .btn-modern:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .btn-outline-modern { border-color: #cbd5e1; color: #4a5568; background: #fff; }
        .btn-outline-modern:hover { background: #f8fafc; border-color: #94a3b8; color: #1e293b; }

        /* ================= COMMON STYLES ================= */

        #print-area {
            margin-top: 20px;
        }

        .id-card {
            width: var(--card-width);
            max-width: none;
            padding: 0;
            position: relative;
            overflow: hidden;
            background-size: var(--bg-size);
            background-position: center center;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            font-family: 'Poppins', sans-serif;
            border: 1px solid rgba(226, 232, 240, 0.8);
            margin: 0 auto;
            height: var(--card-height);
            transition: all 0.3s ease;
            color: #2d3748;
            background-repeat: no-repeat;
        }

        .watermark-logo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            margin-top: var(--watermark-top);
            margin-left: var(--watermark-left);
            width: var(--watermark-size);
            opacity: var(--watermark-opacity);
            display: var(--watermark-display);
            z-index: 1;
            pointer-events: auto;
            cursor: grab;
        }

        .watermark-logo:active {
            cursor: grabbing;
        }

        .school-header {
            text-align: center;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }

        .school-logo {
            height: var(--logo-size);
            width: var(--logo-size);
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            object-fit: cover;
            border: 2px solid #fff;
            display: inline-block;
            vertical-align: middle;

            position: relative;
            top: var(--logo-top);
            left: var(--logo-left);
            cursor: grab;
            z-index: 10;
        }

        .school-logo:active {
            cursor: grabbing;
        }

        .schoolname {
            display: inline-block;
            vertical-align: middle;
            margin-left: 10px;
            position: relative;
            top: var(--name-top);
            left: var(--name-left);
            cursor: grab;
            z-index: 10;
        }

        .schoolname:active {
            cursor: grabbing;
        }

        .schoolname h4 {
            font-family: var(--school-font-family);
            font-size: var(--school-font-size);
            color: var(--school-font-color);
            font-weight: 800;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.2;
            pointer-events: none;
        }

        /* Staff additions */
        .id-title {
            background-color: var(--school-font-color);
            color: #fff;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            padding: 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .photo-container {
            text-align: center;
            margin-top: 15px;
            position: relative;
        }

        .photo {
            width: var(--photo-width);
            height: var(--photo-height);
            margin: 0 auto;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .details-container {
            padding: 15px 20px;
        }

        .staff-name {
            font-size: 16px;
            font-weight: 800;
            text-align: center;
            color: var(--school-font-color);
            text-transform: uppercase;
            margin-bottom: 8px;
            font-family: var(--content-font-family);
        }

        .details-table {
            width: 100%;
            font-family: var(--content-font-family);
            font-size: var(--content-font-size);
            line-height: 1.4;
        }

        .details-table td {
            padding: 4px 0;
            vertical-align: top;
        }

        .details-table .label {
            font-weight: 600;
            color: var(--label-font-color);
            width: 32%;
        }

        .details-table .colon {
            font-weight: 600;
            color: #a0aec0;
            width: 5%;
            text-align: center;
        }

        .details-table .value {
            font-weight: 700;
            color: var(--content-font-color);
            width: 63%;
        }

        .footer-section {
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .signature-block {
            text-align: right;
            padding-right: 25px;
            padding-bottom: 8px;
        }

        .signature-block img {
            height: 35px;
            object-fit: contain;
        }

        .signature-block div {
            font-size: 11px;
            font-weight: 700;
            color: #4a5568;
            margin-top: 2px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .schooladdress {
            background: #1a365d;
            color: #ffffff;
            padding: 12px 15px;
            text-align: center;
        }

        .schooladdress h5 {
            font-size: 11px;
            font-weight: 400;
            margin: 0;
            line-height: 1.4;
            letter-spacing: 0.5px;
            color: #ffffff !important;
        }

        .id-card.landscape .card-body-flex {
            display: flex;
            align-items: center;
            padding-top: 5px;
        }

        .id-card.landscape .photo-container {
            width: 35%;
            margin-top: 0;
        }

        .id-card.landscape .details-container {
            width: 65%;
            padding: 5px 15px 5px 0;
        }

        .id-card.landscape .school-header {
            padding: 10px 20px;
        }

        /* ================= PRINT AREA ONLY ================= */
        @media print {
            @page { margin: 0; }
            body { margin: 0; padding: 0; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; background-color: #fff; }
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .school-header { position: relative; z-index: 9999 !important; }
            .school-logo, .photo img { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; opacity: 1 !important; display: inline-block !important; visibility: visible !important; z-index: 99999 !important; }
            .school-logo { min-width: var(--logo-size); min-height: var(--logo-size); transform: translateZ(0); }
            .schoolname { z-index: 99999 !important; transform: translateZ(0); }
            .id-card { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; overflow: visible !important; }
            .row { display: flex; flex-wrap: wrap; }
            .id-card-wrapper { width: var(--wrapper-width) !important; flex: 0 0 var(--wrapper-width) !important; max-width: var(--wrapper-width) !important; float: none !important; page-break-inside: avoid; display: flex !important; justify-content: center; margin-bottom: 20px; }
            .id-card { margin: 0; width: var(--card-width) !important; height: var(--card-height) !important; page-break-inside: avoid; transform: scale(0.95); transform-origin: top center; box-shadow: none !important; border: 1px solid #cbd5e1; }
            .page-break { page-break-after: always; break-after: page; }
            .d-print-none { display: none !important; }
        }
    </style>

    @php
        $selectedBackgroundId = request()->query('background_id', 'default');
        $selectedBackgroundUrl = request()->query('background_url', asset('idCard/id_background2.jpg'));
    @endphp

    <div class="container-fluid bg-light min-vh-100 py-4">
        <div class="row g-4 px-2">
            <!-- Setup Panel -->
            <div class="col-md-4 col-lg-3 d-print-none">
                <div class="setup-panel h-100 custom-scrollbar p-4" style="overflow-y: auto; max-height: calc(100vh - 4rem);">
                    <h5 class="mb-4 fw-bold text-primary border-bottom pb-3"><i class="fa fa-sliders me-2"></i> ID Card Setup</h5>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-mobile me-2"></i> Card Orientation</h6>
                        <select class="form-select form-select-sm shadow-sm" id="card-orientation">
                            <option value="portrait">Portrait</option>
                            <option value="landscape">Landscape</option>
                        </select>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-expand-arrows-alt me-2"></i> Card Dimensions</h6>
                        <div class="text-muted small mb-3">Adjust card width and height (px).</div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Width</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="card-width" value="340">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Height</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="card-height" value="550">
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-modern w-100 btn-modern" id="reset-dimensions"><i class="fa fa-undo me-1"></i> Reset Dimensions</button>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-image me-2"></i> Logo Settings</h6>
                        <div class="text-muted small mb-3">Drag any logo on the ID cards to adjust its position.</div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Logo Size (px)</label>
                            <input type="number" class="form-control form-control-sm shadow-sm" id="logo-size" value="60">
                        </div>
                        <button class="btn btn-sm btn-outline-modern w-100 btn-modern" id="reset-logo-pos"><i class="fa fa-undo me-1"></i> Reset Position</button>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-user-circle me-2"></i> Photo Settings</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Width (px)</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="photo-width" value="110">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Height (px)</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="photo-height" value="110">
                            </div>
                        </div>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-image me-2"></i> Background & Watermark</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Background Size</label>
                            <select class="form-select form-select-sm shadow-sm" id="bg-size">
                                <option value="cover">Cover (Stretch to Fill)</option>
                                <option value="contain">Contain (Fit within)</option>
                                <option value="100% 100%">100% 100% (Exact match)</option>
                                <option value="custom">Custom Size</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3" id="custom-bg-dimensions" style="display: none;">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Width (px/%)</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="bg-custom-width" value="100%">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Height (px/%)</label>
                                <input type="text" class="form-control form-control-sm shadow-sm" id="bg-custom-height" value="100%">
                            </div>
                        </div>
                        <hr class="my-2">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="show-watermark">
                            <label class="form-check-label small text-muted fw-semibold" for="show-watermark">Show Logo Watermark</label>
                        </div>
                        <div class="text-muted small mb-2 mt-2">Drag the watermark on the card to move it, or use the reset button below.</div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Size (px)</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="watermark-size" value="150">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Opacity</label>
                                <input type="number" step="0.1" min="0.1" max="1" class="form-control form-control-sm shadow-sm" id="watermark-opacity" value="0.1">
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-modern w-100 btn-modern mt-2" id="reset-watermark-pos"><i class="fa fa-undo me-1"></i> Reset Position</button>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-university me-2"></i> School Name</h6>
                        <div class="text-muted small mb-3">Drag any school name on the ID cards to adjust its position.</div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Font Family</label>
                            <select class="form-select form-select-sm shadow-sm" id="school-font-family">
                                <option value="'Poppins', sans-serif">Poppins</option>
                                <option value="'Arial', sans-serif">Arial</option>
                                <option value="'Times New Roman', serif">Times New Roman</option>
                                <option value="'Courier New', monospace">Courier New</option>
                                <option value="'Georgia', serif">Georgia</option>
                                <option value="'Verdana', sans-serif">Verdana</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Size (px)</label>
                                <input type="number" class="form-control form-control-sm shadow-sm" id="school-font-size" value="16">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Color</label>
                                <input type="color" class="form-control form-control-color w-100 shadow-sm" id="school-font-color" value="#1a365d">
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-modern w-100 btn-modern" id="reset-name-pos"><i class="fa fa-undo me-1"></i> Reset Position</button>
                    </div>

                    <div class="setup-section">
                        <h6 class="fw-bold mb-3 text-secondary"><i class="fa fa-align-left me-2"></i> Details Content</h6>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Font Family</label>
                            <select class="form-select form-select-sm shadow-sm" id="content-font-family">
                                <option value="'Poppins', sans-serif">Poppins</option>
                                <option value="'Arial', sans-serif">Arial</option>
                                <option value="'Times New Roman', serif">Times New Roman</option>
                                <option value="'Courier New', monospace">Courier New</option>
                                <option value="'Georgia', serif">Georgia</option>
                                <option value="'Verdana', sans-serif">Verdana</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted fw-semibold">Font Size (px)</label>
                            <input type="number" class="form-control form-control-sm shadow-sm" id="content-font-size" value="13">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Text Color</label>
                                <input type="color" class="form-control form-control-color w-100 shadow-sm" id="content-font-color" value="#1a202c">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-muted fw-semibold">Label Color</label>
                                <input type="color" class="form-control form-control-color w-100 shadow-sm" id="label-font-color" value="#4a5568">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-8 col-lg-9">
                <!-- Top controls: Backgrounds & Print -->
                <div class="modern-card p-4 mb-4 d-print-none">
                    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-start align-items-xl-center gap-3">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <h6 class="fw-bold text-secondary mb-0 me-2"><i class="fa fa-image me-2"></i> Card Background:</h6>

                            <!-- Default Background -->
                            <a href="{{ request()->fullUrlWithQuery(['background_id' => 'default', 'background_url' => asset('idCard/id_background2.jpg')]) }}">
                                <img src="{{ asset('idCard/id_background2.jpg') }}" alt="Default"
                                    class="bg-image-selector {{ $selectedBackgroundId == 'default' ? 'active' : '' }}"
                                    style="width: 55px; height: 75px; object-fit: cover; cursor: pointer;">
                            </a>

                            <!-- Custom Uploaded Backgrounds -->
                            @foreach ($customBackgrounds ?? [] as $background)
                                <div class="position-relative">
                                    <a href="{{ request()->fullUrlWithQuery(['background_id' => $background->id, 'background_url' => asset($background->file_path)]) }}">
                                        <img src="{{ asset($background->file_path) }}" alt="Custom BG"
                                            class="bg-image-selector {{ $selectedBackgroundId == $background->id ? 'active' : '' }}"
                                            style="width: 55px; height: 75px; object-fit: cover; cursor: pointer;">
                                    </a>
                                    <form action="{{ route('icard.templates.destroy', $client) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this background?');"
                                        class="position-absolute top-0 end-0" style="transform: translate(30%, -30%); z-index: 10;">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $background->id }}">
                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle d-flex align-items-center justify-content-center shadow"
                                            style="width: 22px; height: 22px; padding: 0; font-size: 14px; line-height: 1;">
                                            &times;
                                        </button>
                                    </form>
                                </div>
                            @endforeach

                            {{-- <button type="button" class="btn btn-outline-primary btn-modern ms-2" data-bs-toggle="modal" data-bs-target="#uploadBackgroundModal">
                                <i class="fa fa-upload me-1"></i> Upload
                            </button> --}}
                        </div>

                        <button onclick="window.print()" class="btn btn-success btn-modern shadow-sm px-4 py-2 text-uppercase fw-bold text-white">
                            <i class="fa fa-print me-2"></i> Print Cards
                        </button>
                    </div>
                </div>

                <!-- ================= PRINTABLE AREA ================= -->
                <div class="modern-card p-4" style="background-color: #f8fafc; border: 2px dashed #cbd5e1;">
                    <div class="text-center mb-4 d-print-none">
                        <span class="badge bg-white text-secondary px-4 py-2 rounded-pill shadow-sm border"><i class="fa fa-eye me-2 text-primary"></i> Live Print Preview</span>
                    </div>
                    <div id="print-area">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 col-sm-6 col-md-6 col-lg-6 d-flex justify-content-center mb-4 id-card-wrapper">
                                    <div class="id-card" style="background-image: url('{{ $selectedBackgroundUrl }}'); -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important;">
                                        <img src="{{ asset(getSchoolLogo($client)) }}" class="watermark-logo" alt="Watermark" draggable="false">

                                        <!-- School Header -->
                                        <div class="school-header">
                                            <img src="{{ asset(getSchoolLogo($client)) }}" class="school-logo" alt="Logo" draggable="false">
                                            <div class="schoolname">
                                                <h4>{{ getSchoolName($client) }}</h4>
                                            </div>
                                        </div>

                                        <div class="id-title">STAFF IDENTITY CARD</div>

                                        <div class="card-body-flex">
                                            <!-- Photo -->
                                            <div class="photo-container">
                                                <div class="photo">
                                                    <img src="{{ $staff->pic ? asset($staff->pic) : asset('pics/profile.jpg') }}" alt="Photo">
                                                </div>
                                            </div>

                                            <!-- Staff Details -->
                                            <div class="details-container">
                                                <div class="staff-name">{{ getFullName($staff->first_name, $staff->middle_name, $staff->last_name) }}</div>
                                                <table class="details-table">
                                                    <tr>
                                                        <td class="label">Staff ID</td>
                                                        <td class="colon">:</td>
                                                        <td class="value">{{ Str::startsWith($staff->staff_id, 'SNIIC') ? $staff->staff_id : 'SNIIC'.$staff->staff_id }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Mobile</td>
                                                        <td class="colon">:</td>
                                                        <td class="value">{{ $staff->contact_no }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Designation</td>
                                                        <td class="colon">:</td>
                                                        <td class="value">{{ $staff->post }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="label">Email</td>
                                                        <td class="colon">:</td>
                                                        <td class="value">{{ $staff->email }}</td>
                                                    </tr>
                                                    @if($staff->dob)
                                                    <tr>
                                                        <td class="label">D.O.B</td>
                                                        <td class="colon">:</td>
                                                        <td class="value">{{ \Carbon\Carbon::parse($staff->dob)->format('d-M-Y') }}</td>
                                                    </tr>
                                                    @endif
                                                </table>
                                            </div>
                                        </div>

                                        <!-- Footer Section -->
                                        <div class="footer-section">
                                            <div class="signature-block">
                                                <img src="{{ asset(getSchoolPrincipalSignature($client)) }}" alt="Signature">
                                                <div>Principal</div>
                                            </div>
                                            <div class="schooladdress">
                                                <h5>{{ getSchoolAddress($client) }}<br>{{ getSchoolContact($client) }}</h5>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadBackgroundModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload New I-Card Background</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('icard.templates.store', $client) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="background_image" class="form-label">Select Image (JPG, PNG only, max 2MB)</label>
                            <input class="form-control" type="file" name="background_image" id="background_image"
                                accept="image/png, image/jpeg, image/jpg" required>
                            <input type="hidden" name="uploaded_by" value="{{ Auth::user()->staff_id ?? 'admin' }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Upload and Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

    <!-- ID Card Setup JS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.documentElement;
            const STORAGE_KEY = 'staff_icard_settings_{{ $client ?? "default" }}';

            // --- Local Storage Logic ---
            let settings = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};

            const saveSettings = () => {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
            };

            // Apply saved settings instantly on load
            Object.keys(settings).forEach(key => {
                if (key !== 'card-orientation') {
                    root.style.setProperty(key, settings[key]);
                }
            });

            // --- Font & Size Setup Logic ---
            const bindInputToVar = (inputId, varName, suffix = '') => {
                const input = document.getElementById(inputId);
                if(!input) return;

                // Update input value if setting exists in localStorage
                if (settings[varName]) {
                    let val = settings[varName];
                    if (suffix && val.endsWith(suffix)) {
                        val = val.slice(0, -suffix.length);
                    }
                    input.value = val;
                } else {
                    // Initial set to localStorage from default value
                    settings[varName] = input.value + suffix;
                    saveSettings();
                }

                input.addEventListener('input', (e) => {
                    const finalVal = e.target.value + suffix;
                    root.style.setProperty(varName, finalVal);
                    settings[varName] = finalVal;
                    saveSettings();
                });
            };

            bindInputToVar('card-width', '--card-width', 'px');
            bindInputToVar('card-height', '--card-height', 'px');

            // --- Orientation Logic ---
            const orientationSelect = document.getElementById('card-orientation');

            const applyOrientation = (orientation, isInit = false) => {
                const cards = document.querySelectorAll('.id-card');
                const wrappers = document.querySelectorAll('.id-card-wrapper');
                const wInput = document.getElementById('card-width');
                const hInput = document.getElementById('card-height');

                // Dynamic print @page CSS injection
                let printStyle = document.getElementById('dynamic-print-style');
                if (!printStyle) {
                    printStyle = document.createElement('style');
                    printStyle.id = 'dynamic-print-style';
                    document.head.appendChild(printStyle);
                }

                if (orientation === 'landscape') {
                    printStyle.innerHTML = '@media print { @page { size: landscape; } }';
                    if (!isInit) {
                        let cw = parseInt(wInput.value);
                        let ch = parseInt(hInput.value);
                        if (cw < ch) {
                            wInput.value = ch;
                            hInput.value = cw;
                            wInput.dispatchEvent(new Event('input'));
                            hInput.dispatchEvent(new Event('input'));
                        }
                    }
                    root.style.setProperty('--wrapper-width', '100%');
                    cards.forEach(card => card.classList.add('landscape'));
                    wrappers.forEach(w => {
                        w.classList.remove('col-sm-6', 'col-md-6', 'col-lg-6');
                    });
                } else {
                    printStyle.innerHTML = '@media print { @page { size: portrait; } }';
                    if (!isInit) {
                        let cw = parseInt(wInput.value);
                        let ch = parseInt(hInput.value);
                        if (cw > ch) {
                            wInput.value = ch;
                            hInput.value = cw;
                            wInput.dispatchEvent(new Event('input'));
                            hInput.dispatchEvent(new Event('input'));
                        }
                    }
                    root.style.setProperty('--wrapper-width', '50%');
                    cards.forEach(card => card.classList.remove('landscape'));
                    wrappers.forEach(w => {
                        w.classList.add('col-sm-6', 'col-md-6', 'col-lg-6');
                    });
                }
            };

            if (settings['card-orientation']) {
                orientationSelect.value = settings['card-orientation'];
                applyOrientation(settings['card-orientation'], true);
            } else {
                settings['card-orientation'] = 'portrait';
                applyOrientation('portrait', true);
                saveSettings();
            }

            orientationSelect.addEventListener('change', (e) => {
                applyOrientation(e.target.value, false);
                settings['card-orientation'] = e.target.value;
                saveSettings();
            });

            // Reset Dimensions
            document.getElementById('reset-dimensions').addEventListener('click', () => {
                const wInput = document.getElementById('card-width');
                const hInput = document.getElementById('card-height');
                if (orientationSelect.value === 'landscape') {
                    wInput.value = 550;
                    hInput.value = 340;
                } else {
                    wInput.value = 340;
                    hInput.value = 550;
                }
                wInput.dispatchEvent(new Event('input'));
                hInput.dispatchEvent(new Event('input'));
            });

            // --- Draggable Logic ---
            const setupDraggable = (selector, varTop, varLeft, resetBtnId) => {
                let isDragging = false;
                let startX, startY;
                let initialTop = 0;
                let initialLeft = 0;

                const updatePosition = (top, left) => {
                    const topVal = `${top}px`;
                    const leftVal = `${left}px`;
                    root.style.setProperty(varTop, topVal);
                    root.style.setProperty(varLeft, leftVal);

                    settings[varTop] = topVal;
                    settings[varLeft] = leftVal;
                    saveSettings();
                };

                document.querySelectorAll(selector).forEach(element => {
                    element.addEventListener('mousedown', (e) => {
                        isDragging = true;
                        startX = e.clientX;
                        startY = e.clientY;

                        const currentTop = parseFloat(getComputedStyle(root).getPropertyValue(varTop)) || 0;
                        const currentLeft = parseFloat(getComputedStyle(root).getPropertyValue(varLeft)) || 0;

                        initialTop = currentTop;
                        initialLeft = currentLeft;

                        e.preventDefault(); // Prevent default image/text dragging
                    });
                });

                document.addEventListener('mousemove', (e) => {
                    if (!isDragging) return;

                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;

                    updatePosition(initialTop + dy, initialLeft + dx);
                });

                document.addEventListener('mouseup', () => {
                    isDragging = false;
                });

                document.getElementById(resetBtnId).addEventListener('click', () => {
                    updatePosition(0, 0);
                });
            };

            // Setup Logo Dragging
            setupDraggable('.school-logo', '--logo-top', '--logo-left', 'reset-logo-pos');

            // Setup School Name Dragging
            setupDraggable('.schoolname', '--name-top', '--name-left', 'reset-name-pos');

            // Setup Watermark Dragging
            setupDraggable('.watermark-logo', '--watermark-top', '--watermark-left', 'reset-watermark-pos');

            bindInputToVar('logo-size', '--logo-size', 'px');

            bindInputToVar('photo-width', '--photo-width', 'px');
            bindInputToVar('photo-height', '--photo-height', 'px');

            bindInputToVar('school-font-family', '--school-font-family');
            bindInputToVar('school-font-size', '--school-font-size', 'px');
            bindInputToVar('school-font-color', '--school-font-color');

            bindInputToVar('content-font-family', '--content-font-family');
            bindInputToVar('content-font-size', '--content-font-size', 'px');
            bindInputToVar('content-font-color', '--content-font-color');
            bindInputToVar('label-font-color', '--label-font-color');

            // Background and Watermark
            const bgSizeSelect = document.getElementById('bg-size');
            const customBgDimensions = document.getElementById('custom-bg-dimensions');
            const bgCustomWidth = document.getElementById('bg-custom-width');
            const bgCustomHeight = document.getElementById('bg-custom-height');

            const applyBgSize = () => {
                let sizeVal = bgSizeSelect.value;
                if (sizeVal === 'custom') {
                    customBgDimensions.style.display = 'flex';
                    sizeVal = `${bgCustomWidth.value} ${bgCustomHeight.value}`;
                } else {
                    customBgDimensions.style.display = 'none';
                }
                root.style.setProperty('--bg-size', sizeVal);
            };

            if (settings['bg-size-type']) {
                bgSizeSelect.value = settings['bg-size-type'];
            }
            if (settings['bg-custom-width']) {
                bgCustomWidth.value = settings['bg-custom-width'];
            }
            if (settings['bg-custom-height']) {
                bgCustomHeight.value = settings['bg-custom-height'];
            }
            applyBgSize();

            bgSizeSelect.addEventListener('change', (e) => {
                settings['bg-size-type'] = e.target.value;
                applyBgSize();
                saveSettings();
            });

            bgCustomWidth.addEventListener('input', (e) => {
                settings['bg-custom-width'] = e.target.value;
                applyBgSize();
                saveSettings();
            });

            bgCustomHeight.addEventListener('input', (e) => {
                settings['bg-custom-height'] = e.target.value;
                applyBgSize();
                saveSettings();
            });

            bindInputToVar('watermark-size', '--watermark-size', 'px');
            bindInputToVar('watermark-opacity', '--watermark-opacity');

            const watermarkSwitch = document.getElementById('show-watermark');
            if (settings['--watermark-display'] === 'block') {
                watermarkSwitch.checked = true;
                root.style.setProperty('--watermark-display', 'block');
            } else {
                watermarkSwitch.checked = false;
                root.style.setProperty('--watermark-display', 'none');
            }
            watermarkSwitch.addEventListener('change', (e) => {
                const val = e.target.checked ? 'block' : 'none';
                root.style.setProperty('--watermark-display', val);
                settings['--watermark-display'] = val;
                saveSettings();
            });
        });
    </script>
@endsection
