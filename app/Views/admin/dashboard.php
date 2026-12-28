<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body{
            /*padding:20px;*/ 
            background:#f5f5f5;
        }

        .panel-heading{
            background:#d66a6a !important;
            color:#fff !important;
            font-weight:bold;
            text-align:center;
        }

        .chart-box{
            background:#fff;
            border:1px solid #ddd;
            margin-bottom:20px;
            padding:10px;
        }

        canvas{
            height:250px !important;
        }

        .dashboard-toolbar{
            background:#fff;
            border:1px solid #e5e7eb;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(15, 23, 42, .04);
            margin-bottom:24px;
            padding:20px 22px;
        }

        .dashboard-toolbar-row{
            align-items:flex-end;
            display:flex;
            gap:20px;
            min-width:0;
            flex-wrap:wrap;
        }

        .dashboard-filter-form,
        .dashboard-search-form{
            align-items:flex-end;
            display:flex;
            gap:16px;
            margin:0;
        }

        .dashboard-filter-form{
            flex:1 1 680px;
            flex-wrap:wrap;
            min-width:0;
        }

        .dashboard-filter-group{
            flex:1 1 125px;
            min-width:0;
        }

        .dashboard-filter-group.dashboard-customer-group{
            flex:2 1 230px;
            max-width:none;
            min-width:0;
        }

        .dashboard-filter-group label{
            color:#374151;
            display:block;
            font-size:13px;
            font-weight:600;
            margin-bottom:7px;
        }

        .dashboard-filter-group .form-control,
        .dashboard-search-input .form-control{
            border:1px solid #d1d5db;
            border-radius:6px;
            box-shadow:none;
            height:42px;
            padding:8px 12px;
        }

        .dashboard-filter-group .form-control:focus,
        .dashboard-search-input .form-control:focus{
            border-color:#159570;
            box-shadow:0 0 0 2px rgba(21, 149, 112, .12);
        }

        .dashboard-filter-action{
            align-items:center;
            display:flex;
            flex:0 0 auto;
            gap:10px;
        }

        .dashboard-apply-button,
        .dashboard-reset-button,
        .dashboard-search-button{
            border:0;
            border-radius:6px;
            color:#fff;
            font-weight:600;
            height:42px;
            min-width:100px;
            padding:8px 18px;
        }

        .dashboard-apply-button{
            background:#159570;
        }

        .dashboard-apply-button:hover,
        .dashboard-apply-button:focus{
            background:#107b5c;
            color:#fff;
        }

        .dashboard-reset-button{
            align-items:center;
            background:#6b7280;
            display:inline-flex;
            justify-content:center;
            text-decoration:none;
        }

        .dashboard-reset-button:hover,
        .dashboard-reset-button:focus{
            background:#4b5563;
            color:#fff;
            text-decoration:none;
        }

        .dashboard-search-form{
            align-items:center;
            flex:0 1 390px;
            max-width:390px;
            min-width:0;
        }

        .dashboard-search-input{
            flex:1 1 auto;
            min-width:0;
        }

        .dashboard-search-button{
            background:#f2aa3c;
            min-width:110px;
        }

        .dashboard-search-button:hover,
        .dashboard-search-button:focus{
            background:#dc9225;
            color:#fff;
        }

        @media (max-width:600px){
            .dashboard-toolbar{
                padding:16px;
            }

            .dashboard-filter-form,
            .dashboard-search-form{
                flex-basis:100%;
            }

            .dashboard-search-form{
                max-width:none;
            }

            .dashboard-filter-group.dashboard-customer-group{
                flex-basis:100%;
            }

            .dashboard-filter-action{
                flex:1 1 100%;
            }

            .dashboard-apply-button,
            .dashboard-reset-button{
                flex:1 1 0;
                min-width:0;
            }
        }
    </style>
   <?php
        $kyc = $count('registration','status=1 and kyc=1');
   ?> 
