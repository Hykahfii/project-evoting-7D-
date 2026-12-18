<!-- Overlay -->
<div class="menu-overlay"></div>

<!-- jQuery dan script utama -->
<script src="{{ asset('admin/assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/metismenu.min.js') }}"></script>
<script src="{{ asset('admin/assets/js/waves.js') }}"></script>
<script src="{{ asset('admin/assets/js/simplebar.min.js') }}"></script>

<!-- Chart.js v2.8.0 -->
<script src="{{ asset('admin/plugins/chart-js/chart.min.js') }}"></script>

<!-- DataTables JS (lokal Drezoc) -->
<script src="{{ asset('admin/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('admin/plugins/datatables/dataTables.bootstrap4.js') }}"></script>

<!-- App JS -->
<script src="{{ asset('admin/assets/js/theme.js') }}"></script>

<!-- ========================================== -->
<!-- GRAFIK DASHBOARD -->
<!-- ========================================== -->

<script>
$(function () {

    // WARNA GRAFIK
    const packageColors = [
        '#3b7ddd',
        '#20c997',
        '#f5a623',
        '#e85d75',
        '#845ef7',
        '#17a2b8',
        '#6c757d',
        '#fd7e14',
        '#6610f2',
        '#28a745'
    ];

    // ==========================================
    // 1. GRAFIK DONAT PAKET TERLARIS
    // ==========================================

    const donutCanvas = document.getElementById('packageSalesDonut');

    if (donutCanvas && window.Chart) {

        const packageLabels = @json($packageChartLabels ?? []);
        const packageData = @json($packageChartData ?? []);

        if (
            packageLabels.length > 0 &&
            packageData.length > 0 &&
            packageData.some(function (value) {
                return Number(value) > 0;
            })
        ) {

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',

                data: {
                    labels: packageLabels,

                    datasets: [{
                        data: packageData,

                        backgroundColor: packageLabels.map(function (label, index) {
                            return packageColors[index % packageColors.length];
                        }),

                        borderColor: '#ffffff',
                        borderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    legend: {
                        display: true,
                        position: 'bottom'
                    },

                    cutoutPercentage: 60,

                    tooltips: {
                        callbacks: {
                            label: function (tooltipItem, data) {

                                const dataset = data.datasets[tooltipItem.datasetIndex];
                                const value = Number(dataset.data[tooltipItem.index]);

                                const total = dataset.data.reduce(function (sum, item) {
                                    return sum + Number(item);
                                }, 0);

                                const percentage = total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : 0;

                                return data.labels[tooltipItem.index] +
                                    ': ' + value +
                                    ' transaksi (' + percentage + '%)';
                            }
                        }
                    }
                }
            });

        } else {

            const context = donutCanvas.getContext('2d');

            context.font = '14px Arial';
            context.fillStyle = '#999999';
            context.textAlign = 'center';

            context.fillText(
                'Belum ada transaksi berhasil',
                donutCanvas.width / 2,
                donutCanvas.height / 2
            );
        }
    }

    // ==========================================
    // 2. GRAFIK JUMLAH TRANSAKSI PER BULAN
    // ==========================================

    const comparisonCanvas = document.getElementById('packageComparisonChart');

    if (comparisonCanvas && window.Chart) {

        // Label bulan dari AdminController
        const monthlyLabels = @json($monthlyChartLabels ?? []);

        // Dataset seluruh paket dari AdminController
        const monthlyDatasets = @json($monthlyPackageChartDatasets ?? []);

        // Validasi dataset
        const validDatasets = monthlyDatasets
            .filter(function (dataset) {
                return dataset &&
                    Array.isArray(dataset.data) &&
                    dataset.data.length === monthlyLabels.length;
            })
            .map(function (dataset, index) {

                const color = packageColors[index % packageColors.length];

                return {
                    label: dataset.label,

                    data: dataset.data.map(function (value) {
                        return Number(value) || 0;
                    }),

                    backgroundColor: color,
                    borderColor: color,
                    borderWidth: 1,

                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                };
            });

        if (monthlyLabels.length > 0 && validDatasets.length > 0) {

            // ==================================
            // HITUNG TRANSAKSI MAKSIMUM
            // ==================================

            let maxTransactions = 0;

            validDatasets.forEach(function (dataset) {

                dataset.data.forEach(function (value) {

                    if (value > maxTransactions) {
                        maxTransactions = value;
                    }

                });

            });

            // ==================================
            // SKALA OTOMATIS SUMBU Y
            // ==================================

            let yAxisMax;
            let yAxisStep;

            if (maxTransactions <= 5) {

                yAxisMax = 5;
                yAxisStep = 1;

            } else if (maxTransactions <= 10) {

                yAxisMax = 10;
                yAxisStep = 2;

            } else if (maxTransactions <= 50) {

                yAxisMax = Math.ceil(maxTransactions / 10) * 10;
                yAxisStep = 10;

            } else if (maxTransactions <= 100) {

                yAxisMax = Math.ceil(maxTransactions / 20) * 20;
                yAxisStep = 20;

            } else {

                yAxisMax = Math.ceil(maxTransactions / 50) * 50;
                yAxisStep = 50;

            }

            // ==================================
            // TAMPILKAN GRAFIK BATANG
            // ==================================

            new Chart(comparisonCanvas.getContext('2d'), {

                type: 'bar',

                data: {
                    labels: monthlyLabels,
                    datasets: validDatasets
                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,

                    legend: {
                        display: true,
                        position: 'bottom'
                    },

                    scales: {

                        xAxes: [{
                            stacked: false,

                            gridLines: {
                                display: false
                            },

                            ticks: {
                                autoSkip: false
                            },

                            scaleLabel: {
                                display: true,
                                labelString: 'Bulan'
                            }
                        }],

                        yAxes: [{
                            stacked: false,

                            scaleLabel: {
                                display: true,
                                labelString: 'Jumlah Transaksi'
                            },

                            ticks: {
                                beginAtZero: true,
                                min: 0,
                                max: yAxisMax,
                                stepSize: yAxisStep,
                                precision: 0,

                                callback: function (value) {
                                    return value;
                                }
                            }
                        }]
                    },

                    tooltips: {
                        mode: 'index',
                        intersect: false,

                        callbacks: {
                            label: function (tooltipItem, data) {

                                const label = data.datasets[tooltipItem.datasetIndex].label;

                                return label + ': ' +
                                    Number(tooltipItem.yLabel) +
                                    ' transaksi';
                            }
                        }
                    },

                    hover: {
                        mode: 'index',
                        intersect: false
                    }
                }
            });

        } else {

            const context = comparisonCanvas.getContext('2d');

            context.font = '14px Arial';
            context.fillStyle = '#999999';
            context.textAlign = 'center';

            context.fillText(
                'Belum ada data transaksi',
                comparisonCanvas.width / 2,
                comparisonCanvas.height / 2
            );
        }
    }

});
</script>

