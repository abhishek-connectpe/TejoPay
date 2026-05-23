<?php



$serviceData = \App\Models\UserService::leftJoin('global_services', 'global_services.service_id', 'user_services.service_id')
    ->select('global_services.service_id', 'global_services.service_name', 'user_services.*', 'global_services.url', 'global_services.service_slug')
    ->where('user_services.user_id', Auth::user()->id)
    ->where('user_services.is_active', '1')
    ->get();
$allService = \App\Models\Service::where('is_active', '1')->get();
$segmentUri = \App\Models\Service::select('id')->where('service_slug', Request::segment(3))->first();

$aepsTodayBusiness = DB::table('aeps_transactions')
    ->whereDate('created_at', date('Y-m-d'))
    ->where(['transaction_type' => 'cw', 'user_id' => Auth::user()->id, 'status' => 'success'])
    ->sum('transaction_amount');
$unsettledThresholdAmount = @DB::table('user_config')
    ->select('threshold as amt')
    ->where('user_id', Auth::user()->id)
    ->first()->amt;
?>

<!-- Sidebar with Admin-style Design -->


<!-- Main Content Area Header -->

<div class="content-header " style="height: 70px; position:sticky;">
    <div class="header-left">
        <button class="sidebar-toggle">
            <i class="os-icon os-icon-menu"></i>
        </button>
        <div class="page-title  d-flex justify-content-between align-items-center">


            <div class="page-title  clearfix">
                <div class="balance-dropdown-container pull-right">
                    <div class="dropdown">
                        <button class="btn btn-balance dropdown-toggle" type="button" id="balanceDropdown" data-toggle="dropdown" aria-expanded="false">
                            <i class="os-icon os-icon-wallet-loaded"></i>
                            <span>Balances</span>
                            <!-- <i class="os-icon os-icon-arrow-down2 ml-2"></i> -->
                        </button>
                        <ul class="dropdown-menu balance-dropdown-menu" aria-labelledby="balanceDropdown">
                            <!-- Main Balance -->
                            <li class="balance-header">
                                <div class="main-balance-container">
                                    <div class="main-balance-label">Main Balance</div>
                                    <div class="main-balance-amount">
                                        @if (Auth::user()->transaction_amount + Auth::user()->locked_amount > 0)
                                        ₹{{ number_format(Auth::user()->transaction_amount + Auth::user()->locked_amount, 2) }}
                                        @else
                                        ₹{{ number_format(0, 2) }}
                                        @endif
                                    </div>
                                </div>
                            </li>
                            <li role="separator" class="balance-divider"></li>

                            <!-- Service Balances -->
                            <li class="balance-section-title">Service Balances</li>

                            @foreach ($serviceData as $myservice)
                            @if (in_array($myservice->service_slug, ['payout', 'aeps', 'upi_collect', 'smart_collect', 'va', 'validate', 'recharge', 'dmt']))
                            <li class="balance-item">
                                <div class="balance-item-content">
                                    <div class="balance-service-info">
                                        <div class="balance-service-icon">
                                            <i class="os-icon 
                                            @if ($myservice->service_slug == 'payout') os-icon-repeat 
                                            @elseif ($myservice->service_slug == 'aeps') os-icon-fingerprint
                                            @elseif ($myservice->service_slug == 'upi_collect') os-icon-smartphone
                                            @elseif ($myservice->service_slug == 'smart_collect') os-icon-grid-squares
                                            @elseif ($myservice->service_slug == 'va') os-icon-credit-card
                                            @elseif ($myservice->service_slug == 'validate') os-icon-check-circle
                                            @elseif ($myservice->service_slug == 'recharge') os-icon-phone
                                            @elseif ($myservice->service_slug == 'dmt') os-icon-send
                                            @else os-icon-layers
                                            @endif
                                        "></i>
                                        </div>
                                        <div class="balance-service-name">{{ $myservice->service_name }}</div>
                                    </div>
                                    @if (CommonHelper::isServiceActive(Auth::user()->id, $myservice->service_id))
                                    <div class="balance-service-amount">
                                        @if ($myservice->service_slug == 'upi_collect')
                                        ₹{{ CommonHelper::callBackUPITotalAmount(Auth::user()->id)['amount'] }}
                                        @elseif ($myservice->service_slug == 'va')
                                        ₹{{ CommonHelper::callBackVirtualAccountTotalAmount(Auth::user()->id)['amount'] }}
                                        @elseif ($myservice->service_slug == 'aeps')
                                        ₹{{ $aepsTodayBusiness }}
                                        @else
                                        ₹{{ CommonHelper::getServiceAccount(Auth::user()->id, $myservice->service_id)->transaction_amount }}
                                        @endif
                                    </div>
                                    @else
                                    <div class="balance-service-inactive">
                                        <span class="badge inactive-badge">Not Activated</span>
                                    </div>
                                    @endif
                                </div>
                            </li>
                            @endif
                            @endforeach

                            <li role="separator" class="balance-divider"></li>

                            <!-- Footer -->
                            <li class="balance-footer">
                                <button class="btn btn-add-service" data-target="#onboardingFeaturesModal" data-toggle="modal">
                                    <i class="os-icon os-icon-plus-circle"></i>
                                    <span>Add New Service</span>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