<div class="admin-dashboard-content">
  <div class="graphs">
    <div class="dashboard-toolbar">
        <div class="dashboard-toolbar-row">
            <?= form_open('admin/dashboard/', ['class'=>'dashboard-filter-form']); ?>
                <?= csrf_field() ?>
                <div class="dashboard-filter-group">
                    <label>Month :</label>
                    <select class="form-control" name="month">
                        <option value=""><?= $year_filter_active ? 'All Months' : 'Last 3 Months'; ?></option>
                        <?php for($month = 1; $month <= 12; $month++){ ?>
                            <option value="<?= $month; ?>" <?= ($selected_month == $month) ? 'selected' : ''; ?>>
                                <?= date('F', mktime(0, 0, 0, $month, 1)); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="dashboard-filter-group">
                    <label>Year :</label>
                    <select class="form-control" name="year">
                        <option value="">Select Year</option>
                        <?php foreach($years as $year){ ?>
                            <option value="<?= $year; ?>" <?= ($selected_year == $year) ? 'selected' : ''; ?>>
                                <?= $year; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="dashboard-filter-group dashboard-customer-group">
                    <label>Customer List :</label>
                    <select class="form-control" name="customer_id">
                        <option value="">All Customer</option>

                        <?php foreach($customer as $cus){ ?>
                            <option value="<?= $cus->id; ?>"
                                <?= ($selected_customer == $cus->id) ? 'selected' : ''; ?>>
                                <?= $cus->code. ' - ' .$cus->first.' '.$cus->last; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="dashboard-filter-action">
                    <button type="submit" class="dashboard-apply-button">Apply</button>
                    <a href="<?= site_url('admin/dashboard'); ?>" class="dashboard-reset-button">Reset</a>
                </div>
            <?= form_close();?>

            <?= form_open('admin/dashboard/search', ['class'=>'dashboard-search-form']);?>
                <?= csrf_field() ?>
                <div class="dashboard-search-input">
                    <input type="text" class="form-control" name="lrn" placeholder="Search by AWB / LR No." value="<?= esc($search_term ?? '', 'attr') ?>" required>
                </div>
                <button type="submit" name="apply" value="Search" class="dashboard-search-button">
                    <i class="fa fa-search"></i> Search
                </button>
            <?= form_close();?>
        </div>
    </div>

    <?php if ($searchError = session()->getFlashdata('dashboard_search_error')): ?>
        <div class="alert alert-warning" role="alert"><?= esc($searchError) ?></div>
    <?php endif ?>
    <?php if (isset($search_term)): ?>
        <div class="alert alert-info" role="status">
            <?php if (empty($search_results)): ?>
                No matching shipments.
            <?php else: ?>
                <ul>
                    <?php foreach ($search_results as $shipment): ?>
                        <li><?= esc($shipment['reference']) ?> · <?= esc($shipment['service']) ?> · <?= esc($shipment['status']) ?></li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
        </div>
    <?php endif ?>
    <hr>

    <div class="row">

        <!-- Shipment & Weight -->
        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    Shipments And Weight Details
                </div>

                <canvas id="shipmentChart"></canvas>
            </div>
        </div>

        <!-- Business -->
        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    Business Expected VS Actual Spend
                </div>

                <canvas id="businessChart"></canvas>
            </div>
        </div>

    </div>

        <div class="row">

            <!-- Ontime -->
            <div class="col-md-6">
                <div class="chart-box">
                    <div class="panel-heading">
                        Shipments Ontime Performance
                    </div>

                    <canvas id="ontimeChart"></canvas>
                </div>

                

                <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script> -->
            </div>

              <div class="col-md-6">
                    <div class="chart-box">
                        <div class="panel-heading">
                        Payment Mode Of B2B Shipments
                        </div>
                        
                        <div class="row">

                            <div class="col-md-6">
                                <canvas id="b2bPaymentChart" style="height:220px;"></canvas>
                            </div>

                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Payment Mode</th>
                                            <th>Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>COD</td>
                                            <td><?= $b2b_cod; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Prepaid</td>
                                            <td><?= $b2b_prepaid; ?></td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>Total</th>
                                            <th><?= $b2b_cod + $b2b_prepaid; ?></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                        </div>

                    <!-- </div> -->
                </div>
            </div>  
            <!-- Customer Anyalis -->
           

        </div>
        <div class="row">
            <div class="col-lg-6 col-xs-12">

                <div class="chart-box">
                    <div class="panel-heading">
                        B2B Order Status
                    </div>

                    <div class="row">

                <div class="col-lg-6 col-sm-12">
                    <canvas id="b2bStatusChart" style="width:100%;height:220px;"></canvas>
                </div>

                <div class="col-lg-6 col-sm-12">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td><b>Manifested</b></td>
                                <td><?= $status_data['Manifested']; ?></td>
                            </tr>
                            <tr>
                                <td><b>In Transit</b></td>
                                <td><?= $status_data['In Transit']; ?></td>
                            </tr>
                            <tr>
                                <td><b>Pending</b></td>
                                <td><?= $status_data['Pending']; ?></td>
                            </tr>
                            <tr>
                                <td><b>Dispatched</b></td>
                                <td><?= $status_data['Dispatched']; ?></td>
                            </tr>
                            <tr>
                                <td><b>Delivered</b></td>
                                <td><?= $status_data['Delivered']; ?></td>
                            </tr>
                            <tr>
                                <td><b>RTO</b></td>
                                <td><?= $status_data['RTO']; ?></td>
                            </tr>
                            <tr>
                                <td><b>Not Picked</b></td>
                                <td><?= $status_data['Not Picked']; ?></td>
                            </tr>
                            <tr>
                                <td><b>Total</b></td>
                                <td>
                                    <?= array_sum($status_data); ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
            </div>
                <div class="col-lg-6 col-xs-12">
                    <div class="chart-box">
                            <div class="panel-heading">
                                Overall Customers
                            </div>
                            <div class="row" style=" height: 278px; ">

                            <div class="col-lg-6 col-sm-12">
                                <canvas id="customerChart" style="width:100%;height:225px;"></canvas>
                            </div>

                            <div class="col-lg-6 col-sm-12">
                                <table class="table table-striped" style=" margin-top: 10%; ">
                                    <tbody>
                                        <tr>
                                            <td><b>Total Signup</b></td>
                                            <td><?= count($customer); ?></td>
                                        </tr>

                                        <tr>
                                            <td><b>KYC Verified</b></td>
                                            <td><?= $kyc; ?></td>
                                        </tr>

                                        <tr>
                                            <td><b>Active</b></td>
                                            <td><?= $active; ?></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>                            

                    </div>
               </div>

    <div class="row">

        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    Delivered Zone Wise
                </div>
                <canvas id="deliveredZoneChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    Manifested Zone Wise
                </div>
                <canvas id="manifestedZoneChart"></canvas>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    In Transit Zone Wise
                </div>
                <canvas id="transitZoneChart"></canvas>
            </div>
        </div>

        <div class="col-md-6">
            <div class="chart-box">
                <div class="panel-heading">
                    RTO Zone Wise
                </div>
                <canvas id="rtoZoneChart"></canvas>
            </div>
        </div>

    </div> 
          
        </div>
   
    </div>    

</div>

<script src="<?= base_url('assets/js/highcharts.js');?>"></script>
<script src="https://code.highcharts.com/highcharts-3d.js"></script>

<script>

/* Shipment & Weight */

new Chart(document.getElementById('shipmentChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{
            label: 'No. Of Shipments',
            backgroundColor: '#9b7bd8',
            data: <?= json_encode($shipment_count) ?>,
            maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>,
            yAxisID: 'y'
        },{
            label: 'Total Billing WT (KGs)',
            backgroundColor: '#e74c3c',
            data: <?= json_encode($shipment_weight) ?>,
            maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                position: 'left',
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Shipment Count'
                }
            },
            y1: {
                position: 'right',
                beginAtZero: true,
                grid: {
                    drawOnChartArea: false
                },
                title: {
                    display: true,
                    text: 'Weight (KG)'
                }
            }
        }
    }
});

