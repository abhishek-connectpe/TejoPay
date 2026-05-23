
@extends('layouts.admin.app')
@section('title', 'Transfer Return Data')
@section('style')
<link href="{{asset('css/buttons.dataTables.min.css')}}" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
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
        /*padding: 0.5rem 0rem !important;*/
        border-radius: 2px;
    }

    .element-box {
        padding: 1rem !important;
        border-radius: 2px;
    }

    .modal-dialog {
        max-width: 700px;
    }

    .transfer-details {
        margin-top: 10px;
        border: 1px solid #ddd;
        padding: 15px;
        border-radius: 5px;
    }

    .badge-transfer {
        background-color: #28a745;
        color: white;
    }

    .badge-return {
        background-color: #dc3545;
        color: white;
    }

    @media screen and (min-width: 767px) {
        #datatable_length {
            margin-top: 20;
        }
    }
</style>
<!--begin::Table-->
<div class="content-w">
    <div class="content-box">
        <div class="element-wrapper" style="">
            <div class="element-box">
                <h5 class="form-header">
                    Transfer/Return Data Management
                </h5>
                <div class="element-actions">
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#transferModal">
                        <i class="os-icon os-icon-export"></i> Credit
                    </button>
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#returnModal">
                        <i class="os-icon os-icon-import"></i> Debit
                    </button>
                </div>
                <div class="form-desc">
                    Manage and track all transfer and return data transactions between users
                </div>
                <form id="searchForm">
                    <fieldset class="form-group">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Any Key <span class="requiredstar"></span></label>
                                    <input type="text" name="searchText" class="form-control" placeholder="Enter Search Key" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">From Date <span class="requiredstar"></span></label>
                                    <input type="date" name="from" class="form-control" id="fromDate" @if(isset($_GET['from'])) value="{{$_GET['from']}}" @endif />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">To Date <span class="requiredstar"></span></label>
                                    <input type="date" name="to" class="form-control" id="toDate" @if(isset($_GET['to'])) value="{{$_GET['to']}}" @endif />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Transaction Type:</label>
                                    <select name="transaction_type" class="form-control">
                                        <option value="">-- All Types --</option>
                                        <option value="transfer">Transfer</option>
                                        <option value="return">Return</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Status <span class="requiredstar"></span></label>
                                    <select name="status" class="form-control">
                                        <option value="">-- Status --</option>
                                        <option value="completed">Completed</option>
                                        <option value="pending">Pending</option>
                                        <option value="failed">Failed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="w-100">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary" id="searching" data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Searching">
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
                <div class="table-responsive custom-table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatable" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Transaction Type</th>
                                <th>To User</th>
                                <th>Data Amount</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Remark</th>
                                <th>Action</th>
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

<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1" role="dialog" aria-labelledby="transferModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transferModalLabel">Transfer Data to User</h5>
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
                                    <!-- Users will be populated dynamically -->
                                </select>
                            </div>
                      </div>
                       <div class="col-md-6">
                            <div class="form-group">
                                <label for="data_amount"> Amount  <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="data_amount" name="data_amount" min="1" required>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="transfer_method">Select Method <span class="text-danger">*</span></label>
                                <select name="transfer_method" id="transfer_method" class="form-control " required>
                                    <option value="">-- Select Method --</option>
                                    <option value="mw">MainWallet </option>
                                    <option value="pw">PayoutWallet</option>
                                
                                </select>
                            </div>
                            
                        </div>
                       
                    
                    </div>
                    <div class="form-group">
                        <label for="reason">Reason for Transfer</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3"></textarea>
                    </div>
                    <div class="transfer-details">
                        <h6>Transfer Summary</h6>
                        <div class="row">
                            <div class="col-md-12">
                              
                                <p><strong>To:</strong> <span id="summary_to">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Amount:</strong> <span id="summary_amount">-</span></p>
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

