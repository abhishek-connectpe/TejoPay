<div class="topbar" style="position: sticky; top: 0; left:0;  height: 90px;  border-bottom: 1px solid #edf2f9; box-shadow: 0 2px 8px rgba(0,0,0,0.04); z-index: 1000;">
    <div class="topbar-container" >
        <!-- Left side (optional logo or controls) -->
        <div class="account-info" style="display: flex; align-items: center; gap: 1rem; @media (max-width: 992px) { display: none; }">
            <div style="display: flex; align-items: center; gap: 1rem; background: #f8fafd; padding: 0.5rem 1rem; border-radius: 8px;">
                <i class="os-icon os-icon-wallet-loaded" style="font-size: 18px; color: #4361ee;"></i>
                <div>
                    <div style="font-size: 0.8rem; color: #8094ae;">Balance:</div>
                    <!--<div style="font-weight: 600; color: #364a63;">-->
                    <!--    @if (Auth::user()->transaction_amount + Auth::user()->locked_amount > 0)-->
                    <!--        ₹{{ Auth::user()->transaction_amount + Auth::user()->locked_amount }}-->
                    <!--    @else-->
                    <!--        ₹{{ number_format(0, 2) }}-->
                    <!--    @endif-->
                    <!--</div>-->
                      <div style="font-weight: 600; color: #364a63;">
                        <div style="font-weight: 600; color: #364a63;">
                            ₹{{ number_format(
                                DB::table('user_services')->sum('transaction_amount') +
                                DB::table('users')->sum('transaction_amount'), 2
                            ) }}
</div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Center: Search -->
        <div class="topbar-search">
            <input type="text" placeholder="Search by UTR...">
            <i class="os-icon os-icon-search search-icon"></i>
        </div>

        <!-- Right: Controls -->
        <div class="topbar-actions">
            <!-- Bell Icon -->
            <button class="topbar-action-btn">
              <i class="fas fa-bell"></i>
                <span class="badge">0</span>
            </button>

            <!-- Profile Dropdown -->
         <div class="profile-dropdown" style="position: relative; display: inline-block; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <div class="profile-icon" style="width: 40px; height: 40px; border-radius: 50%; background-color: #f0f2f5; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 5px rgba(0,0,0,0.1); overflow: hidden; border: 2px solid #ffffff;">
        @if (isset(Auth::user()->avatar))
            <img src="{{ url('uploads/profile/') }}/{{ Auth::user()->avatar }}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
        @else
            <span style="font-size: 18px; font-weight:600; color: #5e6278;">A</span>
        @endif
    </div>
    <div class="profile-menu" style=" top: 48px; width: 200px; background-color: white; border-radius: 8px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);   transform: translateY(10px); transition: all 0.2s ease; padding: 8px 0; overflow: hidden;">
        <a href="{{ url('admin/profile') }}" class="profile-menu-item" style="display: flex; align-items: center; padding: 12px 16px; color: #5e6278; text-decoration: none; transition: background-color 0.15s ease; font-size: 14px;">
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
    </div>
</div>
        </div>
    </div>
</div>

<style>

    :root {
        --primary-color: #4361ee;
        --text-dark: #364a63;
        --text-light: #8094ae;
        --bg-light: #f8fafd;
        --border-color: #e5e9f2;
    }

    .topbar {
        position: sticky;
        top: 0;
        left: 0;
        height: 70px;
        background: white;
        border-bottom: 1px solid var(--border-color);
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        z-index: 1000;
        display: flex;
        align-items: center;
        padding: 0 1.5rem;
    }

    .topbar-container {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .topbar-search {
        flex: 0 1 400px;
        position: relative;
    }

    .topbar-search input {
        width: 100%;
        height: 38px;
        padding: 0 1rem 0 2.5rem;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: var(--bg-light);
        outline: none;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }

    .topbar-search input:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .topbar-search .search-icon {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 0.875rem;
    }

    .topbar-actions {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .topbar-action-btn {
        background: none;
        border: none;
        padding: 0.5rem;
        cursor: pointer;
        position: relative;
        color: var(--text-dark);
        transition: color 0.3s ease;
    }

    .topbar-action-btn:hover {
        color: var(--primary-color);
    }

    .topbar-action-btn .badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #e85347;
        color: white;
        font-size: 0.7rem;
        min-width: 18px;
        height: 18px;
        border-radius: 9px;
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
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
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
        background: var(--bg-light);
    }

    .profile-menu-item.logout {
        color: #e85347;
    }

    @media (max-width: 768px) {
        .topbar-search {
            display: none;
        }
    }
</style>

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