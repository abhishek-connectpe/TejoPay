@extends('layouts.admin.app')
@section('title',ucfirst($page_title))
@section('style')
<link href="{{url('public/css/buttons.dataTables.min.css')}}" rel="stylesheet" type="text/css" />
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
        padding: 10px !important;
    }
</style>
<!--begin::Table-->
<div class="content-w">
    <div class="content-box custom-content-box">
        <div class="element-wrapper">
            <div class="element-box">
                <h5 class="form-header">
                    {{$page_title}}
                </h5>
                <div class="element-actions">
                </div>
                <div class="form-desc">
                    &nbsp;
                </div>
               
                   <form role="make-money-request" action="{{url('admin/switch/update')}}" method="POST">
                    @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Select Api<span class="requiredstar"></span></label>
                                    <select class="form-control select2" name="switch">
                                        <option value="int_1654155017" {{ $data->attribute_1 == 'int_1654155017' ? 'selected' : '' }}>Instant Pay</option>
                                        <option value="int_1673505988" {{ $data->attribute_1 == 'int_1673505988' ? 'selected' : '' }}>Eko India</option>
                                        <option value="int_1673505989" {{ $data->attribute_1 == 'int_1673505989' ? 'selected' : '' }}>M2Money</option>
                                        <option value="int_1673505990" {{ $data->attribute_1 == 'int_1673505990' ? 'selected' : '' }}>BranchX</option>
                                        <option value="int_1673505991" {{ $data->attribute_1 == 'int_1673505991' ? 'selected' : '' }}>Cyro Payout</option>
                                        <option value="int_16735059991" {{ $data->attribute_1 == 'int_16735059991' ? 'selected' : '' }}>IDFC Payout</option>
                                        <option value="int_16735059992" {{ $data->attribute_1 == 'int_16735059992' ? 'selected' : '' }}>Quick Pay</option>
                                        <option value="int_16735059994" {{ $data->attribute_1 == 'int_16735059994' ? 'selected' : '' }}>Laraware</option>
                                        <option value="int_16735059995" {{ $data->attribute_1 == 'int_16735059995' ? 'selected' : '' }}>Spiral Pay</option>

                                    </select>
                                </div>
                            </div>
                        
                        
                        <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="w-100">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary" data-request="ajax-submit" data-target='[role="make-money-request"]' id="searching" data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Requesting">
                                                <b><i class="icon-search4"></i></b> Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       </div>     
                        
                 </form>
                  
            </div>
        </div>
        <div class="element-wrapper">
            <div class="element-box">
                <h5 class="form-header">
                    Payin Switch
                </h5>
                <div class="element-actions">
                </div>
                <div class="form-desc">
                    &nbsp;
                </div>
               
                   <form role="make-money-request-payin" action="{{url('admin/payinswitch/update')}}" method="POST">
                    @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Select Api<span class="requiredstar"></span></label>
                                    <select class="form-control select2" name="payinswitch">
                                        <option value="cgpey" {{ $payinswitch->attribute_1 == 'cgpey' ? 'selected' : '' }}>CGPe</option>
                                        <option value="rabbitpe" {{ $payinswitch->attribute_1 == 'rabbitpe' ? 'selected' : '' }}>Rabbit Pe</option>
                                        <option value="gammingpe" {{ $payinswitch->attribute_1 == 'gammingpe' ? 'selected' : '' }}>Gamming Pe</option>
                                        <option value="laraware" {{ $payinswitch->attribute_1 == 'laraware' ? 'selected' : '' }}>Laraware Payin</option>
                                        <option value="spiralpay" {{ $payinswitch->attribute_1 == 'spiralpay' ? 'selected' : '' }}>Spiral Pay</option>
                                        <option value="risexpay" {{ $payinswitch->attribute_1 == 'risexpay' ? 'selected' : '' }}>Risex Pay</option>
                                        <option value="payupay" {{ $payinswitch->attribute_1 == 'payupay' ? 'selected' : '' }}>PayU Pay</option>
                                    </select>
                                </div>
                            </div>
                        
                        
                        <div class="col-md-4">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="w-100">&nbsp;</label>
                                            <button type="submit" class="btn btn-primary" data-request="ajax-submit" data-target='[role="make-money-request-payin"]' id="searching" data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Requesting">
                                                <b><i class="icon-search4"></i></b> Update
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                       </div>     
                        
                 </form>
                  
            </div>
        </div>
        <!--------------------
                START - Color Scheme Toggler
                -------------------->
    </div>
</div>
@section('scripts')

<script src="{{url('public/js//dataTables.buttons.min.js')}}"></script>
<script src="{{url('public/js/pdfmake.min.js')}}"></script>
<script src="{{url('public/js/jszip.min.js')}}"></script>
<script src="{{url('public/js/vfs_fonts.js')}}"></script>
<script src="{{url('public/js/buttons.html5.min.js')}}"></script>
<script src="{{url('public/js/buttons.print.min.js')}}"></script>
<script src="{{url('public/js/handlebars.js')}}"></script>
<script id="details-template" type="text/x-handlebars-template">
    <table class="expandtable">
            <tr>
                <td><b>Batch Id :</b></td><td>@{{batch_id}}</td><td><b>File Name :</b></td><td>@{{filename}}</td><td><b>Total Count :</b></td><td>@{{total_count}}</td>
            </tr>
            <tr>
                <td><b>Total Amount :</b></td><td>@{{total_amount}}</td><td><b>Success Count :</b></td><td>@{{success_count}}</td><td><b>Success Amount :</b></td><td>@{{success_amount}}</td>
            </tr>
        <tr><td><b>Hold Count :</b></td><td> @{{hold_count}}</td><td><b>Hold Amount :</td><td>@{{hold_amount}}</td><td><b>Failed Count :</td><td>@{{failed_count}}</td>
            </tr>
        <tr><td><b>Failed Amount :</b></td><td> @{{failed_amount}}</td><td><b>Cancelled Count :</b></td><td>@{{cancelled_count}}</td><td><b>Cancelled Amount :</b></td><td> @{{cancelled_amount}}</td></tr><tr><td><b>Pending Count :</b></td><td>@{{pending_count}}</td><td><b>Pending Amount :</b></td><td>@{{pending_amount}}</td><td><b>Status :</td><td>@{{status}}</td><tr><td><b>Created :</td><td>@{{new_created_at}}</td>
            </tr>
        </table>
    </script>
<script>
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2();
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
  
    $('form#searchForm').submit(function() {
        $('#searchForm').find('button:submit').button('loading');
        var from = $(this).find('input[name="from"]').val();
        var to = $(this).find('input[name="to"]').val();
        $('#datatable').dataTable().api().ajax.reload();
        return false;
    });
</script>
<script type="text/javascript">
    $('#formReset').click(function() {
        $('form#searchForm')[0].reset();
        $('#formReset').button('loading');
        $('#datatable').dataTable().api().ajax.reload();
    });
 
</script>
@endsection
@endsection