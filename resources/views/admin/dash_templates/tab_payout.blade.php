<div class="tab-pane active" id="tab_payout">
    <div class="row">
        <div class="col-md-12">

            <div class="element-box">

                <div class="xttl-chart-loader" id="payoutChartOverlay">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>

                <div class="element-actions">
                    <form class="form-inline justify-content-sm-end">
                        <div class="input-group input-group-sm ml-1">
                            <select class="form-control select2 xtl-user-picker" id="select-user-id">
                                <option value="0">All User</option>
                                @foreach($userList as $row)
                                <option value="{{$row->id}}">{{$row->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="input-group input-group-sm ml-1">
                            <div id="select-date-range" class="xtl-chart-date-picker">
                                <i class="fa fa-calendar"></i>&nbsp;
                                <span>Today</span> <i class="fa fa-caret-down"></i>
                            </div>
                        </div>
                    </form>
                </div>

                <h6 class="element-header">Payout Overview</h6>

                <div id="payout-chart" class="xttl-chart-container"></div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="d-flex flex-row justify-content-start">
                            <span class="ml-2 font-weight-bolder" id="total-payout-chart"></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex flex-row justify-content-end">
                            <span class="mr-2">
                                <i class="fas fa-square text-success bg-success"></i> Success
                            </span>
                            <span class="mr-2">
                                <i class="fas fa-square text-danger bg-danger"></i> Failed
                            </span>
                            <span class="mr-2">
                                <i class="fas fa-square text-dark bg-dark"></i> Reversed
                            </span>
                            <span class="mr-2">
                                <i class="fas fa-square text-primary bg-primary"></i> Processing
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-md-6">
            <div class="element-box">
                <div class="xttl-chart-loader payoutModeOverlay">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>

                <h6>Payout Mode Success</h6>
                <div id="payoutModeSuccess" class="xttl-chart-container"></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="element-box">
                <div class="xttl-chart-loader payoutModeOverlay">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>

                <h6>Payout Mode Failed</h6>
                <div id="payoutModeFailed" class="xttl-chart-container"></div>
            </div>
        </div>


        <div class="col-md-6">
            <div class="element-box">
                <div class="xttl-chart-loader payoutAreaOverlay">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>

                <h6>Payout Area Success</h6>
                <div id="payoutAreaSuccess" class="xttl-chart-container"></div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="element-box">
                <div class="xttl-chart-loader payoutAreaOverlay">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>

                <h6>Payout Area Failed</h6>
                <div id="payoutAreaFailed" class="xttl-chart-container"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Dummy data — replace with real data from Laravel later
  const labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
  const successData = [120, 150, 200, 180, 300, 250, 400];
  const failedData = [10, 20, 15, 30, 25, 18, 20];
  const reversedData = [5, 3, 4, 6, 8, 5, 6];
  const processingData = [15, 10, 20, 12, 18, 14, 15];

  // Calculate total payout
  const total = successData.reduce((a, b) => a + b, 0);
  document.getElementById("total-payout-chart").innerText = `Total: ₹${total}`;

  // === MAIN PAYOUT CHART ===
  new Chart(document.getElementById("payoutChart"), {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Success',
          data: successData,
          borderColor: '#28a745',
          backgroundColor: 'rgba(40, 167, 69, 0.1)',
          tension: 0.4,
          fill: true
        },
        {
          label: 'Failed',
          data: failedData,
          borderColor: '#dc3545',
          backgroundColor: 'rgba(220, 53, 69, 0.1)',
          tension: 0.4,
          fill: true
        },
        {
          label: 'Reversed',
          data: reversedData,
          borderColor: '#343a40',
          backgroundColor: 'rgba(52, 58, 64, 0.1)',
          tension: 0.4,
          fill: true
        },
        {
          label: 'Processing',
          data: processingData,
          borderColor: '#007bff',
          backgroundColor: 'rgba(0, 123, 255, 0.1)',
          tension: 0.4,
          fill: true
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' },
        title: { display: true, text: 'Weekly Payout Trends' }
      }
    }
  });

  // === Payout Mode Success ===
  new Chart(document.getElementById("payoutModeSuccess"), {
    type: 'doughnut',
    data: {
      labels: ['IMPS', 'NEFT', 'UPI'],
      datasets: [{
        data: [200, 150, 100],
        backgroundColor: ['#28a745', '#17a2b8', '#ffc107']
      }]
    },
    options: {
      plugins: {
        title: { display: true, text: 'Success by Mode' },
        legend: { position: 'bottom' }
      }
    }
  });

  // === Payout Mode Failed ===
  new Chart(document.getElementById("payoutModeFailed"), {
    type: 'doughnut',
    data: {
      labels: ['IMPS', 'NEFT', 'UPI'],
      datasets: [{
        data: [20, 15, 10],
        backgroundColor: ['#dc3545', '#6c757d', '#fd7e14']
      }]
    },
    options: {
      plugins: {
        title: { display: true, text: 'Failed by Mode' },
        legend: { position: 'bottom' }
      }
    }
  });

  // === Payout Area Success ===
  new Chart(document.getElementById("payoutAreaSuccess"), {
    type: 'bar',
    data: {
      labels: ['North', 'South', 'East', 'West'],
      datasets: [{
        label: 'Success Transactions',
        data: [300, 250, 200, 150],
        backgroundColor: 'rgba(40, 167, 69, 0.6)'
      }]
    },
    options: {
      scales: { y: { beginAtZero: true } },
      plugins: { legend: { display: false }, title: { display: true, text: 'Regional Success' } }
    }
  });

  // === Payout Area Failed ===
  new Chart(document.getElementById("payoutAreaFailed"), {
    type: 'bar',
    data: {
      labels: ['North', 'South', 'East', 'West'],
      datasets: [{
        label: 'Failed Transactions',
        data: [20, 15, 25, 10],
        backgroundColor: 'rgba(220, 53, 69, 0.6)'
      }]
    },
    options: {
      scales: { y: { beginAtZero: true } },
      plugins: { legend: { display: false }, title: { display: true, text: 'Regional Failures' } }
    }
  });

});
</script>