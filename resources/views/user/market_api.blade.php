@extends('layouts.user.app')
@section('title', 'Advanced Financial Technology Solutions')

@section('style')
<style>
@import url('https://fonts.googleapis.com/css2?family=Gidole&display=swap');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Poppins:wght@300;400;600;700&display=swap');
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(-50px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection

@section('content')
<div style="background-color: white; overflow:auto; border-radius: 0.375rem; min-height: 100vh;">
    <!-- Hero Section -->
    <div style="background-color: #f9fafb; max-width: 1200px; margin: 0 auto; padding: 1rem; text-align: center;">
        <h1 style="
        font-family: 'Inter', sans-serif;
        font-size: 3rem;
        color: #1f2937;
        margin-bottom: 1.5rem;
        letter-spacing: -0.025em;
        font-weight: 700;
        line-height: 1.2;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 1rem;
        display: inline-block;
        
    ">
        Market Place API
    </h1>
        <p style="font-family: 'Gidole', sans-serif; font-size: 1.25rem; color: #4b5563; max-width: 42rem; margin: 0 auto 2rem;">
            Empower Your Business with Cutting-Edge Financial APIs and Verification Services
        </p>
       <div style="display: flex; justify-content: center; gap: 1rem;">
    <!-- Explore Services Button -->
    <button style="font-family: 'Gidole', sans-serif; color: white; background-color: #10b981; padding: 0.75rem 1.5rem; border-radius: 0.5rem; border: 1px solid #10b981; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s; cursor: pointer;"
        onmouseover="this.style.backgroundColor='white'; this.style.color='#10b981';"
        onmouseout="this.style.backgroundColor='#10b981'; this.style.color='white';">
        <i class="fas fa-compass"></i>
        <span>Explore Services</span>
    </button>

    <!-- Contact Sales Button -->
    <button style="font-family: 'Gidole', sans-serif; color: white; background-color: #10b981; border: 2px solid #10b981; padding: 0.75rem 1.5rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s; cursor: pointer;"
        onmouseover="this.style.backgroundColor='white'; this.style.color='#10b981';"
        onmouseout="this.style.backgroundColor='#10b981'; this.style.color='white';">
        <i class="fas fa-phone-alt"></i>
        <span>Contact Sales</span>
    </button>
</div>

    </div>

    <!-- Services Grid -->
<div style="max-width: 1200px;  margin: 0 auto; padding: 3rem 1rem;">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem;">
        @php
            $services = [
                ['name' => 'UPI Collections', 'icon' => 'fa-qrcode', 'description' => 'Enable efficient and secure collection of payments via Unified Payments Interface (UPI), with seamless merchant and peer-to-peer transactions.', 'badge' => 'Instant Collections', 'color' => 'text-blue-500'],
                ['name' => 'BBPS API', 'icon' => 'fa-file-invoice-dollar', 'description' => 'Simplify bill payments for electricity, water, gas, broadband, and more—trusted by 200+ biller categories.', 'badge' => '200+ Biller Categories', 'color' => 'text-blue-500'],
                ['name' => 'Utility Bill Payment', 'icon' => 'fa-bolt', 'description' => 'Pay electricity, water, gas, and broadband bills instantly with multiple service providers in one platform.', 'badge' => 'Multiple Providers', 'color' => 'text-yellow-500'],
                ['name' => 'Mobile Recharge', 'icon' => 'fa-mobile-alt', 'description' => 'Instant prepaid and postpaid recharges for mobile, DTH, and data plans, covering 90+ telecom operators worldwide.', 'badge' => '90+ Telecom Operators', 'color' => 'text-purple-500'],
                ['name' => 'Payin API', 'icon' => 'fa-money-check-alt', 'description' => 'Accept online payments easily with multiple payment modes, ensuring secure and hassle-free collections.', 'badge' => 'Multiple Payment Modes', 'color' => 'text-teal-500'],
                ['name' => 'Payout API', 'icon' => 'fa-money-bill-wave', 'description' => 'Send bulk payouts instantly to bank accounts, wallets, and UPI—fast, secure, and efficient.', 'badge' => 'Instant Settlements', 'color' => 'text-red-500'],
                ['name' => 'QR Code Generation', 'icon' => 'fa-qrcode', 'description' => 'Generate dynamic QR codes for easy, secure, and instant payments—perfect for businesses of all sizes.', 'badge' => 'Instant Generation', 'color' => 'text-orange-500'],
                ['name' => 'PAN Verification', 'icon' => 'fa-id-card', 'description' => 'Verify PAN details instantly to prevent fraud and ensure compliance in financial transactions.', 'badge' => 'Real-time Checks', 'color' => 'text-pink-500'],
                ['name' => 'Aadhaar Verification', 'icon' => 'fa-address-card', 'description' => 'Authenticate customer identities with Aadhaar verification, ensuring secure and government-approved validation.', 'badge' => 'Government Approved', 'color' => 'text-indigo-500'],
                ['name' => 'Bank Account Verification', 'icon' => 'fa-university', 'description' => 'Validate bank account details instantly to ensure accurate and secure fund transfers.', 'badge' => 'Multi-bank Support', 'color' => 'text-cyan-500'],
                ['name' => 'DMT Services', 'icon' => 'fa-exchange-alt', 'description' => 'Transfer money instantly across India with low fees and high security—ideal for businesses and individuals.', 'badge' => 'Low Transaction Fees', 'color' => 'text-emerald-500'],
                ['name' => 'Virtual Accounts', 'icon' => 'fa-cloud', 'description' => 'Create and manage virtual accounts for seamless fund collection and automated reconciliation.', 'badge' => 'Instant Setup', 'color' => 'text-sky-500']
            ];

            $colorMap = [
                'text-green-500' => '#10b981',
                'text-blue-500' => '#3b82f6',
                'text-yellow-500' => '#eab308',
                'text-purple-500' => '#8b5cf6',
                'text-teal-500' => '#14b8a6',
                'text-red-500' => '#ef4444',
                'text-orange-500' => '#f97316',
                'text-pink-500' => '#ec4899',
                'text-indigo-500' => '#6366f1',
                'text-cyan-500' => '#06b6d4',
                'text-emerald-500' => '#10b981',
                'text-sky-500' => '#0ea5e9',
            ];
        @endphp

        @foreach($services as $index => $service)
            @php
                $color = $colorMap[$service['color']] ?? '#000'; // Default to black if not found
                $serialNumber = $index + 1;
            @endphp
            <div style="background-color: #f9fafb; border-radius: 0.75rem; padding: 1.5rem; text-align: center; transition: all 0.3s; border-top: 4px solid {{ $color }}; overflow:hidden;">
                
                <div style="color: {{ $color }}; font-size: 3rem; margin-bottom: 1rem; display: flex; justify-content: center;">
                    <i class="fas {{ $service['icon'] }}"></i>
                </div>
                <h3 style="font-family: 'Gidole', sans-serif; font-size: 1.25rem; color: #1f2937; margin-bottom: 0.75rem;">
                    {{ $service['name'] }}
                </h3>
                <p style="color: #4b5563; margin-bottom: 1rem;">
                    {{ $service['description'] }}
                </p>
                <span style="background-color: #e0e7ff; color: #4338ca; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.875rem;">
                    {{ $service['badge'] }}
                </span>

                <div style="margin-top: 1.5rem; width: 100%; display: flex; justify-content: space-between; gap: 1.5rem;">
                    <button data-id="{{$serialNumber}}" class="req" style="width: 100%; background-color: white; font-family: 'Gidole', sans-serif; color: #10b981; padding: 0.5rem; margin: 0 0.5rem; border-radius: 0.5rem;
                    border-bottom: 4px solid #6ee7b7; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; border: 1px solid #10b981;border-bottom: 4px solid #6ee7b7;"
                        onmouseover="this.style.backgroundColor='#10b981'; this.style.color='white'; this.style.borderBottom='4px solid #059669';"
                        onmouseout="this.style.backgroundColor='white'; this.style.color='#10b981'; this.style.borderBottom='4px solid #6ee7b7';">
                        <i class="fas fa-key"></i>
                        <span style="white-space: nowrap;" >Request Access</span>
</button>

                    <button style="width: 100%; border: 1px solid #4338ca; font-family: 'Gidole', sans-serif; color: #4338ca; padding: 0.5rem; margin: 0 0.5rem; border-radius: 0.5rem; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 0.5rem;border-bottom: 4px solid #4338caCC;"
                        onmouseover="this.style.backgroundColor='#4338ca'; this.style.color='white';"
                        onmouseout="this.style.backgroundColor='white'; this.style.color='#4338ca';">
                        <i class="fas fa-book"></i>
                        <span>Documentation</span>
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>

    <!-- Request Access Modal -->
    <div id="requestAccessModal" style="
        display: none; 
        position: fixed; 
        z-index: 9998; 
        left: 0; 
        top: 0; 
        width: 100%; 
        height: 100%; 
        overflow: auto; 
        background-color: rgba(0,0,0,0.6); 
        backdrop-filter: blur(5px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    ">
        <div style="
            background-color: white; 
            border-radius: 0.5rem; 
            width: 100%; 
            max-width: 500px; 
            <!--box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);-->
            position: relative;
            overflow: hidden;
            animation: fadeIn 0.3s ease-out;
            <!--border: 1px solid #e5e7eb;-->
        ">
            <!-- Gradient Header -->
            <div style="
                background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
                color: white;
                padding: 1.5rem;
                text-align: center;
                position: relative;
                animation: slideIn 0.4s ease-out;
            ">
                <h2 style="
                    font-family: 'Gidole', sans-serif; 
                    font-size: 1.5rem; 
                    margin: 0;
                    color:white;
                    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
                ">
                    Request API Access
                </h2>
                <button onclick="closeModal()" style="
                    position: absolute; 
                    right: 1rem; 
                    top: 50%; 
                    transform: translateY(-50%);
                    background: none;
                    border: none;
                    color: white;
                    font-size: 1.5rem;
                    cursor: pointer;
                    opacity: 0.7;
                    transition: opacity 0.3s;
                " 
                id="close"
                onmouseover="this.style.opacity='1'" 
                onmouseout="this.style.opacity='0.7'">
                    &times;
                </button>
            </div>

            <!-- Form Content -->
            <form id="requestAccessForm" style="
        padding: 2rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        max-width: 500px;
        margin: 0 auto;
        font-family: Arial, sans-serif;
    ">
        <input type="hidden" id="id" required>
        
        <div>
            <label style="
                display: block;
                margin-bottom: 0.5rem;
                color: #4b5563;
                font-weight: 600;
            ">
                IP Address <span style="color: #ef4444;">*</span>
            </label>
            <div style="position: relative;">
                <input 
                    type="text" 
                    id="ipAddress" 
                    required
                    style="
                    width: 100%;
                    padding: 0.75rem 0.75rem 0.75rem 2.5rem;
                    border: 2px solid #e5e7eb;
                    border-radius: 0.5rem;
                    transition: all 0.3s;
                    outline: none;
                "
                placeholder="Enter your static IP address for whitelisting"
                >
            </div>
        </div>

        <div>
            <label style="
                display: block;
                margin-bottom: 0.5rem;
                color: #4b5563;
                font-weight: 600;
            ">
                Use Case <span style="color: #ef4444;">*</span>
            </label>
            <div style="position: relative;">
                <textarea 
                    id="useCase" 
                    required
                    rows="4"
                    style="
                    width: 100%;
                    padding: 0.75rem 0.75rem 0.75rem 2.5rem;
                    border: 2px solid #e5e7eb;
                    border-radius: 0.5rem;
                    transition: all 0.3s;
                    resize: vertical;
                    outline: none;
                "
                placeholder="Describe your intended use of our Market Place API"
                ></textarea>
            </div>
        </div>

        <button 
            type="submit"
            style="
            background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
            color: white;
            padding: 0.75rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        ">
            Submit Request
        </button>
    </form>

            <!-- Subtle Background Pattern -->
            <div style="
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 10px;
                background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
                opacity: 0.5;
            "></div>
        </div>
    </div>
    <div id="alertBox" style="
        display: none;
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        padding: 1rem;
        border-radius: 0.5rem;
        color: white;
        font-weight: bold;
        z-index: 1000;
    "></div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    AOS.init({ duration: 800, easing: "ease-in-out", once: true });

    const modal = document.getElementById("requestAccessModal");
    const form = document.getElementById("requestAccessForm");
    const closeButton = document.getElementById("close");

    const toggleModal = (show) => {
        modal.style.display = show ? "flex" : "none";
    };

    toggleModal(false);

    document.body.addEventListener("click", (event) => {
        const button = event.target.closest("button");
        if (button?.textContent.trim() === "Request Access") {
            document.getElementById("id").value = button.getAttribute("data-id");
            toggleModal(true);
        }
    });

    closeButton.addEventListener("click", () => toggleModal(false));
    
    window.addEventListener("click", (event) => {
        if (event.target === modal) {
            toggleModal(false);
        }
    });

    // form.addEventListener("submit", (e) => {
    //     e.preventDefault();
    //     const ipAddress = document.getElementById("ipAddress").value.trim();
    //     const useCase = document.getElementById("useCase").value.trim();
        
    //     alert(`Request Submitted!\n\nIP Address: ${ipAddress}\n\nUse Case: ${useCase}`);
        
    //     form.reset();
    //     toggleModal(false);
    // });
});

      
</script>
<script>
    document.getElementById('requestAccessForm').addEventListener('submit', function (e) {
        e.preventDefault();
        
        // Get form values
        const ipAddress = document.getElementById('ipAddress').value;
        const useCase = document.getElementById('useCase').value;
        const id = document.getElementById('id').value;

        // Create payload
        const formData = new FormData();
        formData.append('ip_address', ipAddress);
        formData.append('id', id);
        formData.append('use_case', useCase);

        // Debugging (Remove later)
        console.log("Form Data:", { id, ipAddress, useCase });

        // Create XMLHttpRequest
        const xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ route('storeUserApiRequest') }}', true);

        // Set CSRF token for Laravel
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);

        // Set content type
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

        // Handle response
        xhr.onload = function () {
            if (xhr.status === 200 || xhr.status === 201) {
                // Parse response JSON
                const response = JSON.parse(xhr.responseText);
                
                // Show success toast with the response message
                showToast(response.message, "success");

                // Reset the form
                document.getElementById('requestAccessForm').reset();

                // Redirect after 2 seconds
                setTimeout(() => {
                    window.location.href = "{{ route('payment.form') }}";
                }, 2000);
            } else {
                // Show error toast with response message
                const response = JSON.parse(xhr.responseText);
                showToast(response.message || "Error submitting request. Please try again.", "error");
                console.error('Error:', xhr.responseText);
            }
        };

        // Handle network errors
        xhr.onerror = function () {
            showToast("Network error. Please try again.", "error");
        };

        // Convert FormData to URL-encoded string
        const encodedData = Array.from(formData.entries())
            .map(([key, value]) => `${encodeURIComponent(key)}=${encodeURIComponent(value)}`)
            .join('&');

        // Send request
        xhr.send(encodedData);
    });

    function showToast(message, type = 'info') {
        const toastConfig = {
            success: { color: '#4CAF50', icon: '✅' }, // Green
            error: { color: '#F44336', icon: '⚠️' }, // Red
            info: { color: '#2196F3', icon: 'ℹ️' }, // Blue
            warning: { color: '#FF9800', icon: '⚠️' } // Orange
        };
        const config = toastConfig[type] || toastConfig.info;

        Toastify({
            text: `${config.icon} ${message}`,
            duration: 3000,
            gravity: "top",
            position: "center",
            backgroundColor: config.color,
            close: true,
            stopOnFocus: true,
            style: {
                background: config.color,
                color: "#fff",
                borderRadius: "8px",
                padding: "12px 20px",
                fontSize: "16px",
                fontWeight: "500",
                boxShadow: "0 4px 6px rgba(0,0,0,0.1)",
                textAlign: "center",
                maxWidth: "400px",
                width: "90%",
                zIndex: "9999"
            }
        }).showToast();
    }
</script>


@endsection