@extends('layouts.user.app')
@section('title',ucfirst($page_title))

@section('style')
<style>
    .daterangepicker {
        min-width: auto !important;
    }

    .xttl-chart-container {
        max-height: 250px;
        overflow:hidden;
    }
    
</style>
@endsection

@section('content')
 @if(session('success'))
   
    <script>
        Toastify({
            text: "{{ session('success') }}",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "#007aff",
        }).showToast();
    </script>
@endif
<div class="card" style="background-color: white; padding:12px;  border-radius: 0.375rem; min-height: 100vh;">
<div class="element-wrapper compact pt-4">

    @if(Auth::user()->email_verified_at != null)

    @else
    <div style="position: fixed; top: 20px; right: 20px; max-width: 350px; width: 100%; z-index: 1010; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif; display:block;" id="toast">
    <div style="background-color: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); overflow: hidden; animation: slideIn 0.3s ease-out forwards;">
      <div style="display: flex; align-items: center; padding: 12px 16px; border-bottom: 1px solid #eaeaea;">
        <div style="width: 24px; height: 24px; border-radius: 50%; background-color: #007aff; display: flex; justify-content: center; align-items: center; margin-right: 12px;">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="16" height="16" style="fill: white;">
            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"></path>
          </svg>
        </div>
        <div style="font-weight: 600; font-size: 16px; color: #333333; flex-grow: 1;">Tejopay</div>
        <button style="background: transparent; border: none; cursor: pointer; padding: 4px; line-height: 0;" id="Close">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" style="fill: #666;">
            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path>
          </svg>
        </button>
      </div>
      <div style="padding: 16px; color: #555; font-size: 14px; line-height: 1.5;">
        <div style="display: flex; align-items: flex-start;">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" style="fill: #f0ad4e; margin-right: 10px; margin-top: 2px;">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"></path>
          </svg>
          <div>
            Your email is not verified yet. Please check your inbox and click on the verification link.
            <div style="margin-top: 12px;">
              <a href="javascript:void(0);" id="verifyBtn" onclick="sendEmail()" style="display: inline-block; padding: 8px 16px; background-color: #007aff; color: white; text-decoration: none; border-radius: 4px; font-weight: 500; font-size: 14px;">
    <span id="btnText">Verify Email</span>
    <span id="loader" style="display: none; margin-left: 8px;">🔄</span>