/* Business */
new Chart(document.getElementById('businessChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
            {
                label: 'Business Expected',
                backgroundColor: '#9b7bd8',
                data: <?= json_encode(array_fill(0, count($months), 0)) ?>,
                maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>,
                yAxisID: 'y'
            },
            {
                label: 'Actual Spend',
                backgroundColor: '#e74c3c',
                data: <?= json_encode($actual_spend) ?>,
                maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                position: 'left',
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Business Expected'
                }
            },
            y1: {
                position: 'right',
                beginAtZero: true,
                grid: {
                    drawOnChartArea: false
                },
                title: {
                    display: true,
                    text: 'Actual Spend'
                }
            }
        }
    }
});

/* Ontime */

new Chart(document.getElementById('ontimeChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
            {
                label: 'On Time Shipments',
                backgroundColor: '#8a2be2',
                data: <?= json_encode($ontime_count) ?>,
                maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>
            },
            {
                label: 'Delayed Shipments',
                backgroundColor: '#d9b3ff',
                data: <?= json_encode($delayed_count) ?>,
                maxBarThickness: <?= $period_filter_active ? 80 : 'undefined'; ?>
            }
        ]
    },
    options: {
        responsive: true,

        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.dataset.label + ': ' + context.raw + '%';
                    }
                }
            }
        },

        scales: {
            x: {
                stacked: true
            },
            y: {
                stacked: true,
                beginAtZero: true,
                max: 100,
                ticks: {
                    callback: function(value) {
                        return value + '%';
                    }
                }
            }
        }
    }
});

