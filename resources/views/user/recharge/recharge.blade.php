@extends('layouts.user.app')
@section('title','Recharge')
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

    .row {
        margin-bottom: 16px;
    }

    .content-box {
        padding: 10px !important;
    }

    .element-box {
        padding: 1.5rem 1rem !important;
    }
</style>
<div class="content-w">
    <div class="content-box">
        <div class="row">
            <div class="col-sm-5">
                <div class="element-wrapper">
                    <div class="element-box">
                        <h5 class="form-header">
                            {{$page_title}}
                        </h5>

                        <form id="rechargeForm" action="{{route('rechargepay')}}" method="post" role="recharge-form">
                            {{ csrf_field() }}
                            <input type="hidden" name="type" value="{{$type}}">
                            <!--<input type="hidden" name="circle" value="">-->
                            <!--<input type="hidden" name="providername" value="">-->
                            <div class="panel-body">
                                <div class="form-group">
                                    <label>{{ucfirst($type)}} Number</label>
                                    <input type="text" name="number" class="form-control"
                                        placeholder="Enter {{$type}} number"  required="">
                                    <!--onchange="getoperator()"-->
                                </div>
                                <div class="form-group">
                                    <label>Mobile Operator</label>
                                    <select name="providername" class="form-control select" required="">
                                        <option value="">Select Operator</option>
                                        @foreach ($providers as $provider)
                                        <option value="{{$provider->id}}">{{$provider->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>State</label>
                                    <select name="circle" class="form-control select" required>
                                        <option value="">Select State</option>
                                        @foreach ($states as $state)
                                            <option value="{{$state->id}}">{{$state->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if($type == "dth")
                                <div class="dthinfo" style="display:none">
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Name</th>
                                            <td class="name"></td>
                                        </tr>
                                        <tr>
                                            <th>Plan Name</th>
                                            <td class="planname"></td>
                                        </tr>
                                        <tr>
                                            <th>Balance</th>
                                            <td class="balance"></td>
                                        </tr>
                                        <tr>
                                            <th>Monthly Plan</th>
                                            <td class="mplan"></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td class="status"></td>
                                        </tr>
                                        <tr>
                                            <th>Recharge Date</th>
                                            <td class="date"></td>
                                        </tr>
                                    </table>
                                </div>
                                @endif

                                <div class="form-group">
                                    <label>Recharge Amount</label>
                                    <input type="text" name="amount" class="form-control" placeholder="Enter amount"
                                        required="">
                                    <label class="btn btn-primary planlable btn-raised"
                                        onclick="getplan()">PLAN</label>
                                </div>
                                <div class="form-group">
                                    <label>T-Pin</label>
                                    <input type="password" name="pin" class="form-control"
                                        placeholder="Enter transaction pin" required="">
                                    <a href="{{url('profile/view?tab=pinChange')}}" target="_blank"
                                        class="text-primary pull-right">Generate Or Forgot Pin??</a>
                                </div>
                            </div>
                            <div class="panel-footer text-center">
                                <button type="submit" class="btn btn-primary" data-request="ajax-submit" data-target="[role='recharge-form']"
                                    data-loading-text="<b><i class='fa fa-spin fa-spinner'></i></b> Paying"><b><i
                                            class=" icon-paperplane"></i></b> Pay Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div><!--------------------
                START - Color Scheme Toggler
                -------------------->
    </div>
</div>
    <!-- Modal -->
    <div id="marchentonboard" class="modal fade" role="dialog" data-backdrop="false" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
        <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Merchant Onboarding</h5>
                  
                </div>
                <form action="{{route('outletonboarding')}}" method="post" id="marchentonboardForm" role='outlet-onboarding'>
                    <div class="modal-body">
                        <input type="hidden" name="type" value="outletregister">
                        <input type="hidden" name="hash" >
                        <input type="hidden" name="otpReferenceID" >
                        
                        {{ csrf_field() }}
                        <div class="row">
                          
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="phone">Mobile</label>
                                    <input type="text" class="form-control" name="mobile" value="{{\Auth::user()->mobile}}" placeholder="Enter Your Mobile Number">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Pan No.</label>
                                    <input type="text" class="form-control" name="pan"  value="{{!empty($outlet->pan)?$outlet->pan:''}}" required="" placeholder="Enter Pan Number" minlength="6">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Email</label>
                                    <input type="email" class="form-control" name="email"  value="{{\Auth::user()->email}}" required="" placeholder="Enter Your Email">
                                </div>
                              
                            </div>
                             <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Adhar</label>
                                    <input type="number" class="form-control" name="adhar"  value="{{!empty($outlet->aadhar)?$outlet->aadhar:''}}" required="" placeholder="Enter Your Adhar no">
                                </div>
                            </div>
                          <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Company Name</label>
                                    <input type="text" class="form-control" name="company" required="" placeholder="Enter Your Shop name">
                                </div>
                            </div> 
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="phone">Bank Account No.</label>

                                    <input type="text" class="form-control" name="bankAccountNumber" required=""
                                        placeholder="Enter Bank Account No.">

                                </div>

                            </div>
                            
                            <div class="col-md-6">

                                <div class="form-group">

                                    <label for="phone">Bank IFSC</label>

                                    <input type="text" class="form-control" name="bankIfsc" required=""
                                        placeholder="Enter Your Bank IFSC">

                                </div>

                            </div>
                           <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Otp</label>
                                    <input type="text" class="form-control" name="otp" required="" placeholder="Enter otp">
                                </div>
                                 
                            </div>   
                               <div class="col-md-6">
                                    <div class="form-group">
                                 <button id='optsend' type="button" class="btn btn-info btn-sm pull-left" onclick="USERSYSTEM.GETOTP()">Get Otp</button>
                                </div>
                                 </div> 
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary btn-sm " data-request="ajax-submit" data-target="[role='outlet-onboarding']" data-loading-text="<i class='fa fa-spin fa-spinner'></i> Wait">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="planModal" class="modal fade right" data-backdrop="false" data-keyboard="false">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-slate">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h6 class="modal-title">Recharge Plans</h6>
            </div>
            <div class="modal-body p-0 planData">
            </div>
       
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
@endsection

@section('scripts')
<script src="{{url('public/js//dataTables.buttons.min.js')}}"></script>
<script src="{{url('public/js/pdfmake.min.js')}}"></script>
<script src="{{url('public/js/jszip.min.js')}}"></script>
<script src="{{url('public/js/vfs_fonts.js')}}"></script>
<script src="{{url('public/js/buttons.html5.min.js')}}"></script>
<script src="{{url('public/js/buttons.print.min.js')}}"></script>
<script src="{{url('public/js/handlebars.js')}}"></script>
<script src="{{url('public/js/jquery.validate.min.js')}}"></script>
<script id="details-template" type="text/x-handlebars-template">

</script>
<script>
$(document).ready(function () {
            @if(empty($outlet))
            
               $('#marchentonboard').modal('show');
            
            @endif
});
function setAmount(amount) {
        $("[name='amount']").val(amount);
        $('#planModal').modal('hide');
        $('#mplanModal').modal('hide');
    }
    function getplan() {
        
        @if($type == "mobile")
        var circle = $('[name="circle"]').val();
        var providername = $('[name="providername"]').val();
        if(circle != '' && providername != ''){
            $.ajax({
                url: '{{route("getplan")}}',
                type: 'post',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data : {"providername" : providername, 'circle' : circle},
                beforeSend : function(){
                    Swal.fire({
                        title: 'Wait!',
                        text: 'Please wait, we are fetching commission details',
                        didOpen: () => {
                            swal.showLoading()
                        },
                        allowOutsideClick: () => !swal.isLoading()
                    });
                },
                success:function(data){
                    
                swal.close();
                //console.log(data.data.plans);
                if(data.status == "success"){
                    var head = `<ul class="nav nav-tabs nav-tabs-bottom no-margin">`;
                    var tabdata = ``;
                    
                    var count = 0;
                    if(data.data.desc != 'Plan Not Available')
                    {
                    $.each(data.data, function(index, val) {
                        count = count+1;
                        if(count == "1"){
                            var active = "active";
                        }else{
                            var active = "";
                        }
                        
                        head += ``;
                        var plandata = ``;
                        $.each(val, function(index, value) {
                             @if($type == "mobile")
                                plandata += `<tr><td><button class="btn btn-xs btn-primary" onclick="setAmount('`+value.planAmount+`')" style="width: 70px;padding:2px 0px;font-size: 15px;"><i class="fa fa-inr"></i> `+value.planAmount+`</button></td><td>`+value.planValidity+`</td><td>`+value.planDescription+`</td>
                                    </tr>`;
                            @else
                                var planAmount = '';
                                var planValidity = '';
                                $.each(value.rs, function( planValidity, planAmount) {
                                    planAmount = planAmount;
                                    planValidity = planValidity;
                                });
                                
                                plandata += `<tr><td><button class="btn btn-xs btn-primary" onclick="setAmount('`+rss+`')" style="width: 70px;padding:2px 0px;font-size: 15px;"><i class="fa fa-inr"></i> `+planAmount+`</button></td><td>`+planValidity+`</td><td>`+value.planDescription+`</td>
                                    </tr>`;
                            @endif
                        });

                        tabdata += `<div class="tab-pane `+active+`" id="`+count+`-tab">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="150px">Amount</th>
                                        <th width="150px">Validity</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    `+plandata+`
                                </tbody>
                            </table>
                        </div>`;
                    });
                    }else
                    {
                       tabdata += `<h3 class='text-center'> Plan Not Available </h3>`;
                    }
                    head += '</ul>';

                    var htmldata = `<div class="tabbable">
                        <div class="panel panel-default">
                            <div class="panel-heading p-0">
                                `+head+`
                            </div>

                            <div class="tab-content">
                                `+tabdata+`
                            </div>
                        </div>
                    </div>`;

                    
                    $('.planData').html(htmldata);
                    $('#planModal').modal();
                }else{
                    notify('warning','Recharge',data.message);
                }
                }
            })
            ;
        }else{
            notify('warning','Recharge','Mobile number and operator field required');
        }
        @endif
    }
</script>
<script type="text/javascript">
        var USERSYSTEM, STOCK = {},
            DT = !1,
            DMTURL = "{{ route('outletonboarding') }}";

        var ROOT = "{{ url('') }}",
            SYSTEM;



        $(document).ready(function() {

            $("#marchentonboardForm").validate({

                rules: {

                    pan: {

                        required: true,

                    },

                    mobile: {

                        required: true,

                    }

                },

                messages: {

                    name: {

                        required: "Please enter value",

                    },

                    value: {

                        required: "Please enter value",

                    }

                },

                errorElement: "p",

                errorPlacement: function(error, element) {

                    if (element.prop("tagName").toLowerCase() === "select") {

                        error.insertAfter(element.closest(".form-group").find(".select2"));

                    } else {

                        error.insertAfter(element);

                    }

                },

                submitHandler: function() {

                    var form = $('#marchentonboardForm');



                    form.ajaxSubmit({

                        dataType: 'json',

                        beforeSubmit: function() {

                            form.find('button[type="submit"]').button('loading');

                        },

                        success: function(data) {

                            if (data.status == "TXN") {



                                form.find('button[type="submit"]').button('reset');

                                SYSTEM.NOTIFY('success', 'Success',
                                    'Customer registration successfully completed');

                            } else {

                                notify(data.status, 'warning');

                            }

                        },

                        error: function(errors) {

                            showError(errors, form);

                        }

                    });

                }

            });



            $.fn.extend({

                myalert: function(value, type, time = 5000)

                {

                    var tag = $(this);

                    tag.find('.myalert').remove();

                    tag.append('<p id="" class="myalert text-' + type + '">' + value + '</p>');

                    tag.find('input').focus();

                    tag.find('select').focus();

                    setTimeout(function() {

                        tag.find('.myalert').remove();

                    }, time);

                    tag.find('input').change(function() {

                        if (tag.find('input').val() != '') {

                            tag.find('.myalert').remove();

                        }

                    });

                    tag.find('select').change(function() {

                        if (tag.find('select').val() != '') {

                            tag.find('.myalert').remove();

                        }

                    });

                },



                button: function(type)

                {

                    var button = $(this);

                    if (type == "loading") {

                        button.attr('disabled', '');

                        button.attr('text', button.html());

                        button.html(`<span class="spinner-border spinner-border-sm" role="status"></span>

                            <span class="load-text">Processing...</span>`);

                    } else {

                        button.html(button.attr('text'));

                        button.removeAttr('disabled');

                    }

                },



                mynotify: function(value, type, time = 5000)

                {

                    var tag = $(this);

                    tag.find('.mynotify').remove();

                    tag.prepend(`<div class="mynotify alert alert-` + type + ` alert-dismissable">

                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>

                        ` + value + `

                    </div>`);

                    setTimeout(function() {

                        tag.find('.mynotify').remove();

                    }, time);

                }

            });



            SYSTEM = {

                NOTIFY: function(type, title, message) {

                     Swal.fire({

                        toast: true,

                        position: 'top-end',

                        showConfirmButton: false,

                        timer: 5000,

                        type: type,

                        title: title,

                        text: message

                    });

                },



                VALIDATE: function(type, value) {

                    switch (type) {

                        case 'empty':

                            if (value.val() == '') {

                                value.closest('.form-group').myalert('Enter Value', 'danger');

                                return false;

                            } else {

                                return true;

                            }

                            break;



                        case 'numeric':

                            if (value.val().match(/[^0-9]/g)) {

                                value.closest('.form-group').myalert('Value should be numeric', 'danger');

                                return false;

                            } else {

                                return true;

                            }

                            break;

                    }

                },



                FORMSUBMIT: function(form, callback) {

                    form.ajaxSubmit({

                        dataType: 'json',

                        headers: {

                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                        },

                        beforeSubmit: function() {

                            form.find('button[type="submit"]').button('loading');

                        },

                        complete: function() {

                            form.find('button[type="submit"]').button('reset');

                        },

                        success: function(data) {

                            callback(data);

                        },

                        error: function(errors) {

                            callback(errors);

                        }

                    });

                },



                AJAX: function(url, data, callback) {

                    $.ajax({

                        url: url,

                        type: 'post',

                        headers: {

                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

                        },

                        dataType: 'json',

                        data: data,

                        beforeSend: function() {

                             Swal.fire({

                                title: 'Wait!',

                                text: 'Please wait, we are working on your request',

                                didOpen: () => {

                                    swal.showLoading()

                                }

                            });

                        },

                        success: function(data) {

                            swal.close();

                            callback(data);

                        },

                        error: function(errors) {

                            swal.close();

                            callback(errors);

                        }

                    });

                },



                SHOWERROR: function(errors, form, type = "inline") {

                    if (type == "inline") {

                        if (errors.statusText) {

                            if (errors.status == 422) {

                                form.find('p.error').remove();

                                $.each(errors.responseJSON, function(index, value) {

                                    form.find('[name="' + index + '"]').closest('div.form-group')
                                        .myalert(value, 'danger');

                                });

                            } else if (errors.status == 400) {

                                form.mynotify(errors.responseJSON.message, 'danger');

                            } else {

                                form.mynotify(errors.statusText, 'danger');

                            }

                        } else {
                            //console.log(errors.data);
                            $.each(errors.data, function(index, value) {

                                    form.find('[name="' + index + '"]').closest('div.form-group')
                                        .myalert(value, 'danger');

                                });
                            form.mynotify(errors.message, 'danger');

                        }

                    } else {

                        if (errors.statusText) {

                            if (errors.status == 400) {

                                SYSTEM.NOTIFY('error', 'Oops', errors.responseJSON.message);

                            } else {

                                SYSTEM.NOTIFY('error', 'Oops', errors.statusText);

                            }

                        } else {

                            SYSTEM.NOTIFY('error', 'Oops', errors.message);

                        }

                    }

                },

            };



            USERSYSTEM = {

                DEFAULT: function() {

                    //USERSYSTEM.SEARCHFORM();

                    USERSYSTEM.OTPVERIFY();

                    $('#print').click(function() {

                        $('#receptTable').print();

                    });



                    $('#serachForm').find('[name="mobile"]').on('keyup', function() {

                        if ($(this).val().length == 10) {

                            $('form#serachForm').submit();

                        }

                    });



                    $('a.resendOtp').click(function() {

                        var rid = $(this).closest('form').find('input[name="mobile"]').val();

                        var bid = $(this).closest('form').find('input[name="bid"]').val();

                        USERSYSTEM.BENEDELETE(rid, bid, 'yes');

                    });



                    $('#bank').on('change', function(e) {

                        $('input[name="beneifsc"]').val($(this).find('option:selected').attr(
                            'ifsc')).trigger('blur');

                    });

                },

                OTPVERIFY: function() {

                    $('#otpForm').submit(function() {

                        var otp = $(this).find("[name='otp']").val();



                        if (otp == "")

                        {

                            $("[name='otp']").closest('.form-group').myalert('Enter otp', 'danger');

                        } else

                        {

                            SYSTEM.FORMSUBMIT($('#otpForm'), function(data) {

                                if (!data.statusText) {

                                    if (data.status == "TXN") {

                                        $('#otpModal').modal('hide');

                                        $('#otpForm')[0].reset();

                                        SYSTEM.NOTIFY('success', 'Success',
                                            'Beneficiary successfully deleted');

                                        $('#serachForm').submit();

                                    } else {

                                        SYSTEM.SHOWERROR(data, $('#otpForm'));

                                    }

                                } else {

                                    SYSTEM.SHOWERROR(data, $('#otpForm'));

                                }

                            });

                        }



                        return false;

                    });

                },




                GETOTP: function() {

                    var mobile = $('#marchentonboardForm').find("[name='mobile']").val();

                    var mobile = $('#marchentonboardForm').find("[name='mobile']").val();

                    var email = $('#marchentonboardForm').find("[name='email']").val();

                    var pan = $('#marchentonboardForm').find("[name='pan']").val();

                    var adhar = $('#marchentonboardForm').find("[name='adhar']").val();
                     var company = $('#marchentonboardForm').find("[name='company']").val();
                    
                    var bankAccountNumber = $('#marchentonboardForm').find("[name='bankAccountNumber']").val();
                    
                    var bankIfsc = $('#marchentonboardForm').find("[name='bankIfsc']").val();


                    if (mobile != '') {

                        var inputdata = {
                            'mobile': mobile,
                            'email': email,
                            "pan": pan,
                            "adhar": adhar,
                            "bankAccountNumber": bankAccountNumber,
                            "bankIfsc": bankIfsc,
                            'company': company,
                            "type": "outletotp",
                        };

                        SYSTEM.AJAX("{{ route('outletonboarding') }}", inputdata, function(data) {

                            if (!data.statusText) {

                                if (data.status == "TXN") {

                                    $('#marchentonboardForm').find('[name="hash"]').val(data.hash);

                                    $('#marchentonboardForm').find('[name="otpReferenceID"]').val(
                                        data.otpReferenceID);

                                    $("#optsend").css("display", "none");

                                    SYSTEM.NOTIFY('success', 'Success', 'OTP Send successfully');

                                } else {

                                    SYSTEM.SHOWERROR(data, $('#marchentonboardForm'));

                                }

                            } else {

                                SYSTEM.SHOWERROR(data, $('#marchentonboardForm'));

                            }

                        });

                    }

                },



                SENDMONEY: function(mobile, name, benebank, beneaccount, beneifsc, benename, beneid) {



                    $('#transferForm').find('.benename').text(benename);

                    $('#transferForm').find('.beneaccount').text("AC - " + beneaccount);

                    $('#transferForm').find('.benebank').text(benebank);

                    $('#transferForm').find('.beneifsc').text("Ifsc - " + beneifsc);



                    $('#transferForm').find('input[name="beneid"]').val(beneid);

                    $('#transferForm').find('input[name="mobile"]').val(mobile);

                    $('#transferForm').find('input[name="beneaccount"]').val(beneaccount);

                    $('#transferForm').find('input[name="benename"]').val(benename);

                    $('#transferForm').find('input[name="beneifsc"]').val(beneifsc);

                    $('#transferForm').find('input[name="benebank"]').val(benebank);

                    $('#transferForm').find('input[name="name"]').val(name);



                    $('#transferForm').find('.benename').text(benename);

                    $('#transferForm').find('.beneaccount').text(beneaccount);

                    $('#transferForm').find('.beneifsc').text(beneifsc);

                    $('#transferForm').find('.benebank').text(benebank);



                    $('#transferModal').modal();

                }

            }



            USERSYSTEM.DEFAULT();

        });
    </script>
@endsection