</a>
            </div>
          </div>
        </div>
      </div>
     

    </div>
  </div>

    @endif
    <div class="element-actions">
        <a class="btn btn-secondary btn-sm" href="{{url('/payout/contacts')}}">
            <i class="os-icon os-icon-eye"></i><span>View Contacts</span>
        </a>
        <a class="btn btn-success btn-sm" href="{{url('/payout/bulk')}}">
            <i class="os-icon os-icon-grid-10"></i><span>Bulk Payouts</span>
        </a>
    </div>
    <h6 class="element-header">
        Account Overview
    </h6>
    <div class="element-box-tp">
        <div class="row">
            <div class="col-lg-7 col-xxl-6">
                <!--START - BALANCES-->
                <div class="element-balances" style="padding-left: 0px; justify-content: flex-start;">
                    <div class="balance card" >
                        <div class="balance-title ">
                            Primary Balance
                        </div>
                        <div class="balance-value text-success">
                            <span>
                                @if((Auth::user()->transaction_amount + Auth::user()->locked_amount - $unsettledThresholdAmount) > 0)
                                ₹{{number_format((Auth::user()->transaction_amount+Auth::user()->locked_amount) - $unsettledThresholdAmount,2)}}
                                @else
                                ₹{{number_format(0,2)}}
                                @endif
                            </span>
                        </div>
                        <div class="balance-link">
                            <a class="btn btn-link btn-underlined" href="{{url('user/transactions')}}"><span>View Transactions</span><i class="os-icon os-icon-arrow-right4"></i></a>
                        </div>
                    </div>

                    <div class="balance">
                        <div class="balance-title">
                            Unrealised
                        </div>
                        <div class="balance-value">
                            @if (Auth::user()->transaction_amount >= $unsettledThresholdAmount)
                            &#8377;{{number_format($unsettledThresholdAmount, 2)}}
                            @else
                            @if (Auth::user()->transaction_amount > 0)
                            &#8377;{{number_format(Auth::user()->transaction_amount, 2)}}
                            @else
                            &#8377;0
                            @endif

                            @endif
                        </div>
                        <div class="balance-link">
                            @if(!empty($unsettledSmartCollect))
                            <!--<a class="btn btn-link btn-underlined" href="{{url('collect/payments')}}">
                                <span data-placement="top" data-toggle="tooltip" type="button" data-original-title="Smart Collect">&#8377;{{number_format($unsettledSmartCollect,2)}}</span>
                            </a> -->
                            @endif

                            @if(!empty($unsettledUpiStack))
                            @if(!empty($unsettledSmartCollect))

                            @endif
                            <!-- <a class="btn btn-link btn-underlined ml-0" href="{{url('upi/upicallbacks')}}">
                                <span data-placement="top" data-toggle="tooltip" type="button" data-original-title="UPI Stack">&#8377;{{number_format($unsettledUpiStack,2)}}</span>
                            </a> -->
                            @endif

                            @if(!empty($unsettledVirtualAccount))
                            @if(!empty($unsettledSmartCollect) || !empty($unsettledUpiStack))

                            @endif
                            <!--<a class="btn btn-link btn-underlined ml-0" href="{{url('va/payments')}}">
                                <span data-placement="top" data-toggle="tooltip" type="button" data-original-title="Virtual Account">&#8377;{{number_format($unsettledVirtualAccount,2)}}</span>
                            </a> -->
                            @endif

                            <span data-placement="top" class="text-primary" data-toggle="tooltip" type="button" data-original-title="Limit Amount">Limit : &#8377;{{number_format($unsettledThresholdAmount, 2)}}</span>

                        </div>
                    </div>

                    {{-- <div class="balance">
                        <div class="balance-title">
                            Blocked
                        </div>
                        <div class="balance-value danger">
                            ₹{{number_format(Auth::user()->locked_amount,2)}}
                </div>
                <div class="balance-link">
                    <a class="btn btn-link btn-underlined btn-gold" href="#"><span>Check Queue</span><i class="os-icon os-icon-arrow-right4"></i></a>
                </div>
            </div> --}}

        </div>
        <!--END - BALANCES-->

    </div>
    <div class="col-lg-5 col-xxl-6">
        <!--START - MESSAGE ALERT-->

        <div class="alert alert-warning borderless">
            <h5 class="alert-heading">
                @if(CommonHelper::isKycUpdated(Auth::user()->id))
                Make payouts directly from bank account
                @else
                Update KYC
                @endif
            </h5>
            <p>
                @if(CommonHelper::isKycUpdated(Auth::user()->id))
                You can earn: 15,000 Membership Rewards points for each approved referral – up to 55,000 Membership Rewards points per calendar year.
                @else
                Your KYC is pending . Please update your KYC form.
                @endif

            </p>
            <div class="alert-btn">
                @if(CommonHelper::isKycUpdated(Auth::user()->id))
                <a class="btn btn-white-gold" href="#"><i class="os-icon os-icon-ui-92"></i><span>Connect Bank Account</span></a>
                @else
                <a class="btn btn-white-gold" href="{{url('user/profile#tab_sales')}}"><i class="os-icon os-icon-ui-92"></i><span>Profile Update</span></a>
                @endif
            </div>
        </div>
        <!--END - MESSAGE ALERT-->
    </div>
