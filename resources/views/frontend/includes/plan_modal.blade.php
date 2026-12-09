<div class="modal fade plan-modal" id="planModal" tabindex="-1" aria-labelledby="planModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header align-items-start">
                <div>
                    <div class="section-label text-white">Selected Plan</div>
                    <h3 class="modal-title fw-black mt-1" id="planModalTitle">AcomTV Plan</h3>
                    <p class="mb-0 mt-2 text-white-50" id="planModalDescription">Plan details will appear here.
                    </p>
                    <div class="modal-plan-price">
                        <strong id="planMonthlyPrice">$0</strong>
                        <span id="planPricePeriod">/month</span>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 p-md-5">
                <div class="row g-4">
                    <div class="col-lg-7 d-none">
                        <h5 class="fw-bold mb-3">Plan Features</h5>
                        <ul class="modal-feature-list" id="planFeatureList"></ul>
                    </div>
                    <div class="col-lg-12">
                        <div class="payment-summary">
                            <div class="row">
                                <div class="col-lg-6">
                                    <label for="checkoutName" class="form-label fw-bold">Name</label>
                                    <input type="text" class="form-control mb-3" id="checkoutName" placeholder="Enter Your Name" required>
                                </div>
                                <div class="col-lg-6">
                                    <label for="checkoutEmail" class="form-label fw-bold">Email</label>
                                    <input type="email" class="form-control mb-3" id="checkoutEmail" placeholder="you@example.com" required>
                                </div>
                            </div>
                            

                            <label for="checkoutPhone" class="form-label fw-bold">Phone Number</label>
                            <input type="tel" class="form-control mb-3" id="checkoutPhone"
                                placeholder="+1 (555) 123-4567" required value="+1 (555) 123-4567">

                            {{-- <label for="paymentType" class="form-label fw-bold">Payment Type</label> --}}
                            <select class="form-select" id="paymentType" style="display: none;"></select>
                            <div class="payment-total" style="display: none;">
                                <span>Total</span>
                                <strong id="paymentTotal">$0</strong>
                            </div>
                            <p class="small text-muted mb-0 mt-2" style="display: none;" id="paymentNote">Billed monthly.</p>
                        </div>
                        <button type="button" class="btn paypal-btn btn-lg w-100 mt-3" id="paypalButton">
                            Start Now For Free
                        </button>
                        {{-- <p class="small text-muted mb-0 mt-3">PayPal payment integration can be connected here
                            later.</p> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




@section('scripts')
    <script>
        const planModalElement = document.getElementById("planModal");
        const planModal = new bootstrap.Modal(planModalElement);
        const planModalTitle = document.getElementById("planModalTitle");
        const planModalDescription = document.getElementById("planModalDescription");
        const planMonthlyPrice = document.getElementById("planMonthlyPrice");
        const planPricePeriod = document.getElementById("planPricePeriod");
        const planFeatureList = document.getElementById("planFeatureList");
        const paymentType = document.getElementById("paymentType");
        const paymentTotal = document.getElementById("paymentTotal");
        const paymentNote = document.getElementById("paymentNote");
        const checkoutName = document.getElementById("checkoutName");
        const checkoutEmail = document.getElementById("checkoutEmail");
        const checkoutPhone = document.getElementById("checkoutPhone");
        const paypalButton = document.getElementById("paypalButton");



        const flashSuccess = @json(session('success'));
        const flashError = @json(session('error'));
        const packageResponse = @json($packages);
        const packageList = Array.isArray(packageResponse?.data) ?
            packageResponse.data :
            Array.isArray(packageResponse) ?
            packageResponse :
            Object.values(packageResponse || {});
        const planData = packageList.reduce((plans, plan) => {
            plans[String(plan.id)] = plan;
            return plans;
        }, {});
        const billingOptions = {
            one_day: {
                months: 1 / 30,
                label: "Daily",
                note: "Billed once per day.",
                period: "day"
            },
            monthly: {
                months: 1,
                label: "Monthly",
                note: "Billed monthly."
            },
            quarterly: {
                months: 3,
                label: "Quarterly",
                note: "Billed every 3 months."
            },
            quaterly: {
                months: 3,
                label: "Quarterly",
                note: "Billed every 3 months."
            },
            half_yearly: {
                months: 6,
                label: "Half yearly",
                note: "Billed every 6 months."
            },
            "half-yearly": {
                months: 6,
                label: "Half yearly",
                note: "Billed every 6 months."
            },
            yearly: {
                months: 12,
                label: "Yearly",
                note: "Billed once per year."
            }
        };
        const billingOrder = ["one_day", "monthly", "quarterly", "quaterly", "half_yearly", "half-yearly", "yearly"];
        let selectedPlan = null;


        if (flashSuccess) {
            showAlert("Success", flashSuccess);
        }

        if (flashError) {
            showAlert("Error", flashError);
        }

        console.log('flashSuccess : ', flashSuccess);
        console.log('flashError : ', flashError);
    </script>
@endsection
