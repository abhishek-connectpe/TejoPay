<div class="top" style="position: sticky; top: 0; left:0;  height: 90px;  border-bottom: 1px solid #edf2f9; box-shadow: 0 2px 8px rgba(0,0,0,0.04); z-index: 1000;">
    <div style=" margin: 0 auto; height: 100%; padding: 0 1.5rem; display: flex; justify-content: space-between; align-items: center;">
        <!-- Left: Account Info (Hidden on Mobile) -->
        <div class="account-info" style="display: flex; align-items: center; gap: 1rem; @media (max-width: 992px) { display: none; }">
            <div style="display: flex; align-items: center; gap: 1rem; background: #f8fafd; padding: 0.5rem 1rem; border-radius: 8px;">
                <i class="os-icon os-icon-wallet-loaded" style="font-size: 18px; color: #4361ee;"></i>
                <div>
                    <div style="font-size: 0.8rem; color: #8094ae;">Balance:</div>
                    <div style="font-weight: 600; color: #364a63;">
                        @if (Auth::user()->transaction_amount + Auth::user()->locked_amount > 0)
                            ₹{{ Auth::user()->transaction_amount + Auth::user()->locked_amount }}
                        @else
                            ₹{{ number_format(0, 2) }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Center: Search -->
        <div style="flex: 0 1 400px; @media (max-width: 768px) { display: none; }">
            <div style="position: relative;">
                <input placeholder="Search by UTR..." type="text" 
                    style="width: 100%; height: 38px; padding: 0 1rem 0 2.5rem; border-radius: 6px; border: 1px solid #e5e9f2; background: #f8fafd; outline: none; font-size: 0.875rem;"
                    onFocus="this.style.borderColor='#4361ee'; this.style.boxShadow='0 0 0 3px rgba(67, 97, 238, 0.1)';"
                    onBlur="this.style.borderColor='#e5e9f2'; this.style.boxShadow='none';">
                <i class="os-icon os-icon-search" style="position: absolute; left: 0.8rem; top: 50%; transform: translateY(-50%); color: #8094ae; font-size: 0.875rem;"></i>
            </div>
        </div>

        <!-- Right: Controls -->
        <div style="display: flex; align-items: center; gap: 1rem;">
            <!-- Mobile Search Toggle -->
            <button style="display: none; background: none; border: none; padding: 0.5rem; cursor: pointer; @media (max-width: 768px) { display: block; }">
                <i class="os-icon os-icon-search" style="font-size: 1.25rem; color: #364a63;"></i>
            </button>

            <!-- Messages -->
            <div style="position: relative;">
                <button style="background: none; border: none; padding: 0.5rem; cursor: pointer;">
                    <i class="os-icon os-icon-mail-14" style="font-size: 1.25rem; color: #364a63;"></i>
                    <span style="position: absolute; top: 0; right: 0; background: #e85347; color: white; font-size: 0.7rem; min-width: 18px; height: 18px; border-radius: 9px; display: flex; align-items: center; justify-content: center;">0</span>
                </button>
            </div>

            <!-- Settings -->
            <div class="top-settings os-dropdown-trigger" style="position: relative;">
                <button style="background: none; border: none; padding: 0.5rem; cursor: pointer;">
                    <i class="os-icon os-icon-ui-46" style="font-size: 1.25rem; color: #364a63;"></i>
                </button>
                <div class="os-dropdown" style="position: absolute; right: 0; background: white; border-radius: 6px; box-shadow: 0 0 20px rgba(0,0,0,0.1); min-width: 180px; margin-top: 0rem; height:100px; display: none;">
                    <a href="{{ url('admin/profile') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; color: #364a63; text-decoration: none; hover: { background: #f8fafd; }">
                        <i class="os-icon os-icon-ui-49" style="color: #4361ee;"></i>
                        <span>My Profile</span>
                    </a>
                    <a id="logout-link" href="{{ url('logout') }}" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1rem; color: #e85347; text-decoration: none; hover: { background: #f8fafd; }">
                        <i class="os-icon os-icon-signs-11"></i>
                        <span>Logout</span>
                    </a>
                </div>
            </div>

            <!-- User Profile -->
            <div style="display: flex; align-items: center; gap: 0.75rem; padding-left: 0.75rem; border-left: 1px solid #e5e9f2;">
                @if (isset(Auth::user()->avatar))
                    <img alt="" src="{{ url('uploads/profile/') }}/{{ Auth::user()->avatar }}" style="width: 36px; height: 36px; border-radius: 6px; object-fit: cover;">
                @else
                    <div style="width: 36px; height: 36px; border-radius: 6px; background: #4361ee; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.875rem; font-weight: 500;">
                        {{ CommonHelper::shortName(Auth::user()->id) }}
                    </div>
                @endif
                <div style="@media (max-width: 576px) { display: none; }">
                    <div style="font-weight: 500; color: #364a63; font-size: 0.875rem;">{{ Auth::user()->name }}</div>
                    <div style="font-size: 0.75rem; color: #8094ae;">
                        @if (Auth::user()->is_admin)
                            Admin
                        @else
                            User
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media (max-width: 992px) {
    .account-info {
        display: none !important;
    }
}

@media (max-width: 768px) {
    input[type="text"] {
        display: none;
    }
}

@media (max-width: 576px) {
    .user-info {
        display: none !important;
    }
}
.top
{
    /* background-image: linear-gradient(to top, #fdcbf1 0%, #fdcbf1 1%, #e6dee9 100%); */
    /* background-image: gray; */
    /* background: #4361ee; */
    background: white;
}
button:focus
{
    outline: none;
    /* border: 2px dashed rgba(50, 47, 47, 0.668)  0px 2px dashed rgba(50, 47, 47, 0.668)  0px !important; */
    border-top: 2px dashed rgba(50, 47, 47, 0.668) !important;
border-bottom: 2px dashed rgba(50, 47, 47, 0.668) !important;
transition: border-color 0.3s ease;

}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.os-dropdown-trigger');
    
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
            const menu = this.querySelector('.os-dropdown');
            if (menu) {
                document.querySelectorAll('.os-dropdown').forEach(m => {
                    if (m !== menu) m.style.display = 'none';
                });
                menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
            }
        });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.os-dropdown').forEach(menu => {
            menu.style.display = 'none';
        });
    });
});
</script>