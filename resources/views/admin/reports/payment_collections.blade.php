@extends('layouts.admin.app')
@section('title','UPI Dashboard')
@section('style')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">  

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

    /* style for A4 size page */
    /* A4 size: 210mm x 297mm */
    /* A4 size page */
    /* .a4 {
      width: 210mm;
      min-height: 297mm;
      background: white;
      margin: auto;
      padding: 20px;
    } */
   /* Print only slip */
@media print {
  body * {
    visibility: hidden;
  }

  #printSlipModal .modal-content,
  #printSlipModal .modal-content * {
    visibility: visible;
  }

  #printSlipModal .modal-dialog {
    max-width: 100%;
    width: 70%;
    margin: 0 !important;
    padding: 0 !important;
  }

  #printSlipModal .modal-content {
    border: none;
    border-radius: 0;
    box-shadow: none;
  }
}

/* Reduce modal width (normal view) */
#printSlipModal .modal-dialog {
    max-width: 720px !important;  
    width: 720px !important;
}

</style>
<div class="content-w">
    <div class="content-box">
        <div class="element-wrapper">

            <div class="element-box">
                <h5 class="form-header">
                    {{$page_title}}
                </h5>
                <br>
                
                
                
                <!-- Overview Cards -->
                <div class="row">

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Current Balance</div>
                            <div class="fs-4 fw-bold" id="current_balance">₹ 0.00</div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Settlement Due Today</div>
                            <div class="fs-4 fw-bold">₹ 0.00</div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Previous Settlement</div>
                            <div class="fs-4 fw-bold">
                                ₹ 64 
                                <span class="badge bg-success ms-2">Processed</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-3">
                        <div class="bg-light border rounded p-3 shadow-sm h-100">
                            <div class="text-muted text-uppercase small mb-1">Upcoming Settlement</div>
                            <div class="fs-4 fw-bold">
                                NA
                                <span class="badge bg-danger ms-2">Blocked</span>
                            </div>
                        </div>
                    </div>

                </div>               
                <!-- <div class="form-desc">
                    &nbsp;
                </div> -->
                <form id="searchForm">

                    <fieldset class="form-group">

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="user">Filter by User</label>
                                    <select class="form-control select2" name="user_id">
                                        <option value="">-- Select User --</option>
                                        @foreach($users as $user)
                                        <option value="{{$user->id}}">{{$user->name}} - {{$user->email}}-{{$user->id}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Any Key <span class="requiredstar"></span></label>
                                    <input type="text" name="searchText" class="form-control" placeholder="Enter Search Key" />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">From Date <span class="requiredstar"></span></label>
                                    <input type="date" name="from" class="form-control" @if(isset($_GET['from'])) value="{{$_GET['from']}}" @endif />
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">To Date <span class="requiredstar"></span></label>
                                    <input type="date" name="to" class="form-control" @if(isset($_GET['to'])) value="{{$_GET['to']}}"  @endif />
                                </div>
                            </div>
                            <input type="hidden" name="queryString" id="queryString" @if(isset($_GET['bank_ref'])) value="{{$_GET['bank_ref']}}" @endif />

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
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover" id="datatable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Client_txn ID</th>
                                <th>RAFI OID</th>
                                <th>Transaction Id </th>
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
                        </tbody>

                        <tfoot>
                          <tr>
                              <th colspan="7" class="text-end">Total Amount:</th>
                              <th id="total_amount" class="text-start" style="font-size: 20px; font-weight: bold;"></th>
                              <th id="totalFees" class="text-start" style="font-size: 20px; font-weight: bold;"></th>

                              <th id="tax" class="text-start" style="font-size: 20px; font-weight: bold;"></th>

                              <th id="net_amount" class="text-start" style="font-size: 20px; font-weight: bold;"></th>

                              <th colspan="3"></th>
                          </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BACKDROP + MODAL WRAPPER -->

  <div class="modal fade" id="printSlipModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Payment Slip</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="a4 border">

            <div class="d-flex justify-content-between border-bottom pb-2 mb-3">
              <div>
                <h4 class="fw-bold">REDWELL SOFTWARE PVT. LTD.</h4>
                <p class="mb-0">73, Singhpur, Bhanipur, Satan Purwa, Amethi</p>
                <p class="mb-0">Uttar Pradesh Pin - 229135, India</p>
                <p class="mb-0">Tel: +91 80529 72715 · Email: info@tejopay.com</p>
              </div>
               
              <div class="text-end">
                <h5 class="fw-semibold">TAX INVOICE</h5>
                <p><b>Slip No:</b> <span id="invoiceNo"></span></p>
                <p><b>Slip Date:</b> <span id="invoiceDate"></span></p>
              </div>
            </div>

           
            <div class="row border-bottom pb-2 mb-3">
              <div class="col-6">
                <h6 class="fw-bold mb-1">Details of Receiver</h6>
                <p class="mb-0" id="cust_name"></p>
                <p class="mb-0" id="cust_email"></p>
                <p class="mb-0" id="cust_mobile"></p>
              </div>

              <div class="col-6 text-end">
                <p class="mb-0" id="address"><b>:</b></p>
                <p class="mb-0" ><b id="gstin">GSTIN:</b></p>
                <p class="mb-0" ><b id="panno">PAN No:</b></p>              
                <!-- <p class="mb-0"><b>LUT Number:</b> AD270425031937U</p> -->
              </div>
            </div>

           <!-- <div class="table-responsive animated-table"> -->
            <table class="table table-bordered table-sm align-middle table-striped">
                <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Client Id</th>
                    <th>Txn Id</th>
                    <th class="text-end">UTR</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end">Fees</th>
                    <th class="text-end">Tax</th>
                    <th class="text-end">N-A</th>
                </tr>
                </thead>

                <tfoot>
                <tr class="highlight-row">
                    <td>1</td>
                    <td id="client_id"></td>
                    <td id="txn_id"></td>
                    <td class="text-end" id="utr"></td>
                    <td class="text-end amount" id="amount"></td>
                    <td class="text-end amount" id="total_fees"></td>
                    <td class="text-end amount" id="taxes"></td>
                    <td class="text-end net-amount" id="net_total"></td>
                </tr>
                </tfoot>
            </table>
            <!-- </div> -->


            <div class="row my-3">
              <div class="col-6">
                <p ><b>Total Bill Value:</b > <span id="total_bill"></span></p>
                <p><b>Amount in Words:</b>  <span id="amount_words"></span></p>
              </div>
              <div class="col-6 text-end">
                <p><b>Payment Mode:</b> IMPS</p>
              </div>
            </div>      
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-success PrintBtn" onclick="printSlip()">Print</button>
          <button class="btn btn-success" onclick="downloadSlip()">Download</button>
          <!-- <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button> -->
        </div>

      </div>
    </div>
  </div>
<style>
    /* Wrapper */
.animated-table {
  background: linear-gradient(135deg, #f8f9fa, #eef2f7);
  padding: 15px;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* Table */
.animated-table table {
  border-radius: 10px;
  overflow: hidden;
  animation: fadeSlide 0.6s ease-in-out;
}

/* Header */
.animated-table thead th {
  background: linear-gradient(135deg, #4f46e5, #6366f1);
  color: #fff;
  font-weight: 600;
  letter-spacing: 0.5px;
  text-transform: uppercase;
  border: none;
}

/* Footer row */
.animated-table tfoot tr {
  background: #fff;
  font-weight: 500;
  transition: all 0.3s ease;
}

/* Hover animation */
.animated-table tbody tr:hover,
.animated-table tfoot tr:hover {
  background: #f1f5ff;
  transform: scale(1.01);
  box-shadow: 0 5px 15px rgba(79,70,229,0.15);
}

/* Amount styling */
.amount {
  color: #dc2626;
  font-weight: 600;
  animation: pulse 1.5s infinite;
}

.net-amount {
  color: #16a34a;
  font-size: 16px;
  font-weight: 700;
}

/* Row highlight animation */
.highlight-row {
  animation: glow 2s infinite alternate;
}

/* Animations */
@keyframes fadeSlide {
  from {
    opacity: 0;
    transform: translateY(15px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pulse {
  0% { opacity: 0.6; }
  50% { opacity: 1; }
  100% { opacity: 0.6; }
}

@keyframes glow {
  from {
    box-shadow: inset 0 0 0 rgba(79,70,229,0.2);
  }
  to {
    box-shadow: inset 0 0 12px rgba(79,70,229,0.35);
  }
}

</style>



@endsection
@section('scripts')


<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- this is for exel , pdf  -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="{{url('public/js/handlebars.js')}}"></script>
<script id="details-template" type="text/x-handlebars-template">
    <table class="expandtable">
        <tr>
            <td><b>Order Id :</b></td><td>@{{order_id}}</td><td><b>Merchant Txn Ref:</b></td><td>@{{txn_id}}</td><td><b>Bank Txn Id :</b></td><td>@{{bank_txn_id}}</td>
        </tr>
		<tr><td><b>Code :</b></td><td> @{{code}}</td><td><b>NPCI Txn ID :</td><td>@{{npci_txn_id}}</td><td><b>Name:</td><td>@{{payer_acc_name}}</td>
        </tr>
        <tr><td><b>Mobile :</b></td><td> @{{cust_mobile}}</td><td><b>Account No :</td><td>@{{payer_acc_no}}</td><td><b>IFSC:</td><td>@{{payer_ifsc}}</td>
        </tr>
        </table>
</script>

<!-- html2pdf library for PDF download -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>

<script>

function printSlip() {
    const printContent = document.querySelector("#printSlipModal .modal-body").innerHTML;
    const win = window.open("", "PRINT", "height=800,width=600");

    win.document.write(`
      <html>
        <head>
          <title>Payment Slip</title>
          <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
               <style>
            @page {
              margin: 10mm; /* browser print margin */
            }

            body {
              margin: 0 !important;
              padding: 0 !important;
            }

            .print-area {
              padding: 25px !important;   
              box-sizing: border-box;
              width: 100%;
            }

            @media print {
              body { margin:0 !important; padding:0 !important; }
              .print-area { padding:25px !important; }
            }
          </style>
        </head>
        <body>${printContent}</body>
      </html>
    `);

    win.document.close();
    win.focus();

    setTimeout(() => {
        win.print();
        win.close();
    }, 500);
}

function downloadSlip() {
    const element = document.querySelector("#printSlipModal .modal-body");

    const options = {
        margin: 5,
        padding: 20,
        filename: "payment-slip.pdf",
        image: { type: "jpeg", quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: "mm", format: "a4", orientation: "portrait"}
    };

    html2pdf().from(element).set(options).save();
}
</script>

<!-- this script for show the dynamic date and printslip no  -->
<script>
  // Generate invoice number: MH + YYYYMMDD + 4-digit random
  function generateInvoiceNumber() {
    const today = new Date();
    const y = today.getFullYear();
    const m = String(today.getMonth() + 1).padStart(2, '0');
    const d = String(today.getDate()).padStart(2, '0');
    const random = Math.floor(1000 + Math.random() * 9000); 
    return `RARI${y}${m}${d}${random}`;
  }

  // Set today's date in DD-MM-YYYY format
  function getTodayDate() {
    const today = new Date();
    const d = String(today.getDate()).padStart(2, '0');
    const m = String(today.getMonth() + 1).padStart(2, '0');
    const y = today.getFullYear();
    return `${d}-${m}-${y}`;
  }

  // Apply to HTML
  document.getElementById("invoiceNo").textContent = generateInvoiceNumber();
  document.getElementById("invoiceDate").textContent = getTodayDate();
</script>

<script>
 $('#datatable').on('click', '.PrintBtn', function () {

    let row = table.row($(this).closest('tr')).data();
    console.log(row);
   
    if (!row) {
        console.log("Row not found!");
        return;
    }
    let amountWords = numberToWords(parseFloat(row.amount));
    $('#amount_words').html(amountWords);
    $('#cust_name').html("<b>Name: </b> " + row.cust_name);
    $('#cust_email').html("<b>Email: </b> " + row.cust_email);
    $('#cust_mobile').html("<b>Mobile: </b> " + row.cust_mobile);

    $('#address').html( "<b>Address: </b> " + row.business.address);
    $('#gstin').html( "<b>GSTIN: </b> " + row.business.gstin);
    $('#panno').html ( "<b>PAN NO: </b> " + row.business.business_pan);


    $('#client_id').html(row.client_txn_id);
    $('#txn_id').html(row.txn_id);
    $('#amount').html(row.amount);
    $('#utr').html(row.utr);
    $('#total_fees').html(row.fee);
    $('#taxes').html(row.tax);
    $('#net_total').html(row.net_amount);
    $('#total_bill').html(row.amount);
   
    $('#business_name').html( "<b></b> " + row.business.business_name);
    $('#account').html( "<b>A/C No:: </b> " + row.userbankinfo.account_number);
    $('#ifsc').html ( "<b>IFSC: </b> " + row.userbankinfo.ifsc);
    
    
});
</script>

<script>
function numberToWords(num) {

  if (num === 0) return "Zero Only";

  const ones = [
    "", "One", "Two", "Three", "Four", "Five", "Six",
    "Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve",
    "Thirteen", "Fourteen", "Fifteen", "Sixteen",
    "Seventeen", "Eighteen", "Nineteen"
  ];

  const tens = [
    "", "", "Twenty", "Thirty", "Forty",
    "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"
  ];

  function belowHundred(n) {
    if (n < 20) return ones[n];
    return tens[Math.floor(n / 10)] + (n % 10 ? " " + ones[n % 10] : "");
  }

  function belowThousand(n) {
    if (n < 100) return belowHundred(n);
    return ones[Math.floor(n / 100)] + " Hundred" + (n % 100 ? " " + belowHundred(n % 100) : "");
  }

  function convert(n) {
    if (n < 1000) return belowThousand(n);
    if (n < 1000000) {
      return (
        belowThousand(Math.floor(n / 1000)) +
        " Thousand" +
        (n % 1000 ? " " + belowThousand(n % 1000) : "")
      );
    }
    return "";
  }

  if (num % 1 === 0) {
    return convert(num) + " Only";
  } else {
    let parts = num.toString().split(".");
    let intPart = convert(parseInt(parts[0]));
    let decPart = parts[1].split("").map(d => ones[d]).join(" ");
    return intPart + " Point " + decPart;
  }
}
</script>


<!-- this is the code for calculating amount -->
<script>
  function updateTotalAmount() {
    let total = 0;
    let fee = 0;
    let tax = 0;
    let netAmount = 0;

    document.querySelectorAll("#datatable tbody tr").forEach(row => {
        let amountCell = row.cells[7];
        let feeCell = row.cells[8];
        let taxCell = row.cells[9];
        let netAmountCell = row.cells[10];


        if (amountCell) {
            let amount = parseFloat(amountCell.textContent.trim()) || 0;
            total += amount;
        }
        if (feeCell) {
            let amount = parseFloat(feeCell.textContent.trim()) || 0;
            fee += amount;
        }
        if (taxCell) {
            let amount = parseFloat(taxCell.textContent.trim()) || 0;
            tax += amount;
        }
        if (netAmountCell) {
            let amount = parseFloat(netAmountCell.textContent.trim()) || 0;
            netAmount += amount;
        }
    });
    // console.log('fees is = ',fee);
    document.getElementById("total_amount").textContent = total.toFixed(2);
    $x = document.getElementById("totalFees").textContent = fee.toFixed(2);
    document.getElementById("tax").textContent = tax.toFixed(2);
    document.getElementById("net_amount").textContent = netAmount.toFixed(2);

}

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
</script>

<script type="text/javascript">
    $(document).ready(function() {
        var url = "{{url('admin/fetch')}}/upi-collection/0";
        var onDraw = function() {};
      
        var options = [{
                "className": 'details-control',
                "orderable": false,
                "defaultContent": ''
            },
            { 
                "data": "client_txn_id",
                "render": function(data, type, row){
                    return "" + data; 
                }
             },
            { 
            "data": "txn_order_id",
            
            },
            { 
                "data": "txn_id",
                "render": function(data, type, row){
                    return "'" + data; 
                }
            },
            {
                "data": "cust_name"
            },
            {
                "data": "cust_email"
            },
            {
                "data": "cust_mobile"
            },
            {
                "data": "amount"
            },
            {
                "data": "fee"
            },
            {
                "data": "tax"
            },
            {
                "data": "net_amount"
            },
            {
                "data": "utr"
            },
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
                "data": "new_created_at"
            },
           {
            "data": null,
            "orderable": false,
            "searchable": false,
            "render": function (data, type, row) {
                return `
                    <button class="btn btn-sm btn-info PrintBtn" data-bs-toggle="modal" data-bs-target="#printSlipModal"
                            data-client-id="${row.client_txn_id}">
                        <i class="bi bi-printer-fill"></i>
                    </button>
                `;
            }
           }
        ];
        // datatableSetup(url, options, onDraw);
        table = datatableSetup(url, options, onDraw);
        updateTotalAmount();
    });
   
    $('form#searchForm').submit(function() {
        $('#searchForm').find('button:submit').button('loading');
        var from = $(this).find('input[name="from"]').val();
        var to = $(this).find('input[name="to"]').val();
        // $('#datatable').dataTable().api().ajax.reload();
        table.ajax.reload();

        return false;
    });

 
    function datatableSetup(urls, datas, onDraw = function() {}, ele = "#datatable", element = {}) {
        var options = {
            processing: true,
            serverSide: true,
            ordering: true,
            "searching": false,
           
            order: [],
            columnDefs: [{
                'targets': [0],
                /* column index [0,1,2,3]*/
                'orderable': false,
                /* true or false */
            }],
           
            "lengthMenu": [
                [10, 25, 50, 75, 100, 200, 500, 1000, -1],
                [10, 25, 50, 75, 100, 200, 500, 1000, "All"]
            ],
            buttons: [
                'excel', 'pdf'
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
                //Call your total function here
                updateTotalAmount();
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
        DT.search($('#queryString').val()).draw();
        return DT;
    }
    $('#formReset').click(function() {
        $('form#searchForm')[0].reset();
        $(this).find('select[name="user_id"]').val(null);
        $(".select2").val(null).trigger('change');
        $('#formReset').button('loading');
        // $('#datatable').dataTable().api().ajax.reload();
        table.ajax.reload();
    });
</script>

@endsection