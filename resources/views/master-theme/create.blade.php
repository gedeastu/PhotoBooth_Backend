@extends('layouts.app')

@section('page-style')
    <style></style>
@endsection

@section('meta-header')
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('content')
    <div class="row mb-4">
        <div class="col-md-10 col-12">
            <a href="{{ route('master-theme.index') }}" class="btn btn-primary">
                <i class="tf-icons ti ti-arrow-left"></i>&nbsp;<span>Back</span>
            </a>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-md-10 col-12">
            <h4 class="fw-bold mb-0">Tambah Master Tema</h4>
        </div>
    </div>
    <div class="col-xxl">
        <div class="card mb-6">
            <div class="card-body">
                @if (isset($themes))
                <form action="{{ route('master-theme.update', ['master_theme' => $themes->id_theme]) }}"
                    class="default-form" function-callback="afterAction">
                    @method('PUT')
                    <input type="hidden" id="id" name="id_theme"
                        value="{{ $themes->id_theme ?? '' }}" />
                @else
                    <form action="{{ route('master-theme.store') }}" class="default-form"
                        function-callback="afterAction">
                        <input type="hidden" name="_method" value="POST">
                @endif
                @csrf
                <div class="mb-6 form-group">
                    <label for="nama_theme" class="col-sm-2 col-form-label">Nama Tema</label>
                    <div class="col">
                        <input type="text" id="nama_theme" class="form-control" name="nama_theme" placeholder="Isi Nama Tema"
                            value="{{ $themes->nama_theme ?? '' }}" />
                        <div class="invalid-feedback"></div>
                    </div>
                    <hr>
                    <div class="d-flex flex-row align-items-center gap-2">
                        <i class="tf-icons ti ti-info-circle text-primary"></i>
                        <span>Sesuaikan tema baru dengan struktur halaman yang telah disediakan</span>
                    </div>
                    <div class="border col rounded mt-5 d-flex flex-row" style="overflow-x: auto;">
                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem;">
                            <div class="">

                            </div>
                            <label class="form-label">
                                Start Page
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="start_page_theme" name="start_page_theme" class="form-control"
                                placeholder="Pilih Gambar untuk Tema pada Start Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div> 
                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem;">
                            <label class="form-label">
                                Guide Page
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" name="guide_page_theme" class="form-control"
                                placeholder="Pilih Gambar untuk Tema pada Guide Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem;">
                            <label class="form-label">
                                Payment Page
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="payment_page_theme" name="payment_page_theme" class="form-control"
                                placeholder="Pilih Gambar untuk Tema pada Payment Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem;">
                            <label class="form-label">
                                Mode Page
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="mode_page_theme" name="mode_page_theme" class="form-control"
                                placeholder="Pilih Gambar untuk Tema pada Mode Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                    
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('page-js')
    <script>
        function afterAction(response) {
            setTimeout(() => {
                window.location.href = "{{ route('master-theme.index') }}";
            }, 1500);
        }
    </script>
@endsection
