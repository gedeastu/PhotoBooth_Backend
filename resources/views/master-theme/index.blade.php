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
            <h4 class="fw-bold mb-0">Master Tema</h4>
        </div>
        <div class="text-end" style="width: 7rem;">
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
    {{-- @include('event_management.modal') --}}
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
        const routeParam = "master_theme";
        const dataTableId = "#master_theme_table";
        const searchPlaceholder = "Search Theme";

        $(document).ready(function() {
            datatables();
            tooltip()
        });

        function afterUpdateStatus(response) {
            $(dataTableId).DataTable().ajax.url(url).load();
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

        // function filterData() {
        //     let data = $('#filter_form').serialize();

        //     data = data.replace(/[^&]+=\.?(?:&|$)/g, '');

        //     let url = `${routeList}?${data}`;
        //     $(dataTableId).DataTable().ajax.url(url).load();
        //     $('#modal-filter').offcanvas('hide');
        //     tooltip();
        // }

        // $('#filter_form').on('submit', function(e) {
        //     e.preventDefault();
        //     filterData();
        // });

        // $('#reset-filter').on('click', function() {
        //     $('#filter_form').trigger('reset');
        //     $('#filter_form').find('select').trigger('change');
        //     $(dataTableId).DataTable().ajax.url(routeList).load();
        //     $('#modal-filter').offcanvas('hide');
        //     tooltip();
        // });

    </script>
@endsection