<!-- Return Modal -->
<div class="modal fade" id="returnModal" tabindex="-1" role="dialog" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnModalLabel">Return Data from User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="returnForm">
                    <div class="row">
                    
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="return_to">To User <span class="text-danger">*</span></label>
                                <select name="return_to" onchange="handleTransferChange(this)" id="return_to" class="form-control " required>
                                    <option value="">-- Select User --</option>
                                    <!-- Users would be populated dynamically from backend -->
                                </select>
                            </div>
                        </div>
                           <div class="col-md-6">
                            <div class="form-group">
                                <label for="return_data_amount">Amount  <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="return_data_amount" name="return_data_amount" min="1" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="transfer_method1">Select Method <span class="text-danger">*</span></label>
                                <select name="transfer_method1" id="transfer_method1" class="form-control " required>
                                    <option value="">-- Select Method --</option>
                                    <option value="mw">MainWallet </option>
                                    <option value="pw">PayoutWallet</option>
                                    <!--<option value="pw">PayoutWallet</option>-->
                                    <!-- Users would be populated dynamically from backend -->
                                </select>
                            </div>
                            
                        </div>
                     
           
                    </div>
                    <div class="form-group">
                        <label for="return_reason">Reason for Return</label>
                        <textarea class="form-control" id="return_reason" name="return_reason" rows="3"></textarea>
                    </div>
                    <div class="transfer-details">
                        <h6>Return Summary</h6>
                        <div class="row">
                            <div class="col-md-12">
                               
                                <p><strong>To:</strong> <span id="return_summary_to">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Amount:</strong> <span id="return_summary_amount">-</span></p>
                                <p><strong>Wallet: Primary Wallet</strong> <span id="wallet_return_summary_service"></span></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmReturn">Confirm Return</button>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1" role="dialog" aria-labelledby="viewDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewDetailsModalLabel">Transaction Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="transaction-details">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Transaction ID:</strong> <span id="view_transaction_id">-</span></p>
                            <p><strong>Transaction Type:</strong> <span id="view_transaction_type">-</span></p>
                  
                            <p><strong>To User:</strong> <span id="view_to_user">-</span></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong> Amount:</strong> <span id="view_data_amount">-</span></p>
                            <p><strong>Wallet:</strong> <span id="view_service">-</span></p>
                            <p><strong>Status:</strong> <span id="view_status">-</span></p>
                            <p><strong>Date:</strong> <span id="view_created_at">-</span></p>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <p><strong>Reason:</strong></p>
                            <p id="view_reason">-</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script src="{{asset('js/dataTables.buttons.min.js')}}"></script>
<script src="{{asset('js/pdfmake.min.js')}}"></script>
<script src="{{asset('js/jszip.min.js')}}"></script>
<script src="{{asset('js/vfs_fonts.js')}}"></script>
<script src="{{asset('js/buttons.html5.min.js')}}"></script>
<script src="{{asset('js/buttons.print.min.js')}}"></script>
<script src="{{asset('js/sweetalert2.min.js')}}"></script>