</div>
</div>
</div>
<div class="row">
    <div class="col-lg-7 col-xxl-6">
        <!--START - CHART-->
        <div class="element-wrapper pb-3">

            <div class="row">
                <div class="col-md-12">

                    <div class="element-box position-relative" style="background-color: ##B0E0E6; ">

                        <div class="xttl-chart-loader" id="primaryFundOverlay">
                            <i class="fas fa-spinner fa-spin"></i>
                        </div>

                        <div class="element-actions">
                            <form class="form-inline justify-content-sm-end">
                                <div id="select-date-range" class="xtl-chart-date-picker">
                                    <i class="fa fa-calendar"></i>&nbsp;
                                    <span>Today</span> <i class="fa fa-caret-down"></i>
                                </div>
                            </form>
                        </div>

                        <h6 class="element-box-header">Primary Balance Flow</h6>

                        <div id="primaryFundChart" class="xttl-chart-container"style="max-height:240px;"></div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="d-flex flex-row justify-content-start">
                                    <span class="ml-2 font-weight-bolder" id="primaryFundTotal"></span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex flex-row justify-content-end">
                                    <span class="mr-2">
                                        <i class="fas fa-square text-success bg-success"></i> Inward
                                    </span>
                                    <span class="mr-2">
                                        <i class="fas fa-square text-danger bg-danger"></i> Outward
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
        <!--END - CHART-->
    </div>

    @if((isset($isInternalTransfer->is_internal_transfer_enable) && $isInternalTransfer->is_internal_transfer_enable == '0' ) || $globalInternalTransfer == '0')
    <div class="col-lg-5 col-xxl-6">
            <div class="cta-w cta-with-media purple" style="height: 90%">
                <div class="cta-content">
                    <div class="highlight-header">
                        UPI
                    </div>
                    <h2 class="cta-header">Don't miss the UPI Game!</h2>
                    <h4 class="cta-header">Generate Static UPI QR Codes using APIs</h4>
                    <a class="store-google-btn" href="#"><img alt="" src="https://sandbox.rafifintech.io/public/img/button-view-docs.png"></a>
                </div>
                <div class="cta-media">
                    <img alt="" src="https://sandbox.rafifintech.io/public/img/side-media.png">
                </div>
            </div>
        </div>
        @else
    <div class="col-lg-5 col-xxl-6">
        <!--START - Money Withdraw Form-->
        <!-- <div class="element-wrapper pb-3">
            <div class="element-box" style="min-height: 363px;">
                <form id="transfer_amount" class="form" method="post" role="transfer-amount" action="{{url('user/accounts/transfer-amount')}}">
                    @csrf
                    <input type="hidden" name="user_id" value="{{encrypt(Auth::user()->id)}}" />
                    <h5 class="element-box-header">
                        Manage Funds
                    </h5>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="lighter" for=""> Amount <span class="required" style="color:red">*</span></label>
                                <input class="form-control mb-2 mr-sm-2 mb-sm-0" id="transfer_amounts" name="transfer_amount" placeholder="Enter Amount..." required type="number">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="lighter " for="">Transfer to <span class="required" style="color:red">*</span></label>
                                <select class="form-control" name="service_id" id="service_id" required>
                                    <option value="">Select Account Number</option>
                                    @foreach($serviceData as $value)
                                    @if(
                                        $value->service_account_number != null &&
                                        (
                                            $value->service_id == PAYOUT_SERVICE_ID ||
                                            $value->service_id == VALIDATE_SERVICE_ID ||
                                            $value->service_id == DMT_SERVICE_ID ||
                                            $value->service_id == PAN_CARD_SERVICE_ID ||
                                            $value->service_id == RECHARGE_SERVICE_ID
                                        )
                                    )
                                    <option value="{{encrypt($value->id)}}">
                                        {{$value->service_account_number}} ({{$value->service_name}})
                                    </option>
                                    @endif
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <div class="form-group">
                                <label class="lighter" for="">Remarks</label>
                                <textarea class="form-control" name="remarks"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="form-buttons-w text-right compact">
                        <button type="submit" data-request="ajax-submit" data-target='[role="transfer-amount"]' disabled='disabled' data-targetform='transfer_amount' id="btnAmountTransfer" class="btn btn-primary">
                            Send
                        </button>
                    </div>
                </form>
            </div>
        </div> -->
        <!--END - Money Withdraw Form-->
    </div>
    @endif
</div>
<!--START - Transactions Table-->
<div class="element-wrapper">
    <div class="element-box">

        <div class="table-responsive">
            <table id="transaction_table" width="100%" class="table table-striped table-lightfont">
                <thead>
                    <tr>
                        <th>#Id</th>
                        <th>Account Number</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Narration</th>
                        <th>Opening Balance</th>
                        <th>Closing Balance</th>
                        <th>Remarks</th>
                        <th>Created At </th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($transaction) > 0)
                    @foreach ($transaction as $transactions)
                    <tr>
                        <td>
                            @if ($transactions->trans_id)
                            {{$transactions->trans_id}}
                            @else
                            {{$transactions->txn_id}}
                            @endif
                        </td>
                        <td>{{$transactions->account_number}}</td>
                        <td>{{$transactions->tr_amount}}</td>
                        <td>{{$transactions->tr_date}}</td>
                        <td>
                            @if($transactions->tr_type == 'dr')
                            {!!CommonHelper::showSpan('dr')!!}
                            @else
                            {!!CommonHelper::showSpan('cr')!!}
                            @endif</td>
                        <td>{{$transactions->tr_narration}}</td>
                        <td>{{$transactions->opening_balance}}</td>
                        <td>{{$transactions->closing_balance}}</td>
                        <td>{{$transactions->remarks}}</td>
                        <td>{{$transactions->created_at}}</td>
                    </tr>
                    @endforeach

                    @if(count($transaction) > 9)
                    <tr>

                        <td colspan="11" style="text-align: center;
    color: white;
    font-size: 15px;
    background-color: #293145;"><a href="/user/transactions" style="color: white;text-decoration: none;">View Details</a></td>

                    </tr>
                    @endif

                    @else
                    <tr>
                        <td colspan="11" style="text-align:center; color:red; font-size:14px">No Transaction Found</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
