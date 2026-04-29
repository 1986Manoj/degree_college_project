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
            /* Common properties for all cards */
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

        /* School Header */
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
            pointer-events: none; /* Allows parent to drag without text selection */
        }

        /* Photo */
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

        /* Details Table */
        .details-container {
            padding: 15px 20px;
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

        /* Footer Section */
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

        /* Landscape orientation additions */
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

            /* Base print resets */
            @page {
                margin: 0;
            }

            body {
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background-color: #fff;
            }

            /* Hide everything except print-area */
            body * {
                visibility: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            /* Fix for images disappearing in some Chrome print modes */
            .school-header {
                position: relative;
                z-index: 9999 !important;
            }

            .school-logo, .photo img {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                opacity: 1 !important;
                display: inline-block !important;
                visibility: visible !important;
                z-index: 99999 !important;
            }

            .school-logo {
                min-width: var(--logo-size);
                min-height: var(--logo-size);
                transform: translateZ(0); /* Force hardware acceleration to prevent print cull */
            }

            .schoolname {
                z-index: 99999 !important;
                transform: translateZ(0);
            }

            /* Ensure background prints */
            .id-card {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                overflow: visible !important;
            }

            /* Body print adjustments */
            .row {
                display: flex;
                flex-wrap: wrap;
            }

            /* CARDS PER ROW FOR PRINT */
            .id-card-wrapper {
                width: var(--wrapper-width) !important;
                flex: 0 0 var(--wrapper-width) !important;
                max-width: var(--wrapper-width) !important;
                float: none !important;
                page-break-inside: avoid;
                display: flex !important;
                justify-content: center;
                margin-bottom: 20px;
            }

            /* ID card scaling */
            .id-card {
                margin: 0;
                width: var(--card-width) !important;
                height: var(--card-height) !important;
                page-break-inside: avoid;
                transform: scale(0.95);
                transform-origin: top center;
                box-shadow: none !important;
                border: 1px solid #cbd5e1;
            }

            /* PAGE BREAK AFTER EVERY 4 CARDS */
            .page-break {
                page-break-after: always;
                break-after: page;
            }

            .d-print-none {
                display: none !important;
            }
        }
    </style>

    @php
        $selectedClass = request()->segment(count(request()->segments()));
        $selectedBackgroundId = request()->query('background_id', 'default');
        $selectedBackgroundUrl = request()->query('background_url', asset('idCard/id_background4.jpg'));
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
                        <div class="text-muted small mb-3">Drag any logo on the ID cards to adjust its position. It will apply to all cards.</div>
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
                            <a
                                href="{{ route('generateICard', ['client' => $client, 'class' => $selectedClass, 'background_id' => 'default', 'background_url' => asset('idCard/id_background4.jpg')]) }}">
                                <img src="{{ asset('idCard/id_background4.jpg') }}" alt="Default"
                                    class="bg-image-selector {{ $selectedBackgroundId == 'default' ? 'active' : '' }}"
                                    style="width: 55px; height: 75px; object-fit: cover; cursor: pointer;">
                            </a>

                            <!-- Custom Uploaded Backgrounds -->
                            @foreach ($customBackgrounds ?? [] as $background)
                                <div class="position-relative">
                                    <a
                                        href="{{ route('generateICard', ['client' => $client, 'class' => $selectedClass, 'background_id' => $background->id, 'background_url' => asset($background->file_path)]) }}">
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

                            <button type="button" class="btn btn-outline-primary btn-modern ms-2" data-bs-toggle="modal" data-bs-target="#uploadBackgroundModal">
                                <i class="fa fa-upload me-1"></i> Upload
                            </button>
                        </div>

                        <button onclick="window.print()" class="btn btn-success btn-modern shadow-sm px-4 py-2 text-uppercase fw-bold text-white">
                            <i class="fa fa-print me-2"></i> Print Cards
                        </button>
                    </div>
                </div>

                <!-- Stream & Class Selection Form -->
                <div class="modern-card p-4 mb-4 d-print-none">
                    <h6 class="fw-bold text-secondary mb-4"><i class="fa fa-graduation-cap me-2"></i> Select Stream & Class</h6>
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Stream</label>
                            <select id="stream-select" class="form-control form-select shadow-sm">
                                <option value="">-- Select Stream --</option>
                                @foreach ($courses as $course)
                                    @php
                                        $courseClasses = $classes->where('course_id', $course->id);
                                        $isSelected = $courseClasses->contains('id', $selectedClass) || $courseClasses->contains('class_slug', $selectedClass);
                                    @endphp
                                    @if($courseClasses->count() > 0)
                                        <option value="{{ $course->id }}" {{ $isSelected ? 'selected' : '' }}>{{ $course->course_name ?? 'Course ' . $course->id }}</option>
                                    @endif
                                @endforeach
                                @php
                                    $otherClasses = $classes->whereNull('course_id');
                                    $isOtherSelected = $otherClasses->contains('id', $selectedClass) || $otherClasses->contains('class_slug', $selectedClass);
                                @endphp
                                @if($otherClasses->count() > 0)
                                    <option value="other" {{ $isOtherSelected ? 'selected' : '' }}>Other Classes</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Class</label>
                            <select id="class-select" class="form-control form-select shadow-sm" {{ !$selectedClass ? 'disabled' : '' }}>
                                <option value="">-- Select Class --</option>
                                <!-- Populated via JS -->
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="generate-btn" class="btn btn-primary w-100 shadow-sm" {{ !$selectedClass ? 'disabled' : '' }}>Generate</button>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Student</label>
                            <select id="student-select" class="form-control form-select shadow-sm" {{ !isset($allClassStudents) || $allClassStudents->isEmpty() ? 'disabled' : '' }}>
                                <option value="">-- All Students --</option>
                                @if(isset($allClassStudents))
                                    @foreach($allClassStudents as $stu)
                                        <option value="{{ $stu->id }}" {{ request('student_id') == $stu->id ? 'selected' : '' }}>{{ toTitleCase($stu->student_full_name) }} ({{ $stu->roll_no }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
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

                                @foreach ($students as $student)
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

                                            <div class="card-body-flex">
                                                <!-- Photo -->
                                                <div class="photo-container">
                                                    <div class="photo">
                                                        <img src="{{ $student->pic ? asset($student->pic) : asset('pics/profile.jpg') }}"
                                                            alt="Photo">
                                                    </div>
                                                </div>

                                                <!-- Student Details -->
                                                <div class="details-container">
                                                    <table class="details-table">
                                                        <tr>
                                                            <td class="label">Sr.No.</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ $student->roll_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="label">Name</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">
                                                                {{ toTitleCase( $student->student_full_name) }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="label">Class</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ $student->schoolClass->class_name }} {{ $student->section }}
                                                            </td>
                                                        </tr>
                                                        @php
                                                            $majorSubjects = is_array($student->subjects_group) ? $student->subjects_group : (is_string($student->subjects_group) ? json_decode($student->subjects_group, true) : []);
                                                            $majorSubjectNames = !empty($majorSubjects) ? \App\Models\Subject::whereIn('id', $majorSubjects)->pluck('subject_name')->implode(', ') : '';
                                                        @endphp
                                                        @if($majorSubjectNames)
                                                        <tr>
                                                            <td class="label">Major Subjects</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ $majorSubjectNames }}</td>
                                                        </tr>
                                                        @endif
                                                        
                                                        @php
                                                            $minorSubjects = is_array($student->other_subjects_group) ? $student->other_subjects_group : (is_string($student->other_subjects_group) ? json_decode($student->other_subjects_group, true) : []);
                                                            $minorSubjectNames = !empty($minorSubjects) ? \App\Models\Subject::whereIn('id', $minorSubjects)->pluck('subject_name')->implode(', ') : '';
                                                        @endphp
                                                        @if($minorSubjectNames)
                                                        <tr>
                                                            <td class="label">Minor Subjects</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ $minorSubjectNames }}</td>
                                                        </tr>
                                                        @endif
                                                        <tr>
                                                            <td class="label">Father</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ toTitleCase($student->father_name) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="label">Mother</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ toTitleCase($student->mother_name) }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="label">Mobile</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">{{ $student->contact_no }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="label">Address</td>
                                                            <td class="colon">:</td>
                                                            <td class="value">
                                                                {{ implode(' ', array_slice(explode(' ', $student->address), 0, 2)) }}</td>
                                                        </tr>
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

                                    @if ($loop->iteration % 4 == 0 && !$loop->last)
                                        <div class="page-break"></div>
                                    @endif
                                @endforeach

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

    <!-- Bootstrap JS for Modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ID Card Setup JS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const root = document.documentElement;
            // Create a unique storage key for this specific client so settings don't mix between schools
            const STORAGE_KEY = 'icard_settings_{{ $client ?? "default" }}';

            // --- Local Storage Logic ---
            let settings = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};

            const saveSettings = () => {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(settings));
            };

            // Apply saved settings instantly on load
            Object.keys(settings).forEach(key => {
                // Handle orientation separately below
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

    <script>
        const classData = {
            @foreach ($courses as $course)
                @php $courseClasses = $classes->where('course_id', $course->id); @endphp
                @if($courseClasses->count() > 0)
                "{{ $course->id }}": [
                    @foreach ($courseClasses as $class)
                    { id: "{{ $class->id }}", slug: "{{ $class->class_slug }}", name: "{{ $class->class_name }}" },
                    @endforeach
                ],
                @endif
            @endforeach
            @php $otherClasses = $classes->whereNull('course_id'); @endphp
            @if($otherClasses->count() > 0)
            "other": [
                @foreach ($otherClasses as $class)
                { id: "{{ $class->class_slug }}", slug: "{{ $class->class_slug }}", name: "{{ $class->class_name }}" },
                @endforeach
            ]
            @endif
        };

        document.addEventListener('DOMContentLoaded', function() {
            const streamSelect = document.getElementById('stream-select');
            const classSelect = document.getElementById('class-select');
            const generateBtn = document.getElementById('generate-btn');
            const selectedClassParam = "{{ $selectedClass }}";

            function populateClasses(streamId) {
                classSelect.innerHTML = '<option value="">-- Select Class --</option>';
                if (streamId && classData[streamId]) {
                    classData[streamId].forEach(cls => {
                        const option = document.createElement('option');
                        option.value = cls.id;
                        option.textContent = cls.name;
                        if (cls.id == selectedClassParam || cls.slug == selectedClassParam) {
                            option.selected = true;
                        }
                        classSelect.appendChild(option);
                    });
                    classSelect.disabled = false;
                } else {
                    classSelect.disabled = true;
                    generateBtn.disabled = true;
                }
                checkGenerateBtn();
            }

            function checkGenerateBtn() {
                if (classSelect.value) {
                    generateBtn.disabled = false;
                } else {
                    generateBtn.disabled = true;
                }
            }

            streamSelect.addEventListener('change', function() {
                populateClasses(this.value);
            });

            classSelect.addEventListener('change', function() {
                checkGenerateBtn();
            });

            generateBtn.addEventListener('click', function() {
                if (classSelect.value) {
                    let url = "{{ route('generateICard', ['client' => $client ?? 'default', 'class' => ':class_id', 'background_id' => $selectedBackgroundId, 'background_url' => $selectedBackgroundUrl]) }}";
                    url = url.replace(':class_id', classSelect.value);
                    url = url.replace(/&amp;/g, '&');
                    
                    const studentSelect = document.getElementById('student-select');
                    if (studentSelect && studentSelect.value) {
                        url += '&student_id=' + studentSelect.value;
                    }
                    
                    window.location.href = url;
                }
            });

            // Initial population if stream is already selected
            if (streamSelect.value) {
                populateClasses(streamSelect.value);
            }
        });
    </script>
@endsection