// Highcharts.chart('container', {
//     chart: {
//         type: 'column',
//         options3d: {
//             enabled: true,
//             alpha: 0,
//             beta: -10,
//             depth: 50,
//             viewDistance: 25
//         }
//     },

//     title: {
//         text: 'B2B Orders Status'
//     },

//     xAxis: {
//         categories: [
//             'Manifested',
//             'In Transit',
//             'Pending',
//             'Dispatched',
//             'Delivered',
//             'RTO',
//             'Not Picked'
//         ]
//     },

//     yAxis: {
//         title: {
//             text: 'Orders'
//         }
//     },

//     tooltip: {
//         headerFormat: '<b>{point.key}</b><br>',
//         pointFormat: 'Orders: <b>{point.y}</b>'
//     },

//     legend: {
//         enabled: false
//     },

//     plotOptions: {
//         column: {
//             depth: 35
//         }
//     },

//     series: [{
//         colorByPoint: true,
//         data: [
//             <?= $status_data['Manifested']; ?>,
//             <?= $status_data['In Transit']; ?>,
//             <?= $status_data['Pending']; ?>,
//             <?= $status_data['Dispatched']; ?>,
//             <?= $status_data['Delivered']; ?>,
//             <?= $status_data['RTO']; ?>,
//             <?= $status_data['Not Picked']; ?>
//         ],
//         dataLabels: {
//             enabled: true
//         }
//     }]
// });

new Chart(document.getElementById('b2bStatusChart'), {
    type: 'bar',
    data: {
        labels: [
            'Manifested',
            'In Transit',
            'Pending',
            'Dispatched',
            'Delivered',
            'RTO',
            'Not Picked'
        ],
        datasets: [{
            label: 'Orders',
            backgroundColor: [
                '#9b59b6',
                '#3498db',
                '#f39c12',
                '#1abc9c',
                '#2ecc71',
                '#e74c3c',
                '#95a5a6'
            ],
            data: [
                <?= $status_data['Manifested']; ?>,
                <?= $status_data['In Transit']; ?>,
                <?= $status_data['Pending']; ?>,
                <?= $status_data['Dispatched']; ?>,
                <?= $status_data['Delivered']; ?>,
                <?= $status_data['RTO']; ?>,
                <?= $status_data['Not Picked']; ?>
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

new Chart("customerChart", {
    type: "doughnut",
    data: {
        labels: ["Active", "KYC Verified"],
        datasets: [{
            backgroundColor: ["#08a00b", "#f85c34"],
            data: [<?= $active; ?>, <?= $kyc; ?>]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        legend: {
            position: 'bottom'
        }
    }
});

new Chart(document.getElementById('b2bPaymentChart'), {
    type: 'doughnut',
    data: {
        labels: ['COD', 'Prepaid'],
        datasets: [{
            data: [<?= $b2b_cod; ?>, <?= $b2b_prepaid; ?>],
            backgroundColor: [
                '#e74c3c',
                '#2ecc71'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

function createZoneChart(canvasId, chartData)
{
    new Chart(document.getElementById(canvasId), {
        type: 'doughnut',
        data: {
            labels: [
                'North',
                'South',
                'East',
                'West',
                'Central',
                'North East'
            ],
            datasets: [{
                data: [
                    chartData.North,
                    chartData.South,
                    chartData.East,
                    chartData.West,
                    chartData.Central,
                    chartData['North East']
                ],
                backgroundColor: [
                    '#e74c3c',
                    '#3498db',
                    '#2ecc71',
                    '#f1c40f',
                    '#9b59b6',
                    '#1abc9c'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

createZoneChart(
    'deliveredZoneChart',
    <?= json_encode($delivered_zone) ?>
);

createZoneChart(
    'manifestedZoneChart',
    <?= json_encode($manifested_zone) ?>
);

createZoneChart(
    'transitZoneChart',
    <?= json_encode($transit_zone) ?>
);

createZoneChart(
    'rtoZoneChart',
    <?= json_encode($rto_zone) ?>
);

</script>
