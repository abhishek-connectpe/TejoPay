@extends('layouts.user.app')
@section('title',ucfirst($page_title))
@section('style')
<link href="{{url('public/css/buttons.dataTables.min.css')}}" rel="stylesheet" type="text/css" />
<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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

    @media screen and (min-width: 767px) {
        #datatable_length {
            margin-top: 0;
        }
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
                    
          <div class="alert d-flex justify-content-between align-items-center" style="background-color:#efe3e2">
          <div>
            <strong>Contact support to resume settlements for your account</strong><br>
            Your settlements are on-hold as we’ve noticed unusual activity in your account
          </div>
          <a href="https://mail.google.com/mail/?view=cm&fs=1&to=tech@rafifintech.com&su=Settlement%20On-Hold%20Issue&body=Hello%20Support,%0A%0AMy%20account%20settlement%20is%20on%20hold.%20Please%20help."
             target="_blank"
             class="btn btn-outline-danger text-danger">
            Contact Support
          </a>
        </div>


        </div>
            @if(CommonHelper::isLoadMoneyRequestActive(Auth::user()->id))
            <div class="element-box">
                <h5 class="form-header">
                    {{$page_title}}
                </h5>
                
                
                <!-- Overview Cards -->
                <div class="row">

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Current Primary Balance</div>
                            <div class="fs-4 fw-bold" id="settleWalletAmount">₹ 0.00</div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Settlement Due Today</div>
                            <div class="fs-4 fw-bold" id="totalWalletAmount">₹ 0.00</div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Previous Settlement</div>
                            <div class="fs-4 fw-bold">
                                <span id="previous_settled_amount">₹ 0.00</span>  
                                <span class="badge bg-success ms-2">Processed</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Cooling Amount</div>
                            <div class="fs-4 fw-bold">
                                <span id="cooling_settled_amount">₹ 0.00</span>
                                <span class="badge bg-info ms-2">Cooling Period</span>
                            </div>
                        </div>
                    </div>

                </div>   
                
                
                <form role="make-money-request" action="" method="POST">
                @csrf
                <fieldset class="form-group">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <button type="button" class="btn btn-primary btn-sm" id="payBtn" data-bs-toggle="modal" data-bs-target="#amountModal">
                                Pay Now
                            </button>
                            @if(Auth::id() == '554')
                                <button type="button" class="btn btn-primary btn-sm"  data-bs-toggle="modal" data-bs-target="#manualSettlement">
                                    Manual Settlement
                                </button>
                            @endif
                            
                        </div>
                        
                    </div>
                </fieldset>

                </form>
            </div>
            @endif


            <div class="element-box">
                <h5 class="form-header">
                    {{$page_title}} List
                </h5>

                <form id="searchForm">
                    <fieldset class="form-group">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Any Key <span class="requiredstar"></span></label>
                                    <input type="text" name="searchText" class="form-control" placeholder="Enter Search Key" />
                                    <input type="hidden" name="tr_type" value="dr" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">From Date <span class="requiredstar"></span></label>
                                    <input type="date" name="from" class="form-control" id="fromDate" @if(isset($_GET['from'])) value="{{$_GET['from']}}"  @endif />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">To Date <span class="requiredstar"></span></label>
                                    <input type="date" name="to" class="form-control" id="toDate" @if(isset($_GET['to'])) value="{{$_GET['to']}}"  @endif />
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
                    <table class="table table-sm table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr>
                                <th>Client_txn ID</th>
                                <th>Transaction ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Amount</th>
                                <th>Fee</th>
                                <th>Tax</th>
                                <th>Net Amount</th>
                                <th>UTR</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <!-- DataTables will populate rows via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!--<h2 style="color:red;">Service is down please contact administrator</h2>-->

<!--Amount Modal  -->
<div class="modal fade" id="amountModal" tabindex="-1" aria-labelledby="amountModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <!-- Modal Header -->
      <div class="modal-header">
        <h5 class="modal-title" id="amountModalLabel">Enter Amount</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body">
        <form id="amountForm">
            @csrf
          <div class="mb-3">
            <label for="amountInput" class="form-label">Amount</label>
            <input type="number" class="form-control" id="amountInput" name="amount" placeholder="Enter amount" required>
          </div>
          
            <input type="hidden" name="type" id="typeInput" value="cgpey"/>
        </form>
      </div>
      
      
      
        <!-- Modal Footer -->
        <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
    <button type="submit" form="amountForm" class="btn btn-primary">Submit</button>
      </div>

      
    </div>
  </div>
