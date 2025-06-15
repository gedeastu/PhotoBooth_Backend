<div class="modal fade" id="modal-info" tabindex="-1" aria-labelledby="information" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="information">Theme Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="width: 100%; height: 100%;">
                <div id="themeInformation" class="carousel slide carousel-fade" data-bs-ride="false" style="width: 100%; height: 100%; position: relative;">
                    <div class="carousel-inner mb-10">
                        @foreach ($information as $index => $value)
                        {{-- @dd($information) --}}
                        {{-- @dd($value['image']) --}}
                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                <div style="height: 30rem;">
                                    <img src="{{asset($value['image'])}}" alt="" style="object-fit: contain; width: 100%; height: 100%;"/>
                                </div>
                                <p class="mx-auto mt-5 text-center" style="font-weight: 700;">
                                    {{ $value['nama_page'] }}
                                </p>
                                <p class="text-center">
                                    {{$value['description']}}
                                </p>
                            </div>
                        @endforeach
                    </div>
                        <button class="carousel-control-prev btn btn-primary" type="button" data-bs-target="#themeInformation" data-bs-slide="prev" style="height: 2rem; left: 0rem; position: absolute;">
                            <span aria-hidden="true">Previous</span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next btn btn-primary" type="button" data-bs-target="#themeInformation" data-bs-slide="next" style="height: 2rem; right: 0rem; position: absolute;">
                            <span aria-hidden="true">Next</span>
                            <span class="visually-hidden">Next</span>
                        </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-detail" tabindex="-1" aria-labelledby="detail" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detail">Detail Theme</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="width: 100%; height: 100%;">
                <div id="detailTheme" class="carousel slide carousel-fade" data-bs-ride="false" style="width: 100%; height: 100%; position: relative;">
                    <div class="carousel-inner mb-10 detail-inner">
                    </div>
                    
                        <button class="carousel-control-prev btn btn-primary" type="button" data-bs-target="#detailTheme" data-bs-slide="prev" style="height: 2rem; left: 0rem; position: absolute;">
                            <span aria-hidden="true">Previous</span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next btn btn-primary" type="button" data-bs-target="#detailTheme" data-bs-slide="next" style="height: 2rem; right: 0rem; position: absolute;">
                            <span aria-hidden="true">Next</span>
                            <span class="visually-hidden">Next</span>
                        </button>
                </div>
            </div>
        </div>
    </div>
</div>