<button type="button" class="btn btn-add-subpaisa btn-balance mx-4"
   data-toggle="modal" data-target="#subpaisaform">
   Add Money
</button>
                        <!--<button type="button" class="btn btn-primary btn-add-subpaisarefundrequest">-->
                        <!-- Refund Request-->
                        <!--</button>-->


    </div>
    <div class="header-right">
        <!-- Search -->
        <div class="search-bar">
            <div class="search-input-wrapper">
                <i class="os-icon os-icon-search"></i>
                <input type="text" placeholder="Search by UTR..." class="form-control">
            </div>
        </div>

        <!-- Notifications -->
        <div class="header-notifications">
            <div class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                    <i class="os-icon os-icon-mail-14"></i>
                    <span class="badge">0</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li class="dropdown-header">Notifications</li>
                    <li class="dropdown-empty">No new notifications</li>
                </ul>
            </div>
        </div>

        <!-- User Profile Dropdown -->
        <div class="profile-dropdown" style="position: relative; display: inline-block; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
            <div class="profile-icon" style="width: 40px; height: 40px; border-radius: 50%; background-color: #f0f2f5; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1); overflow: hidden; border: 2px solid #ffffff;">
                @if (!empty(Auth::user()->avatar))
                <img src="{{ url('uploads/profile/' . Auth::user()->avatar) }}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                @else
                <span style="font-size: 18px; font-weight: 600; color: #5e6278;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                @endif
            </div>

            <div class="profile-menu" style=" top: 48px; width: 200px; background-color: white; border-radius: 2px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);   transform: translateY(10px); transition: all 0.2s ease; padding: 8px 0; overflow: hidden;">
                <a href="{{ url('user/profile') }}" class="profile-menu-item" style="display: flex; align-items: center; padding: 12px 16px; color: #5e6278; text-decoration: none; transition: background-color 0.15s ease; font-size: 14px;">
                    <i class="os-icon os-icon-ui-49" style="margin-right: 12px; font-size: 16px; color: #6993ff;"></i>
                    <span style="font-weight: 500;">My Profile</span>
                </a>
                <a href="{{ route('logout') }}"
       style="display: flex; align-items: center; padding: 12px 16px; color: #5e6278; text-decoration: none; transition: background-color 0.15s ease; font-size: 14px;"
   onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="profile-menu-item logout"><i class="os-icon os-icon-signs-11" style="margin-right: 12px; font-size: 16px; color: #f64e60;"></i>
   Logout
</a>

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
    @csrf
</form>