</div>

<!--Manual Settlemnt Modal -->
<div class="modal fade" id="manualSettlement" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="paymentModalLabel">Add Manual Settlement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-header">
        <p class="text-secondary">You can transfer only <span id="transferableAmountForSettlement" class="text-danger"></span> amount.</p>        
      </div>

      <div class="modal-body">
        <form id="paymentForm">         
            @csrf
          <input type="hidden" name="userid" value="{{Auth::id()}}">
          <input type="hidden" id="transferableAmount" name="transferableAmount" value="">

          <!-- Amount -->
          <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="number" class="form-control" name="transfer_amount" placeholder="Enter amount" required>
            <span class='text-danger'>Amount should be at least 100.</span>
          </div>
          <div class="form-group">
            <label class="form-label">Where</label>
            <select class="form-control" name="where_transfer" id="">
                <option value="">--Select--</option>
                <option value="walltet">Wallet</option>
                <option value="bank">Bank Account</option>

            </select>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="submitPayment()">Submit</button>
      </div>

    </div>
  </div>
</div>

<!-- Payment QR Modal -->
<div class="modal fade" id="upiModal" tabindex="-1" aria-labelledby="upiModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3 text-center">
      <div class="modal-header">
        <h5 class="modal-title fw-bold" id="upiModalLabel">Scan QR to Pay</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="upiQrCode" class="d-flex justify-content-center mb-3"></div>
        <div id="upiButtons"></div>
      </div>
    </div>
  </div>
</div>

<!-- QR Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.0/build/qrcode.min.js"></script>


@section('scripts')
<script src="{{url('public/js//dataTables.buttons.min.js')}}"></script>
 <script src="{{url('public/js/pdfmake.min.js')}}"></script>
<script src="{{url('public/js/jszip.min.js')}}"></script>
<script src="{{url('public/js/vfs_fonts.js')}}"></script>
<script src="{{url('public/js/buttons.html5.min.js')}}"></script>
 <script src="{{url('public/js/buttons.print.min.js')}}"></script>
<script src="{{url('public/js/handlebars.js')}}"></script>
<!-- Bootstrap 5 JS (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


// show the total wallet amount
<script>
document.addEventListener("DOMContentLoaded", function() {
    const userID = {{ auth()->id() }}; 
    // alert('hello');

    fetch(`/balance/${userID}`, {
        method: "GET",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        if (data) {
            let amount = data.total_wallet_amount ?? 0.00;
            let settleamount = data.settle_wallet_amount ?? 0.00;
            let prevSettleAmount = data.previous_settle_wallet_amount ?? 0.00;
            let coolingSettleAmount = data.cooling_amount ?? 0.00;
            let transferableAmountForSettlement = amount-coolingSettleAmount;
            document.getElementById("totalWalletAmount").textContent = "₹ " + formatAmount(amount);
            document.getElementById("settleWalletAmount").textContent = "₹ " + formatAmount(settleamount);
            document.getElementById("previous_settled_amount").textContent = "₹ " + formatAmount(prevSettleAmount);
            document.getElementById("cooling_settled_amount").textContent = "₹ " + formatAmount(coolingSettleAmount);
            document.getElementById("transferableAmount").value =   formatAmount(transferableAmountForSettlement);
            document.getElementById("transferableAmountForSettlement").textContent =   "₹ " + formatAmount(transferableAmountForSettlement);


        } else {
            document.getElementById("totalWalletAmount").textContent = "FTF";
        }
    })
    .catch(error => {
        const el = document.getElementById("totalWalletAmount");
        el.textContent = "Error";
        el.style.color = "red";
        console.error(error);
    });
});

function formatAmount(amount) {
    return Number(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}
</script>

<!-- Manual Settlement script -->
<script>
function submitPayment() {
    let amount = document.querySelector('input[name="transfer_amount"]').value;
    let userid = document.querySelector('input[name="userid"]').value;
    let transferableAmount = document.querySelector('input[name="transferableAmount"]').value;


    let formData = new FormData();
    formData.append("transfer_amount", amount);
    formData.append("userid", userid);
    formData.append("transferableAmount", transferableAmount);


    fetch("{{ route('manual.settlements.done') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            // "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            "Accept": "application/json" 
        },
        body: formData
    })
   .then(res => res.json())
    .then(data => {
        console.log(data);

        if (data.status === true) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: 'Settlement added successfully!',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload();
            });

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: data.message || 'Something went wrong',
            });
        }
    })
    .catch(err => {
        console.error(err);

        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Something went wrong!',
        });
    });

}
</script>




