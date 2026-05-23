<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet"><style>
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
        min-width: 280px;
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
        font-weight: bold !important;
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
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
    }

    .nav-link.live {
    background: #871919 !important; /* Bootstrap 5 success green */
        color: white !important;
        /*box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2) !important;*/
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
        max-height: 100% !important;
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
        display: none;
        /* Hide the button by default */
    }

    /* Show the button on mobile and tablet screens */
    @media (max-width: 1024px) {

        /* Adjust max-width as needed for tablets */
        .sidebutton-toggle {
            display: inline-block;
            /* Make the button visible */
        }
    }
</style>

<!--<button class="sidebutton-toggle" aria-label="Toggle Sidebar">-->
<!--    <i class="fas fa-arrow-left"></i>-->
<!--</button>-->




@php
$rolePermissions = [
    'super-admin' => [
        'Dashboard' => [],
        'Users Manager' => [
            'All Users',
            'Video KYC',
            'Service Requests',
            'Load Money Requests'
        ],
        'Payment Services' => [
            'Money Transfer (DMT)',
            'Mobile Recharge',
            'Insurance Services'
        ],
        'Payout Manager' => [
            'Beneficiary Contacts',
            'Payout Orders',
            'Bulk Payouts',
            'Payout Switching',
            'Transfer Returns'
        ],
       
        
        'Smart Collect' => [
            'Smart Collect Merchants',
            'Smart Collect Callbacks',
            'Smart Collect Settlement'
        ],
        'Banking Services' => [
            'AEPS Agents',
            'AEPS Transactions',
            'PAN Card Agents',
            'PAN Transactions',
            'Account Validation'
        ],
        'Virtual Accounts' => [
            'Partner VAN Management',
            'Partner VAN Callbacks',
            'VA Client Management',
            'VA Callbacks',
            'Update Partner VAN',
            'Update Smart Collect VAN'
        ],
        'UPI Services' => [
            'UPI Initiation',
            'Payment Collections',
            'All UPI Transactions',
            'UPI Merchants',
            'UPI Callbacks',
            'UPI Manual Settlement'
        ],
        'Financial Reports' => [
            'All Reports Dashboard',
            'Payout Reports',
            'AEPS Reports',
            'UPI Reports',
            'VAN Reports',
            'Recharge Reports',
            'PAN Card Reports',
            'Validation Reports',
            'DMT Reports',
            'Export & Download'
        ],
        'Transaction Manager' => [
            'Ledger Transactions',
            'Auto Settlements'
        ],
        'Dispute Support' => [
            'UPI Disputes',
            'AEPS Disputes',
            'Smart Collect Disputes',
            'Smart Payout Disputes'
        ],
        'Scheme Manager' => [
            'Global Fee Settings',
            'Dynamic Fee Settings'
        ],
        'Developer Settings' => [
            'Admin Users',
            'User Roles & Permissions'
        ],
        'Communications' => [
            'Message Center',
            'Blogs'
        ],
        'Promotions' => [
            'Offer Categories',
            'Active Offers'
        ],
        'System Logs' => [
            'Webhook Activity',
            'User API Activity',
            'System API Logs'
        ],
        'Employee Manage' =>[
            'Reseller Onboarding',
            'Operational'
        
        ]
    ],
    'support' => [
        'Payout Manager' => [
            'Beneficiary Contacts',
            'Payout Orders',
            'Transfer Returns'
        ],
        'Payment Collection' => [
            'UPI Payment Links',
            'Payment Collections',
            'ALL UPI Transactions'
        ],
        'Payment Services' => [
            'Money Transfer (DMT)',
            'Mobile Recharge',
            'Insurance Services'
        ],
        'Banking Services' => [
            'AEPS Agents',
            'AEPS Transactions',
            'PAN Card Agents',
            'PAN Transactions',
            'Account Validation'
        ],
        'Virtual Accounts' => [
            'Partner VAN Callbacks',
            'VA Client Management',
            'VA Callbacks'
        ],
        'UPI Services' => [
            'UPI Initiation',
            'Payment Collections',
            'All UPI Transactions',
            'UPI Merchants',
            'UPI Callbacks'
        ],
        'Transaction Manager' => [
            'Ledger Transactions',
            'Auto Settlements'
        ],
        'Smart Collect' => [
            'Smart Collect Merchants',
            'Smart Collect Callbacks'
        ],
        'Dispute Support' => [
            'UPI Disputes',
            'AEPS Disputes',
            'Smart Collect Disputes'
        ],
        'Scheme Manager' => [
            'Global Fee Settings',
            'Dynamic Fee Settings'
        ],
        'Promotions' => [
            'Offer Categories',
            'Active Offers'
        ],
        'System Logs' => [
            'Webhook Activity',
            'User API Activity',
            'System API Logs'
        ]
    ],
    'accountant' => [
    'Users Manager' => [
            'All Users',
   
        ],
        'Payout Manager' => [
            'Beneficiary Contacts',
            'Payout Orders',
            'Transfer Returns'
        ],
        'Smart Collect' => [
            'UPI Payment Links',
            'Payment Collections',
            'Smart Collect Merchants',
            'ALL UPI Transactions'
        ],
        'Financial Reports' => [
            'All Reports Dashboard',
            'Payout Reports',
            'AEPS Reports',
            'UPI Reports',
            
        ],
        'Payment Services' => [
            'Money Transfer (DMT)',
            'Mobile Recharge',
            'Insurance Services'
        ],
        'Banking Services' => [
            'AEPS Agents',
            'AEPS Transactions',
            'PAN Card Agents',
            'PAN Transactions',
            'Account Validation'
        ],
        'Virtual Accounts' => [
            'Partner VAN Callbacks',
            'VA Client Management',
            'VA Callbacks'
        ],
        'UPI Services' => [
            'UPI Initiation',
            'Payment Collections',
            'All UPI Transactions',
            'UPI Merchants',
            'UPI Callbacks'
        ],
        'Transaction Manager' => [
            'Ledger Transactions',
            'Auto Settlements'
        ],
        'Dispute Support' => [
            
            'UPI Disputes',
            'AEPS Disputes',
            'Smart Collect Disputes'
        ],
        
    ],
    'finance' => [
        'Financial Reports' => [
            'Export & Download'
        ],
        'User Management' => [
            'Load Money Requests'
        ],
        'Employee Manage' =>[
            'Reseller Onboarding',
            'Operational'
        
        ]
    ],
    'log' => [
        'Financial Reports' => [],
        'System Logs' => [
            'Webhook Activity',
            'User API Activity',
            'System API Logs'
        ]
    ],
    'aeps-support' => [
        'Banking Services' => [
            'AEPS Agents'
        ]
    ],
    'reseller' =>[
        'Users Manager' => [
            'All Users',
            
        ],
        'Payout Manager' => [
            
            'Payout Orders',
            
            
        ],
        
        'Scheme Manager' => [
            'Dynamic Fee Settings'
        ],
    ],
    'employee' => [
        'Employee Manage' => [
            'Reseller Onboarding',
            'Operational'
        ],
        'Communications' => [
            'Message Center'
        ],
        'Financial Reports' => [
            'Export & Download'
        ]
    ]
];
@endphp

