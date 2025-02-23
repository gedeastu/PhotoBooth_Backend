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
            @if(isset($themes))
            <h4 class="fw-bold mb-0">
                Edit Master Tema
            </h4>
            @else
            <h4 class="fw-bold mb-0">
                Tambah Master Tema
            </h4>
            @endif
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
                    <div class="border col rounded mt-5 d-flex flex-row" style="overflow-x: scroll;">
                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_start_page_theme" id="preview_start_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'start_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'start_page_theme')->first()->image):asset('assets/img/pages/Start.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[0]->image) ? asset('storage/' . $images[0]->image) : '#'}}" style="object-fit: contain;"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Start Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="start_page_theme" name="start_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Start Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div> 

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_guide_page_theme" id="preview_guide_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'guide_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'guide_page_theme')->first()->image):asset('assets/img/pages/Guide.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Guide Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="guide_page_theme" name="guide_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Guide Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_payment_page_theme" id="preview_payment_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'payment_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'payment_page_theme')->first()->image):asset('assets/img/pages/Payment.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[2]->image) ? asset('storage/' . $images[2]->image) : '#'}}" alt="preview_payment_page_theme" id="preview_payment_page_theme"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Payment Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="payment_page_theme" name="payment_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Payment Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 mx-auto overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_mode_page_theme" id="preview_mode_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'mode_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'mode_page_theme')->first()->image):asset('assets/img/pages/Mode.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[3]->image) ? asset('storage/' . $images[3]->image) : '#'}}" alt="preview_mode_page_theme" id="preview_mode_page_theme"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Mode Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="mode_page_theme" name="mode_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Mode Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                                {{-- <img src="{{ isset($images[4]->image) ? asset('storage/' . $images[4]->image) : '#'}}" alt="preview_layout_page_theme" id="preview_layout_page_theme"> --}}
                                <img  alt="preview_layout_page_theme" id="preview_layout_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'layout_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'layout_page_theme')->first()->image):asset('assets/img/pages/Layout.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Layout Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="layout_page_theme" name="layout_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Layout Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div> 

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_take_page_theme" id="preview_take_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'take_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'take_page_theme')->first()->image):asset('assets/img/pages/Take.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[5]->image) ? asset('storage/' . $images[5]->image) : '#'}}" alt="preview_take_page_theme" id="preview_take_page_theme"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Take Photo Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="take_page_theme" name="take_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Guide Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_sticker_page_theme" id="preview_sticker_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'sticker_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'sticker_page_theme')->first()->image):asset('assets/img/pages/Preview.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[6]->image) ? asset('storage/' . $images[6]->image) : '#'}}" alt="preview_sticker_page_theme" id="preview_sticker_page_theme"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Sticker Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="sticker_page_theme" name="sticker_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Payment Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                                <img  alt="preview_send_page_theme" id="preview_send_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'send_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'send_page_theme')->first()->image):asset('assets/img/pages/Send.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                                {{-- <img src="{{ isset($images[7]->image) ? asset('storage/' . $images[7]->image) : '#'}}" alt="preview_send_page_theme" id="preview_send_page_theme"> --}}
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Send Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="send_page_theme" name="send_page_theme" class="form-control input-tema"
                                placeholder="Pilih Gambar untuk Tema pada Mode Page" accept="image/*" />
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3 form-group border rounded p-5" style="margin:1rem; width: 40%;">
                            <div class="border border-danger mb-3 overflow-hidden" style="height: 15rem; width: 10rem;">
                                {{-- <img src="{{ isset($images[8]->image) ? asset('storage/' . $images[8]->image) : '#'}}" alt="preview_finish_page_theme" id="preview_finish_page_theme"> --}}
                                <img  alt="preview_finish_page_theme" id="preview_finish_page_theme" src="{{ isset($imagesTheme?->where('nama_page', 'finish_page_theme')->first()->image) ? asset('storage/' . $imagesTheme->where('nama_page', 'finish_page_theme')->first()->image):asset('assets/img/pages/Finish.png') }}" style="width: 100%; height: 100%; object-fit: contain;">
                            </div>
                            <label class="form-label text-center mx-auto d-flex justify-content-center gap-1">
                                <span>Finish Page</span>
                                <i class="tf-icons ti ti-info-circle"></i>
                            </label>
                            <input type="file" id="finish_page_theme" name="finish_page_theme" class="form-control input-tema"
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

        $(document).ready(function() {
            imageThemeInput()
        });
        
        function imageThemeInput(params) {
            $('.input-tema').on('change',function () {
                const input = $(this)[0];
                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewId = 'preview_' + $(input).attr('id').split('_')[0] + '_' + $(input).attr('id').split('_')[1] + '_' + $(input).attr('id').split('_')[2];
                        console.log(previewId);
                        $('#' + previewId).attr('src', e.target.result).show();
                        console.log(e.target.result)
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            });
        };

        function afterAction(response) {
            setTimeout(() => {
                window.location.href = "{{ route('master-theme.index') }}";
            }, 1500);
        };

    </script>
@endsection
