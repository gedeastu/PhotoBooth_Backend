@extends('layouts.app')

@section('page-style')
<style></style>
@endsection

@section('meta-header')
{{-- <meta name="csrf-token" content="{{ csrf_token() }}"> --}}
@endsection

@section('content')
    <div class="row px-0">
        <h4 class="fw-bold mb-0 mt-2  pl-0 ml-0">Dashboard Photobooth 2025</h4>
    </div>
    <div class="row mt-4 px-0">
        <div style="width: 18%; display: flex; flex-direction: column; gap: 1rem; margin-right: 1rem;">
            <div class="row">
                <div class="card overflow-hidden text-white" style="background-color: #FF5E66; height: 12rem; display: flex; flex-direction: column; align-items: start; justify-content: center; padding-left: 1.5rem;">
                    <div class="pb-0">
                        <div style="width: max-content; padding: 0.8rem;" class="rounded-full bg-dark bg-opacity-50 rounded-circle">
                            <i class="ti ti-users ti-md text-white"></i>
                        </div>
                    </div>
                    <div class="text-white d-flex flex-column pt-3" style="gap: 0.4rem;">
                        <span class="pb-0 text-white" style="font-size:1rem;">Total Seluruh Pengguna</span>
                        <span class="text-white fw-semibold" style="font-size:2rem;">{{$count}}</span>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="card overflow-hidden text-white" style="background-color: #A15EFF; height: 12rem; display: flex; flex-direction: column; align-items: start; justify-content: center; padding-left: 1.5rem;">
                    <div class="pb-0">
                        <div style="width: max-content; padding: 0.8rem;" class="rounded-full bg-dark bg-opacity-50 rounded-circle">
                            <i class="ti ti-wallet ti-md text-white"></i>
                        </div>
                    </div>
                    <div class="text-white d-flex flex-column pt-3" style="gap: 0.4rem;">
                        <span class="pb-0 text-white" style="font-size:1rem;">Total Seluruh Pendapatan</span>
                        <span class="text-white fw-semibold" style="font-size:2rem;">Rp {{ number_format($total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col px-0">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title fw-semibold">Statistik Pendapatan Berdasarkan Bulan</h5>
                </div>
                <div id="pendapatanPerbulan"></div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title fw-semibold">Data Pendapatan</h5>
            </div>
            <div class='card-body'>
                <div class="table-responsive">
                    <table id="table-pendapatan" class="table table-bordered align-middle text-nowrap">
                        <thead class="table-light text-uppercase text-muted small">
                        <tr>
                            <th class="text-center">NO</th>
                            <th class="text-center">ID PENGGUNA</th>
                            <th class="text-center">TOTAL</th>
                            <th class="text-center">WAKTU & TANGGAL</th>
                        </tr>
                        </thead>
                        <tbody>
                        {{-- Diisi oleh DataTables --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4 h-100">
        {{-- Grafik Pendapatan --}}
        <div class="col card me-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Statistik Pendapatan</h5>
                <select class="form-select form-select-sm w-auto" id="pendapatanPertahun">
                    @for ($i = now()->year; $i >= 2020; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="card-body">
                <div id="chartPendapatan"></div>
            </div>
        </div>
        <div class="col card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Statistik Pengguna</h5>
                <select class="form-select form-select-sm w-auto" id="penggunaPertahun">
                    @for ($i = now()->year; $i >= 2020; $i--)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="card-body">
                <div id="chartPengguna"></div>
            </div>
        </div>
    </div>
    <hr>
    <div class="row px-0">
        <div class="row px-0">
            <h5 class="fw-semibold mb-0 mt-2 pl-0 ml-0">Photobooth Tenant</h5>
        </div>
        <div class="d-flex flex-row align-items-center mt-4 px-0" style="gap: 1rem;">
            <div class="d-flex flex-column" style="width: 20%; gap: 1rem;">

                <!-- ✅ Total Seluruh Tenant -->
                    <div class="card shadow-sm border-0" style="background-color: #FFC45E; border-radius: 0.5rem; padding: 1.5rem; height: 12rem;">
                        <div class="d-flex flex-column align-items-start justify-content-start">
                          <div class="mb-3">
                            <div style="width: 4rem; height: 4rem; padding: 0.5rem;" class="rounded-full bg-dark bg-opacity-50 rounded-circle d-flex justify-content-center align-items-center">
                                <i class="ti ti-template ti-md text-white m-auto" style="font-size: 100px;"></i>
                            </div>
                          </div>
                          <div class="text-white">
                            <div class="fw-medium" style="font-size: 1rem;">Total Seluruh Tenant</div>
                            <div class="fw-bold" style="font-size: 2rem;">{{ $count }}</div>
                          </div>
                        </div>
                      </div>

              
                    <div class="card shadow-sm border-0 p-4" style="border-radius: 0.5rem; height: 20rem;">
                        <div class="d-flex flex-column justify-content-between h-100">
                          <div class="fw-semibold" style="font-size: 1.2rem; color: #3f3f46;">Rekap Pendapatan</div>
                          <div>
                            <div class="mt-2 mb-1 fw-bold" style="font-size: 1.8rem; color: #3f3f46;">Rp100.000</div>
                            <div class="text-muted" style="font-size: 0.875rem;">Total Pendapatan</div>
                          </div>
            
                    
                          <!-- Breakdown -->
                          <div class="d-flex align-items-center justify-content-between mt-3 mb-3">
                            <div class="text-center">
                                <div class="text-muted" style="font-size: 0.85rem;  font-size: large;">Regular</div>
                              <div class="fw-bold" style="color: #3f3f46;  font-size: large;">62.2%</div>
                              <div class="text-muted" style="font-size: 0.75rem;">6,440</div>
                            </div>
                            <div class="text-muted mx-3" style="font-size: 1rem;">VS</div>
                            <div class="text-center">
                              <div class="text-muted" style="font-size: 0.85rem;  font-size: large;">Voucher</div>
                              <div class="fw-bold" style="color: #3f3f46; font-size: large;">25.5%</div>
                              <div class="text-muted" style="font-size: 0.75rem;">12,749</div>
                            </div>
                          </div>
                    
                          <!-- Bar -->
                          <div class="progress rounded-pill" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" style="width: 60%; background-color: #00CFE8;"></div>
                            <div class="progress-bar" role="progressbar" style="width: 40%; background-color: #666CFF;"></div>
                          </div>
                        </div>
                      </div>

              
            </div>              
            <div class="col px-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title fw-semibold">Statistik Pendapatan Berdasarkan Tenant</h5>
                    </div>
                    <div id="pendapatanTenantPerbulan"></div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Content -->
@endsection

@section('page-js')
<script>
    const routePendapatan = "{{ route('dashboard.listDataPendapatanBulanan') }}";
    const routeCharts = "{{ route('dashboard.get-pendapat-and-pengguna') }}";

    let chartPendapatan, chartPengguna;

    const categories = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul','Aug','Sep','Oct','Nov','Dec'];

    const pendapatanOptions = {
        chart: { type: 'line', height: 300, toolbar: { show: false }},
        series: [{ name: 'Pendapatan', data: [] }],
        xaxis: { categories },
        yaxis: {
            labels: {
                formatter: val => {
                if (val < 1000) {
                    return 'Rp ' + val.toLocaleString('id-ID');
                } else {
                    return (val / 1000000).toFixed(1) + ' Juta';
                }
                },
                style: {
                fontSize: '13px',
                fontFamily: 'Public Sans'
                }
            }
        },
        dataLabels: { enabled: false },
        colors: ['#28C76F'],
    };

    const penggunaOptions = {
        chart: { type: 'line', height: 300, toolbar: { show: false }},
        series: [{ name: 'Pengguna', data: [] }],
        yaxis: {
            forceNiceScale: true,
            labels: {
                formatter: val => {
                    return Math.round(val) + ' Orang';
                },
                style: {
                    fontSize: '13px',
                    fontFamily: 'Public Sans'
                }
            }
        },
        xaxis: { categories },
        dataLabels: { enabled: false },
        colors: ['#7367F0'],
    };

    function loadPendapatan(year) {
        $.ajax({
            url: routeCharts,
            data: { year },
            success: function(data) {
                chartPendapatan.updateSeries([{ data: data.pendapatan }]);
            },
            error: function(err) {
                console.error("Gagal load pendapatan:", err);
            }
        });
    }

    function loadPengguna(year) {
        $.ajax({
            url: routeCharts,
            data: { year },
            success: function(data) {
                chartPengguna.updateSeries([{ data: data.pengguna }]);
            },
            error: function(err) {
                console.error("Gagal load pengguna:", err);
            }
        });
    }

    $(document).ready(function () {
        chartPendapatan = new ApexCharts(document.querySelector("#chartPendapatan"), pendapatanOptions);
        chartPengguna = new ApexCharts(document.querySelector("#chartPengguna"), penggunaOptions);

        chartPendapatan.render();
        chartPengguna.render();

        const currentYear = new Date().getFullYear();
        $('#pendapatanPertahun').val(currentYear);
        $('#penggunaPertahun').val(currentYear);
        loadPendapatan(currentYear);
        loadPengguna(currentYear);

        // On year change
        $('#pendapatanPertahun').on('change', function () {
            loadPendapatan($(this).val());
        });

        $('#penggunaPertahun').on('change', function () {
            loadPengguna($(this).val());
        });
    });

    $(function () {
        $('#table-pendapatan').DataTable({
            processing: true,
            serverSide: true,
            paging: true,
            searching: false,
            ordering: true,
            ajax: routePendapatan,
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex',className:'text-center'},
                { data: 'id', name: 'id',className:'text-center'},
                { data: 'amount', name: 'amount',className:'text-center'},
                { data: 'pay_with_money_at', name: 'pay_with_money_at',className:'text-center'},
            ],
            language: {
                emptyTable: "Tidak ada data tersedia",
            }
        });
    });

    let cardColor, headingColor, labelColor, shadeColor, grayColor;
    if (isDarkStyle) {
        cardColor = config.colors_dark.cardColor;
        labelColor = config.colors_dark.textMuted;
        headingColor = config.colors_dark.headingColor;
        shadeColor = 'dark';
        grayColor = '#5E6692';
    } else {
        cardColor = config.colors.cardColor;
        labelColor = config.colors.textMuted;
        headingColor = config.colors.headingColor;
        shadeColor = '';
        grayColor = '#817D8D';
    }
    const pendapatanPerbulanEl = document.querySelector('#pendapatanPerbulan'),
    pendapatanPerbulanConfig = {
      chart: {
        height: 315,
        parentHeightOffset: 0,
        type: 'bar',
        toolbar: {
          show: false
        }
      },
      plotOptions: {
        bar: {
          barHeight: '60%',
          columnWidth: '38%',
          startingShape: 'rounded',
          borderRadius: 10,
          distributed: true,
          dataLabels: {
            position: 'top',
          },
        }
      },
      grid: {
        show: false,
        padding: {
          top: 0,
          bottom: 0,
        }
      },
      colors: [
        '#28C76F'
      ],
      dataLabels: {
        enabled: true,
        formatter: function (val) {
            return (val / 1000) + 'k';
        },
        offsetY: -20,
        style: {
            fontSize: '13px',
            fontFamily: 'Public Sans',
            fontWeight: '500',
            colors: ['#6c757d']
        }
      },
      series: [{
        name: 'Pendapatan',
        data:  @json($monthlyAmounts)
      }],
      legend: {
        show: false
      },
      xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul','Aug','Sep','Oct','Nov','Dec'],
        axisBorder: {
            show: true, // ✅ SHOW X-AXIS LINE
            color: '#CBD5E0', // Optional: axis line color
            height: 1,
            offsetX: 0,
            offsetY: 0
        },
        axisTicks: {
            show: false, // ✅ SHOW X-AXIS TICKS
            color: '#CBD5E0',
            height: 6
        },
        labels: {
          style: {
            colors: labelColor,
            fontSize: '13px',
            fontFamily: 'Public Sans',
            fontWeight: '500',
          },
          offsetY: 0
        }
      },
      yaxis: {
            labels: {
                formatter: function (val) {
                    return val >= 1000 ? (val / 1000) + 'k' : val;
                },
                style: {
                    colors: '#CBD5E0',
                    fontSize: '14px',
                    fontFamily: 'Public Sans',
                    fontWeight: '500',
                }
            },
            axisBorder: {
                show: true,
                color: '#CBD5E0',
                offsetX: 0,
                offsetY: 0
            },
            axisTicks: {
                show: false,
                borderType: 'solid',
                color: '#CBD5E0',
                width: 6,
                offsetX: 0,
                offsetY: 0
            },
        },
      tooltip: {
        enabled: false
      },
      responsive: [
        {
          breakpoint: 1025,
          options: {
            chart: {
              height: 199
            }
          }
        }
      ]
    };
    if (typeof pendapatanPerbulanEl !== undefined && pendapatanPerbulanEl !== null) {
        const pendapatanPerbulan = new ApexCharts(pendapatanPerbulanEl, pendapatanPerbulanConfig);
        pendapatanPerbulan.render();
    }

    const pendapatanTenantPerbulanEl = document.querySelector('#pendapatanTenantPerbulan');
    const pendapatanTenantPerbulanConfig = {
    chart: {
        height: 445,
        type: 'bar',
        toolbar: { show: false },
        parentHeightOffset: 0,
    },
    plotOptions: {
        bar: {
          barHeight: '60%',
          columnWidth: '38%',
          startingShape: 'rounded',
          borderRadius: 10,
          distributed: true,
          dataLabels: {
            position: 'top',
          },
        }
      },
    grid: {
        show: false,
        padding: { top: 0, bottom: 0 }
    },
    colors: ['#28C76F'],
    dataLabels: {
        enabled: true,
        formatter: val => (val / 1000) + 'k',
        offsetY: -20,
        style: {
        fontSize: '13px',
        fontFamily: 'Public Sans',
        fontWeight: '500',
        colors: ['#6c757d']
        }
    },
    series: [{
        name: 'Pendapatan',
        data: [28000, 10000, 50000, 38000, 15000, 30000, 35000, 28000, 8000,28000, 10000, 45000]
    }],
    legend: {
        show: false
    },
    xaxis: {
        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul','Aug','Sep','Oct','Nov','Dec'],
        labels: {
        style: {
            colors: labelColor,
            fontSize: '13px',
            fontFamily: 'Public Sans',
            fontWeight: '500'
        }
        },
        axisBorder: {
        show: true,
        color: '#CBD5E0'
        },
        axisTicks: { show: false }
    },
    yaxis: {
        labels: {
        formatter: val => val >= 1000 ? (val / 1000) + 'k' : val,
        style: {
            colors: '#CBD5E0',
            fontSize: '14px',
            fontFamily: 'Public Sans',
            fontWeight: '500'
        }
        },
        axisBorder: { show: true, color: '#CBD5E0' },
        axisTicks: { show: false }
    },
    tooltip: { enabled: false },
    responsive: [{
        breakpoint: 1025,
        options: { chart: { height: 300 } }
    }]
    };

    if (pendapatanTenantPerbulanEl) {
    const chart = new ApexCharts(pendapatanTenantPerbulanEl, pendapatanTenantPerbulanConfig);
    chart.render();
    }

</script>
@endsection