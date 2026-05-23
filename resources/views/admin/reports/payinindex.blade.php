@extends('layouts.admin.app')
@section('title','PayIn Dashboard')
@section('style')
<!-- Bootstrap 5 CSS (optional if not already included) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- DataTables CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/select/1.3.3/css/select.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/datetime/1.1.1/css/dataTables.dateTime.min.css">

<style>
    .dt-buttons {
        margin-top: 60px;
    }
    .dt-button {
        background: #4CAF50 !important;
        color: white !important;
        border: none !important;
        padding: !important;
        border-radius: 4px !important;
    }
    .dt-button:hover {
        background: #45a049 !important;
    }
    .dataTables_length {
        margin: 10px 0;
        display: inline-block;
    }
    .dataTables_length select {
        padding: 5px;
        border-radius: 4px;
        border: 1px solid #ddd;
        margin: 0 5px;
    }
    .dataTables_length label {
        font-weight: normal;
        text-align: left;
        white-space: nowrap;
    }
    .top {
        display: flex;
        align-items: center;
        gap: 0px;
        margin-bottom: 15px;
    }
    
    /*this is the printslip style start*/
    /* Reduce modal height */
    #printOrderModal .modal-dialog {
        max-width: 650px;
    }

    #printOrderModal .modal-content {
        max-height: 75vh;
        overflow-y: auto;
        border-radius: 12px;
    }

    /* Close button alignment */
    #printOrderModal .btn-close-custom {
        background: transparent;
        border: none;
        font-size: 20px;
        color: #444;
        cursor: pointer;
    }

    #printOrderModal .btn-close-custom:hover {
        color: #000;
    }

    .section-title {
        font-weight: 600;
        margin-bottom: 6px;
        border-bottom: 1px solid #e5e5e5;
        padding-bottom: 2px;
    }

    .receipt-row span {
        font-size: 13px;
    }

    .receipt-label {
        color: #666;
    }

    .amount-highlight {
        font-weight: 700;
        color: #007bff;
    }
