@extends('layouts.app')
@section('title', "Complaints")
@section('pagetitle', "Complaints")

@php
$table = "yes";

$product['data'] = array(
'recharge' => 'Recharge',
'billpay' => 'Billpay',
'dmt' => 'Dmt',
'aeps' => 'Aeps',
'utipancard' => 'Utipancard'
);
$product['type'] = "Service";
@endphp

@section('content')
<div class="content">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div id="table-default" class="table-responsive">
                        <table class="table" id="datatable">
                            <thead>
                                <tr>
                                    <th>Complain Id</th>
                                    <th>User Details</th>
                                    <th>Transaction Details</th>
                                    <th>Subject</th>
                                    <th>Query Details</th>
                                    <th>Reply Details</th>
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
</div>

<div id="utiidModal" class="modal fade right" role="dialog" data-backdrop="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Transaction Details</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-bordered table-striped ">
                    <tbody>
                        <tr>
                            <th>Provider</th>
                            <td class="providername"></td>
                        </tr>
                        <tr>
                            <th>BC Id</th>
                            <td class="aadhar"></td>
                        </tr>
                        <tr>
                            <th>Number</th>
                            <td class="number"></td>
                        </tr>
                        <tr>
                            <th>Mobile</th>
                            <td class="mobile"></td>
                        </tr>
                        <tr>
                            <th>Txnid</th>
                            <td class="txnid"></td>
                        </tr>
                        <tr>
                            <th>Payid</th>
                            <td class="payid"></td>
                        </tr>
                        <tr>
                            <th>Refno</th>
                            <td class="refno"></td>
                        </tr>
                        <tr>
                            <th>Amount</th>
                            <td class="amount"></td>
                        </tr>
                        <tr>
                            <th>Charge</th>
                            <td class="charge"></td>
                        </tr>
                        <tr>
                            <th>Gst</th>
                            <td class="gst"></td>
                        </tr>
                        <tr>
                            <th>Tds</th>
                            <td class="tds"></td>
                        </tr>
                        <tr>
                            <th>Remark</th>
                            <td class="remark"></td>
                        </tr>

                    </tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-raised legitRipple" data-dismiss="modal" aria-hidden="true">Close</button>
            </div>
        </div>
    </div>
</div><!-- /.modal -->

<div id="complaintEditModal" class="modal fade" data-backdrop="false" data-keyboard="false">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Report</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>

            </div>
            <form id="complaintEditForm" action="{{route('complaintstore')}}" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id">
                    {{ csrf_field() }}
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Select Status</option>
                            <option value="pending">Pending</option>
                            <option value="resolved">Resolved</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Remark</label>
                        <textarea name="solution" cols="30" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default btn-raised legitRipple" data-bs-dismiss="modal" aria-hidden="true">Close</button>
                    <button class="btn bg-slate btn-raised legitRipple" type="submit" data-loading-text="<i class='fa fa-spin fa-spinner'></i> Updating">Update</button>
                </div>
            </form>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
@endsection