{{-- Make sure FontAwesome is loaded in your layout --}}
{{-- Add this to your main layout file if not already present --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> --}}

<div class="sidebar">
    <div style="position:sticky; top:0; left:0; z-index:9997; background:white; display: flex; align-items: center; justify-content:center; max-height:70px; overflow:hidden; padding: 0rem 1rem; background-image: white; mix-blend-mode:dissolve; box-shadow: 0 2px 4px rgba(37, 25, 25, 0);">
        <!-- <img alt="RafiFintech Logo" src="{{ asset('/media/logos/logo.jpeg') }}" style="height: 150px; width: auto; margin-right: 1rem; border-radius: 4px; object-fit: contain;" /> -->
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

    <nav class="nav-menu">
        @php
            $userRole = !empty($userRoles->slug) ? $userRoles->slug : 'super-admin';

           
       
            $permissions = $rolePermissions[$userRole] ?? [];
            
        @endphp

        <div class="nav-section">
            @foreach($permissions as $mainOption => $subOptions)
                <div class="nav-item">
                    @php
                        // Create a URL-friendly version of the main option
                        $mainOptionSlug = strtolower(str_replace("'", "", str_replace(' ', '-', $mainOption)));
                        
                        // Check if the current URL contains this option
                        $isMainActive = strpos(Request::fullUrl(), 'admin/' . $mainOptionSlug) !== false;
                        
                        // Determine if we need to handle special URL patterns
                        $specialUrlPatterns = [
                            'Dashboard' => 'admin/dashboard',
                            'Users Manager' => ['admin/users', 'admin/serviceRequest', 'admin/load-money-request'],
                            'Payment Services' => ['admin/dmt', 'admin/recharges', 'admin/insurance'],
                            'Payout Manager' => ['admin/contacts', 'admin/orders', 'admin/bulk', 'admin/switching', 'admin/transfer-return'],
                            'Smart Collect' => ['admin/smart-collect', 'admin/manual-settlement/smart-collect'],
                            'Banking Services' => ['admin/aeps', 'admin/pan', 'admin/validation-suite'],
                            'Virtual Accounts' => ['admin/van-callback', 'admin/va', 'admin/partners-van', 'admin/smart-collect-van'],
                            'UPI Services' => ['admin/upi-initiation', 'admin/upi-collection','admin/payin-list','admin/upiMerchant', 'admin/upiCallback', 'admin/manual-settlement/upi-stack'],
                            'Financial Reports' => ['admin/reports', 'admin/allreports'],
                            'Transaction Manager' => ['admin/transactions', 'admin/auto-settlements'],
                            'Dispute Support' => 'admin/dispute-transactions',
                            'Scheme Manager' => ['admin/global-billing/rules', 'admin/custom-billing/rules'],
                            'Developer Settings' => ['admin/adminlist', 'admin/roles'],
                            'Communications' => ['admin/messages','/admin/blog'],
                            'Promotions' => ['admin/offer/category-list', 'admin/offer/offer-list'],
                            'System Logs' => ['admin/webhook-logs', 'admin/user-api-logs', 'admin/api-logs'],
                            'Employee Manage' => ['admin/employee/onboarding','admin/employee/operational']
                        ];
                        
                        $urlToCheck = $specialUrlPatterns[$mainOption] ?? 'admin/' . $mainOptionSlug;
                        
                        // Check if current option is active based on URL patterns
                        if (is_array($urlToCheck)) {
                            $isMainActive = false;
                            foreach ($urlToCheck as $pattern) {
                                if (strpos(Request::fullUrl(), $pattern) !== false) {
                                    $isMainActive = true;
                                    break;
                                }
                            }
                        } else {
                            $isMainActive = strpos(Request::fullUrl(), $urlToCheck) !== false;
                        }
                        
                        // Set icon based on option name
                        $icons = [
                            'Dashboard' => 'fas fa-home',
                            'Users Manager' => 'fas fa-users',
                            'Payment Services' => 'fas fa-credit-card',
                            'Payout Manager' => 'fas fa-hand-holding-usd',
                            'PayIn' => 'fas fa-hand-holding-usd',
                            'Payment Collection' => 'fas fa-money-check-alt',
                            'Smart Collect' => 'fas fa-hand-holding-usd',
                            'Banking Services' => 'fas fa-university',
                            'Virtual Accounts' => 'fas fa-wallet',
                            'UPI Services' => 'fas fa-qrcode',
                            'Financial Reports' => 'fas fa-chart-line',
                            'Transaction Manager' => 'fas fa-exchange-alt',
                            'Dispute Support' => 'fas fa-headset',
                            'Scheme Manager' => 'fas fa-cogs',
                            'Developer Settings' => 'fas fa-user-shield',
                            'Communications' => 'fas fa-envelope',
                            'Promotions' => 'fas fa-tags',
                            'System Logs' => 'fas fa-clipboard-list',
                            'User Management' => 'fas fa-user-cog',
                            'Employee Manage' => 'fas fa-user'
                        ];
                        
                        $icon = $icons[$mainOption] ?? 'fas fa-circle';
                        
                        // Generate submenus IDs
                        $submenuId = str_replace("'", "", str_replace(' ', '', $mainOption)) . 'Submenu';
                    @endphp
                    
                    @if(empty($subOptions))
                        {{-- Simple menu with no submenus --}}
                       
                        <a href="{{ url('admin/' . $mainOptionSlug) }}" class="nav-link {{ $isMainActive ? 'live' : '' }}">
                            <div class="icon-w">
                                <i class="{{ $icon }}"></i>
                            </div>
                            <span>{{ $mainOption }}</span>
                        </a>
                    @else
                        {{-- Menu with submenus --}}
                        <a href="#" class="nav-link {{ $isMainActive ? '' : 'collapsed' }}" 
                           data-toggle="collapse" data-target="#{{ $submenuId }}"
                           aria-expanded="{{ $isMainActive ? 'true' : 'false' }}">
                            <div class="icon-w">
                                <i class="{{ $icon }}"></i>
                            </div>
                            <span>{{ $mainOption }}</span>
                            <i class="fas fa-chevron-down chevron-icon"></i>
                        </a>
                        <div class="submenu {{ $isMainActive ? 'show' : 'collapse' }}" id="{{ $submenuId }}">
                            @foreach($subOptions as $subOption)
                                @php
                                    // Map new organized names to original URLs
                                    $subOptionUrlMappings = [
                                        'Users Manager' => [
                                            'All Users' => 'admin/users',
                                            'Video KYC' => 'admin/users/video-kyc',
                                            'Service Requests' => 'admin/serviceRequest',
                                            'Load Money Requests' => 'admin/load-money-request'
                                        ],
                                        'Payment Services' => [
                                            'Money Transfer (DMT)' => 'admin/dmt',
                                            'Mobile Recharge' => 'admin/recharges',
                                            'Insurance Services' => 'admin/insurance/agents'
                                        ],
                                        'Payout Manager' => [
                                            'Beneficiary Contacts' => 'admin/contacts',
                                            'Payout Orders' => 'admin/orders',
                                            'Bulk Payouts' => 'admin/bulk',
                                            'Payout Switching' => 'admin/switching',
                                            'Transfer Returns' => 'admin/transfer-return'
                                        ],
                                        'Smart Collect' => [
                                            'Smart Collect Merchants' => 'admin/smart-collect/merchants',
                                            'Smart Collect Callbacks' => 'admin/smart-collect/callbacks',
                                            'Smart Collect Settlement' => 'admin/manual-settlement/smart-collect'
                                        ],
                                        'Banking Services' => [
                                            'AEPS Agents' => 'admin/aeps/agents',
                                            'AEPS Transactions' => 'admin/aeps/transactions',
                                            'PAN Card Agents' => 'admin/pan/agents',
                                            'PAN Transactions' => 'admin/pan',
                                            'Account Validation' => 'admin/validation-suite/transactions'
                                        ],
                                        'Virtual Accounts' => [
                                            'Partner VAN Management' => 'admin/partners-van/ebuz-list',
                                            'Partner VAN Callbacks' => 'admin/van-callback',
                                            'VA Client Management' => 'admin/va/clients',
                                            'VA Callbacks' => 'admin/va/callbacks',
                                            'Update Partner VAN' => 'admin/partners-van/edit-info',
                                            'Update Smart Collect VAN' => 'admin/smart-collect-van/edit-info'
                                        ],
                                        'UPI Services' => [
                                            'UPI Initiation' => 'admin/upi-initiation',
                                            'Payment Collections' => 'admin/upi-collection',
                                            'ALL UPI Transactions' => 'admin/payin-list',
                                            'UPI Payment Links' => 'admin/upi-initiation',
                                            'UPI Merchants' => 'admin/upiMerchant',
                                            'UPI Callbacks' => 'admin/upiCallback',
                                            'UPI Manual Settlement' => 'admin/manual-settlement/upi-stack'
                                        ],
                                        'Financial Reports' => [
                                            'All Reports Dashboard' => 'admin/allreports',
                                            'Payout Reports' => 'admin/reports/payout',
                                            'AEPS Reports' => 'admin/reports/aeps',
                                            'UPI Reports' => 'admin/reports/upi',
                                            'VAN Reports' => 'admin/reports/van',
                                            'Recharge Reports' => 'admin/reports/recharge',
                                            'PAN Card Reports' => 'admin/reports/panCard',
                                            'Validation Reports' => 'admin/reports/validation',
                                            'DMT Reports' => 'admin/reports/dmt',
                                            'Export & Download' => 'admin/allreports/excel/download'
                                        ],
                                        'Transaction Manager' => [
                                            'Ledger Transactions' => 'admin/transactions',
                                            'Auto Settlements' => 'admin/auto-settlements'
                                        ],
                                        'Dispute Support' => [
                                            'UPI Disputes' => 'admin/dispute-transactions/upi-stack',
                                            'AEPS Disputes' => 'admin/dispute-transactions/aeps-txn',
                                            'Smart Collect Disputes' => 'admin/dispute-transactions/smart-collect',
                                            'Smart Payout Disputes' => 'admin/dispute-transactions/orders'
                                        ],
                                        'Scheme Manager' => [
                                            'Global Fee Settings' => 'admin/global-billing/rules',
                                            'Dynamic Fee Settings' => 'admin/custom-billing/rules'
                                        ],
                                        'Developer Settings' => [
                                            'Admin Users' => 'admin/adminlist',
                                            'User Roles & Permissions' => 'admin/roles'
                                        ],
                                        'Communications' => [
                                            'Message Center' => 'admin/messages/list',
                                            'Blogs'=>'/admin/blog'
                                        ],
                                        'Promotions' => [
                                            'Offer Categories' => 'admin/offer/category-list',
                                            'Active Offers' => 'admin/offer/offer-list'
                                        ],
                                        'System Logs' => [
                                            'Webhook Activity' => 'admin/webhook-logs',
                                            'User API Activity' => 'admin/user-api-logs',
                                            'System API Logs' => 'admin/api-logs'
                                        ],
                                        'User Management' => [
                                            'Load Money Requests' => 'admin/load-money-request'
                                        ],
                                        'Employee Manage' => [
                                            'Reseller Onboarding' => 'admin/employee/onboarding',
                                            'Operational' => 'admin/employee/operational'
                                        
                                        ]
                                        
                                    ];
                                    
                                    // Set URL for suboption
                                    $subOptionUrl = isset($subOptionUrlMappings[$mainOption][$subOption]) 
                                        ? $subOptionUrlMappings[$mainOption][$subOption] 
                                        : 'admin/' . strtolower(str_replace(' ', '-', $subOption));
                                    
                                    // Check if current suboption is active
                                    $isSubActive = strpos(Request::fullUrl(), $subOptionUrl) !== false;
                                    
                                    // Set icon for suboption with solid icons
                                    $subIcons = [
                                        'All Users' => 'fas fa-users',
                                        'Video KYC' => 'fas fa-video',
                                        'Service Requests' => 'fas fa-headset',
                                        'Load Money Requests' => 'fas fa-money-bill-wave',
                                        'Money Transfer (DMT)' => 'fas fa-exchange-alt',
                                        'Mobile Recharge' => 'fas fa-mobile-alt',
                                        'Insurance Services' => 'fas fa-shield-alt',
                                        'Beneficiary Contacts' => 'fas fa-address-book',
                                        'Payout Orders' => 'fas fa-shopping-cart',
                                        'Bulk Payouts' => 'fas fa-layer-group',
                                        'Payout Switching' => 'fas fa-random',
                                        'Transfer Returns' => 'fas fa-undo',
                                        'UPI Initiation' => 'fas fa-play-circle',
                                        'UPI Payment Links' => 'fas fa-link',
                                        'Payment Collections' => 'fas fa-hand-holding-usd',
                                        'ALL UPI Transactions' => 'fas fa-hand-holding-usd',
                                        'Smart Collect Merchants' => 'fas fa-store',
                                        'Smart Collect Callbacks' => 'fas fa-sync',
                                        'Smart Collect Settlement' => 'fas fa-check-circle',
                                        'AEPS Agents' => 'fas fa-user-tie',
                                        'AEPS Transactions' => 'fas fa-fingerprint',
                                        'PAN Card Agents' => 'fas fa-user-tag',
                                        'PAN Transactions' => 'fas fa-id-card',
                                        'Account Validation' => 'fas fa-check-double',
                                        'Partner VAN Management' => 'fas fa-sitemap',
                                        'Partner VAN Callbacks' => 'fas fa-phone',
                                        'VA Client Management' => 'fas fa-users-cog',
                                        'VA Callbacks' => 'fas fa-reply-all',
                                        'Update Partner VAN' => 'fas fa-edit',
                                        'Update Smart Collect VAN' => 'fas fa-cogs',
                                        'UPI Merchants' => 'fas fa-store-alt',
                                        'UPI Callbacks' => 'fas fa-reply',
                                        'UPI Manual Settlement' => 'fas fa-hand-point-right',
                                        'All Reports Dashboard' => 'fas fa-tachometer-alt',
                                        'Payout Reports' => 'fas fa-file-invoice-dollar',
                                        'AEPS Reports' => 'fas fa-chart-bar',
                                        'UPI Reports' => 'fas fa-chart-pie',
                                        'VAN Reports' => 'fas fa-chart-area',
                                        'Recharge Reports' => 'fas fa-battery-three-quarters',
                                        'PAN Card Reports' => 'fas fa-file-alt',
                                        'Validation Reports' => 'fas fa-clipboard-check',
                                        'DMT Reports' => 'fas fa-file-export',
                                        'Export & Download' => 'fas fa-download',
                                        'Ledger Transactions' => 'fas fa-book',
                                        'Auto Settlements' => 'fas fa-robot',
                                        'UPI Disputes' => 'fas fa-exclamation-triangle',
                                        'AEPS Disputes' => 'fas fa-question-circle',
                                        'Smart Collect Disputes' => 'fas fa-exclamation-circle',
                                        'Smart Payout Disputes' => 'fas fa-times-circle',
                                        'Global Fee Settings' => 'fas fa-globe',
                                        'Dynamic Fee Settings' => 'fas fa-sliders-h',
                                        'Admin Users' => 'fas fa-user-shield',
                                        'User Roles & Permissions' => 'fas fa-key',
                                        'Message Center' => 'fas fa-inbox',
                                        'Blogs' => 'fas fa-book',
                                        'Offer Categories' => 'fas fa-list-ul',
                                        'Active Offers' => 'fas fa-tags',
                                        'Webhook Activity' => 'fas fa-plug',
                                        'User API Activity' => 'fas fa-user-cog',
                                        'System API Logs' => 'fas fa-server'
                                    ];
                                    
                                    $subIcon = $subIcons[$subOption] ?? 'fas fa-circle';
                                @endphp
                                
                                <a href="{{ url($subOptionUrl) }}" class="nav-link {{ $isSubActive ? 'live' : '' }} ">
                                    <div class="icon-w">
                                        <i class="{{ $subIcon }}"></i>
                                    </div>
                                    <span style="font-weight:bold;">{{ $subOption }}</span>
                                    
                                    @if($subOption == 'Payout Orders')
                                        @php
                                            $processingCount = CommonHelper::getProcessingOrderCount();
                                        @endphp
                                        @if($processingCount > 0)
                                            <b style="margin-left:12px; background-color:#DC143C; color: white; border-radius:50%; padding: 2px 6px;">{{ $processingCount }}</b>
                                        @endif
                                    @endif
                                     @if($subOption == 'Service Requests')
                                        @php
                                            $processingCount = CommonHelper::getPendingRequest();
                                        @endphp
                                        @if($processingCount > 0)
                                            <b style="margin-left:12px; background-color:#DC143C; color: white; border-radius:50%; padding: 2px 6px;">{{ $processingCount }}</b>
                                        @endif
                                    @endif
                                     @if($subOption == 'Load Money Requests')
                                        @php
                                            $processingCount = CommonHelper::getPendingLoadMoneyRequest();
                                        @endphp
                                        @if($processingCount > 0)
                                            <b style="margin-left:12px; background-color:#DC143C; color: white; border-radius:50%; padding: 2px 6px;">{{ $processingCount }}</b>
                                        @endif
                                    @endif
                                </a>
                               
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </nav>
    
    <button class="sidebutton-toggle" aria-label="Toggle Sidebar">
        <i class="fas fa-arrow-left"></i>
    </button>
</div>