<script>

    document.getElementById('amountForm').addEventListener('submit', function(e) {
    e.preventDefault();

    // const amount = e.target.amount.value;
    const amount = document.getElementById('amountInput').value;
    const type = document.getElementById('typeInput').value;
    
    console.log(amount);
    console.log(type);


    fetch("{{ route('SwitchPayin') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
         body: JSON.stringify({ amount , type})
    })
   .then(response => response.json())
  .then(data => {
        console.log("Full Response:", data);

        if (!data) {
            alert("Invalid response from server");
            return;
        }

        if (!data.success) {
            alert("Error: " + (data.message || "Payment request failed."));
            return;
        }
          console.log(data.data.upi_intent);
        const intentUrl = data.data.upi_intent;
        if (!intentUrl) {
            alert("Intent data not found in response!");
            return;
        }

        const upiParams = intentUrl.split('?')[1];

        // Hide amount modal
        const modalEl = document.getElementById('amountModal');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) modalInstance.hide();

        // Prepare UPI Modal content
        const qrCodeDiv = document.getElementById("upiQrCode");
        const buttonDiv = document.getElementById("upiButtons");
        qrCodeDiv.innerHTML = "";
        buttonDiv.innerHTML = "";

        // Generate QR Code
        QRCode.toCanvas(document.createElement("canvas"), intentUrl, { width: 220 }, function(err, canvas) {
            if (err) {
                console.error("QR generation error:", err);
                alert("Failed to generate QR code.");
                return;
            }
            qrCodeDiv.appendChild(canvas);
        });

        // Add payment buttons
        buttonDiv.innerHTML = `
            <h5 class="mb-2 mt-3 fw-bold">Pay using:</h5>
            <a href="${intentUrl}" target="_blank">
                <button class="btn btn-primary w-100 mb-2">Pay via Any UPI App</button>
            </a>
            <a href="tez://upi/pay?${upiParams}" target="_blank">
                <button class="btn btn-success w-100 mb-2">Pay via Google Pay</button>
            </a>
            <a href="phonepe://upi/pay?${upiParams}" target="_blank">
                <button class="btn btn-warning w-100 mb-2">Pay via PhonePe</button>
            </a>
            <a href="paytmmp://pay?${upiParams}" target="_blank">
                <button class="btn btn-info w-100 mb-2 text-white">Pay via Paytm</button>
            </a>
        `;

        // Show UPI modal
        const upiModal = new bootstrap.Modal(document.getElementById('upiModal'));
        upiModal.show();

        console.log("QR and UPI buttons displayed inside modal.");
    })
    .catch(err => {
        console.error("Network error:", err);
        alert("Something went wrong. Please try again.");
    });

});


// KavachCheckStatus ajax
// $(document).on('click', '#payinbutton', function () {
//     // alert('hello');
//     let clientTxnId = $(this).data('client-id');
//     console.log(clientTxnId);

//     fetch(`/checkStatus/${clientTxnId}`, {
//         method: "POST",
//         headers: {
//             "Content-Type": "application/json",
//             "X-CSRF-TOKEN": "{{ csrf_token() }}",
//             "Accept": "application/json"
//         },
//         body: JSON.stringify({
//             client_txn_id: clientTxnId
//         })
//     })
//     .then(res => res.json())
//     .then(data => {
//         if (data.status) {
//             Swal.fire({
//                 title: 'Payment Status',
//                 html: `<span style="color: green;">${data.message}</span>`,
//                 icon: 'success',
//                 confirmButtonText: 'OK',
//             });
//         } else {
//             Swal.fire({
//                 title: 'Error',
//                 html: `<span style="color: red;">${data.message ?? data.error}</span>`,
//                 icon: 'error',
//                 confirmButtonText: 'OK',
//             });
//         }
//     })
//     .catch(err => console.error(err));
// });

