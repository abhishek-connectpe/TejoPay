@extends('layouts.admin.app')
@section('title',ucfirst($site_title))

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

    .expandtable b,
    #utr-response-data tbody td b {
        color: #047bf8;
    }

    .content-box {
        padding: 10px !important;
    }

    .element-box {
        padding: 1.5rem 1rem !important;
    }
</style>
<!--begin::Table-->
<div class="content-w">
    <div class="content-box custom-content-box">
        <div class="element-wrapper">
            

            <div class="element-box ">
                <h5 class="form-headern space-between">
                    {{$page_title}}

                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#transferModal">
                        <i class="os-icon os-icon-export"></i> Manual Settlement
                    </button>
                    
                </h5>
                
                <!-- <div class="row">
                    <div class="col-md-12 border rounded pt-4 pb-4">
                        <form class="form" method="post" role="upi-stack-settlement" action="{{url('admin/manual-settlement/upi-stack')}}">
                            @csrf()
                            <div class="row m-1">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Select User <span class="required" style="color:red">*</span></label>
                                        <select class="form-control select2" name="user_id" required="">
                                            <option value="">Select User</option>
                                            @foreach($userList as $row)
                                            <option value="{{$row->id}}">{{$row->id}} - {{$row->name}} - {{strtoupper($row->email)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label> Start Date <span class="required" style="color:red">*</span></label>
                                        <input class="form-control" name="start_date" placeholder="Start Date" required="" type="date">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label> End Date <span class="required" style="color:red">*</span></label>
                                        <input class="form-control" name="end_date" placeholder="End Date" required="" type="date">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-check-label">
                                            Send Webhook:
                                            <span class="required" style="color:red">*</span>
                                        </label>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="webhook" id="webhook1" value="yes">
                                            <label class="form-check-label" for="webhook1">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="webhook" id="webhook2" value="no">
                                            <label class="form-check-label" for="webhook2">No</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-check-label">
                                            Settlement Type:
                                            <span class="required" style="color:red">*</span>
                                        </label>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="settlement_type" id="settlement_type1" value="batch">
                                            <label class="form-check-label" for="settlement_type1">Batch Txns</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="settlement_type" id="settlement_type2" value="single">
                                            <label class="form-check-label" for="settlement_type2">Single Txns</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-check-label">
                                            Root Type:
                                            <span class="required" style="color:red">*</span>
                                        </label>

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="root_type" id="root1" value="ibl">
                                            <label class="form-check-label" for="root1">IBL</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="root_type" id="root2" value="fpay">
                                            <label class="form-check-label" for="root2">F-Pay</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="root_type" id="root3" value="all">
                                            <label class="form-check-label" for="root3">All</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 text-right">
                                    <button type="submit" data-callbackfn="showVanInfoCb" data-request="ajax-submit" data-target="[role=upi-stack-settlement]" id="btnAmountTransfer" class="btn btn-primary">
                                        Fetch Settlement
                                    </button>
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="col-md-3"></div>
                </div> -->

                <div class="row">
                    <div class="col-md-12 border rounded pt-4 pb-4 d-none" id="utr-response-data">
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <tbody></tbody>
                            </table>
                        </div>

                        <form role="form-ebz-van-with-kyc-final" action="{{url('admin/manual-settlement/upi-stack-submit')}}" data-DataTables="datatable" method="POST">
                            <fieldset class="form-group">
                                @csrf()
                                <div class="col-md-12">
                                    <div class="col-md-12 text-right">
                                        <input type="hidden" name="user_id" id="user_id">
                                        <input type="hidden" name="start_date" id="start_date">
                                        <input type="hidden" name="end_date" id="end_date">
                                        <input type="hidden" name="webhook" id="webhook">
                                        <input type="hidden" name="settlement_type" id="settlement_type">
                                        <input type="hidden" name="root_type" id="root_type">
                                        <button type="submit" class="btn btn-danger d-none" data-confirmation="yes" data-request="ajax-submit" data-target='[role="form-ebz-van-with-kyc-final"]' id="final-submit">
                                            <b><i class="icon-search4"></i></b> Settle Transactions
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                        </form>
                    </div>
                </div>
            </div>

            <div class="element-box">
                <div class="element-content">
                    <div class="row">
                        <div class="p-2 h6">Unsettle Transactions</div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped table-hover" id="datatable">
                                <thead>
                                    <tr>
                                        <th>S.N.</th>
                                        <th>Month</th>
                                        <th>User ID</th>
                                        <th>User Name</th>
                                        <th>User Email</th>
                                        <th>Amount</th>
                                        <th>Txn Counts</th>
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


<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1" role="dialog" aria-labelledby="transferModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferModalLabel">Manual Settlement Form</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="transferForm">
                    <div class="row">
                        
                      <div class="col-md-6">
                            <div class="form-group">
                                <label for="transfer_to">To User <span class="text-danger">*</span></label>
                                <select name="transfer_to" onchange="handleTransferChange(this)" id="transfer_to" class="form-control" required>
                                    <option value="">-- Select User --</option>
                                    @foreach($userList as $row)
                                            <option value="{{$row->id}}">{{$row->id}} - {{$row->name}} - {{strtoupper($row->email)}}</option>
                                    @endforeach
                                    <!-- Users will be populated dynamically -->
                                </select>
                            </div>
                      </div>
                       <div class="col-md-6">
                            <div class="form-group">
                                <label for="data_amount"> Amount  <span class="text-danger">*</span></label>
                                <input type="number" placeholder="from" class="form-control" id="from" name="from" min="1" required>
                                <input type="number" placeholder="to" class="form-control" id="to" name="to" min="1" required>
                                <input type="hidden" id="due_settlement" name="due_settlement_amount">
                                <input type="hidden" id="primary_wallet" name="primary_wallet_amount">
                            </div>
                        </div>

                    </div>
                   
                   
                    <div class="transfer-details">
                        <h6>Transfer Summary</h6>
                        <div class="row">
                            <div class="col-md-12">                             
                                <p><strong>To:</strong> <span id="summary_to">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Settlement Amount:</strong> <span id="summary_amount">-</span></p>
                                <p><strong>Wallet Balance:</strong> <span id="wallet_summary_service"></span></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirmTransfer">Confirm Transfer</button>
            </div>
        </div>
    </div>
</div>

<div class="modal" id="payloadModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title"></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body" id="payloadModalData">
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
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
            containerCssClass: "xettle-select2"
        });
        $('#confirmTransfer').click(function() {
            if (validateTransferForm()) {
                alert('helo');
                processTransfer();
            }
        });
    });

        // Validate transfer form
    function validateTransferForm() {
        var isValid = true;
       
        var toUser = $('#transfer_to').val();
        var from = $('#from').val();
        var to = $('#to').val();
    
        
        if (!toUser) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select a To User'
            });
            isValid = false;
        }  else if (!from || from <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please enter a valid Data Amount'
            });
            isValid = false;
        } else if (!to || to <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please enter a valid Data Amount'
            });
            isValid = false;
        } 
        
        return isValid;
    }

    function processTransfer() {
    // Show loading
    Swal.fire({
        title: 'Processing',
        text: 'Processing Settlement...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Prepare data for API call
    var formData = {
      
        to_user_id: $('#transfer_to').val(),
        from: $('#from').val(),
        to: $('#to').val(),
        due_settlement_amount:$('#due_settlement').val(),
        primary_wallet_amount:$('#primary_wallet').val(),

        // transfer_method: $('#transfer_method').val(),
        
      
        // reason: $('#reason').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };
    
    // Perform AJAX call to process transfer
    $.ajax({
        url: "{{url('admin/manual-settlement/user')}}",
        type: "POST",
        data: formData,
        success: function(response) {
            // Close loading
            Swal.close();
            console.log(response);
            if (response.status === 'success') {
                  document.getElementById('wallet_summary_service').innerText = null;
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Manual Settlement has been successfully processed!'
                }).then((result) => {
                    // Reset form and close modal
                    $('#transferForm')[0].reset();
                    $('#transferModal').modal('hide');
                    
                    // Refresh datatable
                    $('#datatable').dataTable().api().ajax.reload();
                });
            } else {
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An error occurred during the settlement process.'
                });
            }
        },
        error: function(xhr, status, error) {
            // Close loading
            Swal.close();
            
            // Show error message
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'An error occurred: ' + (xhr.responseJSON?.message || error)
            });
        }
    });
}


    $(document).ready(function() {
        var url = "{{url('admin/manual-settlement/report/upi-stack')}}";
        var onDraw = function() {};
        var options = [{
                //"className": 'details-control',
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
                "data": "month",
                render: function(data, type, full, meta) {
                    return `<button type="button" class="btn btn-sm btn-primary open-date-modal" data-dates="${full.dates}">${data}</button>`;
                }
            },
            {
                "data": "user_id",
            },
            {
                "data": "name",
            },
            {
                "data": "email",
            },
            {
                "data": "amount"
            },
            {
                "data": "count"
            },
        ];
        datatableSetup(url, options, onDraw);
    });

    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            "searching": true,
            buttons: [
                'excel'
            ],
            order: [],
            columnDefs: [{
                "defaultContent": "-",
                'targets': [0],
                /* column index [0,1,2,3]*/
                'orderable': false,
                /* true or false */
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
                    $("")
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


    function showVanInfoCb(response) {
        if (response.status === 'SUCCESS') {
            let res = `
                    <tr>
                        <td><b>Transactions :</b> ${response.data.count}</td>
                        <td><b>Amount :</b> ${response.data.amount} Rs.</td>
                    </tr>
                    `;

            $('#utr-response-data').removeClass('d-none');
            $('#utr-response-data table tbody').html(res);
            $('#user_id').val(response.data.inputs.user_id);
            $('#start_date').val(response.data.inputs.start_date);
            $('#end_date').val(response.data.inputs.end_date);
            $('#webhook').val(response.data.inputs.webhook);
            $('#settlement_type').val(response.data.inputs.settlement_type);
            $('#root_type').val(response.data.inputs.root_type);

            if (response.data.count > 0) {
                $('#final-submit').removeClass('d-none');
            } else {
                $('#final-submit').addClass('d-none');
            }
        }
    }

    $('#datatable').on('click', '.open-date-modal', function() {
        let data = $(this).attr('data-dates');
        let date = $(this).html();
        $("#payloadModal").on('show.bs.modal', function() {
            $('#payloadModal .modal-title').html(`Dates: ${date}`);

            data = data.split(",");
            data = data.sort();
            data = [...new Set(data)];
            data = data.join(", ");

            $('#payloadModalData').html(data);
        });
        $('#payloadModal').modal('show');
        $("#payloadModal").on('hidden.bs.modal', function() {
            $('#payloadModalData').html('');
            $('#payloadModal .modal-title').html('');
        });
    });

    $(document).ready(function() {
    $('#transferModal, #returnModal').on('hidden.bs.modal', function () {
        // Reset form
        if (this.id === 'transferModal') {
            $('#transferForm')[0].reset();
            $('#summary_from, #summary_to, #summary_amount, #summary_service').text('-');
        } else {
            $('#returnForm')[0].reset();
            $('#return_summary_from, #return_summary_to, #return_summary_amount, #return_summary_service').text('-');
        }
    });
    
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    
    
});
function formatAmount(amount) {
    return Number(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function handleTransferChange(selectElement) {
    const selectedUserId = selectElement.value;

    console.log("Selected User ID:", selectedUserId);

   
    fetch(`/balance/${selectedUserId}`, {
                method: "GET",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data) {
                    console.log('your settlement data is = ',data);
                    let amount = data.total_wallet_amount ?? 0.00;
                    let settleamount = data.settle_wallet_amount ?? 0.00;
                    let prevSettleAmount = data.previous_settle_wallet_amount ?? 0.00;
                    // alert(settleamount);
                    // document.getElementById("totalWalletAmount").textContent = "₹ " + formatAmount(amount); 
                     document.getElementById("wallet_summary_service").textContent = "₹ " + formatAmount(settleamount);
                    document.getElementById("summary_amount").textContent = "₹ " + formatAmount(amount);


                    document.getElementById("due_settlement").value = "₹ " + formatAmount(amount);
                    document.getElementById("primary_wallet").value = "₹ " + formatAmount(settleamount);

                    // document.getElementById("previous_settled_amount").textContent = "₹ " + formatAmount(prevSettleAmount);
                }
            })
            .catch(error => {
                console.error("Balance API Error:", error);
                document.getElementById("totalWalletAmount").textContent = "Error";
            });

}

</script>
@endsection
@endsection