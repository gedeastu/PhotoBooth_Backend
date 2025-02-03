@extends('layouts.app')

@section('page-style')
    <style></style>
@endsection

@section('meta-header')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="mb-4 d-flex flex-row justify-content-between align-items-center">
        <div class="col-md-10 col-12">
            <h4 class="fw-bold mb-0">Event Management</h4>
        </div>
        <div class="text-end" style="width: 7rem;">
            <button class="btn btn-primary btn-icon d-flex flex-row gap-2" data-bs-toggle="modal" data-bs-target="#modal-add" style="width: 100%;"><i class="tf-icons ti ti-plus"></i><span>Event</span></button>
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
            <table class="table" id="event_management_table">
                <thead class="border-top">
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Kouta Voucher</th>
                        <th>Tema Photobooth</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
    @include('event_management.modal')
@endsection


@section('page-js')
    <script>
        @php
            $managePermission = 'event_management.manage';
        @endphp
        const routeList = "{{ route('event_management.list') }}";
        const routeStore = "{{ route('event_management.store') }}";
        const routeUpdate = "{{ route('event_management.update', ['event_management' => ':event_management']) }}";
        const routeEdit = "{{ route('event_management.edit', ['event_management' => ':event_management']) }}";
        const routeParam = "event_management"
        const dataTableId = "#event_management_table";
        const AddTitle = "Add Ship";
        const EditTitle = "Edit Ship";
        const searchPlaceholder = "Search Ship";
        const addButtonTitle = "Ships";
        //Change above const value for faster development

        $(document).ready(function() {
            datatables();
            tooltip();
        })

        // Callback Function

        function afterAction(response) {
            $('#modal-add').modal('hide');
            filterData();
        }

        function afterUpdateStatus(response) {
            filterData();
        }

        // Datatable Function

        function datatables() {
            $(dataTableId).DataTable({
                ajax: routeList,
                serverSide: false,
                processing: true,
                destroy: true,
                scrollX: true,
                columns: [{
                        data: 'DT_RowIndex'
                    },
                    {
                        data: 'nama_event'
                    },
                    {
                        data: 'kouta_voucher'
                    },
                    {
                        data: 'tema_photobooth'
                    },
                    {
                        data: 'status'
                    },
                    {
                        data: 'action'
                    },
                ],
                dom: '<"row"' +
                    '<"col-md-2"<"ms-n2"l>>' +
                    '<"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-6 mb-md-0 mt-n6 mt-md-0"fB>>' +
                    '>t' +
                    '<"row"' +
                    '<"col-sm-12 col-md-6"i>' +
                    '<"col-sm-12 col-md-6"p>' +
                    '>',
                language: {
                    sLengthMenu: '_MENU_',
                    search: '',
                    searchPlaceholder: searchPlaceholder,
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
                buttons: [
                    @if (auth()->user()->hasPermissionTo($managePermission))
                        {
                            text: '<i class="ti ti-plus me-0 me-sm-1 ti-xs"></i><span class="d-none d-sm-inline-block">' +
                                addButtonTitle + '</span>',
                            className: 'add-new btn btn-primary ms-4 waves-effect waves-light',
                            attr: {
                                'data-bs-toggle': 'modal',
                                'data-bs-target': '#modal-add'
                            }
                        }
                    @endif
                ],
            });
        }

        // Modal Function

        function edit(e) {
            let id = e.attr('data-id');

            let action = routeUpdate.replace(`:${routeParam}`, id);
            var url = routeEdit.replace(`:${routeParam}`, id);
            let modal = $('#modal-add');
            console.log(url)
            modal.find(".modal-title").html(EditTitle);
            modal.find('form').attr('action', action);
            modal.find('input[name="_method"]').val("PUT");
            modal.find('input[id="id"]').val(id);
            modal.find('button[data-repeater-create]').attr('disabled', true);
            modal.modal('show');

            $.ajax({
                type: 'GET',
                url: url,
                success: function(response) {
                    insertEditValue(response, modal);
                    console.log(response)
                }
            });
        }

        $('#modal-add').on('hide.bs.modal', function() {
            $('#modal-add').find('input[name="_method"]').val("POST");
            $('#modal-add').find('input[id="id"]').val(null);

            $('#modal-add').find(".modal-title").html(AddTitle);
            $('#modal-add').find('form').attr('action', routeStore);
        });


        // Filter Function

        function filterData() {
            let data = $('#filter_form').serialize();

            //clean empty data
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

        $(document).on('click', '.view-image', function() {
            var imageUrl = $(this).data('image-url');
            $('#modalImage').attr('src', imageUrl);
            console.log(imageUrl)
        });

    </script>
@endsection