</style>
@endsection
@section('content')
  <style>
    .card-box {
      border: 1px solid #e3e3e3;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
    }
    .badge-status {
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

<div class="container mt-4">

  <!-- Alert -->
  <div class="alert d-flex justify-content-between align-items-center" style="background-color:#efe3e2">
    <div>
      <strong>Contact support to resume settlements for your account</strong><br>
      Your settlements are on-hold as we’ve noticed unusual activity in your account
    </div>
    <a href="#" class="btn btn-outline-danger text-danger">Contact Support</a>
  </div>

  <!-- Overview Cards -->
  <div class="row text-center">
    <div class="col-md-3">
      <div class="card-box">
        <h6>Current balance</h6>
        <h4 id="current_balance">₹ 0.00</h4>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box">
        <h6>Settlement due today</h6>
        <h4>₹ 0.00</h4>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box">
        <h6>Previous settlement</h6>
        <h4>₹ 64
          <span class="badge badge-success badge-status">Processed</span>
        </h4>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card-box">
        <h6>Upcoming settlement</h6>
        <h4>NA 
          <span class="badge badge-danger badge-status">Blocked</span>
        </h4>
      </div>
    </div>
  </div>

  <!-- Filter Controls -->
  <div class="card mt-4">
    <div class="card-body">
      <h5 class="card-title">Settlements</h5>
      <br>

      <div class="row mb-3">
     <form id="searchForm">

                    <fieldset class="form-group">

                        <div class="row">

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">From Date <span class="requiredstar"></span></label>
                                    <input type="date" name="from" class="form-control" value="" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">To Date <span class="requiredstar"></span></label>
                                    <input type="date" name="to" class="form-control" value="" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">User <span class="requiredstar"></span></label>
                                    <select class="form-control select2" name="user_id">
                                        <option value="">-- Select User --</option>
                                          @foreach($usersData as $val)
                                        <option value="{{$val->id}}">{{$val->name}} - {{$val->email}}</option>
                                        @endforeach
                                       
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Status</label>
                                    <select class="form-control select2" name="status">
                                        <option value="">-- Select status --</option>
                                        <option value="INITIATED">Initiated</option>
                                        <option value="SUCCESS">Success</option>
                                        <option value="pending">Pending</option>
                                        <!--<option value="failed">FAILED</option>-->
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

  <!-- Settlement Table -->
 <div class="table-responsive custom-table-responsive">
                    <table class="table table-sm table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr>
                             
                                <th>Client_txn ID</th>
                                <th>Transaction Id </th>
                                <th>RAFI ORDER Id</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>Amount</th>
                                <th>UTR</th>
                                <th>Fees</th>
                                <th>Tax</th>
                                <th>Net Amount</th>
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

<!-- Payment Receipt Modal -->
<div class="modal fade" id="printOrderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-secondary">Payment Receipt</h5>

            <button type="button" class="btn-close-custom" onclick="closePrintModal()">
                     <i class="fa fa-times"></i>
            </button>
        </div>

            <div class="modal-body p-4" id="print-content">

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center">
                            <img src="{{asset('media/logos/logo.jpeg')}}" style="width: 70px; height: 70px; margin-right:10px;">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">RAFIFINTECH</h6>
                                <small class="text-dark fw-bold">PRIVATE LIMITED</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 text-end">
                        <h6 class="fw-bold mb-1" id="company_name"></h6>
                        <small class="text-dark" id="company_address"></small>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-6">
                        <h6 class="section-title">Transaction Info</h6>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Txn ID:</span>
                            <span class="receipt-value" id="txn_no"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">UTR:</span>
                            <span class="receipt-value" id="txn_utr"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Status:</span>
                            <span class="receipt-value text-success fw-bold" id="status"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Date:</span>
                            <span class="receipt-value" id="date"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Product:</span>
                            <span class="receipt-value">Payin</span>
                        </div>

                        <h6 class="section-title mt-3">Amount Details</h6>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Amount:</span>
                            <span class="receipt-value amount-highlight" id="amount"></span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <h6 class="section-title">Payer Details</h6>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Name:</span>
                            <span class="receipt-value" id="payer_name"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Email:</span>
                            <span class="receipt-value" id="payer_email"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Account:</span>
                            <span class="receipt-value" id="payer_account"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">IFSC:</span>
                            <span class="receipt-value" id="payer_ifsc"></span>
                        </div>

                        <h6 class="section-title mt-3">Payee & Notes</h6>

                        <div class="receipt-row d-flex justify-content-between">
                            <span class="receipt-label">Remark:</span>
                            <span class="receipt-value" id="remark"></span>
                        </div>

                        <div class="receipt-row d-flex justify-content-between mb-3">
                            <span class="receipt-label">Mode:</span>
                            <span class="receipt-value" id="mode"></span>
                        </div>
                    </div>

                </div>
            </div>

            <div class="modal-footer bg-light">
                <button class="btn btn-success" onclick="downloadSlipPDF()">Download</button>
                <button class="btn btn-primary" onclick="printSlipOnly()">Print</button>
            </div>
        </div>
    </div>
</div>


@section('scripts')
<!-- Required libraries for Excel export -->
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.2/js/buttons.print.min.js"></script>

<!--for print and download-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>

     
//     document.addEventListener("DOMContentLoaded", function() {
//     fetch('/cashkavach/balance', {
//         method: "POST",
//           headers: {
//         "X-CSRF-TOKEN": "{{ csrf_token() }}"
//     },
//     })
//     .then(response => response.json())
//     .then(data => {
//         console.log(data);
//         if (data.ok) {
//             let amount = data.balance.dataContent ?? 0.00;
//             document.getElementById("current_balance").textContent = "₹ " + amount + ".00";
//         } else {
//             document.getElementById("current_balance").textContent = "FTF";
//         }
//     })
//     .catch(error => {
//         // document.getElementById("current_balance").textContent = "Error";
//         const el = document.getElementById("current_balance");
//         el.textContent = "Error";
//         el.style.color = "red"; 

//         console.error(error);
//     });
// });


// KavachCheckStatus ajax
    document.addEventListener('click', function (e) {
    const button = e.target.closest('.check-status-btn');
    if (!button) return; // not the target

    const clientTxnId = button.dataset.clientId;
    // alert(clientId);

    fetch(`/checkStatus/${clientTxnId}`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json"
        },
        // body: JSON.stringify({
        //     client_txn_id: clientId
        // })
    })
    .then(res => res.json())
    .then(data => {
        
        let iconType = 'error'; 
        if (data.status === true || data.status === 'success') {
            iconType = 'success';
        } else if (data.status === 'error' || data.status === false) {
            iconType = 'error';
        } 
    
        Swal.fire({
            title: data.status ? 'Success' : 'Attention!',
            text: data.message, 
            icon: iconType,
            confirmButtonText: 'OK',
            
            willClose: () => {
                if(data.status) {
                    location.reload(); 
                }
            }
        });
    })
    .catch(err => {
        console.error(err);
        Swal.fire('Error', 'Something went wrong with the request', err);
    });
});


</script>

<script>
    $(document).on('click', '.print-btn', function () {
    
        let rowData = $('#datatable').DataTable().row($(this).parents('tr')).data();
    
        $("#txn_no").text(rowData.txn_id);
        $("#txn_utr").text(rowData.utr);
        $("#status").text(rowData.status);
        $("#date").text(rowData.created_at);
        $("#amount").text(rowData.amount);
        $("#payer_name").text(rowData.cust_name);
        $("#payer_email").text(rowData.cust_email);
        $("#payer_account").text(rowData.account_no);
        $("#payer_ifsc").text(rowData.ifsc);
        $("#remark").text(rowData.remark);
        $("#mode").text(rowData.mode);
    
        $('#printOrderModal').modal('show');
    });