<!-- Service Active Modal -->
<div aria-hidden="true" class="onboarding-modal modal fade animated" id="kt_modal_new_card" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button" onclick="javascript:window.location.reload()"><span class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-media">
            </div>
            <div class="onboarding-content with-gradient">
                <div class="onboarding-text">
                    <h4 class="text-gray-800 fw-bolder">{{SERVICE_ACCOUNT_ACTIVE_HEADING}}</h4>
                    <div class="fs-6 text-gray-600">
                        <strong>{{SERVICE_ACCOUNT_ACTIVE_DESCRIPTION}}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
<!-- End Active Modal -->
@endsection
@section('styles')
<style>
    @keyframes slideIn {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
    @keyframes slideOut {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}
  </style>
@endsection

@if (!session()->has('subscription_modal_shown'))
    @include('modals.subscription')

    {{-- Set session variable using JavaScript --}}
    @php
        session(['subscription_modal_shown' => true]);
    @endphp
@endif

@section('scripts')
<script>
    // Optional JavaScript to handle close button
    document.querySelector('#Close').addEventListener('click', function() {
      const toast = document.getElementById('toast');
      toast.style.animation = "slideOut 0.3s forwards"; // Starts the animation
    setTimeout(() => toast.remove(), 0); // Removes it after animation ends
    });
  </script>
<!-- <script src="{{asset('js/apexcharts.js')}}"></script> -->
<script type="text/javascript">
    $('#transfer_amounts').blur(function() {
        $('#btnAmountTransfer').attr('disabled', 'disabled');
        var amount = $('#transfer_amounts').val();
        var service_id = $('#service_id').val();
        console.log(amount, service_id, 'transfer_amounts');
        if (amount != '' && parseFloat(amount) > 0 && service_id != '') {
            console.log(amount, service_id, 'transfer_amounts', 'disabled');
            $('#btnAmountTransfer').removeAttr('disabled');
        }
    });
    $('#service_id').change(function() {
        $('#btnAmountTransfer').attr('disabled', 'disabled');
        var amount = $('#transfer_amounts').val();
        var service_id = $('#service_id').val();
        console.log(amount, service_id, 'disabled');
        if (amount != '' && parseFloat(amount) > 0 && service_id != '') {
            console.log(amount, service_id, 'service_id', 'disabled');
            $('#btnAmountTransfer').removeAttr('disabled');
        }
    });

    $('#kt_modal_new_card').on('hidden.bs.modal', function() {
        location.reload();
    });

    var primaryBalannceGraph = `{{url('graphs/primary-fund')}}`;
</script>

<script src="{{asset('common.js?v=1.0.0')}}"></script>
<script src="{{asset('user-js/user-home-dashboard.js?v=1.0.0')}}"></script>

<script>
    function sendEmail() {
        let verifyBtn = document.getElementById("verifyBtn");
        let btnText = document.getElementById("btnText");
        let loader = document.getElementById("loader");

        // Disable button and show loader
        verifyBtn.style.pointerEvents = "none"; // Prevent multiple clicks
        btnText.textContent = "Sending Verification Link";
        loader.style.display = "inline-block";
       

        fetch("{{ route('sendEmail') }}", {
            method: "GET",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Content-Type": "application/json",
            }
        })
        .then(response => response.json())
        .then(data => {
            Toastify({
                text: data.message || "Email sent successfully!",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "#007aff",
            }).showToast();
              toast = document.getElementById('toast');
      toast.style.display = "none";
        })
        .catch(error => {
            Toastify({
                text: "Error sending email",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "red",
            }).showToast();
            console.error("Error:", error);
        })
        .finally(() => {
            // Restore button text and enable it
            btnText.textContent = "Verify Email";
            loader.style.display = "none";
            verifyBtn.style.pointerEvents = "auto"; 
        });
    }
</script>

@endsection