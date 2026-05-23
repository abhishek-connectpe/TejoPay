@extends('layouts.admin.app')
@section('title','Payout Dashboard')
@section('content')
<style type="text/css">
    .expandtable {
        width: 100% !important;
        margin-bottom: 1rem;
    }

    .expandtable,
    tbody,
    tr,
    td {
        margin-bottom: 1rem;
    }

    .content-box {
        padding: 10px !important;
    }

    .element-box {
        padding: 1.5rem 1rem !important;
    }

    /* Print Slip Modal Styles */
#printPaymentSlipModal .modal-dialog {
    max-width: 600px;
    z-index: 9996;
    margin: 1.75rem auto;
}

#printPaymentSlipModal .modal-content {
    background: linear-gradient(145deg, #fff9f5, #fff5f0);
    border: none;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(171, 115, 89, 0.08);
}

#printPaymentSlipModal .slip-header {
    background: linear-gradient(135deg, #e6a17a, #d88c60);
    padding: 1.8rem;
    text-align: center;
    border-radius: 16px 16px 0 0;
}

#printPaymentSlipModal .slip-header h3 {
    color: #fff;
    margin: 0;
    font-size: 1.6rem;
    font-weight: 500;
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
}

#printPaymentSlipModal .slip-content {
    padding: 2rem;
}

#printPaymentSlipModal .row {
    margin-bottom: 1.5rem;
}

#printPaymentSlipModal strong {
    color: #96573f;
    font-weight: 600;
    font-size: 0.9rem;
    display: block;
    margin-bottom: 0.4rem;
}

#printPaymentSlipModal span {
    color: #4a3a36;
    font-size: 1.1rem;
    font-weight: 500;
}

#printPaymentSlipModal .modal-footer {
    border-top: 1px solid rgba(171, 115, 89, 0.1);
    padding: 1.2rem 2rem;
    background: rgba(255, 249, 245, 0.5);
    border-radius: 0 0 16px 16px;
}

#printPaymentSlipModal .btn {
    padding: 0.6rem 1.8rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

#printPaymentSlipModal .btn-secondary {
    background-color: #f0e4dd;
    color: #96573f;
    border: none;
}

#printPaymentSlipModal .btn-secondary:hover {
    background-color: #e6d5cc;
    transform: translateY(-2px);
}

#printPaymentSlipModal .btn-primary {
    background: linear-gradient(135deg, #e6a17a, #d88c60);
    border: none;
    color: white;
}

#printPaymentSlipModal .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(216, 140, 96, 0.2);
}

/* Animation */
@keyframes modalFade {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}

#printPaymentSlipModal.show .modal-dialog {
    animation: modalFade 0.3s ease-out forwards;
}

/* Print Styles */
@media print {
    body * {
        visibility: hidden;
    }
    
    #printPaymentSlipModal,
    #printPaymentSlipModal * {
        visibility: visible;
    }
    
    #printPaymentSlipModal {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        background: white;
    }
    
    #printPaymentSlipModal .modal-footer,
    .print-buttons {
        display: none !important;
    }
}