$(document).on('click', '.check-status-btn', function (e) {
    e.preventDefault();

    let clientTxnId = $(this).data('client-id');
    console.log('Checking status for:', clientTxnId);

    fetch(`/checkStatus/${clientTxnId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: JSON.stringify({})
    })
    .then(response => response.json())
    .then(data => {
        console.log('Response:', data);

        Swal.fire({
            title: data.status ? 'Payment Status' : 'Payment Status',
             text: data.status ?? data.error,
            icon: data.status ? 'info' : 'error',
            confirmButtonText: 'OK'
        });
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error',
            text: 'Something went wrong while checking status!',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
});




</script>


<script id="details-template" type="text/x-handlebars-template">
//     <table class="expandtable table table-sm">
//         <tr>
//             <td><b>Remarks:</b> @{{remarks}}</td>
//         </tr>
//     </table>
 </script>
<script>
    $(document).ready(function() {
        var template = Handlebars.compile($("#details-template").html());
        // Add event listener for opening and closing details
        $('#datatable tbody').on('click', 'td.details-control', function() {
            var tr = $(this).closest('tr');
            var table = $("#datatable").DataTable();
            var row = table.row(tr);
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            } else {
                // Open this row
                row.child(template(row.data())).show();
                tr.addClass('shown');
            }
        });
    });
    $(document).ready(function() {
        // alert("You are inside the document function");
        var url = "{{url('user/fetch')}}/cashkavach/0";
        var onDraw = function() {};
        var options = [
            { 
                "data": "client_txn_id",
                "render": function(data, type, row){
                    return "'" + data; 
                }
             },
            { 
                "data": "txn_id",
                "render": function(data, type, row){
                    return "'" + data; 
                }
            },
            { "data": "cust_name" },
            { "data": "cust_email" },
            { "data": "cust_mobile" },
            { "data": "amount" },
            { "data": "fee" },
            { "data": "tax" },
            { "data": "net_amount" },
            { "data": "utr" },
            {
                "data": "status",
                "render": function(data, type, row) {
                    if (data && data.toLowerCase() === 'success') {
                        return '<button class="btn btn-success btn-sm">' + data + '</button>';
                    } else if (data && data.toLowerCase() === 'failed') {
                        return '<button class="btn btn-danger btn-sm">' + data + '</button>';
                    } else {
                        return '<button class="btn btn-primary btn-sm">' + data + '</button>';
                    }
                }
            },
            { 
            data: 'created_at',
              render: function(data) {
                let date = new Date(data);
                // Convert to YYYY-MM-DD HH:MM:SS
                return date.getFullYear() + '-' +
                  String(date.getMonth() + 1).padStart(2, '0') + '-' +
                  String(date.getDate()).padStart(2, '0') + ' ' +
                  String(date.getHours()).padStart(2, '0') + ':' +
                  String(date.getMinutes()).padStart(2, '0') + ':' +
                  String(date.getSeconds()).padStart(2, '0');
              }
            }
            ,
            {
                "data": null,
                "orderable": false,
                "render": function(data, type, row) {
                if (row.status === 'pending') {
                   return '<button class="btn btn-sm btn-info check-status-btn" data-client-id="' + row.client_txn_id + '"><i class="bi bi-info-circle-fill"></i></button>';
                } else {
                    return '';
                }
}
            }
        ];
        datatableSetup(url, options, onDraw);
    });
    $('form#searchForm').submit(function() {
        $('#searchForm').find('button:submit').button('loading');
        var from = $(this).find('input[name="from"]').val();
        var to = $(this).find('input[name="to"]').val();
        $('#datatable').dataTable().api().ajax.reload();
        return false;
    });
 </script>
<script type="text/javascript">
    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            "searching": true,
            "lengthMenu": [
                [10, 25, 50, 75, 100, 200, 500, 1000,-1],
                [10, 25, 50, 75, 100, 200, 500, 1000,"All"]
            ],
            dom: "Bfrltip",
            buttons: [
                'excel'
            ],
            order: [],
            columnDefs: [{
                'targets': [0],
                /* column index [0,1,2,3]*/
                'orderable': false,
                /* true or false */
            }],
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
                    d.status = $('#searchForm').find('[name="status"]').val();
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
        $('#datatable').dataTable().api().ajax.reload();
    });
</script>
@endsection
@endsection