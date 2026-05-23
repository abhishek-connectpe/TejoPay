/**
 * Version: 1.0.0
 */

"user strict";

var ticksStyle = {
    fontColor: '#495057',
    fontStyle: 'bold'
}

var mode = 'index';
var intersect = true;


$(function () {
    var start = moment();
    var end = moment();

    $('#select-date-range').daterangepicker({
        maxSpan: {
            days: 30
        },
        showCustomRangeLabel: true,
        startDate: start,
        endDate: end,
        // opens: left,
        // alwaysShowCalendars: true,
        ranges: {
            'Today': [moment(), moment()],
            '7 Days': [moment().subtract(6, 'days'), moment()],
            '30 Days': [moment().subtract(29, 'days'), moment()]
        }
    }, getDashboardGraph);

    getDashboardGraph(start, end, 'Today');
});


function getDashboardGraph(start, end, type) {
    showChartOverlay('#primaryFundOverlay');

    globalFilterType = type;
    $('#select-date-range span').html(globalFilterType);

    globalStartDate = start;
    globalEndDate = end;


    let jsonData = {
        _token: $('meta[name="csrf-token"]').attr('content'),
        startDate: globalStartDate.format('YYYY-MM-DD'),
        endDate: globalEndDate.format('YYYY-MM-DD'),
        // userId: globalUserId,
    };

    $.post(primaryBalannceGraph, jsonData, function (response) {
        if (response.code === '0x0200') {
            drawTransactionCharts(response);
            hideChartOverlay('#primaryFundOverlay');
        } else {
            console.log(response);
        }

    });

}


function drawTransactionCharts(response) {
    let labels = Array();
    let labelStamp = Array();
    let inwardData = Array();
    let outwardData = Array();

    let inwardDataTotal = 0;
    let outwardDataTotal = 0;

    let showGraph = true;

    response.data.lables.forEach((obj, idx) => {
        labels.push(obj.x);
        labelStamp.push(obj.z);
    });

    if (response.data.fundFlowData.length > 0) {
        response.data.fundFlowData.forEach((obj, idx) => {

            switch (obj.type) {
                case 'cr':
                    inwardData.push({
                        z: obj.stamp,
                        x: obj.mDate,
                        y: obj.totAmt.toFixed(2)
                    });

                    inwardDataTotal += parseFloat(obj.totAmt.toFixed(2));
                    break;
                case 'dr':
                    outwardData.push({
                        z: obj.stamp,
                        x: obj.mDate,
                        y: (parseFloat(obj.totAmt)).toFixed(2)
                    });

                    outwardDataTotal += parseFloat(obj.totAmt.toFixed(2));
                    break;
            }

        });
    }

    if (inwardData.length > 0) {

        labels.forEach((obj, idx) => {
            if (inwardData.filter(e => e.x === obj).length == 0) {
                inwardData.push({
                    z: labelStamp[idx],
                    x: obj,
                    y: 0
                });
            }
        });

    } else {
        labels.forEach((obj, idx) => {
            inwardData.push({
                z: labelStamp[idx],
                x: obj,
                y: null
            });
        });
    }


    if (outwardData.length > 0) {

        labels.forEach((obj, idx) => {
            if (outwardData.filter(e => e.x === obj).length == 0) {
                outwardData.push({
                    z: labelStamp[idx],
                    x: obj,
                    y: 0
                });
            }
        });
    } else {
        labels.forEach((obj, idx) => {
            outwardData.push({
                z: labelStamp[idx],
                x: obj,
                y: null
            });
        });
    }



    $('#primaryFundTotal').html(`<i class="fas fa-square text-success bg-success"></i> ₹ ${changeNumberFormat(inwardDataTotal)}
    &nbsp;<i class="fas fa-square text-danger bg-danger"></i> ₹ ${changeNumberFormat(outwardDataTotal)}`);

    if (showGraph) {
        inwardData.sort(dynamicSort("z"));
        outwardData.sort(dynamicSort("z"));

        $('#primaryFundChart').html(`<div class="position-relative">
            <canvas id="primaryFundCanvas" height="240"></canvas>
        </div>`);

        var primaryFundCanvas = $('#primaryFundCanvas');
        new Chart(primaryFundCanvas, {
            data: {
                labels: labels,
                datasets: [
                    {
                        type: 'line',
                        label: 'In ₹',
                        data: inwardData,
                        backgroundColor: 'transparent',
                        borderColor: colorList.success,
                        pointBorderColor: '#3E4B5B',
                        pointBackgroundColor: '#3E4B5B',
                        fill: true,
                        pointHoverBackgroundColor: '#007bff',
                        pointHoverBorderColor: '#007bff'
                    },
                    {
                        type: 'line',
                        label: 'Out ₹',
                        data: outwardData,
                        backgroundColor: 'transparent',
                        borderColor: colorList.danger,
                        pointBorderColor: '#3E4B5B',
                        pointBackgroundColor: '#3E4B5B',
                        fill: true,
                        pointHoverBackgroundColor: '#007bff',
                        pointHoverBorderColor: '#007bff'
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                tooltips: {
                    mode: mode,
                    intersect: intersect
                },
                hover: {
                    mode: mode,
                    intersect: intersect
                },
                legend: {
                    display: false
                },
                scales: {
                    yAxes: [{
                        display: true,
                        gridLines: {
                            display: true,
                            // lineWidth: '4px',
                            color: '#ebebeb',
                            zeroLineColor: 'transparent'
                        },
                        ticks: $.extend({
                            beginAtZero: true,
                            fontSize: 11,
                            // suggestedMax: 200,
                            callback: function (value) {
                                if (value >= 1000) {
                                    value /= 1000
                                    value += 'k'
                                }
                                return '₹' + value
                            }
                        }, ticksStyle)
                    }],
                    xAxes: [{
                        display: true,
                        gridLines: {
                            display: true,
                            // lineWidth: '4px',
                            color: '#ebebeb',
                            zeroLineColor: 'transparent'
                        },
                        ticks: $.extend({
                            beginAtZero: true,
                            fontSize: 10,
                        }, ticksStyle)
                    }]
                }
            }
        });
    }

}