/* Responsive Styles */
@media (max-width: 576px) {
    #printPaymentSlipModal .modal-dialog {
        margin: 0.5rem;
    }
    
    #printPaymentSlipModal .row {
        flex-direction: column;
    }
    
    #printPaymentSlipModal .col-6 {
        flex: 0 0 100%;
        margin-bottom: 1rem;
    }
}
</style>
<div class="content-w">
    <div class="content-box">
        <div class="element-wrapper">
            <div class="element-box">
                <h5 class="form-header">
                    {{$page_title}}
                </h5>

                <form id="searchForm">

                    <fieldset class="form-group">

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">From Date <span class="requiredstar"></span></label>
                                    <input type="date" name="from" class="form-control" value="{{$dateFrom}}" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">To Date <span class="requiredstar"></span></label>
                                    <input type="date" name="to" class="form-control" value="{{$dateTo}}" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="">User <span class="requiredstar"></span></label>
                                    <select class="form-control select2" name="user_id">
                                        <option value="">-- Select User --</option>
                                        @foreach($userData as $val)
                                        <option value="{{$val->id}}">{{$val->userName}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="w-100">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary w-90px" id="searching" data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Searching">
                                                <b><i class="icon-search4"></i></b> Search
                                            </button>
                                            <button type="button" class="btn btn-warning btn-labeled legitRipple" id="formReset" data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Reset">
                                                <b><i class="icon-rotate-ccw3"></i></b> Reset
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                </form>
            </div>

            <div class="element-content">
                <div class="row">
                    <div class="col-sm-12 col-xxl-12">
                        <div class="tablos">
                            <div class="row mb-xl-2 mb-xxl-3">
                                <div class="col-sm-4">
                                    <a class="element-box el-tablo centered trend-in-corner bold-label text-success" href="#">
                                        <div class="value font-1-5" id="totalSuccessTxn">
                                            {{$totalAmount['success']->totalCount}} | ₹{{empty($totalAmount['success']->totalAmount)?0:$totalAmount['success']->totalAmount}}
                                        </div>
                                        <div class="label">
                                            Success
                                        </div>
                                    </a>
                                </div>

                                <div class="col-sm-4">
                                    <a class="element-box el-tablo centered trend-in-corner bold-label text-danger" href="#">
                                        <div class="value font-1-5" id="totalFailedTxn">
                                            {{$totalAmount['failed']->totalCount}} | ₹{{empty($totalAmount['failed']->totalAmount)?0:$totalAmount['failed']->totalAmount}}
                                        </div>
                                        <div class="label">
                                            Failed
                                        </div>
                                    </a>
                                </div>

                                <div class="col-sm-4">
                                    <a class="element-box el-tablo centered trend-in-corner bold-label text-primary" href="#">
                                        <div class="value font-1-5" id="totalReversedTxn">
                                            {{$totalAmount['reversed']->totalCount}} | ₹{{empty($totalAmount['reversed']->totalAmount)?0:$totalAmount['reversed']->totalAmount}}
                                        </div>
                                        <div class="label">
                                            Reversed
                                        </div>
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="element-box">
                <div class="element-content">
                    <div class="row">
                        <div class="p-2 h6">Success Transactions</div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover" id="datatable">
                                <thead>
                                    <tr>
                                        <th></th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Amount (&#8377;)</th>
                                        <th>Fee (&#8377;)</th>
                                        <th>Tax (&#8377;)</th>
                                        <th>Transactions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
<!-- Payment Slip Modal -->
<div class="modal fade" id="printPaymentSlipModal" style="z-index:9996;align-content:center;" tabindex="-1" role="dialog" aria-labelledby="paymentSlipModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="slip-header">
                <h3 class="modal-title" id="paymentSlipModalLabel">Payment Transaction Slip</h3>
            </div>
            <div class="slip-content">
                <div class="row">
                    <div class="col-6">
                        <strong>User Name</strong>
                        <span id="slipUserName"></span>
                    </div>
                    <div class="col-6">
                        <strong>Email</strong>
                        <span id="slipUserEmail"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <strong>Total Amount</strong>
                        <span>₹<span id="slipTotalAmount"></span></span>
                    </div>
                    <div class="col-6">
                        <strong>Transaction Count</strong>
                        <span id="slipTransactionCount"></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <strong>Total Fee</strong>
                        <span>₹<span id="slipTotalFee"></span></span>
                    </div>
                    <div class="col-6">
                        <strong>Total Tax</strong>
                        <span>₹<span id="slipTotalTax"></span></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer print-buttons">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">Print Slip</button>
            </div>
        </div>
    </div>
</div>
@endsection
@section('scripts')

<script src="{{url('public/js/handlebars.js')}}"></script>
<script src="{{url('public/js//dataTables.buttons.min.js')}}"></script>
<script src="{{url('public/js/pdfmake.min.js')}}"></script>
<script src="{{url('public/js/jszip.min.js')}}"></script>
<script src="{{url('public/js/vfs_fonts.js')}}"></script>
<script src="{{url('public/js/buttons.html5.min.js')}}"></script>
<script src="{{url('public/js/buttons.print.min.js')}}"></script>

<script type="text/javascript">
    $(document).ready(function() {
        $('.select2').select2({
            containerCssClass: "rafifintech-select2"
        });

        var url = "{{url('admin/fetch-reports/payout')}}";
        var onDraw = function() {};
        var options = [
            {
                "className": 'details-control',
                "orderable": false,
                "searchable": false,
                "defaultContent": '',
                "data": 'count',
                render: function(data, type, full, meta) {
                    let start = parseInt(meta.settings.json.start);
                    return meta.row + (start + 1);
                }
            },
            {
                "data": 'name',
                "orderable": false
            },
            {
                "data": "email",
                "orderable": false
            },
            {
                "data": "tot_amount",
                render: function(data, type, full, meta) {
                    return numberWithCommas(data.toFixed(2));
                }
            },
            {
                "data": "tot_fee",
                render: function(data, type, full, meta) {
                    return numberWithCommas(data.toFixed(2));
                }
            },
            {
                "data": "tot_tax",
                render: function(data, type, full, meta) {
                    return numberWithCommas(data.toFixed(2));
                }
            },
            {
                "data": "tot_txn"
            },
            {
                "data": null,
                "orderable": false,
                "searchable": false,
                "render": function(data, type, full, meta) {
                    return `<button class="btn btn-sm btn-info print-slip" 
                        data-name="${full.name}" 
                        data-email="${full.email}" 
                        data-total-amount="${full.tot_amount.toFixed(2)}" 
                        data-total-fee="${full.tot_fee.toFixed(2)}" 
                        data-total-tax="${full.tot_tax.toFixed(2)}" 
                        data-transaction-count="${full.tot_txn}"
                       
                        <i class="fa fa-print"></i> Print Slip
                    </button>`;
                }
            }
        ];
        
        datatableSetup(url, options, onDraw);

        // Print Slip Event Handler
        $(document).on('click', '.print-slip', function() {
            const $this = $(this);
            $('#slipUserName').text($this.data('name'));
            $('#slipUserEmail').text($this.data('email'));
            $('#slipTotalAmount').text($this.data('total-amount'));
            $('#slipTotalFee').text($this.data('total-fee'));
            $('#slipTotalTax').text($this.data('total-tax'));
            $('#slipTransactionCount').text($this.data('transaction-count'));
            

            $('#printPaymentSlipModal').modal('show');
        });
    });

    $('form#searchForm').submit(function() {
        $('#searchForm').find('button:submit').button('loading');
        var from = $(this).find('input[name="from"]').val();
        var to = $(this).find('input[name="to"]').val();
        $('#datatable').dataTable().api().ajax.reload();
        getRecords(from, to);
        return false;
    });

    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            "searching": true,
            buttons: ['excel'],
            order: [],
            columnDefs: [{
                "defaultContent": "-",
                'targets': [0],
                'orderable': false,
            }],
            "lengthMenu": [
                [10, 25, 50, 75, 100, 200, 500, 1000, -1],
                [10, 25, 50, 75, 100, 200, 500, 1000, 1500]
            ],
            dom: "Bfrltip",
            language: {
                paginate: {
                    'first': 'First',
                    'last': 'Last',
                    'next': '&rarr;',
                    'previous': '&larr;'
                }
            },
            drawCallback: function() {
                $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').addClass('dropup');
            },
            preDrawCallback: function() {
                $(this).find('tbody tr').slice(-3).find('.dropdown, .btn-group').removeClass('dropup');
            },
            ajax: {
                url: urls,
                type: "post",
                data: function(d) {
                    d._token = $('meta[name="csrf-token"]').attr('content');
                    d.from = $('#searchForm').find('[name="from"]').val();
                    d.to = $('#searchForm').find('[name="to"]').val();
                    d.searchText = $('#searchForm').find('[name="searchText"]').val();
                    d.payoutReference = $('#searchForm').find('[name="payoutReference"]').val();
                    d.status = $('#searchForm').find('[name="status"]').val();
                    d.user_id = $('#searchForm').find('[name="user_id"]').val();
                },
                beforeSend: function() {},
                complete: function() {
                    $('#searchForm').find('button:submit').button('reset');
                    $('#formReset').button('reset');
                },
                error: function(response) {}
            },
            columns: datas
        };

        $.each(element, function(index, val) {
            options[index] = val;
        });

        var DT = $(ele).DataTable(options).on('draw.dt', onDraw);
        return DT;
    }

    $('#formReset').click(function() {
        $('form#searchForm')[0].reset();
        $('#formReset').button('loading');
        $(this).find('select[name="user_id"]').val(null);
        $(".select2").val(null).trigger('change');
        $('#datatable').dataTable().api().ajax.reload();
        getRecords('', '');
    });

    function getRecords(from, to) {
        $('#searching').html('Searching');
        $('#searching').attr('disabled', 'disabled');

        $.ajax({
            url: "{{url('admin/reports/payout')}}",
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                from: from,
                to: to,
                user_id: $('#searchForm').find('[name="user_id"]').val()
            },
            success: function(response) {
                if (response.success.totalAmount != null)
                    $('#totalSuccessTxn').html(`${response.success.totalCount} | ₹${response.success.totalAmount}`);
                else
                    $('#totalSuccessTxn').html(`${response.success.totalCount} | ₹0`);

                if (response.failed.totalAmount != null)
                    $('#totalFailedTxn').html(`${response.failed.totalCount} | ₹${response.failed.totalAmount}`);
                else
                    $('#totalFailedTxn').html(`${response.failed.totalCount} | ₹0`);

                if (response.reversed.totalAmount != null)
                    $('#totalReversedTxn').html(`${response.reversed.totalCount} | ₹${response.reversed.totalAmount}`);
                else
                    $('#totalReversedTxn').html(`${response.reversed.totalCount} | ₹0`);

                $('#searching').html('Search');
                $('#searching').removeAttr('disabled');
            }
        });
    }

    // Utility function to format numbers with commas
    function numberWithCommas(x) {
        return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
</script>

@endsection