<script>
     let userAmount = null;

        function handleTransferChange(selectElement) {
               fetch("/admin/users/all") // Replace with your actual users API endpoint
                .then(response => response.json())
                .then(users => {
                    userAmount = users;
                      const selectedValue = selectElement.value;
            console.log("Selected user ID:", selectedValue);
            const user523 = userAmount.find(user => user.id == selectElement.value);
            if (user523) {
                console.log('Transaction Amount for User 523:', user523.transaction_amount);
                document.getElementById('wallet_summary_service').innerText =
                    `₹${parseFloat(user523.transaction_amount).toFixed(2)}`;
                document.getElementById('wallet_return_summary_service').innerText =
                    `₹${parseFloat(user523.transaction_amount).toFixed(2)}`;
            } else {
                console.warn('User with ID 523 not found');
            }
                   
                })
                .catch(error => {
                    console.error('Error fetching users:', error);
                });
          

        }
    // Initialize select2 for better dropdown experience
    $(document).ready(function() {
        populateUsersAndServices()
        $('.select2').select2({
            dropdownParent: $('.modal')
        });
        
        // Populate users and services dropdowns - would be replaced with actual API calls
        populateUsersAndServices();
        
        var url = "{{url('admin/fetch')}}/transferData/0";
        var onDraw = function() {};
        var options = [
            {
                "data": "id"
            },
            {
                "data": "transaction_type",
                render: function(data, type, full, meta) {
                    if (data === 'transfer') {
                        return '<span class="badge badge-transfer">Transfer</span>';
                    } else {
                        return '<span class="badge badge-return">Return</span>';
                    }
                }
            },
            
            {
                "data": "user_name",
           
            },
            {
                "data": "amount",
                render: function(data, type, full, meta) {
                    return data;
                }
            },
            {
                "data": "status",
                render: function(data, type, full, meta) {
                    if (data === 'approved') {
                        return '<span class="badge badge-success">Success</span>';
                    } else if (data === 'pending') {
                        return '<span class="badge badge-warning">Pending</span>';
                    } else {
                        return '<span class="badge badge-danger">Failed</span>';
                    }
                }
            },
            {
                "data": "created_at"
            },
            {
                "data": "remark"
            },
            {
                "data": "id",
                render: function(data, type, full, meta) {
                    var viewBtn = '<button type="button" class="btn btn-info btn-sm view-details" data-id="' + data + '"><i class="os-icon os-icon-eye"></i></button>';
                    var resendBtn = '';
                    
                    if (full.status === 'failed') {
                        resendBtn = ' <button type="button" class="btn btn-warning btn-sm retry-transaction" data-id="' + data + '"><i class="os-icon os-icon-refresh"></i></button>';
                    }
                    
                    return viewBtn + resendBtn;
                }
            }
        ];
        
        datatableSetup(url, options, onDraw);
        $('.dataTables_wrapper').css("width", $(".table-responsive").width());
        
        // Event handlers
        $('form#searchForm').submit(function() {
            $('#searchForm').find('button:submit').button('loading');
            $('#datatable').dataTable().api().ajax.reload();
            return false;
        });
        
        // Update summary on form changes for Transfer
        $('#transfer_from, #transfer_to, #data_amount, #service_id').on('change keyup', function() {
            updateTransferSummary();
        });
        
        // Update summary on form changes for Return
        $('#return_from, #return_to, #return_data_amount, #return_service_id').on('change keyup', function() {
            updateReturnSummary();
        });
        
        // Handle Confirm Transfer button
        $('#confirmTransfer').click(function() {
            if (validateTransferForm()) {
                processTransfer();
            }
        });
        
        // Handle Confirm Return button
        $('#confirmReturn').click(function() {
            if (validateReturnForm()) {
                processReturn();
                
            }
        });
        
        // View Transaction Details
        $(document).on('click', '.view-details', function() {
            var transactionId = $(this).data('id');
            loadTransactionDetails(transactionId);
        });
        
        // Retry Failed Transaction
        $(document).on('click', '.retry-transaction', function() {
            var transactionId = $(this).data('id');
            retryTransaction(transactionId);
        });
    });
    
    // Reset form
    $('#formReset').click(function() {
        $('form#searchForm')[0].reset();
        $('#formReset').button('loading');
        $('#datatable').dataTable().api().ajax.reload();
    });
    
    // Datatable setup function
    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            scrollX: true,
            "searching": true,
            "lengthMenu": [
                [10, 25, 50, 75, 100, 200, 500, 1000],
                [10, 25, 50, 75, 100, 200, 500, 1000]
            ],
            dom: "Bfrltip",
            buttons: [
                'excel', 'pdf'
            ],
            order: [],
            columnDefs: [{
                'targets': [0],
                'orderable': false,
            }],
            language: {
                paginate: {
                    'first': 'First',
                    'last': 'Last',
                    'next': '&rarr;',
                    'previous': '&larr;'
                },
                emptyTable: "No transfer/return data found"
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
                    d.status = $('#searchForm').find('[name="status"]').val();
                    d.transaction_type = $('#searchForm').find('[name="transaction_type"]').val();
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
    
    // Populate users and services dropdowns - would be replaced with actual API calls
    function populateUsersAndServices() {
    // Fetch users
    fetch("/admin/users/all") // Replace with your actual users API endpoint
        .then(response => response.json())
        .then(users => {
            let userOptions = '<option value="">-- Select User --</option>';
            users.forEach(function(user) {
                userOptions += `<option value="${user.id}">${user.name} (${user.email})</option>`;
            });
            $('#transfer_from, #transfer_to, #return_from, #return_to').html(userOptions);
        })
        .catch(error => {
            console.error('Error fetching users:', error);
        });


}

    
    // Update transfer summary
    function updateTransferSummary() {
        var fromUser = $('#transfer_from option:selected').text();
        var toUser = $('#transfer_to option:selected').text();
        var amount = $('#data_amount').val() || '-';
        var service = $('#service_id option:selected').text();
        
        $('#summary_from').text(fromUser !== '-- Select User --' ? fromUser : '-');
        $('#summary_to').text(toUser !== '-- Select User --' ? toUser : '-');
        $('#summary_amount').text(amount);
        $('#summary_service').text(service !== '-- Select Service --' ? service : '-');
    }
    
    // Update return summary
    function updateReturnSummary() {
        var fromUser = $('#return_from option:selected').text();
        var toUser = $('#return_to option:selected').text();
        var amount = $('#return_data_amount').val() || '-';
        var service = $('#return_service_id option:selected').text();
        
        $('#return_summary_from').text(fromUser !== '-- Select User --' ? fromUser : '-');
        $('#return_summary_to').text(toUser !== '-- Select User --' ? toUser : '-');
        $('#return_summary_amount').text(amount);
        $('#return_summary_service').text(service !== '-- Select Service --' ? service : '-');
    }
    
    // Validate transfer form
    function validateTransferForm() {
        var isValid = true;
       
        var toUser = $('#transfer_to').val();
        var amount = $('#data_amount').val();
    
        
        if (!toUser) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select a To User'
            });
            isValid = false;
        }  else if (!amount || amount <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please enter a valid Data Amount'
            });
            isValid = false;
        } 
        
        return isValid;
    }
    
    // Validate return form
    function validateReturnForm() {
        var isValid = true;
       
        var toUser = $('#return_to').val();
        var amount = $('#return_data_amount').val();
        
        
  if (!toUser) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please select a To User'
            });
            isValid = false;
        } else if (!amount || amount <= 0) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Please enter a valid Data Amount'
            });
            isValid = false;
        } 
        
        return isValid;
    }
    
  // Process transfer
