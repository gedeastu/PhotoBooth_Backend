@extends('layouts.app')

@section('page-style')
    <style>
        .page-link.active,
        .active>.page-link {
            background-color: #FF5412 !important;
        }

        .page-item.active .page-link,
        .page-item.active .page-link:hover {
            border-color: #FF5412 !important;
            background-color: transparent;
        }
    </style>
@endsection

@section('meta-header')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="mb-4 mt-0 d-flex flex-row justify-content-between align-items-center">
        <div class="col">
            <h4 class="fw-bold mb-0">Event Management</h4>
        </div>
        <div class="text-end" style="width: 7rem; margin-right: 0.5rem;">
            <button class="btn btn-primary btn-icon d-flex flex-row gap-2" data-bs-toggle="modal" data-bs-target="#modal-add"
                style="width: 100%;"><i class="tf-icons ti ti-plus"></i><span>Event</span></button>
        </div>
        <div class=" text-end">
            <button class="btn btn-primary btn-icon" data-bs-toggle="offcanvas" data-bs-target="#modal-filter"><i
                    class="tf-icons ti ti-filter"></i></button>
        </div>
    </div>
    <i data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="" id="tooltip-filter"></i>
    <p class="text-secondary">Data filtering by :
        <i class='tf-icons ti ti-alert-circle text-primary pb-1'></i>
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
        const routeList = "{{ route('event_management.list') }}";
        const routeStore = "{{ route('event_management.store') }}";
        const routeUpdate = "{{ route('event_management.update', ['event_management' => ':event_management']) }}";
        const routeEdit = "{{ route('event_management.edit', ['event_management' => ':event_management']) }}";
        const routeParam = "event_management"
        const dataTableId = "#event_management_table";
        const AddTitle = "Add Event";
        const EditTitle = "Edit Event";
        const searchPlaceholder = "Search Ship";
        const addButtonTitle = "Ships";

        $(document).ready(function() {
            datatables();
            tooltip();
            showKoutaVoucher();
        });

        function afterAction(response) {
            $('#modal-add').modal('hide');
            filterData();
        }

        function afterUpdateStatus(response) {
            filterData();
        }

        function showKoutaVoucher(response = null) {
            $(`input[name="with_voucher"][value=${response !== null ? response.with_voucher.toString() : "1"}]`).prop('checked', true);
            if ($('input[name="with_voucher"]:checked').val() === "1") {
                $('#kouta_voucher').slideDown();
            }else{
                $('#kouta_voucher').slideUp();
            } 
            $('input[name="with_voucher"]').change(function() {
                if ($(this).val() === "1") {
                    $('#kouta_voucher').slideDown();
                } else {
                    $('#kouta_voucher').slideUp();
                }
            });
        };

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
                language: {
                    sLengthMenu: '_MENU_',
                    search: '',
                    searchPlaceholder: searchPlaceholder,
                    paginate: {
                        next: '<i class="ti ti-chevron-right ti-sm"></i>',
                        previous: '<i class="ti ti-chevron-left ti-sm"></i>'
                    }
                },
            });
        }

        // Modal Function
        function edit(e) {
            let id = e.attr('data-id');
            let action = routeUpdate.replace(`:${routeParam}`, id);
            var url = routeEdit.replace(`:${routeParam}`, id);
            console.log(url)
            let modal = $('#modal-add');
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
                    modal.find('input[name="kouta_voucher"]').val(response.kouta_voucher).trigger('change');
                    insertEditValue(response, modal);
                    showKoutaVoucher(response);
                }
            });
        }



        let modal = $('#modal-url');
        let showUrl = modal.find('input[id="url_photobooth"]');
        let gotoPage = modal.find('a[id="modal-go-to-page"]');
        let eventName;
        function showURL(e) {
            let id = e.attr('data-id');
            let url = 'http://localhost:3000/event/' + id;
            modal.modal('show');
            showUrl.val(url);
            gotoPage.attr('href', url);
            gotoPage.attr('target', '_blank');

            const routeShowNameEventBase = "{{ url('event_management') }}";
            const routeShowNameEvent = `${routeShowNameEventBase}/${id}/show_name_event`;
            console.log(routeShowNameEvent)
            if (id_event) {
                $.ajax({
                    type: 'GET',
                    url: routeShowNameEvent,
                    success: function(response) {
                        eventName = response.event_name;
                        console.log(eventName)
                    },
                    error: function(err){
                        console.error(err)
                    }
                });
            }
        }

        function copyURL() {
            const urlInput = document.getElementById('url_photobooth');
            const url = urlInput.value.trim();

            const customMessage = `🎉 Terima kasih telah menggunakan *Aplikasi PhotoBooth* dari Techno Infinity.

🔗 Link akses sesi Anda:
${url}

🛠️ Jika selama penggunaan terdapat kesalahan teknis, silakan hubungi kami melalui:
📧 Email: info@technoinfinity.co.id  
📞 Telepon: (022) 8750-5501  
🏢 Alamat: Jl. Mars Sel. X No.19B, Manjahlega, Kec. Rancasari, Kota Bandung, Jawa Barat 40286

🙏 Semoga acara *${eventName || 'Anda'}* berjalan sukses dan sesuai dengan harapan Anda.

🌐 Nikmati juga layanan teknologi lainnya dari Techno Infinity di:  
https://technoinfinity.co.id/layanan-techno-infinity/`;


            navigator.clipboard.writeText(customMessage)
            .then(() => {
                console.log('Copied using Clipboard API');
                alert('Link dan pesan berhasil disalin!');
            })
            .catch(err => {
                console.error('Clipboard API failed, fallback to textarea method');
                fallbackCopy(customMessage);
            });
        }

        function fallbackCopy(text) {
            const tempTextArea = document.createElement('textarea');
            tempTextArea.value = text;
            document.body.appendChild(tempTextArea);
            tempTextArea.select();
            document.execCommand('copy');
            document.body.removeChild(tempTextArea);
            alert('Link dan pesan berhasil disalin!');
        }

        $('#modal-add').on('hide.bs.modal', function() {
            $('#modal-add').find('input[name="_method"]').val("POST");
            $('#modal-add').find('input[id="id"]').val(null);

            $('#modal-add').find(".modal-title").html(AddTitle);
            $('#modal-add').find('form').attr('action', routeStore);
        });

        $('#modal-go-to-page').on('click', function() {
            $('#modal-url').modal('hide')
        })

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