<a href="" class="profile-menu-item" style="display: flex; align-items: center; padding: 12px 16px; color: #5e6278; text-decoration: none; transition: background-color 0.15s ease; font-size: 14px;">
                    <i class="os-icon os-icon-ui-49" style="margin-right: 12px; font-size: 16px; color: #6993ff;"></i>
                    <span style="font-weight: 500;">Charges</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Add Service Modal -->
<div aria-hidden="true" class="onboarding-modal modal fade animated" id="onboardingFeaturesModal"
    style="z-index: 22222;" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span
                    class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-media"></div>
            <div class="onboarding-content with-gradient">
                <h4 class="onboarding-title">
                    Add Services
                </h4>

                <div class="table-responsive">
                    @if (!CommonHelper::isKycUpdated(Auth::user()->id))
                    <p style="font-size:15px; color:red;">Your KYC is pending. Please update your KYC form. <a
                            href="{{ url('user/profile#tab_sales') }}" onclick="tabMenu('tab_api');"
                            class="mr-2 mb-2 btn btn-link">Click Here </a></p>
                    @endif

                    <table class="table">
                        <tbody>
                            @foreach ($allService as $service)
                            <tr class="img_title">
                                <td>
                                    <img alt="" src="{{ asset('') }}/media/logos/{{ $service->url }}">
                                </td>
                                <td>
                                    <div class="fs-main-info-add">
                                        <div class="fs-name">
                                            {{ $service->service_name }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fs-extra-info-add">

                                        @if (CommonHelper::isServiceActive(Auth::user()->id, $service->service_id))
                                        <strong>
                                            <span class="mr-2 mb-2 p-2 text-light badge bg-success">Activated</span>
                                        </strong>
                                        @else
                                        @if (CommonHelper::serviceStatusCheck(Auth::user()->id, $service->service_id) == 'Pending')
                                        <span class="mr-2 mb-2 p-2 text-light badge bg-info">Pending</span>
                                        @else
                                        @if (CommonHelper::isKycUpdated(Auth::user()->id))
                                        @if ($service->is_activation_allowed == '1')
                                        <span class="mr-2 mb-2 btn btn-primary"
                                            onclick="serviceActivate('{{ $service->service_id }}')">Activate</span>
                                        @else
                                        <span class="mr-2 mb-2 p-2 text-light badge bg-info">Coming Soon</span>
                                        @endif
                                        @else
                                        @endif
                                        @endif
                                        @endif

                                    </div>
                                </td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>




<div aria-hidden="true" class="onboarding-modal modal fade animated" id="subpaisaform"
    style="z-index: 22222;" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content text-center">
            <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span
                    class="close-label"></span><span class="os-icon os-icon-close"></span></button>
            <div class="onboarding-media"></div>
            <!--<div class="onboarding-content with-gradient">-->
            <!--        <h1> Payment  </h1>-->
            <!--         <form class="row g-3" method="POST" action="">-->
            <!--           @csrf-->
            <!--          <div class="col-md-12">-->
            <!--            <label for="inputEmail4" class="form-label">Amount</label>-->
            <!--            <input type="Number" name="amount" class="form-control" id="inputEmail4" required>-->
            <!--          </div>-->
                      
            <!--          <div class="col-12">-->
            <!--            <label for="inputAddress" class="form-label">Address</label>-->
            <!--            <input type="text" class="form-control" name="address" id="inputAddress" placeholder="1234 Main St" required>-->
            <!--          </div>-->
                      
                      
            <!--          <div class="col-12 p-3">-->
            <!--            <button type="submit" class="btn btn-primary">Pay</button>-->
            <!--          </div>-->
            <!--        </form>-->
            <!--</div>-->
            <span style="color:red;">Service is temporarily unavailable. Please contact the administrator.</span>
        </div>
    </div>
</div>

<style>
    /* Reset and Base Styles */
    * {
        box-sizing: border-box;
    }


    /* User Profile Section */
    .sidebar-user-section {
        padding: 20px 15px;
        display: flex;
        align-items: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .user-profile img {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-initial {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #4361ee;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        font-weight: 500;
    }

    .user-info {
        margin-left: 15px;
    }

    .user-name {
        color: #ffffff;
        font-size: 15px;
        font-weight: 500;
        margin-bottom: 3px;
    }

    .user-role {
        font-size: 12px;
    }

    .badge-primary {
        background-color: #4361ee;
    }

    .badge-default {
        background-color: #6c757d;
    }

    /* Main Balance Card */
    .main-balance-card {
        margin: 15px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
    }

    .balance-label {
        display: flex;
        align-items: center;
        margin-bottom: 10px;
        color: #b7c0cd;
        font-size: 14px;
    }

    .balance-label i {
        margin-right: 10px;
        color: #4361ee;
    }

    .balance-amount {
        color: #ffffff;
        font-size: 20px;
        font-weight: 600;
    }

    /* Sidebar Sections */
    .sidebar-section {
        margin-bottom: 10px;
    }

    .section-header {
        padding: 12px 15px;
        display: flex;
        align-items: center;
        cursor: pointer;
        border-left: 3px solid transparent;
        transition: all 0.3s;
    }

    .section-header:hover {
        background: rgba(255, 255, 255, 0.05);
        border-left-color: #4361ee;
    }

    .section-header i {
        margin-right: 10px;
        font-size: 18px;
        color: #8094ae;
    }

    .section-header span {
        flex-grow: 1;
    }

    /* Service Balances Dropdown */
    .service-balances-container {
        padding: 0 15px 15px;
    }

    .service-balance-item {
        padding: 10px;
        background: rgba(255, 255, 255, 0.03);
        margin-bottom: 8px;
        border-radius: 6px;
    }

    .service-name {
        font-size: 13px;
        color: #b7c0cd;
        margin-bottom: 5px;
    }

    .service-balance {
        font-size: 16px;
        font-weight: 500;
        color: white;
    }

    .service-status {
        font-size: 13px;
        color: #8094ae;
    }

    .add-service-container {
        margin-top: 15px;
        text-align: center;
    }

    .btn-add-service {
        width: 100%;
        padding: 10px;
        background: rgba(67, 97, 238, 0.2);
        color: #4361ee;
        border: 1px dashed #4361ee;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .btn-add-service:hover {
        background: rgba(67, 97, 238, 0.3);
    }

    .btn-add-service i {
        margin-right: 8px;
    }

    /* Sidebar Menu */
    .sidebar-menu {
        margin-top: 20px;
    }

    .menu-items {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .menu-item {
        margin-bottom: 2px;
    }

    .menu-item a {
        padding: 12px 15px;
        display: flex;
        align-items: center;
        color: #b7c0cd;
        text-decoration: none;
        border-left: 3px solid transparent;
        transition: all 0.3s;
    }

    .menu-item a:hover {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border-left-color: #4361ee;
    }

    .menu-item.active a {
        background: rgba(67, 97, 238, 0.1);
        color: #4361ee;
        border-left-color: #4361ee;
    }

    .menu-item i {
        margin-right: 10px;
        font-size: 18px;
    }

    /* Content Header */
    .content-header {
        position: fixed;
        top: 0;
        left: 260px;
        right: 0;
        height: 70px;
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        z-index: 1010;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        transition: all 0.3s ease;
    }

    .header-left {
        display: flex;
        align-items: center;
    }

    .sidebar-toggle {
        display: none;
        background: none;
        border: none;
        color: #364a63;
        font-size: 20px;
        margin-right: 15px;
        cursor: pointer;
    }

    .page-title h1 {
        margin: 0;
        font-size: 20px;
        font-weight: 500;
        color: #364a63;
    }

    .header-right {
        display: flex;
        align-items: center;
    }

    /* Search Bar */
    .search-bar {
        margin-right: 20px;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #8094ae;
    }

    .search-input-wrapper input {
        padding-left: 35px;
        width: 250px;
        height: 38px;
        border-radius: 20px;
        border: 1px solid #e5e9f2;
        background: #f8fafd;
    }

    /* Header Notifications */
    .header-notifications {
        margin-right: 20px;
        position: relative;
    }

    .header-notifications a {
        color: #364a63;
        font-size: 20px;
        position: relative;
        display: block;
        padding: 10px;
    }

    .header-notifications .badge {
        position: absolute;
        top: 3px;
        right: 3px;
        background: #e85347;
        color: white;
        font-size: 10px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-dropdown {
        position: relative;
    }

    .profile-dropdown:hover .profile-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    /*.profile-menu-item:hover {*/
    /*    background-color: #f8f9fa !important;*/
    /*    color: #3699ff !important;*/
    /*}*/

    /*.profile-menu-item.logout:hover {*/
    /*    background-color: #fff5f8 !important;*/
    /*    color: #f64e60 !important;*/
    /*}*/

    /* Optional animation for menu appearance */
    /*@keyframes fadeInUp {*/
    /*    from {*/
    /*        opacity: 0;*/
    /*        transform: translateY(10px);*/
    /*    }*/
    /*    to {*/
    /*        opacity: 1;*/
    /*        transform: translateY(0);*/
    /*    }*/
    /*}*/

    .profile-dropdown:hover .profile-menu {
        animation: fadeInUp 0.2s ease-out;
    }

    .profile-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--primary-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
        overflow: hidden;
    }

    .profile-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 100%;
        background: white;
        border-radius: 6px;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        min-width: 180px;
        margin-top: 0.5rem;
        z-index: 1010;
    }

    .profile-menu-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.75rem 1rem;
        color: var(--text-dark);
        text-decoration: none;
        transition: background 0.3s ease;
    }

    .profile-menu-item:hover {
        background: rgba(154, 173, 249, 0.78);
    }

    .profile-menu-item.logout {
        color: #e85347;
    }

    @media (max-width: 768px) {
        .topbar-search {
            display: none;
        }
    }

    /* Modal Styles */
    .onboarding-modal .modal-content {
        border-radius: 10px;
        border: none;
    }

    .onboarding-modal .onboarding-title {
        color: #364a63;
        font-size: 20px;
        font-weight: 500;
        margin-bottom: 20px;
    }

    .onboarding-modal .close {
        position: absolute;
        top: 15px;
        right: 15px;
        color: #8094ae;
        opacity: 0.7;
        transition: all 0.3s;
    }

    .onboarding-modal .close:hover {
        opacity: 1;
    }

    .onboarding-modal .onboarding-content {
        padding: 30px;
    }

    .onboarding-modal .table img {
        max-width: 40px;
        height: auto;
    }

    .onboarding-modal .fs-name {
        font-weight: 500;
        font-size: 15px;
        color: #364a63;
    }

    /* Responsive Styles */
    @media (max-width: 991px) {
        .admin-sidebar {
            transform: translateX(-100%);
        }

        .content-header {
            left: 0;
        }

        .sidebar-toggle {
            display: block;
        }

        .sidebar-close {
            display: block;
        }

        .admin-sidebar.show {
            transform: translateX(0);
        }

        .search-input-wrapper input {
            width: 180px;
        }
    }

    @media (max-width: 767px) {
        .search-bar {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .page-title h1 {
            font-size: 18px;
        }
    }

    /* Balance Dropdown Styles */
    .balance-dropdown-container {
        position: relative;
    }

    .btn-balance {
       background: #871919; /* Bootstrap 5 success green */
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 4px;
    font-weight: 500;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
    }

    .btn-balance:hover,
    .btn-balance:focus,
    .btn-balance:active,
    .btn-balance.active {
        background: #157347;;
        color: #fff;
        /*box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);*/
    }

    .btn-balance .os-icon {
        font-size: 18px;
        margin-right: 8px;
    }

    .btn-balance .os-icon-arrow-down2 {
        margin-left: 5px;
        font-size: 14px;
        transition: transform 0.3s ease;
    }

    .open .btn-balance .os-icon-arrow-down2 {
        transform: rotate(180deg);
    }

    .balance-dropdown-menu {
        min-width: 350px;
        padding: 0;
        border: none;
        border-radius: 3px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        animation: dropdownFade 0.3s ease;
        right: 0;
        left: auto;
    }

    @keyframes dropdownFade {
        from {
            opacity: 0;
            /*transform: translateY(10px);*/
        }

        to {
            opacity: 1;
            /*transform: translateY(0);*/
        }
    }

    .balance-header {
        background: linear-gradient(135deg, #f8f9fa, #edf2f9);
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
    }

    .main-balance-container {
        text-align: center;
    }

    .main-balance-label {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .main-balance-amount {
        font-size: 24px;
        font-weight: 700;
        color: #4361ee;
    }

    .balance-divider {
        height: 1px;
        margin: 0;
        overflow: hidden;
        background-color: #e9ecef;
    }

    .balance-section-title {
        padding: 10px 15px;
        color: #6c757d;
        font-size: 12px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background-color: #f8f9fa;
    }

    .balance-item {
        position: relative;
    }

    .balance-item:hover {
        background-color: #f8f9fa;
    }

    .balance-item-content {
        padding: 12px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .balance-service-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .balance-service-icon {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(67, 97, 238, 0.1);
    }

    .balance-service-icon .os-icon {
        font-size: 18px;
        color: #4361ee;
    }

    .balance-service-name {
        font-weight: 500;
        color: #343a40;
    }

    .balance-service-amount {
        font-weight: 600;
        color: #28a745;
    }

    .balance-service-inactive {
        display: flex;
        align-items: center;
    }

    .inactive-badge {
        background-color: #ebedf2;
        color: #6c757d;
        font-weight: 500;
        font-size: 11px;
        padding: 3px 8px;
        border-radius: 12px;
    }

    .balance-footer {
        padding: 15px 20px;
        background-color: #f8f9fa;
        border-top: 1px solid #e9ecef;
    }

    .btn-add-service {
        width: 100%;
        background-color: #fff;
        color: #4361ee;
        border: 1px dashed #4361ee;
        padding: 8px 15px;
        border-radius: 4px;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-add-service:hover {
        background-color: rgba(67, 97, 238, 0.05);
        color: #3a56d8;
        border-color: #3a56d8;
    }

    .btn-add-service .os-icon {
        font-size: 16px;
    }

    /* Make responsive */
    @media (max-width: 576px) {
        .balance-dropdown-menu {
            min-width: 290px;
            position: fixed !important;
            top: 60px !important;
            right: 10px !important;
            left: auto !important;
        }

        .main-balance-amount {
            font-size: 20px;
        }

        .balance-service-icon {
            width: 30px;
            height: 30px;
        }

        .balance-service-icon .os-icon {
            font-size: 16px;
        }

        .balance-service-name {
            font-size: 13px;
        }
    }
</style>


<script>
     $(document).ready(function () {
        $('#asdfghj').on('click', function () {
            alert("hello");
          $('#subpaisaform').modal('show');
    });
  });
</script>


<!-- No custom JS needed for Bootstrap 5 modal trigger -->

<script>
    $(document).ready(function() {
        // Add animation to dropdown toggle
        $('.dropdown-toggle').on('click', function() {
            $(this).parent().toggleClass('open');
        });

        // Close dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.balance-dropdown-container').length) {
                $('.balance-dropdown-container').removeClass('open');
            }
        });

        // Prevent dropdown from closing when clicking inside
        $('.balance-dropdown-menu').on('click', function(e) {
            e.stopPropagation();
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileIcon = document.querySelector('.profile-icon');
        const profileMenu = document.querySelector('.profile-menu');

        profileIcon.addEventListener('click', function(e) {
            e.stopPropagation();
            profileMenu.style.display = profileMenu.style.display === 'block' ? 'none' : 'block';
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function() {
            profileMenu.style.display = 'none';
        });

        // Prevent dropdown from closing when clicking inside
        profileMenu.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        
        
    });
</script>