function processTransfer() {
    // Show loading
    Swal.fire({
        title: 'Processing',
        text: 'Processing transfer...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Prepare data for API call
    var formData = {
      
        to_user_id: $('#transfer_to').val(),
        data_amount: $('#data_amount').val(),
        transfer_method: $('#transfer_method').val(),
        
      
        reason: $('#reason').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };
    
    // Perform AJAX call to process transfer
    $.ajax({
        url: "{{url('admin/transfer-data/create')}}",
        type: "POST",
        data: formData,
        success: function(response) {
            // Close loading
            Swal.close();
            
            if (response.status === 'success') {
                  document.getElementById('wallet_summary_service').innerText = null;
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Data transfer has been successfully processed!'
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
                    text: response.message || 'An error occurred during the transfer process.'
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

// Process return
function processReturn() {
    // Show loading
    Swal.fire({
        title: 'Processing',
        text: 'Processing return...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Prepare data for API call
    var formData = {
  
        to_user_id: $('#return_to').val(),
        data_amount: $('#return_data_amount').val(),
        transfer_method: $('#transfer_method1').val(),
      
        reason: $('#return_reason').val(),
        _token: $('meta[name="csrf-token"]').attr('content')
    };
    
    // console.log(formData);
    
    // Perform AJAX call to process return
    $.ajax({
        url: "{{url('admin/return-data/create')}}",
        type: "POST",
        data: formData,
        success: function(response) {
            // Close loading
            Swal.close();
            
            if (response.status === 'success') {
                   document.getElementById('wallet_return_summary_service').innerText = null;
                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Data return has been successfully processed!'
                }).then((result) => {
                    // Reset form and close modal
                    $('#returnForm')[0].reset();
                    $('#returnModal').modal('hide');
                    
                    // Refresh datatable
                    $('#datatable').dataTable().api().ajax.reload();
                });
            } else {
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'An error occurred during the return process.'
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

// Load Transaction Details
function loadTransactionDetails(transactionId) {
    // Show loading
    Swal.fire({
        title: 'Loading',
        text: 'Loading transaction details...',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Perform AJAX call to get transaction details
    $.ajax({
        url: "{{url('admin/transfer-data/details')}}/" + transactionId,
        type: "GET",
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            // Close loading
            Swal.close();
            
            if (response.status === 'success') {
                // Populate modal with transaction details
                var transaction = response.data;
                
                $('#view_transaction_id').text(transaction.id);
                $('#view_transaction_type').text(transaction.transaction_type === 'transfer' ? 
                    'Transfer' : 'Return');
                
                // Add badge class to transaction type
                $('#view_transaction_type').removeClass('badge-transfer badge-return');
                if (transaction.transaction_type === 'transfer') {
                    $('#view_transaction_type').addClass('badge badge-transfer');
                } else {
                    $('#view_transaction_type').addClass('badge badge-return');
                }
                
                $('#view_from_user').text('Admin');
                $('#view_to_user').text(transaction.user_name ? transaction.user_name : 'NA');

                $('#view_data_amount').text(transaction.amount);
                $('#view_service').text(transaction.service_id ? transaction.service_id : 'Payout');
                
                // Add badge class to status
                $('#view_status').removeClass('badge-success badge-warning badge-danger');
                if (transaction.status === 'approved') {
                    $('#view_status').text('Completed').addClass('badge badge-success');
                } else if (transaction.status === 'pending') {
                    $('#view_status').text('Pending').addClass('badge badge-warning');
                } else {
                    $('#view_status').text('Failed').addClass('badge badge-danger');
                }
                
                const createdAt = new Date(transaction.created_at);
                const formatted = createdAt.toLocaleString(); // e.g., "5/19/2025, 4:00 PM"
                $('#view_created_at').text(formatted);
                $('#view_reason').text(transaction.remark || 'No reason provided');
                
                // Show modal
                $('#viewDetailsModal').modal('show');
            } else {
                // Show error message
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message || 'Failed to load transaction details.'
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

// Retry Failed Transaction
function retryTransaction(transactionId) {
    // Show confirmation dialog
    Swal.fire({
        title: 'Retry Transaction',
        text: 'Are you sure you want to retry this failed transaction?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, retry it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Processing',
                text: 'Retrying transaction...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Perform AJAX call to retry transaction
            $.ajax({
                url: "{{url('admin/transfer-data/retry')}}/" + transactionId,
                type: "POST",
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    // Close loading
                    Swal.close();
                    
                    if (response.status === 'success') {
                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: 'Transaction has been successfully retried!'
                        }).then((result) => {
                            // Refresh datatable
                            $('#datatable').dataTable().api().ajax.reload();
                        });
                    } else {
                        // Show error message
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'Failed to retry transaction.'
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
    });
}

// Clear form and reset summary when modals are closed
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
    
    // Set max date for date pickers to today
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0');
    var yyyy = today.getFullYear();
    today = yyyy + '-' + mm + '-' + dd;
    
    $('#fromDate, #toDate').attr('max', today);
    
    // Set default date range if not already set
    if (!$('#fromDate').val()) {
        var lastMonth = new Date();
        lastMonth.setMonth(lastMonth.getMonth() - 1);
        var lm_dd = String(lastMonth.getDate()).padStart(2, '0');
        var lm_mm = String(lastMonth.getMonth() + 1).padStart(2, '0');
        var lm_yyyy = lastMonth.getFullYear();
        var lastMonthDate = lm_yyyy + '-' + lm_mm + '-' + lm_dd;
        
        $('#fromDate').val(lastMonthDate);
        $('#toDate').val(today);
    }
});
</script>
@endsection
@endsection