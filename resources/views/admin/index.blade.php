@extends('admin.admin_master')
@section('admin')

<style>
    .dashboard-banner {
        position: relative;
        overflow: hidden;
        border-radius: 24px;
        padding: 1.5rem;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.18), transparent 28%),
            linear-gradient(135deg, #12314a 0%, #285f86 38%, #537aef 72%, #29aa85 100%);
        box-shadow: 0 22px 48px rgba(18, 49, 74, 0.18);
    }

    .dashboard-banner::before {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        top: -70px;
        right: -35px;
    }

    .dashboard-banner::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        border: 18px solid rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        bottom: -55px;
        right: 120px;
    }

    .dashboard-banner > * {
        position: relative;
        z-index: 1;
    }

    .dashboard-banner-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .dashboard-banner-tag::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 999px;
        background: #ffd166;
        box-shadow: 0 0 0 4px rgba(255, 209, 102, 0.18);
    }

    .dashboard-banner h4,
    .dashboard-banner p {
        color: #fff;
    }

    .dashboard-banner .banner-subtitle {
        color: rgba(255, 255, 255, 0.82);
        max-width: 560px;
    }

    .banner-chip {
        border-radius: 18px;
        padding: 0.95rem 1rem;
        background: rgba(255, 255, 255, 0.14);
        backdrop-filter: blur(6px);
        color: #fff;
        height: 100%;
    }

    .banner-chip-label {
        display: block;
        font-size: 0.74rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        opacity: 0.72;
        margin-bottom: 0.2rem;
    }

    .banner-chip-value {
        display: block;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .dashboard-kpi {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        color: #fff;
        position: relative;
        box-shadow: 0 16px 32px rgba(18, 49, 74, 0.12);
    }

    .dashboard-kpi::before {
        content: "";
        position: absolute;
        inset: auto -30px -45px auto;
        width: 120px;
        height: 120px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
    }

    .dashboard-kpi .card-body {
        position: relative;
        z-index: 1;
    }

    .dashboard-kpi--patients {
        background: linear-gradient(135deg, #537aef 0%, #7d9cff 100%);
    }

    .dashboard-kpi--prescriptions {
        background: linear-gradient(135deg, #8c57d1 0%, #ec8290 100%);
    }

    .dashboard-kpi--purchases {
        background: linear-gradient(135deg, #29aa85 0%, #5be7bd 100%);
    }

    .dashboard-kpi--value {
        background: linear-gradient(135deg, #eb9d59 0%, #e68434 100%);
    }

    .dashboard-kpi-label,
    .dashboard-kpi-hint {
        color: rgba(255, 255, 255, 0.82) !important;
    }

    .dashboard-kpi-icon {
        width: 56px;
        height: 56px;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .dashboard-kpi-icon svg {
        width: 22px;
        height: 22px;
    }

    .dashboard-panel {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 14px 28px rgba(18, 49, 74, 0.08);
    }

    .dashboard-panel .card-header {
        background: transparent;
        border-bottom: 0;
        padding: 1.2rem 1.2rem 0.5rem;
    }

    .dashboard-panel .card-body {
        padding: 1rem 1.2rem 1.2rem;
    }

    .dashboard-panel--prescriptions .card-body {
        background: linear-gradient(180deg, rgba(83, 122, 239, 0.09), rgba(83, 122, 239, 0));
    }

    .dashboard-panel--demographics .card-body {
        background: linear-gradient(180deg, rgba(140, 87, 209, 0.08), rgba(236, 130, 144, 0.02));
    }

    .dashboard-panel--purchases .card-body {
        background: linear-gradient(180deg, rgba(41, 170, 133, 0.08), rgba(98, 183, 229, 0.03));
    }

    .dashboard-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .dashboard-chip--blue {
        background: rgba(83, 122, 239, 0.12);
        color: #3d63d9;
    }

    .dashboard-chip--pink {
        background: rgba(236, 130, 144, 0.12);
        color: #d45e70;
    }

    .dashboard-chip--green {
        background: rgba(41, 170, 133, 0.14);
        color: #1f8a6d;
    }

    .demographic-stat {
        border: 0;
        border-radius: 18px;
        padding: 0.85rem 0.6rem;
    }

    .demographic-stat--male {
        background: rgba(83, 122, 239, 0.12);
    }

    .demographic-stat--female {
        background: rgba(236, 130, 144, 0.12);
    }

    .demographic-stat--other {
        background: rgba(140, 87, 209, 0.12);
    }

    @media (max-width: 767.98px) {
        .dashboard-banner {
            padding: 1.2rem;
        }

        .banner-chip {
            min-height: 86px;
        }
    }
</style>

<div class="content">

    <!-- Start Content-->
    <div class="container-xxl">

        <div class="dashboard-banner mb-3">
            <div class="row align-items-center g-3">
                <div class="col-lg-7">
                    <span class="dashboard-banner-tag">Dadmum Foundations</span>
                    <h4 class="fs-18 fw-semibold m-0 mt-3">Dashboard</h4>
                    <p class="banner-subtitle mt-2 mb-0">Operational summary for {{ $dashboardMonth }} with live prescription activity, purchases, and patient demographics.</p>
                </div>
                <div class="col-lg-5">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="banner-chip">
                                <span class="banner-chip-label">Tracked Drugs</span>
                                <span class="banner-chip-value">{{ number_format($dashboardStats['totalDrugs']) }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="banner-chip">
                                <span class="banner-chip-label">Patients Served</span>
                                <span class="banner-chip-value">{{ number_format($dashboardStats['totalPrescriptions']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6 col-xl-3">
                <div class="card h-100 dashboard-kpi dashboard-kpi--patients">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="dashboard-kpi-label fs-14 mb-1">Total Patients</div>
                                <div class="fs-24 fw-semibold">{{ number_format($dashboardStats['totalPatients']) }}</div>
                                <div class="dashboard-kpi-hint small mt-2">Registered across the system</div>
                            </div>
                            <div class="dashboard-kpi-icon">
                                <i data-feather="users" class="widgets-icons"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 dashboard-kpi dashboard-kpi--prescriptions">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="dashboard-kpi-label fs-14 mb-1">Prescriptions Served</div>
                                <div class="fs-24 fw-semibold">{{ number_format($dashboardStats['totalPrescriptions']) }}</div>
                                <div class="dashboard-kpi-hint small mt-2">Medication issued to patients</div>
                            </div>
                            <div class="dashboard-kpi-icon">
                                <i data-feather="file-text" class="widgets-icons"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 dashboard-kpi dashboard-kpi--purchases">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="dashboard-kpi-label fs-14 mb-1">Purchase Records</div>
                                <div class="fs-24 fw-semibold">{{ number_format($dashboardStats['totalPurchases']) }}</div>
                                <div class="dashboard-kpi-hint small mt-2">Inventory restocking activity</div>
                            </div>
                            <div class="dashboard-kpi-icon">
                                <i data-feather="shopping-cart" class="widgets-icons"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card h-100 dashboard-kpi dashboard-kpi--value">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="dashboard-kpi-label fs-14 mb-1">Total Purchase Value</div>
                                <div class="fs-24 fw-semibold">GHS {{ number_format($dashboardStats['totalPurchaseValue'], 2) }}</div>
                                <div class="dashboard-kpi-hint small mt-2">Cumulative procurement spend</div>
                            </div>
                            <div class="dashboard-kpi-icon">
                                <i data-feather="dollar-sign" class="widgets-icons"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-8">
                <div class="card h-100 dashboard-panel dashboard-panel--prescriptions">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Monthly Prescription Reports</h5>
                            <small class="text-muted">Prescription volume for the last 12 months</small>
                        </div>
                        <span class="dashboard-chip dashboard-chip--blue">12 Months</span>
                    </div>
                    <div class="card-body">
                        <div id="prescriptions-monthly-chart" class="apex-charts"></div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card h-100 dashboard-panel dashboard-panel--demographics">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Patient Demographics</h5>
                            <small class="text-muted">Gender distribution of registered patients</small>
                        </div>
                        <span class="dashboard-chip dashboard-chip--pink">{{ number_format($dashboardStats['totalPatients']) }} Patients</span>
                    </div>
                    <div class="card-body">
                        <div id="patient-demographics-chart" class="apex-charts"></div>

                        <div class="row text-center mt-3 g-2">
                            <div class="col-4">
                                <div class="demographic-stat demographic-stat--male">
                                    <div class="text-muted small">Male</div>
                                    <div class="fw-semibold">{{ number_format($genderCounts['Male']) }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="demographic-stat demographic-stat--female">
                                    <div class="text-muted small">Female</div>
                                    <div class="fw-semibold">{{ number_format($genderCounts['Female']) }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="demographic-stat demographic-stat--other">
                                    <div class="text-muted small">Other</div>
                                    <div class="fw-semibold">{{ number_format($genderCounts['Other']) }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card dashboard-panel dashboard-panel--purchases">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Monthly Purchases</h5>
                            <small class="text-muted">Purchase value trend for the last 12 months</small>
                        </div>
                        <span class="dashboard-chip dashboard-chip--green">{{ number_format($dashboardStats['totalPurchases']) }} Records</span>
                    </div>
                    <div class="card-body">
                        <div id="purchases-monthly-chart" class="apex-charts"></div>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- container-fluid -->

</div> <!-- content -->
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var monthLabels = @json($monthLabels);
        var prescriptionSeries = @json($prescriptionSeries);
        var purchaseSeries = @json($purchaseSeries);
        var demographicLabels = @json($patientDemographicLabels);
        var demographicSeries = @json($patientDemographicSeries);

        var sharedToolbar = {
            show: false
        };

        var sharedNoData = {
            text: 'No data available',
            align: 'center',
            verticalAlign: 'middle',
            style: {
                color: '#6c757d'
            }
        };

        new ApexCharts(document.querySelector('#prescriptions-monthly-chart'), {
            chart: {
                type: 'bar',
                height: 340,
                toolbar: sharedToolbar,
                parentHeightOffset: 0
            },
            series: [{
                name: 'Prescriptions',
                data: prescriptionSeries
            }],
            colors: ['#537AEF'],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: 'vertical',
                    shadeIntensity: 0.25,
                    gradientToColors: ['#8c57d1'],
                    opacityFrom: 0.95,
                    opacityTo: 0.85,
                    stops: [0, 100]
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 6,
                    columnWidth: '45%'
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: false
            },
            xaxis: {
                categories: monthLabels
            },
            yaxis: {
                title: {
                    text: 'Prescription Count'
                }
            },
            grid: {
                strokeDashArray: 4
            },
            noData: sharedNoData,
            tooltip: {
                y: {
                    formatter: function (value) {
                        return value + ' prescriptions';
                    }
                }
            }
        }).render();

        new ApexCharts(document.querySelector('#purchases-monthly-chart'), {
            chart: {
                type: 'area',
                height: 360,
                toolbar: sharedToolbar,
                parentHeightOffset: 0
            },
            series: [{
                name: 'Purchases',
                data: purchaseSeries
            }],
            colors: ['#29aa85'],
            stroke: {
                curve: 'smooth',
                width: 3
            },
            markers: {
                size: 4,
                colors: ['#fff'],
                strokeColors: ['#29aa85'],
                strokeWidth: 2,
                hover: {
                    size: 6
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    gradientToColors: ['#62B7E5'],
                    opacityFrom: 0.4,
                    opacityTo: 0.08
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: monthLabels
            },
            yaxis: {
                title: {
                    text: 'Purchase Value (GHS)'
                },
                labels: {
                    formatter: function (value) {
                        return 'GHS ' + value.toFixed(0);
                    }
                }
            },
            grid: {
                strokeDashArray: 4
            },
            noData: sharedNoData,
            tooltip: {
                y: {
                    formatter: function (value) {
                        return 'GHS ' + Number(value).toFixed(2);
                    }
                }
            }
        }).render();

        new ApexCharts(document.querySelector('#patient-demographics-chart'), {
            chart: {
                type: 'donut',
                height: 320,
                toolbar: sharedToolbar
            },
            series: demographicSeries,
            labels: demographicLabels,
            colors: ['#537AEF', '#ec8290', '#8c57d1'],
            legend: {
                position: 'bottom'
            },
            dataLabels: {
                enabled: true
            },
            noData: sharedNoData,
            plotOptions: {
                pie: {
                    donut: {
                        size: '68%'
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function (value) {
                        return value + ' patients';
                    }
                }
            }
        }).render();
    });
</script>
@endpush
