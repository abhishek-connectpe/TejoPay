<div class="sidebar">
    <!-- Logo Section -->
    <div
        style="position:sticky; top:0; left:0;z-index:9994; background:white; display: flex; align-items: center;justify-content:center; max-height:90px; overflow:hidden; padding: 0rem 1rem; background-image: white; mix-blend-mode:dissolve;  box-shadow: 0 2px 4px rgba(37, 25, 25, 0);">
        <!-- <img alt="RafiFintech Logo" src="{{ asset('/media/logos/logo.jpeg') }}"
            style="height: 150px; width: auto; margin-right: 1rem; border-radius: 4px; object-fit: contain;" /> -->
        <h3 style="
    display: inline-block; 
    padding: 15px 25px; 
    margin: 8px; 
    background-color: #ffffff; 
    border-radius: 8px; 
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
    color: #333; 
    font-family: sans-serif;">
            RedWell
        </h3>
    </div>

    <!-- User Profile Section -->


    <!-- Navigation Menu -->
    <nav class="nav-menu">
        <!-- Dashboard Section -->
        <div class="nav-section">
            <div class="nav-item">
                @if(Request::is('/user/payout/*') || Request::is('payout'))
                <a href="{{url('/user/payout')}}" class="nav-link {{ Request::is('payout/*') ? 'live' : '' }}">
                    @elseif(Request::is('/user/aeps/*') || Request::is('aeps'))
                    <a href="{{url('/user/aeps')}}" class="nav-link {{ Request::is('aeps/*') ? 'live' : '' }}">
                        @elseif(Request::is('/user/va/*') || Request::is('va'))
                        <a href="{{url('/user/va')}}" class="nav-link {{ Request::is('va/*') ? 'live' : '' }}">
                            @else
                            <a href="{{ url('/user/dashboard') }}"
                                class="nav-link {{ Request::is('user/dashboard') || Request::is('user/profile') ? 'live' : '' }}">
                                @endif
                                <i class="fas fa-home"></i>
                                <span>Dashboard</span>
                            </a>
            </div>
            @if(CommonHelper::isServiceActive(Auth::user()->id, 'srv_1626344088'))

            <a href="{{url('/user/payout/payment-collection')}}"
                class="nav-link {{ Request::is('/user/payout/payment-collection') ? 'live' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span>Payment Collection</span>
            </a>

            @endif

            <!-- User Section -->
            @if(Request::is('user/*') || Request::is('user'))
            <div class="nav-item">
                <a href="{{url('/user/transactions')}}"
                    class="nav-link {{ Request::is('user/transactions') ? 'live' : '' }}">
                    <i class="fas fa-exchange-alt"></i>
                    <span>Transactions</span>
                </a>
            </div>

            @if(CommonHelper::isAutoSettlementActive(Auth::user()->id, 'auto_settlement'))
            <div class="nav-item">
                <a href="{{url('/user/auto-settlements')}}"
                    class="nav-link {{ Request::is('user/auto-settlements') ? 'live' : '' }}">
                    <i class="fas fa-hands-usd"></i>
                    <span>Auto Settlements</span>
                </a>
            </div>
            @endif

            @if(CommonHelper::isAutoSettlementActive(Auth::user()->id, 'load_money_request'))
            <div class="nav-item">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#payoutSubmenu">
                    <i class="fas fa-wallet"></i>
                    <span>Payout</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu collapse {{ Request::is('user/payout/*') || Request::is('user/payout') ? 'show' : '' }}"
                    id="payoutSubmenu">
                    <a href="{{ url('/user/payout/') }}"
                        class="nav-link {{ Request::is('user/payout') ? 'live' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>

                        <span>Overview</span>
                    </a>
                    <a href="{{ url('/user/payout/contacts') }}"
                        class="nav-link {{ Request::is('user/payout/contacts') ? 'live' : '' }}">
                        <i class="fas fa-address-book"></i>
                        <span>Contact</span>
                    </a>
                    <a href="{{ url('/user/payout/bulk') }}"
                        class="nav-link {{ Request::is('user/payout/bulk') ? 'live' : '' }}">
                        <i class="fas fa-layer-group"></i>
                        <span>Bulk Payout</span>
                    </a>
                    <a href="{{ url('/user/payout/orders') }}"
                        class="nav-link {{ Request::is('user/payout/orders') ? 'live' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        <span>Orders</span>
                    </a>
                </div>
            </div>


            <div class="nav-item">
                <a href="{{url('user/load-money-request')}}"
                    class="nav-link {{ Request::is('user/load-money-request') ? 'live' : '' }}">
                    <i class="fas fa-dollar-sign"></i>
                    <span>Load Money</span>
                </a>
            </div>
            @if(CommonHelper::isAutoSettlementActive(Auth::user()->id, 'paying_money_request'))
            <div class="nav-item">
                <a href="{{url('user/paying-money-request')}}"
                    class="nav-link {{ Request::is('user/paying-money-request') ? 'live' : '' }}">
                    <i class="fas fa-credit-card"></i>
                    <span>Payin</span>
                </a>
            </div>
            @endif

            @if(CommonHelper::isAutoSettlementActive(Auth::user()->id, 'is_bbps_enable'))
            <div class="nav-item">
                <a href="{{url('recharge/dorecharge')}}" class="nav-link {{ Request::is('user/bbps') ? 'live' : '' }}">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Recharge</span>
                </a>
            </div>
            @endif

            <div class="nav-item">
                <a href="{{url('/user/van-callbacks')}}"
                    class="nav-link {{ Request::is('user/van-callbacks') ? 'live' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>VAN Transactions</span>
                </a>
            </div>


            @endif


            <!-- Reports Submenu -->
            <div class="nav-item">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#reportsSubmenu">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu collapse {{ Request::is('user/allreports/*') ? 'show' : '' }}" id="reportsSubmenu">
                    <a href="{{url('user/allreports/excel/download')}}"
                        class="nav-link {{ Request::is('user/allreports/excel/download') ? 'live' : '' }}">
                        <i class="fas fa-download"></i>
                        <span>Download</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Recharge Section -->
            @if(Request::is('recharge/*') || Request::is('recharge'))
            <div class="nav-item">
                <a href="{{url('/recharge/dorecharge')}}"
                    class="nav-link {{ Request::is('recharge/dorecharge') ? 'live' : '' }}">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Recharge</span>
                </a>
            </div>
            @endif
            <div class="nav-item">
                <a href="{{url('/complaint')}}" class="nav-link {{ Request::is('complaint') ? 'live' : '' }}">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Complaint</span>
                </a>
            </div>

            <!-- UPI Section -->
            @if(Request::is('upi/*') || Request::is('upi'))
            <div class="nav-item">
                <a href="{{url('upi/merchants')}}" class="nav-link {{ Request::is('upi/merchants') ? 'live' : '' }}">
                    <i class="fas fa-store"></i>
                    <span>Merchants</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{url('upi/upicallbacks')}}"
                    class="nav-link {{ Request::is('upi/upicallbacks') ? 'live' : '' }}">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Payments</span>
                </a>
            </div>
            @endif

            <!-- Validation Section -->
            @if(Request::is('validation/*') || Request::is('verification'))
            <div class="nav-item">
                <a href="{{url('validation/transactions')}}"
                    class="nav-link {{ Request::is('validation/transactions') ? 'live' : '' }}">
                    <i class="fas fa-check-circle"></i>
                    <span>Validation Suite</span>
                </a>
            </div>
            @endif

            <!-- Virtual Account Section -->
            @if(Request::is('va/*') || Request::is('va'))
            <div class="nav-item">
                <a href="{{url('va/clients')}}" class="nav-link {{ Request::is('va/clients') ? 'live' : '' }}">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{url('va/payments')}}" class="nav-link {{ Request::is('va/payments') ? 'live' : '' }}">
                    <i class="fas fa-money-check-alt"></i>
                    <span>Payments</span>
                </a>
            </div>
            @endif

            <!-- AEPS Section -->
            @if(Request::is('aeps/*') || Request::is('aeps'))
            <div class="nav-item">
                <a href="{{url('aeps/merchants')}}" class="nav-link {{ Request::is('aeps/merchants') ? 'live' : '' }}">
                    <i class="fas fa-store"></i>
                    <span>Merchants</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="#" class="nav-link" data-toggle="collapse" data-target="#aepsSubmenu">
                    <i class="fas fa-fingerprint"></i>
                    <span>AEPS</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu collapse" id="aepsSubmenu">
                    <a href="{{url('aeps/transactions')}}" class="nav-link">
                        <i class="fas fa-exchange-alt"></i>
                        <span>AEPS Transactions</span>
                    </a>
                    <a href="{{url('aeps/settlement')}}" class="nav-link">
                        <i class="fas fa-money-check"></i>
                        <span>AEPS Settlement</span>
                    </a>
                </div>
            </div>
            @endif

            <!-- Payout Section -->



        </div>
    </nav>
