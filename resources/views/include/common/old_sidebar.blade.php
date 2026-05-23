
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
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: var(--transition);
        overflow-y: auto;
        position: sticky;
        top: 0;
        left: 0;
        width: 280px;
        z-index: 1000;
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
        color: var(--primary-color);
        font-size: 1.1rem;
    }

    .nav-link:hover i {
        transform: scale(1.1);
    }

    .nav-item.nav-link.live {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
    }

    .nav-link.live {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2) !important;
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
    }

    .submenu.show {
        max-height: 500px;
        opacity: 1;
        transform: translateY(0);
        margin-top: 0.75rem;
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
<style>
    .sidebutton-toggle {
        display: none; /* Hide the button by default */
    }

    /* Show the button on mobile and tablet screens */
    @media (max-width: 1024px) { /* Adjust max-width as needed for tablets */
        .sidebutton-toggle {
            display: inline-block; /* Make the button visible */
        }
    }
</style>

<button class="sidebutton-toggle" aria-label="Toggle Sidebar">
    <i class="fas fa-arrow-left"></i>
</button>


<div class="sidebar">
    <div
        style="position:sticky; top:0; left:0;z-index:9994; background:white; display: flex; align-items: center;justify-content:center; max-height:90px; overflow:hidden; padding: 0rem 1rem; background-image: white; mix-blend-mode:dissolve; border-bottom: 2px dashed #4180ff; box-shadow: 0 2px 4px rgba(37, 25, 25, 0);">
        <img alt="RafiFintech Logo" src="{{ asset('/media/logos/logo.jpeg') }}"
            style="height: 120px; width: auto; margin-right: 1rem; border-radius: 4px; object-fit: contain;" />

    </div>

    <nav class=" nav-menu">
        <div class="nav-section">
            <div class="nav-item">
                <a href="{{ url('/admin/dashboard') }}"
                    class="nav-link {{ Request::url() === url('/admin/dashboard') ? 'live' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            @if (Auth::user()->hasRole('accountant') ||
                    Auth::user()->hasRole('super-admin') ||
                    Auth::user()->hasRole('finance') ||
                    Auth::user()->hasRole('log'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ Request::is('admin/reports*') ? '' : 'collapsed' }}{{ strpos(Request::fullUrl(), 'admin/reports') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#reportsSubmenu"
                        aria-expanded="{{ Request::is('admin/reports*') ? 'true' : 'false' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ Request::is('admin/reports*') ? 'show' : 'collapse' }}" id="reportsSubmenu">
                        @if (Auth::user()->hasRole('accountant') || Auth::user()->hasRole('super-admin'))
                            <a href="{{ url('admin/allreports') }}"
                                class="nav-link {{ Request::is('admin/allreports') ? 'live' : '' }}">
                                <i class="fas fa-file-alt"></i>
                                <span>All Reports</span>
                            </a>
                            <a href="{{ url('admin/reports/payout') }}"
                                class="nav-link {{ Request::is('admin/reports/payout') ? 'live' : '' }}">
                                <i class="fas fa-money-check-alt"></i>
                                <span>Payout</span>
                            </a>
                            <a href="{{ url('admin/reports/aeps') }}"
                                class="nav-link {{ Request::is('admin/reports/aeps') ? 'live' : '' }}">
                                <i class="fas fa-fingerprint"></i>
                                <span>AEPS</span>
                            </a>
                            <a href="{{ url('admin/reports/upi') }}"
                                class="nav-link {{ Request::is('admin/reports/upi') ? 'live' : '' }}">
                                <i class="fas fa-qrcode"></i>
                                <span>UPI</span>
                            </a>
                            <a href="{{ url('admin/reports/van') }}"
                                class="nav-link {{ Request::is('admin/reports/van') ? 'live' : '' }}">
                                <i class="fas fa-sitemap"></i>
                                <span>VAN</span>
                            </a>
                            <a href="{{ url('admin/reports/recharge') }}"
                                class="nav-link {{ Request::is('admin/reports/recharge') ? 'live' : '' }}">
                                <i class="fas fa-bolt"></i>
                                <span>Recharge</span>
                            </a>
                            <a href="{{ url('admin/reports/panCard') }}"
                                class="nav-link {{ Request::is('admin/reports/panCard') ? 'live' : '' }}">
                                <i class="fas fa-id-card"></i>
                                <span>PAN Card</span>
                            </a>
                            <a href="{{ url('admin/reports/validation') }}"
                                class="nav-link {{ Request::is('admin/reports/validation') ? 'live' : '' }}">
                                <i class="fas fa-check-circle"></i>
                                <span>Validation</span>
                            </a>
                            <a href="{{ url('admin/reports/dmt') }}"
                                class="nav-link {{ Request::is('admin/reports/dmt') ? 'live' : '' }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>DMT</span>
                            </a>
                        @endif
                        @if (Auth::user()->hasRole('accountant') || Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('finance'))
                            <a href="{{ url('admin/allreports/excel/download') }}"
                                class="nav-link {{ Request::is('admin/allreports/excel/download') ? 'live' : '' }}">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif


            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support') || Auth::user()->hasRole('accountant'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ Request::is('admin/contacts') || Request::is('admin/orders') || Request::is('admin/bulk') || Request::is('admin/switching') ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#payoutSubmenu"
                        aria-expanded="{{ Request::is('admin/contacts') || Request::is('admin/orders') || Request::is('admin/bulk') || Request::is('admin/switching') ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <span>Payout</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ Request::is('admin/contacts') || Request::is('admin/orders') || Request::is('admin/bulk') || Request::is('admin/switching') ? 'show' : 'collapse' }}"
                        id="payoutSubmenu">
                        <a href="{{ url('admin/contacts') }}"
                            class="nav-link {{ Request::is('admin/contacts') ? 'live' : '' }}">
                            <i class="fas fa-address-book"></i>
                            <span>Contacts</span>
                        </a>
                        <a href="{{ url('admin/orders') }}"
                            class="nav-link {{ Request::is('admin/orders') ? 'live' : '' }}">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Orders</span>
                        </a>
                        @if (Auth::user()->hasRole('super-admin'))
                            <a href="{{ url('admin/bulk') }}"
                                class="nav-link {{ Request::is('admin/bulk') ? 'live' : '' }}">
                                <i class="fas fa-layer-group"></i>
                                <span>Bulk Payout</span>
                            </a>
                            <a href="{{ url('admin/switching') }}"
                                class="nav-link {{ Request::is('admin/switching') ? 'live' : '' }}">
                                <i class="fas fa-exchange-alt"></i>
                                <span>Payout Switching</span>
                            </a>
                        @endif
                    </div>
                </div>



                <div class="nav-item">
                    <a href="{{ url('admin/recharges') }}"
                        class="nav-link {{ Request::url() === url('admin/recharges') ? 'live' : '' }}">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Recharge</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="{{ route('admin.blog.create') }}"
                        class="nav-link {{ Request::url() === route('admin.blog.create') ? 'live' : '' }}">
                        <i class="fas fa-blog"></i>
                        <span>Blogs</span>
                    </a>
                </div>

        </div>

        <div class="nav-section">
            <div class="nav-item">
                <a href="#" class="nav-link {{ Request::is('admin/pan*') ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#panSubmenu"
                    aria-expanded="{{ Request::is('admin/pan*') ? 'true' : 'false' }}">
                    <i class="fas fa-credit-card-front"></i>
                    <span>PAN Card</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ Request::is('admin/pan*') ? 'show' : 'collapse' }}" id="panSubmenu">
                    <a href="{{ url('admin/pan/agents') }}"
                        class="nav-link {{ Request::is('admin/pan/agents') ? 'live' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Agents</span>
                    </a>
                    <a href="{{ url('admin/pan') }}" class="nav-link {{ Request::is('admin/pan') ? 'live' : '' }}">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Transactions</span>
                    </a>
                </div>
            </div>

            <div class="nav-item">
                <a href="{{ url('admin/dmt') }}" class="nav-link {{ Request::is('admin/dmt') ? 'live' : '' }}">
                    <i class="fas fa-usd-circle"></i>
                    <span>DMT</span>
                </a>
            </div>

            <div class="nav-item">
                <a href="{{ url('admin/insurance/agents') }}"
                    class="nav-link {{ Request::is('admin/insurance/agents') ? 'live' : '' }}">
                    <i class="fas fa-user-shield"></i>
                    <span>Insurance</span>
                </a>
            </div>
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support'))
                <div class="nav-item">
                    <a href="{{ url('/admin/auto-settlements') }}"
                        class="nav-link {{ Request::is('admin/auto-settlements') ? 'live' : '' }}">
                        <i class="fas fa-hands-usd"></i>
                        <span>Auto Settlements</span>
                    </a>
                </div>
            @endif
            <div class="nav-item">
                <a href="#" class="nav-link {{ Request::is('admin/van-callback') ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#partnersVANSubmenu"
                    aria-expanded="{{ Request::is('admin/van-callback') ? 'true' : 'false' }}">
                    <i class="far fa-money-bill-alt"></i>
                    <span>Partner's VAN</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ Request::is('admin/van-callback') ? 'show' : 'collapse' }}"
                    id="partnersVANSubmenu">
                    <a href="{{ url('admin/van-callback') }}"
                        class="nav-link {{ Request::is('admin/van-callback') ? 'live' : '' }}">
                        <i class="fas fa-phone-alt"></i>
                        <span>VAN Callbacks</span>
                    </a>
                </div>
            </div>
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support') || Auth::user()->hasRole('accountant'))
                <div class="nav-item">
                    <a href="#" class="nav-link {{ Request::is('admin/aeps*') ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#aepsSubmenu"
                        aria-expanded="{{ Request::is('admin/aeps*') ? 'true' : 'false' }}">
                        <i class="far fa-id-card"></i>
                        <span>AEPS</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ Request::is('admin/aeps*') ? 'show' : 'collapse' }}" id="aepsSubmenu">
                        <a href="{{ url('admin/aeps/agents') }}"
                            class="nav-link {{ Request::is('admin/aeps/agents') ? 'live' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Agents</span>
                        </a>
                        <a href="{{ url('admin/aeps/transactions') }}"
                            class="nav-link {{ Request::is('admin/aeps/transactions') ? 'live' : '' }}">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transactions</span>
                        </a>
                    </div>
                </div>
            @endif
            <div class="nav-item">
                <a href="#"
                    class="nav-link {{ strpos(Request::fullUrl(), 'upi') !== false ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#upiStackSubmenu"
                    aria-expanded="{{ strpos(Request::fullUrl(), 'upi') !== false ? 'true' : 'false' }}">
                    <i class="fas fa-qrcode"></i>
                    <span>UPI Stack</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ strpos(Request::fullUrl(), 'upi') !== false ? 'show' : 'collapse' }}"
                    id="upiStackSubmenu">
                    <a href="{{ url('admin/upiMerchant') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'upiMerchant') !== false ? 'live' : '' }}">
                        <i class="fas fa-store"></i>
                        <span>UPI Merchants</span>
                    </a>
                    <a href="{{ url('admin/upiCallback') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'upiCallback') !== false ? 'live' : '' }}">
                        <i class="fas fa-reply-all"></i>
                        <span>UPI Callbacks</span>
                    </a>
                    @if (Auth::user()->hasRole('super-admin'))
                        <a href="{{ url('admin/manual-settlement/upi-stack') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'manual-settlement/upi-stack') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Manual Settlement</span>
                        </a>
                    @endif
                </div>
            </div>
            <div class="nav-item">
                <a href="#"
                    class="nav-link {{ strpos(Request::fullUrl(), 'va') !== false ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#virtualAccountsSubmenu"
                    aria-expanded="{{ strpos(Request::fullUrl(), 'va') !== false ? 'true' : 'false' }}">
                    <i class="far fa-file-invoice"></i>
                    <span>Virtual Accounts</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ strpos(Request::fullUrl(), 'va') !== false ? 'show' : 'collapse' }}"
                    id="virtualAccountsSubmenu">
                    <a href="{{ url('admin/va/clients') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'va/clients') !== false ? 'live' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>VA Clients</span>
                    </a>
                    <a href="{{ url('admin/va/callbacks') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'va/callbacks') !== false ? 'live' : '' }}">
                        <i class="fas fa-reply-all"></i>
                        <span>VA Callbacks</span>
                    </a>
                </div>
            </div>
            <div class="nav-item">
                <a href="#"
                    class="nav-link {{ strpos(Request::fullUrl(), 'validation-suite') !== false ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#validationSuiteSubmenu"
                    aria-expanded="{{ strpos(Request::fullUrl(), 'validation-suite') !== false ? 'true' : 'false' }}">
                    <i class="fas fa-check-circle"></i>
                    <span>Validation Suite</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ strpos(Request::fullUrl(), 'validation-suite') !== false ? 'show' : 'collapse' }}"
                    id="validationSuiteSubmenu">
                    <a href="{{ url('admin/validation-suite/transactions') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'validation-suite/transactions') !== false ? 'live' : '' }}">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Transactions</span>
                    </a>
                </div>
            </div>
            <div class="nav-item">
                <a href="#"
                    class="nav-link {{ strpos(Request::fullUrl(), 'smart-collect') !== false ? '' : 'collapsed' }}"
                    data-toggle="collapse" data-target="#smartCollectSubmenu"
                    aria-expanded="{{ strpos(Request::fullUrl(), 'smart-collect') !== false ? 'true' : 'false' }}">
                    <i class="fas fa-money-check-alt"></i>
                    <span>Smart Collect</span>
                    <i class="fas fa-chevron-down chevron-icon"></i>
                </a>
                <div class="submenu {{ strpos(Request::fullUrl(), 'smart-collect') !== false ? 'show' : 'collapse' }}"
                    id="smartCollectSubmenu">
                    <a href="{{ url('admin/smart-collect/merchants') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'smart-collect/merchants') !== false ? 'live' : '' }}">
                        <i class="fas fa-store"></i>
                        <span>Merchants</span>
                    </a>
                    <a href="{{ url('admin/smart-collect/callbacks') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'smart-collect/callbacks') !== false ? 'live' : '' }}">
                        <i class="fas fa-sync"></i>
                        <span>Callbacks</span>
                    </a>
                    @if (Auth::user()->hasRole('super-admin'))
                        <a href="{{ url('admin/manual-settlement/smart-collect') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'manual-settlement/smart-collect') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Manual Settlement</span>
                        </a>
                    @endif
                </div>
            </div>
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'transactions') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#ledgersSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'transactions') !== false ? 'true' : 'false' }}">
                        <div class="icon-w">
                            <i class="fas fa-book"></i>
                        </div>
                        <span>Ledgers</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/transactions') !== false ? 'show' : 'collapse' }}"
                        id="ledgersSubmenu">
                        <a href="{{ url('admin/transactions') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'transactions') !== false ? 'live' : '' }}">
                            <i class="fas fa-exchange-alt"></i>
                            <span>Transactions</span>
                        </a>
                    </div>
                </div>
            @endif
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support') || Auth::user()->hasRole('accountant'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/dispute-transactions') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#disputeResolutionSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'dispute-transactions') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-redo-alt"></i>
                        </div>
                        <span>Dispute Resolution</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'dispute-transactions') !== false ? 'show' : 'collapse' }}"
                        id="disputeResolutionSubmenu">
                        <a href="{{ url('admin/dispute-transactions/upi-stack') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'dispute-transactions/upi-stack') !== false ? 'live' : '' }}">
                            <i class="fas fa-qrcode"></i>
                            <span>UPI Stack</span>
                        </a>
                        <a href="{{ url('admin/dispute-transactions/aeps-txn') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'dispute-transactions/aeps-txn') !== false ? 'live' : '' }}">
                            <i class="fas fa-fingerprint"></i>
                            <span>AEPS Transactions</span>
                        </a>
                        <a href="{{ url('admin/dispute-transactions/smart-collect') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'dispute-transactions/smart-collect') !== false ? 'live' : '' }}">
                            <i class="fas fa-check-circle"></i>
                            <span>Smart Collect</span>
                        </a>
                        @if (Auth::user()->hasRole('super-admin'))
                            <a href="{{ url('admin/dispute-transactions/orders') }}"
                                class="nav-link {{ strpos(Request::fullUrl(), 'dispute-transactions/orders') !== false ? 'live' : '' }}">
                                <i class="fas fa-hand-holding-usd"></i>
                                <span>Smart Payout</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
            @endif

            @if (Auth::user()->hasRole('accountant'))
                <div class="nav-item">
                    <a href="{{ url('admin/users') }}"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'live' : '' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Users</span>
                    </a>
                </div>
            @endif
            @if (Auth::user()->hasRole('support'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'live' : '' }} {{ strpos(Request::fullUrl(), 'admin/users/video-kyc') !== false ? 'live' : '' }}"
                        data-toggle="collapse" data-target="#support-users">
                        <div class="icon-w p-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Users</span>
                    </a>
                    <div id="support-users"
                        class="sub-menu {{ strpos(Request::fullUrl(), 'admin/users') !== false || strpos(Request::fullUrl(), 'admin/users/video-kyc') !== false ? 'collapse show' : 'collapse' }}">
                        <div class="sub-menu-header">
                            Users
                        </div>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ url('admin/users') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'active' : '' }}">Users</a>
                            </li>
                            <li>
                                <a href="{{ url('admin/users/video-kyc') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/users/video-kyc') !== false ? 'active' : '' }}">Video
                                    KYC</a>
                            </li>
                        </ul>
                    </div>
                </div>
            @endif
            @if (Auth::user()->hasRole('support'))
                <li
                    class="has-sub-menu {{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false || strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'collapsed' : '' }}">
                    <a href="#" data-toggle="collapse" data-target="#fee-settings">
                        <div class="icon-w p-2">
                            <i class="fas fa-cogs"></i> <!-- Use a more fitting icon for Fee Settings -->
                        </div>
                        <span>Fee Settings</span>
                    </a>
                    <div id="fee-settings"
                        class="sub-menu-w collapse {{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false || strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'show' : '' }}">
                        <div class="sub-menu-header">
                            Fee Settings
                        </div>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ url('admin/global-billing/rules') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false ? 'active' : '' }}">Global</a>
                            </li>
                            <li>
                                <a href="{{ url('admin/custom-billing/rules') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'active' : '' }}">Dynamic</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li
                    class="has-sub-menu {{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false || strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'collapsed' : '' }}">
                    <a href="#" data-toggle="collapse" data-target="#offers">
                        <div class="icon-w p-2">
                            <i class="fas fa-truck-monster"></i>
                        </div>
                        <span>Offer</span>
                    </a>
                    <div id="offers"
                        class="sub-menu-w collapse {{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false || strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'show' : '' }}">
                        <div class="sub-menu-header">
                            Offers
                        </div>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ url('admin/offer/category-list') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false ? 'active' : '' }}">Category
                                    List</a>
                            </li>
                            <li>
                                <a href="{{ url('admin/offer/offer-list') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'active' : '' }}">Offer
                                    List</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif
            @if (Auth::user()->hasRole('finance'))
                <li
                    class="has-sub-menu {{ strpos(Request::fullUrl(), '/admin/load-money-request') !== false ? 'collapsed' : '' }}">
                    <a href="#" data-toggle="collapse" data-target="#finance-users">
                        <div class="icon-w p-2">
                            <i class="fas fa-users"></i> <!-- Use a relevant icon like fa-users -->
                        </div>
                        <span>Users</span>
                    </a>
                    <div id="finance-users"
                        class="sub-menu-w collapse {{ strpos(Request::fullUrl(), '/admin/load-money-request') !== false ? 'show' : '' }}">
                        <div class="sub-menu-header">
                            Users
                        </div>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ url('/admin/load-money-request') }}"
                                    class="{{ strpos(Request::fullUrl(), '/admin/load-money-request') !== false ? 'active' : '' }}">Load
                                    Money Request</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif

            @if (Auth::user()->hasRole('super-admin'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/users') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#usersSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-users"></i>
                        </div>
                        <span>Users</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'show' : 'collapse' }}"
                        id="usersSubmenu">
                        <a href="{{ url('admin/users') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/users') !== false ? 'live' : '' }}">
                            <i class="fas fa-users"></i>
                            <span>Users</span>
                        </a>
                        <a href="{{ url('admin/users/video-kyc') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/users/video-kyc') !== false ? 'live' : '' }}">
                            <i class="fas fa-video"></i>
                            <span>Video KYC</span>
                        </a>
                        <a href="{{ url('admin/serviceRequest') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/serviceRequest') !== false ? 'live' : '' }}">
                            <i class="fas fa-headset"></i>
                            <span>Service Requests</span>
                        </a>
                        <a href="{{ url('admin/load-money-request') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/load-money-request') !== false ? 'live' : '' }}">
                            <i class="fas fa-money-bill-wave"></i>
                            <span>Load Money Request</span>
                        </a>
                        <a href="{{ url('admin/partners-van/ebuz-list') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/partners-van/ebuz-list') !== false ? 'live' : '' }}">
                            <i class="fas fa-sitemap"></i>
                            <span>Ebuz Partners VAN</span>
                        </a>
                        <a href="{{ url('admin/partners-van/edit-info') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/partners-van/edit-info') !== false ? 'live' : '' }}">
                            <i class="fas fa-edit"></i>
                            <span>Update Partners VAN</span>
                        </a>
                        <a href="{{ url('admin/smart-collect-van/edit-info') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/smart-collect-van/edit-info') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Update Smart Collect VAN</span>
                        </a>
                        <!-- Uncomment and manage based on roles -->
                        <!--
                        <a href="{{ url('admin/reconcile') }}"
                           class="nav-link {{ strpos(Request::fullUrl(), 'admin/reconcile') !== false ? 'live' : '' }}">
                            <i class="fas fa-sync-alt"></i>
                            <span>Reconcile</span>
                        </a>
                        -->
                    </div>
                </div>
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false || strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#feeSettingsSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false || strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <span>Fee Settings</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false || strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'show' : 'collapse' }}"
                        id="feeSettingsSubmenu">
                        <a href="{{ url('admin/global-billing/rules') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/global-billing/rules') !== false ? 'live' : '' }}">
                            <i class="fas fa-globe"></i>
                            <span>Global</span>
                        </a>
                        <a href="{{ url('admin/custom-billing/rules') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/custom-billing/rules') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Dynamic</span>
                        </a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/adminlist') !== false || strpos(Request::fullUrl(), 'admin/roles') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#permissionsSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/adminlist') !== false || strpos(Request::fullUrl(), 'admin/roles') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fad fa-user-unlock"></i>
                        </div>
                        <span>Permissions</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/adminlist') !== false || strpos(Request::fullUrl(), 'admin/roles') !== false ? 'show' : 'collapse' }}"
                        id="permissionsSubmenu">
                        <a href="{{ url('admin/adminlist') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/adminlist') !== false ? 'live' : '' }}">
                            <i class="fas fa-user-tie"></i>
                            <span>Admin List</span>
                        </a>
                        <a href="{{ url('admin/roles') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/roles') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Role</span>
                        </a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/messages/list') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#messagesSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/messages/list') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fad fa-mail-bulk"></i>
                        </div>
                        <span>Messages</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/messages/list') !== false ? 'show' : 'collapse' }}"
                        id="messagesSubmenu">
                        <a href="{{ url('admin/messages/list') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/messages/list') !== false ? 'live' : '' }}">
                            <i class="fas fa-inbox"></i>
                            <span>List</span>
                        </a>
                    </div>
                </div>
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false || strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#offerSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false || strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-truck-monster"></i>
                        </div>
                        <span>Offer</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false || strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'show' : 'collapse' }}"
                        id="offerSubmenu">
                        <a href="{{ url('admin/offer/category-list') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/offer/category-list') !== false ? 'live' : '' }}">
                            <i class="fas fa-list"></i>
                            <span>Category List</span>
                        </a>
                        <a href="{{ url('admin/offer/offer-list') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/offer/offer-list') !== false ? 'live' : '' }}">
                            <i class="fas fa-tag"></i>
                            <span>Offer List</span>
                        </a>
                    </div>
                </div>
            @endif
            @if (Auth::user()->hasRole('super-admin') || Auth::user()->hasRole('support') || Auth::user()->hasRole('log'))
                <div class="nav-item">
                    <a href="#"
                        class="nav-link {{ strpos(Request::fullUrl(), 'admin/webhook-logs') !== false || strpos(Request::fullUrl(), 'admin/user-api-logs') !== false || strpos(Request::fullUrl(), 'admin/api-logs') !== false ? '' : 'collapsed' }}"
                        data-toggle="collapse" data-target="#logsSubmenu"
                        aria-expanded="{{ strpos(Request::fullUrl(), 'admin/webhook-logs') !== false || strpos(Request::fullUrl(), 'admin/user-api-logs') !== false || strpos(Request::fullUrl(), 'admin/api-logs') !== false ? 'true' : 'false' }}">
                        <div class="icon-w p-2">
                            <i class="fas fa-spider-web"></i>
                        </div>
                        <span>Logs</span>
                        <i class="fas fa-chevron-down chevron-icon"></i>
                    </a>
                    <div class="submenu {{ strpos(Request::fullUrl(), 'admin/webhook-logs') !== false || strpos(Request::fullUrl(), 'admin/user-api-logs') !== false || strpos(Request::fullUrl(), 'admin/api-logs') !== false ? 'show' : 'collapse' }}"
                        id="logsSubmenu">
                        <a href="{{ url('admin/webhook-logs') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/webhook-logs') !== false ? 'live' : '' }}">
                            <i class="fas fa-plug"></i>
                            <span>Webhook Logs</span>
                        </a>
                        <a href="{{ url('admin/user-api-logs') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/user-api-logs') !== false ? 'live' : '' }}">
                            <i class="fas fa-user-cog"></i>
                            <span>User Api Logs</span>
                        </a>
                        <a href="{{ url('admin/api-logs') }}"
                            class="nav-link {{ strpos(Request::fullUrl(), 'admin/api-logs') !== false ? 'live' : '' }}">
                            <i class="fas fa-cogs"></i>
                            <span>Api Logs</span>
                        </a>
                    </div>
                </div>
            @endif
            @if (Auth::user()->hasRole('aeps-support'))
                <li
                    class="has-sub-menu {{ strpos(Request::fullUrl(), 'admin/aeps/agents') !== false ? 'collapsed' : '' }}">
                    <a href="#" data-toggle="collapse" data-target="#aeps-menu">
                        <div class="icon-w p-2">
                            <i class="far fa-id-card"></i> <!-- AEPS related icon -->
                        </div>
                        <span>AEPS</span>
                    </a>
                    <div id="aeps-menu"
                        class="sub-menu-w collapse {{ strpos(Request::fullUrl(), 'admin/aeps/agents') !== false ? 'show' : '' }}">
                        <div class="sub-menu-header">
                            AEPS
                        </div>
                        <ul class="sub-menu">
                            <li>
                                <a href="{{ url('admin/aeps/agents') }}"
                                    class="{{ strpos(Request::fullUrl(), 'admin/aeps/agents') !== false ? 'active' : '' }}">Agents</a>
                            </li>
                        </ul>
                    </div>
                </li>
            @endif


        </div>
    </nav>

</div>
<button class="sidebutton-toggle" aria-label="Toggle Sidebar">
    <i class="fas fa-arrow-left"></i>
</button>
