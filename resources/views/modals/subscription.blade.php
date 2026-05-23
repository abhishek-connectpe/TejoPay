<!-- Add this to your Blade file -->

<!-- Bootstrap CSS -->
<!--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">-->
<!-- Font Awesome for icons -->
<!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">-->

<style>

    .modal-backdrop.show {
        opacity: 0.8;
    }
    
    .plan-card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    
    .plan-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }
    
    .plan-header {
        padding: 20px;
        color: white;
    }
    
    .monthly-plan .plan-header {
        background: linear-gradient(135deg, #6078ea, #17ead9);
    }
    
    .half-yearly-plan .plan-header {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
    }
    
    .yearly-plan .plan-header {
        background: linear-gradient(135deg, #7b4397, #dc2430);
    }
    
    .plan-price {
        font-size: 2.5rem;
        font-weight: 700;
    }
    
    .plan-body {
        padding: 20px;
    }
    
    .feature-list li {
        margin-bottom: 12px;
    }
    
    .feature-list i {
        margin-right: 10px;
    }
    
    .select-plan-btn {
        width: 100%;
        padding: 12px;
        border-radius: 50px;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .monthly-plan .select-plan-btn {
        background: linear-gradient(135deg, #6078ea, #17ead9);
        color: white;
    }
    
    .half-yearly-plan .select-plan-btn {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
        color: white;
    }
    
    .yearly-plan .select-plan-btn {
        background: linear-gradient(135deg, #7b4397, #dc2430);
        color: white;
    }
    
    .select-plan-btn:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
    
    .skip-btn {
        color: #6c757d;
        text-decoration: none;
        font-size: 1rem;
        padding: 10px 20px;
        border-radius: 50px;
        border: 1px solid #6c757d;
        transition: all 0.3s ease;
    }
    
    .skip-btn:hover {
        background-color: #f8f9fa;
    }
    
    .most-popular {
        position: absolute;
        top: 0;
        right: 0;
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 5px 10px;
        font-weight: 600;
        font-size: 0.8rem;
        border-bottom-left-radius: 10px;
    }
    
    .subscription-modal .modal-content {
        border-radius: 20px;
        border: none;
    }
    
    .gst-note {
        font-size: 0.8rem;
        color: #6c757d;
    }
    
    .no-scroll {
        overflow: hidden;
    }
   
</style>

<!-- Subscription Modal -->
<div class="modal fade subscription-modal" id="subscriptionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="subscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen" style="width: 100vw; height: 100vh; margin: 0; max-width: 100%; max-height: 100%;">
        <div class="modal-content" style="border-radius: 2px; height: 100%;" >
            <div class="modal-header border-0">
                <h5 class="modal-title fs-3 fw-bold" id="subscriptionModalLabel">Choose Your Subscription Plan</h5>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="row mb-4">
                        <div class="col-12 text-center mb-4">
                            <h2 class="display-5 fw-bold">Unlock Premium Features</h2>
                            <p class="lead text-muted">Select the plan that works best for you</p>
                        </div>
                    </div>
                    
                    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
                        <!-- Monthly Plan -->
                        <div class="col">
                            <div class="card plan-card monthly-plan shadow">
                                <div class="plan-header text-center position-relative">
                                    <h3 class="mb-0">Monthly</h3>
                                    <div class="plan-price my-3">₹7,000</div>
                                    <p class="gst-note mb-0">+ GST applicable</p>
                                </div>
                                <div class="plan-body">
                                    <ul class="feature-list list-unstyled">
                                        <li><i class="fas fa-check-circle text-success"></i> Access to all features</li>
                                        <li><i class="fas fa-check-circle text-success"></i> 24/7 customer support</li>
                                        <li><i class="fas fa-check-circle text-success"></i> Regular updates</li>
                                        <li><i class="fas fa-check-circle text-success"></i> Cancel anytime</li>
                                    </ul>
                                    <form action="" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan" value="monthly">
                                        <input type="hidden" name="price" value="7000">
                                        <button type="submit" class="select-plan-btn mt-3">Select Plan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Half Yearly Plan -->
                        <div class="col">
                            <div class="card plan-card half-yearly-plan shadow">
                                <div class="plan-header text-center position-relative">
                                    <span class="most-popular">Most Popular</span>
                                    <h3 class="mb-0">Half Yearly</h3>
                                    <div class="plan-price my-3">₹30,000</div>
                                    <p class="gst-note mb-0">+ GST applicable</p>
                                </div>
                                <div class="plan-body">
                                    <ul class="feature-list list-unstyled">
                                        <li><i class="fas fa-check-circle text-success"></i> All monthly features</li>
                                        <li><i class="fas fa-check-circle text-success"></i> Priority customer support</li>
                                        <li><i class="fas fa-check-circle text-success"></i> Advanced analytics</li>
                                        <li><i class="fas fa-check-circle text-success"></i> 16% discount compared to monthly</li>
                                    </ul>
                                    <form action="" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan" value="half-yearly">
                                        <input type="hidden" name="price" value="30000">
                                        <button type="submit" class="select-plan-btn mt-3">Select Plan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Yearly Plan -->
                        <div class="col">
                            <div class="card plan-card yearly-plan shadow">
                                <div class="plan-header text-center">
                                    <h3 class="mb-0">Yearly</h3>
                                    <div class="plan-price my-3">₹50,000</div>
                                    <p class="gst-note mb-0">+ GST applicable</p>
                                </div>
                                <div class="plan-body">
                                    <ul class="feature-list list-unstyled">
                                        <li><i class="fas fa-check-circle text-success"></i> All half-yearly features</li>
                                        <li><i class="fas fa-check-circle text-success"></i> VIP customer support</li>
                                        <li><i class="fas fa-check-circle text-success"></i> Custom integrations</li>
                                        <li><i class="fas fa-check-circle text-success"></i> 30% discount compared to monthly</li>
                                    </ul>
                                    <form action="" method="POST">
                                        @csrf
                                        <input type="hidden" name="plan" value="yearly">
                                        <input type="hidden" name="price" value="50000">
                                        <button type="submit" class="select-plan-btn mt-3">Select Plan</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12 text-center">
                            <a href="javascript:void(0);" id="skipButton" class="skip-btn">Skip for now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery and Bootstrap JS -->
<!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Show modal on page load
    var subscriptionModal = new bootstrap.Modal(document.getElementById('subscriptionModal'));
    subscriptionModal.show();

    // Add no-scroll class to body
    document.body.classList.add('no-scroll');

    // Handle skip button click
    document.getElementById('skipButton').addEventListener('click', function (e) {
        e.preventDefault();
        subscriptionModal.hide();

        // Remove no-scroll class from body
        document.body.classList.remove('no-scroll');

        // Redirect to home page or any other page (uncomment below if needed)
        // window.location.href = '/home'; 
    });
});

</script>