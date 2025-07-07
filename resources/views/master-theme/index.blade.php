@extends('layouts.app')

@section('page-style')
    <style>
        .carousel-control-prev,.carousel-control-next{
            bottom: -2.8rem !important;
            top: auto !important;
            opacity: 100;
        }
        .page-link.active,
        .active>.page-link {
            background-color: #FF5412 !important;
        }

        .page-item.active .page-link,
        .page-item.active .page-link:hover {
            border-color: #FF5412 !important;
            background-color: transparent;
        }

        p.mt-5{
            margin-bottom: 0.5rem !important;
        }
    </style>
@endsection

@section('meta-header')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="mb-4 mt-0 d-flex flex-row justify-content-between align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0">Master Tema</h4>
        </div>
        <div style="width: 12rem; margin-right: 0.5rem;">
            <button class="btn btn-primary btn-icon d-flex flex-row gap-2 text-white" style="width: 100%;" data-bs-toggle="modal" data-bs-target="#modal-info"><i class="tf-icons ti ti-info-circle"></i><span>Theme Information</span></button>
        </div>
        <div class="text-end" style="width: 7rem; margin-right: 0.5rem; display: flex; flex-direction: row;">
            <a class="btn btn-primary btn-icon d-flex flex-row gap-2 text-white" href="{{ route('master-theme.create') }}" style="width: 100%;" ><i class="tf-icons ti ti-plus"></i><span>Theme</span></a>
        </div>
        <div class=" text-end">
            <button class="btn btn-primary btn-icon" data-bs-toggle="offcanvas" data-bs-target="#modal-filter"><i
                    class="tf-icons ti ti-filter"></i></button>
        </div>
    </div>
    <p class="text-secondary">Data filtering by : <i class='tf-icons ti ti-alert-circle text-primary pb-1'
            data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="" id="tooltip-filter"></i>
    </p>
    <div class="card">
        <div class="card-datatable table-responsive">
            <table class="table" id="master_theme_table">
                <thead class="border-top">
                    <tr>
                        <th>No</th>
                        <th>Nama Tema</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('master-theme.modal')
@endsection