<!-- ========================================== -->
<!-- INISIALISASI DATATABLES ADMIN (PER 10 BARIS) -->
<!-- ========================================== -->
<script>
$(function () {
    if (!$.fn.DataTable) {
        return;
    }

    $('table.js-admin-datatable').each(function () {
        const $table = $(this);
        if ($.fn.DataTable.isDataTable(this)) {
            return;
        }

        const pageLength = Number($table.data('page-length')) || 10;
        const emptyText = $table.data('empty-text') || 'Belum ada data tersedia.';

        const dt = $table.DataTable({
            pageLength: pageLength,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'Semua']],
            order: [],
            autoWidth: false,
            language: {
                lengthMenu: 'Show _MENU_ entries',
                search: 'Search:',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
                infoFiltered: '(difilter dari _MAX_ total data)',
                zeroRecords: 'Tidak ada data yang cocok dengan pencarian.',
                emptyTable: emptyText,
                paginate: {
                    previous: 'Prev',
                    next: 'Next'
                }
            }
        });

        // Jaga kolom No. selalu berurutan 1..10, 11..20 dst. saat ganti halaman / sort / search
        if ($table.data('auto-number') === true || $table.attr('data-auto-number') === 'true') {
            dt.on('order.dt search.dt draw.dt', function () {
                const info = dt.page.info();
                dt.column(0, { search: 'applied', order: 'applied', page: 'current' })
                    .nodes()
                    .each(function (cell, i) {
                        cell.innerHTML = info.start + i + 1;
                    });
            });
        }
    });
});
</script>
