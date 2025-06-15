{{-- Create and Edit Modal --}}
<div class="modal fade" id="modal-add" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('event_management.store') }}" class="default-form" autocomplete="off"
                function-callback="afterAction">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" id="id_event" name="id_event" />
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 mb-3 form-group">
                            <label for="nama_event" class="form-label">Nama Event</label>
                            <input type="text" id="nama_event" name="nama_event" class="form-control"
                                placeholder="Kemerdekaan Indonesia ke-190" />
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="form-group mb-3 d-flex flex-row gap-3">
                            <label>
                                <input type="radio" name="with_voucher" value="1" checked>
                                Voucher
                            </label>
                            <label>
                                <input type="radio" name="with_voucher" value="0">
                                Tidak
                            </label>
                        </div>
                        <div id="kouta_voucher" class="col-12 mb-3 form-group">
                            <label for="kouta_voucher" class="form-label">Kuota Voucher</label>
                            <input type="text" id="kouta_voucher" name="kouta_voucher" class="form-control"
                                placeholder="5" />
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 mb-3 form-group">
                            <label for="tema_photobooth" class="form-label">Pilih Tema</label>
                            <select id="id_theme" name="id_theme" class="select2">
                                <option value="" selected>Tidak Ada Tema</option>
                                @foreach ($themes as $value)
                                    <option value="{{$value->id_theme}}">{{$value->nama_theme}}</option>
                                @endforeach
                            </select>
                            {{-- <input type="file" id="tema_photobooth" name="tema_photobooth" class="form-control"
                                placeholder="Pilih Gambar untuk Tema" accept="image/*" /> --}}
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" id="modal-button" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Filter Modal --}}
<div class="offcanvas offcanvas-end" tabindex="-1" id="modal-filter" aria-labelledby="offcanvasfilter">
    <div class="offcanvas-header border-bottom">
        <h5 id="offcanvasfilter" class="offcanvas-title">Filter By</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0 p-6 h-100">
        <form class="pt-0" id="filter_form">
            <div class="col-12 pb-4 mb-4 border-bottom">
                <div class="row">
                    <div class="col mb-2">
                        <label class="form-label">Status</label>
                        <select class="form-select select2" name="status" data-placeholder="Select Status">
                            <option value="">All</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary me-3 data-submit">Submit</button>
            <button type="reset" class="btn btn-label-danger" id="reset-filter">Reset</button>
        </form>
    </div>
</div>

<div class="modal fade" id="modal-url" tabindex="-1" aria-labelledby="photoboothURL" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoboothURL">URL PhotoBooth</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="text" id="url_photobooth" name="url_photobooth"
                placeholder="5" class="form-control"/>
                <a id="modal-go-to-page" class="btn btn-primary mt-5 ml-0">Go to Page</a>
                <button class="btn btn-secondary mt-5" onclick="copyURL()">
                    Copy Link
                </button>
            </div>
        </div>
    </div>
</div>


