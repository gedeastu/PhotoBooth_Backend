@extends('layouts.app')

@section('page-style')
    <style>
        .card {
            margin-bottom: 1.5rem;
        }
        .theme-preview {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 5px;
            transition: all 0.3s ease;
        }
        .theme-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .theme-preview.selected {
            border: 2px solid #ff5722;
        }
        .info-label {
            font-weight: 500;
            color: #6c757d;
        }
        .progress-circle {
            width: 120px;
            height: 120px;
        }
        .theme-info-icon {
            cursor: pointer;
        }
    </style>
@endsection

@section('meta-header')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="row mb-4">
        <div class="col-md-10 col-12">
            <a href="{{ route('event_management.index') }}" class="btn btn-primary">
                <i class="tf-icons ti ti-arrow-left"></i>&nbsp;<span>Back</span>
            </a>
        </div>
    </div>
    <div class="mb-4 d-flex">
        <h4 class="fw-bold mb-0">Detail Event</h4>
    </div>

    <div class="d-flex flex-row gap-4 mb-2">
        <!-- Event Information Card -->
        <div class="card col-md-3">
            <div class="card-header">
                <h5 class="card-title">Informasi Event</h5>
            </div>
            <div class="card-body">
                    <div class="row col-12 mb-4">
                        <div class="flex-shrink col-5 d-flex justify-content-between">
                            <div class="d-flex flex-row gap-1">
                                <i class="tf-icons ti ti-calendar-event"></i>
                                <span class="info-label">Nama Event</span>
                            </div>
                            <span class="info-label">:</span>
                        </div>
                        <span class="col-7">{{$event->nama_event}}</span>
                    </div>
                    <div class="row col-12 mb-4">
                        <div class="flex-shrink col-5 d-flex justify-content-between">
                            <div class="d-flex flex-row gap-1">
                                <i class="tf-icons ti ti-file-description"></i>
                                <span class="info-label">Deskripsi Singkat</span>
                            </div>
                            <span class="info-label">:</span>
                        </div>
                        <span class="col-7">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</span>
                    </div>
                    <div class="row col-12 mb-4">
                        <div class="flex-shrink col-5 d-flex justify-content-between">
                            <div class="d-flex flex-row gap-1">
                                <i class="tf-icons ti ti-calendar"></i>
                                <span class="info-label">Tanggal Event</span>
                            </div>
                            <span class="info-label">:</span>
                        </div>
                        <span class="col-7">12-07-2025</span>
                    </div>
                    <div class="row col-12 mb-4">
                        <div class="flex-shrink col-5 d-flex justify-content-between">
                            <div class="d-flex flex-row gap-1">
                                <i class="tf-icons ti ti-map-pin"></i>
                                <span class="info-label">Lokasi Event</span>
                            </div>
                            <span class="info-label">:</span>
                        </div>
                        <span class="col-7">Bandung</span>
                    </div>
                    <div class="row col-12">
                        <div class="flex-shrink col-5 d-flex justify-content-between">
                            <div class="d-flex flex-row gap-1">
                                <i class="tf-icons ti ti-user"></i>
                                <span class="info-label">PIC</span>
                            </div>
                            <span class="info-label">:</span>
                        </div>
                        <span class="col-7">Nauval Faksi</span>
                    </div>
            </div>
        </div>

         <!-- Data Pendapatan Card -->
         <div class="card col-md-9">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Data Pendapatan</h5>
                <div class="d-flex">
                    <button class="btn btn-primary flex-fill rounded-0 rounded-start">
                        <i class="ti ti-chevron-down"></i>
                    </button>
                    <button class="btn btn-primary flex-fill rounded-0 rounded-end">
                        <i class="ti ti-chevron-up"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table border" id="payments-table">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">NO</th>
                                <th width="20%">ID PEMBAYARAN</th>
                                <th width="20%">TOTAL</th>
                                <th width="20%">WAKTU & TANGGAL</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-row gap-4">
        <div class="d-flex flex-column col-md-3">
            <!-- Rekap Pengguna & Pendapatan Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Rekap Pengguna & Pendapatan</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6 d-flex flex-column">
                            <div class="d-flex flex-row gap-1 align-items-center mb-4">
                                <div class="avatar rounded-circle p-2 bg-success d-flex justify-content-center align-items-center">
                                    <i class="tf-icons ti ti-users text-white"></i>
                                </div>
                                <h6 class="mb-0">Total Penggunaan</h6>
                            </div>
                            <h4 class="fw-bold mb-0">{{$totalPengguna}}</h4>
                        </div>
                        <div class="col-6 d-flex flex-column">
                            <div class="d-flex flex-row gap-1 align-items-center mb-4">
                                <div class="avatar rounded-circle p-2 d-flex justify-content-center align-items-center" style="background-color: #0099FF">
                                    <i class="tf-icons ti ti-wallet text-white"></i>
                                </div>
                                <h6 class="mb-0">Total Pendapatan</h6>
                            </div>
                            <h4 class="fw-bold mb-0">{{$totalPendapatan}}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Voucher Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Informasi Voucher</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 d-flex align-items-center mb-4">
                            <div class="avatar rounded-circle p-2 bg-danger me-3" style="height: 55px; width: 55px; display: flex; align-items: center; justify-content: center;">
                                <i class="tf-icons ti ti-ticket text-white fs-3"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{$event->kouta_voucher}}</h4>
                                <h6 class="mb-0">Total Voucher</h6>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 d-flex justify-content-center align-items-center">
                            <div class="position-relative" style="width: 200px; height: 200px;">
                                <svg viewBox="0 0 36 36" class="circular-chart" style="width: 100%; height: 100%;" id="progress-circle">
                                    <path class="circle-bg" 
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                        fill="none" 
                                        stroke="#f0f0f0" 
                                        stroke-width="2.8" />
                                    <path class="circle" 
                                        id="progress-arc"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                        fill="none" 
                                        stroke="#0084ff" 
                                        stroke-width="2.8" 
                                        stroke-linecap="round" />
                                    <text x="18" y="18.5" 
                                        id="progress-text"
                                        class="percentage" 
                                        text-anchor="middle" 
                                        alignment-baseline="middle" 
                                        font-size="8" 
                                        font-weight="bold"
                                        fill="#6c757d">0%</text>
                                </svg>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-4 d-flex align-items-center">
                                <div class="me-3 rounded border border-success p-1 text-success">
                                    <i class="ti ti-check fs-5"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{$voucherTerpakai}}</h4>
                                    <h6 class="mb-0">Voucher Terpakai</h6>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <div class="me-3 rounded border border-danger p-1 text-danger">
                                    <i class="ti ti-x fs-5"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{$voucherBelumTerpakai}}</h4>
                                <h6 class="mb-0">Voucher Tersisa</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Tema Card -->
        <div class="card col-md-9">
            <div class="card-body">
                <h5 class="fw-semibold">Informasi Tema</h5>
                
                {{-- @if($event->id_theme) --}}
                <div class="mb-3 mt-4">
                    <label for="nama_tema" class="form-label">Nama Tema</label>
                    <input type="text" class="form-control" id="nama_tema" placeholder="Isi Data" value="{{$event->themes->nama_theme
                    ?? 'Default Theme'}}" disabled>
                </div>

                <hr class="my-5"> 
                
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="d-flex gap-2">
                        <i class="tf-icons ti ti-info-circle"></i>
                        <span>Sesuaikan tema baru dengan struktur halaman yang telah disediakan</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-primary btn-icon d-flex flex-row gap-2 text-white" style="width: max-content; padding-left: 0.5rem; padding-right: 0.5rem;" data-bs-toggle="modal" data-bs-target="#modal-info"><i class="tf-icons ti ti-info-circle"></i><span>Theme Information</span></button>
                        @if ($event->themes)
                        <a href="{{ $event->themes ? route('master-theme.edit', $event->themes) : route('master-theme.create') }}" class='cursor-pointer text-warning w-2'>
                            <i class='tf-icons ti ti-edit' ></i>
                        </a>
                        @endif
                    </div>
                </div>

                <div class="border col rounded mt-5 d-flex flex-row" style="overflow-x: scroll;">
                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_start_page_theme"
                            id="preview_start_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'start_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Start.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                            {{-- <img src="{{ isset($images[0]->image) ? asset( $images[0]->image) : '#'}}" style="object-fit: contain;"> --}}
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Start Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div> 

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_guide_page_theme"
                            id="preview_guide_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'guide_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Guide.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Guide Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_payment_page_theme"
                            id="preview_payment_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'payment_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Payment.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                            {{-- <img src="{{ isset($images[2]->image) ? asset( $images[2]->image) : '#'}}" alt="preview_payment_page_theme" id="preview_payment_page_theme"> --}}
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Payment Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_mode_page_theme"
                            id="preview_mode_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'mode_page_theme')->first()?->image) ? asset($image)
                                    : asset('assets/img/pages/Mode.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Mode Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div> --}}

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_layout_page_theme"
                            id="preview_layout_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'layout_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Layout.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Layout Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div> 

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_take_page_theme"
                            id="preview_take_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'take_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Take.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                            {{-- <img src="{{ isset($images[5]->image) ? asset( $images[5]->image) : '#'}}" alt="preview_take_page_theme" id="preview_take_page_theme"> --}}
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Take Photo Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_preview_page_theme"
                            id="preview_preview_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'preview_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Preview.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                            {{-- <img src="{{ isset($images[6]->image) ? asset( $images[6]->image) : '#'}}" alt="preview_preview_page_theme" id="preview_preview_page_theme"> --}}
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Preview Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div>

                    {{-- <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                            <img
                            alt="preview_send_page_theme"
                            id="preview_send_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'send_page_theme')->first()?->image)? asset($image)
                                    : asset('assets/img/pages/Send.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Send Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div> --}}

                    <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                        <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                            {{-- <img src="{{ isset($images[8]->image) ? asset( $images[8]->image) : '#'}}" alt="preview_finish_page_theme" id="preview_finish_page_theme"> --}}
                            <img
                            alt="preview_finish_page_theme"
                            id="preview_finish_page_theme"
                            src="{{ ($image = collect(optional($event->themes)->imagesTheme)->where('nama_page', 'finish_page_theme')->first()?->image)
                                    ? asset($image)
                                    : asset('assets/img/pages/Finish.png') }}"
                            style="width: 100%; height: 100%; object-fit: contain;">
                        </div>
                        <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                            <span>Finish Page</span>
                            <i class="tf-icons ti ti-info-circle"></i>
                        </label>
                        <div class="invalid-feedback"></div>
                    </div>
                </div> 
                {{-- @else  
                <div class="gap-2" style="width: 100%; height: 100%; display: flex; justify-content: center; align-items: center;">
                    <span class="">Tidak ada Tema, Ingin membuat tema?</span>
                    <div class="text-end" style="width: 7rem; display: flex; flex-direction: row;">
                        <a class="btn btn-primary btn-icon d-flex flex-row gap-2 text-white" href="{{ route('master-theme.create') }}" style="width: 100%;" ><i class="tf-icons ti ti-plus"></i><span>Theme</span></a>
                    </div>
                </div>
                @endif --}}
            </div>
        </div>
    </div>


    <!-- Modals -->
    @include('master-theme.modal')
@endsection

@section('page-js')
    <script>
        $(document).ready(function() {
            const percentage = {{ intval($percentageUsed) }};
            updateProgressCircle(percentage);
            $('#payments-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("event.payments-byId", $id_event) }}',
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,     
                        searchable: false  
                    },
                    {
                        data: 'order_id',
                        name: 'order_id'
                    },
                    {
                        data: 'amount',
                        name: 'amount'
                    },
                    {
                        data: 'pay_at',
                        name: 'pay_at'
                    },
                ],
            });
        })

        
        function updateProgressCircle(percentage) {
            // Calculate the stroke-dasharray value
            const circumference = 2 * Math.PI * 15.9155; // Based on your circle radius
            const dashArray = (percentage * circumference / 100) + ', ' + circumference;

            // Update the circle
            const progressArc = document.getElementById('progress-arc');
            progressArc.setAttribute('stroke-dasharray', dashArray);

            // Update the text
            const progressText = document.getElementById('progress-text');
            progressText.textContent = percentage + '%';
        }
    </script>
@endsection