</div>

<!-- Sidebar Toggle Button -->
<!--<button class="sidebutton-toggle" aria-label="Toggle Sidebar">-->
<!--    <i class="fas fa-arrow-left"></i>-->
<!--</button>-->

<!-- Mobile Overlay -->
<div class="sidebar-overlay"></div>
<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3b82f6;
        --bg-dark: #1e293b;
        --text-light: #f8fafc;
        --text-dark: #334155;
        --hover-bg: rgba(67, 97, 238, 0.1);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Container and Toggle Functionality */
    .sidebar-container {
        position: relative;
        height: 100vh;
    }

    .sidebar {
        height: 100vh;
        background: #ffffff;
        box-shadow: 0 2px 2px rgba(0, 0, 0, 0.25);
        transition: var(--transition);
        /*overflow-y: auto;*/
        position: sticky;
        top: 0;
        left: 0;
        width: 280px;
        z-index: 1200;
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background-color: var(--text-secondary);
        border-radius: 3px;
    }

    .sidebar.closed {
        transform: translateX(-100%);
        display: none;
    }

    /* Sidebar Toggle Button */

    .sidebutton-toggle {
        display: none;
        position: fixed;
        /* Position relative to the viewport */
        top: 50%;
        /* 50% from the top of the viewport */
        left: 280px;
        /* 50% from the left of the viewport */
        transform: translate(-50%, -50%) !important;
        z-index: 9994;
        /* background: var(--primary-color); */
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        /* box-shadow: 0 2px 10px rgba(67, 97, 238, 0.3); */
        transition: var(--transition);

        /* Ensure the button is vertically centered */
        /* transform: translateY(-50%); */
    }


    .sidebutton-toggle:hover {
        transform: scale(1.1);
        /* background: var(--secondary-color); */
    }

    .sidebutton-toggle:focus {
        /* transform: scale(1.1); */
        outline: none;
        /* background: var(--secondary-color); */
    }

    .sidebutton-toggle i {
        font-size: 1.2rem;
        color: #3f78fb;
        transition: var(--transition);
    }

    .sidebutton-toggle.closed {
        left: 20px;
    }

    /* Mobile Overlay */
    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
        opacity: 0;
        transition: var(--transition);
    }

    .sidebar-overlay.live {
        display: block;
        opacity: 1;
    }

    /* Header Styles */
    .sidebar-header {
        /* background: linear-gradient(135deg, #00294d, #001a33); */
        background: white;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-content: center;
        mix-blend-mode: multiply;

    }

    .sidebar-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at top right, rgba(67, 97, 238, 0.15), transparent);
        pointer-events: none;
    }

    /* Logo Container */
    .logo-container {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .logo-container img {
        max-width: 150px;
        height: 50px;
        object-fit: contain;
        transition: all 0.3s ease;
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
    }

    .logo-container img:hover {
        transform: translateY(-2px);
        filter: drop-shadow(0 6px 8px rgba(0, 0, 0, 0.2));
    }

    /* User Profile Section */
    .user-profiles {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: all 0.3s ease;
    }

    .user-profiles:hover {
        background: rgba(255, 255, 255, 0.05);
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #4361ee, #3b82f6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.1rem;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .user-avatar::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
        transform: translateX(-100%);
        transition: transform 0.6s ease;
    }

    .user-avatar:hover::after {
        transform: translateX(100%);
    }

    .user-avatar:hover {
        transform: translateY(-2px) rotate(5deg);
        box-shadow: 0 6px 16px rgba(67, 97, 238, 0.4);
    }

    .user-info {
        flex: 1;
    }

    .user-name {
        font-weight: 600;
        color: white;
        margin: 0 0 0.25rem 0;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .user-name::after {
        content: '';
        display: inline-block;
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2);
    }

    .user-role {
        color: #94a3b8;
        font-size: 0.85rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        opacity: 0.9;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 500;
        letter-spacing: 0.5px;
        margin-left: auto;
    }

    /* Navigation Menu */
    .nav-menu {
        padding: 1.25rem 1rem;
        background: linear-gradient(to bottom, rgba(255, 255, 255, 0.05), transparent);
    }

    .nav-item {
        margin-bottom: 0.75rem;
        position: relative;
        animation: slideIn 0.5s ease-out forwards;
        animation-delay: calc(var(--item-index) * 0.1s);
        opacity: 0;
    }

    .nav-link {
        color: var(--text-dark);
        text-decoration: none;
        display: flex;
        align-items: center;
        padding: 0.875rem 1rem;
        border-radius: 12px;
        transition: var(--transition);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        font-weight: 500;
    }

    .nav-link:hover {
        background: rgba(255, 255, 255, 0.95);
        transform: translateX(4px);
        box-shadow: 0 4px 8px rgba(67, 97, 238, 0.1);
    }

    .nav-link i {
        width: 24px;
        margin-right: 1rem;
        transition: var(--transition);
        color: #871919;
        font-size: 1.1rem;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    .nav-item.nav-link.live {
        background: #871919 !important;
        color: white;
        box-shadow: #871919 !important;
    }

    .nav-link.live {
        background: #871919 !important;
        color: white !important;
        box-shadow: #871919 !important;
    }

    .nav-link.live i {
        color: white;
    }

    /* Submenu Styles */
    .submenu {
        padding-left: 1.5rem;
        max-height: 0;
        overflow: hidden;
        transition: var(--transition);
        opacity: 0;
        transform: translateY(-10px);
        visibility: hidden;
    }

    .submenu.show {
        max-height: 100% !important;
        opacity: 1;
        transform: translateY(0);
        margin-top: 0.75rem;
        visibility: visible;
    }

    .submenu .nav-link {
        padding: 0.75rem 1rem;
        font-size: 0.9rem;
        background: rgba(255, 255, 255, 0.6);
        border-left: 2px solid transparent;
        margin-bottom: 0.5rem;
    }

    .submenu .nav-link:hover {
        border-left-color: var(--primary-color);
        background: rgba(255, 255, 255, 0.9);
    }

    .chevron-icon {
        margin-left: auto;
        transition: var(--transition);
        opacity: 0.6;
    }

    .nav-link[aria-expanded="true"] .chevron-icon {
        transform: rotate(180deg);
        opacity: 1;
    }

    /* Navigation Sections */
    .nav-section {
        position: relative;
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }

    .nav-section:not(:last-child)::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1rem;
        right: 1rem;
        height: 1px;
        background: linear-gradient(to right, transparent, rgba(67, 97, 238, 0.1), transparent);
    }

    /* Animations */
    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .sidebar {
            width: 100%;
            max-width: 300px;
            position: fixed;
            z-index: 9993;
        }

        .sidebutton-toggle {
            /* display: block; */
            top: 50%;
            left: 280px;
            /* transform:  */
        }

        .nav-menu {
            padding: 1rem 0.75rem;
        }

        .nav-link {
            padding: 1rem;
            min-height: 3.5rem;
        }

        .submenu {
            padding-left: 1rem;
        }

        .sidebar.closed+.sidebutton-toggle {
            left: 10px;
        }
    }

    @media (max-width: 480px) {
        .sidebar {
            max-width: 280px;
        }

        .user-profiles {
            padding: 1rem;
        }

        .nav-menu {
            padding: 0.75rem;
        }
    }
</style>