@section('page-js')
    <script>
        @php
            $managePermission = 'master-theme.manage';
        @endphp
        const routeList = "{{ route('master-theme.list') }}";
        const routeStore = "{{ route('master-theme.store') }}";
        const routeEdit = "{{ route('master-theme.edit', ['master_theme' => ':master_theme']) }}";
        const routeUpdate = "{{ route('master-theme.update', ['master_theme' => ':master_theme']) }}";
        const routeShow = "{{ route('master-theme.show', ['master_theme' => ':master_theme']) }}";
        const routeParam = "master_theme";
        const dataTableId = "#master_theme_table";
        const searchPlaceholder = "Search Theme";

        $(document).ready(function() {
            datatables();
            tooltip();
            updateButtons();
            carousel.on('slid.bs.carousel', updateButtons);
        });

        const carousel = $('#themeInformation');
        const prevButton = carousel.find('.carousel-control-prev');
        const nextButton = carousel.find('.carousel-control-next');
        function updateButtons() {
            const activeItem = carousel.find('.carousel-item.active');
            const currentIndex = activeItem.index();
            const totalItems = carousel.find('.carousel-item').length;
            prevButton.toggleClass('d-none', currentIndex === 0);
            prevButton.toggleClass('d-block', currentIndex !== 0);

            nextButton.toggleClass('d-none', currentIndex === totalItems - 1);
            nextButton.toggleClass('d-block', currentIndex !== totalItems - 1);
        }


        function afterUpdateStatus(response) {
            filterData();
        }

        function datatables(){
            $(dataTableId).DataTable({
                ajax: routeList,
                serverSide: false,
                processing: true,
                destroy: true,
                scrollX: true,
                columns: [
                    {
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'nama_theme'
                    },
                    {
                        data: 'status_theme'
                    },
                    {
                        data: 'actions'
                    },
                ],
                language: {
                    sLengthMenu: '_MENU_',
                    search: '',
                    searchPlaceholder: searchPlaceholder,
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
            })
        }

        function defaultThemes(namaPage) {
            switch (namaPage) {
                case "start page theme":
                    return "{{asset('assets/img/pages/Start.png')}}";
                case "guide page theme":
                    return "{{asset('assets/img/pages/Guide.png')}}";
                case "payment page theme":
                    return "{{asset('assets/img/pages/Payment.png')}}";
                case "layout page theme":
                    return "{{asset('assets/img/pages/Layout.png')}}";
                case "take page theme":
                    return "{{asset('assets/img/pages/Take.png')}}";
                case "preview page theme":
                    return "{{asset('assets/img/pages/Preview.png')}}";
                case "finish page theme":
                    return "{{asset('assets/img/pages/Finish.png')}}";
                default:
                    return ''; // fallback kosong agar tidak error
            }    
        }

        function detail(e) {
            const id = e.attr('data-id');
            let url = routeShow.replace(`:${routeParam}`,id);
            let modal = $('#modal-detail');
            console.log(url);
            modal.modal('show');
            $.ajax({
                type:'GET',
                url:url,
                success: function (response) {
                        const datas = response.data;
                        const detail_inner = $('.detail-inner');
                        detail_inner.empty();

                        if (!Array.isArray(datas) || datas.length === 0) {
                            detail_inner.html('<p class="text-center">No data found</p>');
                            return;
                        }

                        const listNameTheme = [
                            "start page theme",
                            "guide page theme",
                            "payment page theme",
                            "layout page theme",
                            "take page theme",
                            "preview page theme",
                            "finish page theme"
                        ];

                        // Urutkan sesuai urutan listNameTheme
                        const sortedDatasFromStart = datas.sort((a, b) => {
                            const indexA = listNameTheme.indexOf(a.nama_page);
                            const indexB = listNameTheme.indexOf(b.nama_page);
                            return indexA - indexB;
                        });

                        let detail_datas = '';
                        listNameTheme.forEach((element, index) => {
                            // Cari data dengan nama_page sesuai dari listNameTheme
                            const data = sortedDatasFromStart.find(item => item.nama_page === element) || {};

                            const imageSrc = data.image ? data.image : defaultThemes(element);
                            const namaPage = data.nama_page ? data.nama_page : element;
                            console.log(defaultThemes(element))
                            console.log(data.image)
                            const detail_datas = `
                                <div class="carousel-item ${index === 0 ? 'active' : ''}">
                                    <div style="height: 30rem;">
                                        <img src="${imageSrc}" alt="" style="object-fit: contain; width: 100%; height: 100%;" />
                                    </div>
                                    <p class="mx-auto mt-5 text-center" style="font-weight: 700;">
                                        ${namaPage}
                                    </p>
                                </div>
                            `;

                            detail_inner.append(detail_datas);
                        });

                        const carouselElement = document.getElementById('detailTheme');

                        // Destroy previous carousel instance if any (prevent duplicate init)
                        if (bootstrap.Carousel.getInstance(carouselElement)) {
                            bootstrap.Carousel.getInstance(carouselElement).dispose();
                        }

                        // Re-init carousel and move to first item
                        const carousel = new bootstrap.Carousel(carouselElement, {
                            interval: false,
                            wrap: false
                        });

                        carousel.to(0); // Move to first slide manually

                        // Update Prev / Next Button visibility
                        const $prevButton = $(carouselElement).find('.carousel-control-prev');
                        const $nextButton = $(carouselElement).find('.carousel-control-next');

                        function updateCarouselButtons() {
                            const $activeItem = $(carouselElement).find('.carousel-item.active');
                            const currentIndex = $activeItem.index();
                            const totalItems = $(carouselElement).find('.carousel-item').length;
                            $prevButton.toggleClass('d-none', currentIndex === 0);
                            $nextButton.toggleClass('d-none', currentIndex === totalItems - 1);
                        }

                        updateCarouselButtons();

                        $(carouselElement).on('slid.bs.carousel', updateCarouselButtons);

                        // Tampilkan modal setelah semua siap
                        $('#modal-detail').modal('show');
                    }
                // success:function(response){
                //     const datas = response.data;
                //     console.log(datas)
                //     const detail_inner = $('.detail-inner');
                //     detail_inner.empty();
                //     let detail_datas;
                //     datas.forEach((element,index) => {
                //         detail_datas=`
                //                 <div class="carousel-item ${index === 0 ? 'active' : '' }">
                //                     <div style="height: 30rem;" class="">
                //                         <img src="${element.image}" alt="" style="object-fit: contain; width: 100%; height: 100%;"/>
                //                     </div>
                //                     <p class="mx-auto mt-5 text-center" style="font-weight: 700;">
                //                         ${element.nama_page}
                //                     </p>
                //                 </div>
                //         `;
                //         detail_inner.append(detail_datas);
                //     });
                //     let carouselElement = document.getElementById('detailTheme');
                //     let carousel = new bootstrap.Carousel(document.getElementById('detailTheme'), {
                //         interval: false,
                //         wrap: false
                //     });
                //     carousel.to(0);
                //     let $prevButton = $(carouselElement).find('.carousel-control-prev');
                //     let $nextButton = $(carouselElement).find('.carousel-control-next');

                //     function updateCarouselButtons() {
                //         let $activeItem = $(carouselElement).find('.carousel-item.active');
                //         let currentIndex = $activeItem.index();
                //         let totalItems = $(carouselElement).find('.carousel-item').length;
                //         $prevButton.toggleClass('d-none', currentIndex === 0);
                //         $nextButton.toggleClass('d-none', currentIndex === totalItems - 1);
                //     }
                    
                //     updateCarouselButtons();
                    
                //     $(carouselElement).on('slid.bs.carousel', function () {
                //         updateCarouselButtons();
                //     });
                // }
            })
        }

        function filterData() {
            let data = $('#filter_form').serialize();

            data = data.replace(/[^&]+=\.?(?:&|$)/g, '');

            let url = `${routeList}?${data}`;
            $(dataTableId).DataTable().ajax.url(url).load();
            $('#modal-filter').offcanvas('hide');
            tooltip();
        }

        $('#filter_form').on('submit', function(e) {
            e.preventDefault();
            filterData();
        });

        $('#reset-filter').on('click', function() {
            $('#filter_form').trigger('reset');
            $('#filter_form').find('select').trigger('change');
            $(dataTableId).DataTable().ajax.url(routeList).load();
            $('#modal-filter').offcanvas('hide');
            tooltip();
        });
    </script>
@endsection