function closePrintModal() {
    let modalEl = document.getElementById('printOrderModal');
    let modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.hide();
}


    
function printSlipOnly() {
    var content = document.getElementById("print-content").innerHTML;

    var win = window.open('', '', 'height=900,width=800');
    win.document.write(`
        <html>
        <head>
            <title>Receipt</title>

            <!-- Include your styles for exact matching -->
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

            <style>
                body { padding: 20px; font-family: Arial, sans-serif; }
            </style>
        </head>
        <body>
            ${content}
        </body>
        </html>
    `);

    win.document.close();
    win.focus();
    setTimeout(() => {
        win.print();
        // win.close();   // optional
    }, 300);
}



async function downloadSlipPDF() {
    const { jsPDF } = window.jspdf;
    let slip = document.getElementById("print-content");

    const canvas = await html2canvas(slip);
    const imgData = canvas.toDataURL("image/png");

    const pdf = new jsPDF("p", "mm", "a4");
    const imgWidth = 190;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;

    pdf.addImage(imgData, "PNG", 10, 10, imgWidth, imgHeight);
    pdf.save("Payment-Slip.pdf");
}
</script>

<script>
    $(document).ready(function() {
        var template = Handlebars.compile($("#details-template").html());
        $('#datatable tbody').on('click', 'td.details-control', function() {
            var tr = $(this).closest('tr');
            var table = $("#datatable").DataTable();
            var row = table.row(tr);
            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
            } else {
                row.child(template(row.data())).show();
                tr.addClass('shown');
            }
        });
    });
    $(document).ready(function() {
        // alert("You are inside the document function");
        var url = "{{url('admin/fetch')}}/cashkavach/0";
        var onDraw = function() {};
        var options = [
            { "data": "client_txn_id" },
            { 
                "data": "txn_id",
                "render": function(data, type, row){
                    return "'" + data; 
                }
            },
            { "data": "txn_order_id" },
            { "data": "cust_name" },
            { "data": "cust_email" },
            { "data": "cust_mobile" },
            { "data": "amount" },
            { "data": "utr" },
            { "data": "fee" },
            { "data": "tax" },
            { "data": "net_amount" },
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
            { "data": "new_created_at" },
            {
                "data": null,
                "orderable": false,
                "render": function(data, type, row) {
                    if (row.status === 'pending' || row.status === 'INITIATED') {
                        return '<button class="btn btn-sm btn-warning check-status-btn" data-client-id="' + row.client_txn_id + '"><i class="bi bi-check-circle-fill text-success"></i></button>';
                    }else if(row.status === 'SUCCESS'){
                         return '<button class="btn btn-sm print-btn btn-info" data-client-id="' + row.client_txn_id + '"><i class="bi bi-printer-fill"></i></button>';
                    }
                    else {
                        return '';
                    }
                }
            }
        ];
        dataTable = datatableSetup(url, options, onDraw);
    });
    let dataTable;
    
    $('form#searchForm').submit(function(e) {
        e.preventDefault();
        $('#searchForm').find('button:submit').button('loading');
        if (dataTable) {
            dataTable.ajax.reload();
        }
        return false;
    });

    $('#formReset').click(function() {
        $('#searchForm')[0].reset();
        if (dataTable) {
            dataTable.ajax.reload();
        }
    });
 </script>
<script type="text/javascript">
    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            "searching": true,
            // buttons: [
            //     {
            //         extend: 'excel',
            //         text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
            //         className: 'btn-excel',
            //         title: 'Payin Collection Report',
            //         exportOptions: {
            //             columns: ':not(:last-child)' // Exclude last column (Action)
            //         },
            //         filename: function() {
            //             var d = new Date();
            //             return 'Payin_Collection_' + d.getDate() + '_' + (d.getMonth()+1) + '_' + d.getFullYear();
            //         }
            //     }
            // ],
              buttons: ['excel'],
            order: [],
            columnDefs: [{
                "defaultContent": "-",
                'targets': [0],
                'orderable': false,
            }],
            "lengthMenu": [
                [10, 25, 50, 75, 100, 200, 500, 1000, -1],
                [10, 25, 50, 75, 100, 200, 500, 1000, "All"]
            ],
            dom: '<"top"Bl><"clear">rtp<"bottom"if>',
            pageLength: 25,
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
                    
                   
                    var formData = $('#searchForm').serializeArray();
                    formData.forEach(function(item) {
                        d[item.name] = item.value;
                    });
                    
                   
                    d.from = $('#searchForm').find('[name="from"]').val();
                    d.to = $('#searchForm').find('[name="to"]').val();
                    
                   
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
</script>
@endsection
@endsection



