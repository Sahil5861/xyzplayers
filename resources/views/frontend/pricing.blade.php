@extends('frontend.layout')
@section('main')
    <section id="packages" class="section-pad">
        <div class="container">
            <div class="text-center mx-auto mb-4 reveal" style="max-width: 720px;">
                <div class="section-label">Pricing Plans</div>

                <h2 class="section-title">
                    Choose the Right Plan for Your Needs
                </h2>

                <p class="section-copy">
                    Explore our flexible subscription plans, compare features and pricing,
                    and select the option that best suits your requirements.
                </p>
            </div>


            @php
                $billingOrder = ['monthly', 'half_yearly', 'yearly'];

                $allTypes = collect();

                foreach ($packages as $pkg) {
                    $allTypes = $allTypes->merge(collect($pkg['plan_prices'])->keys());
                }

                $allTypes = $allTypes
                    ->filter(fn($type) => in_array($type, $billingOrder))
                    ->unique()
                    ->sortBy(fn($type) => array_search($type, $billingOrder))
                    ->values();

                $defaultGlobalType = $allTypes->contains('monthly') ? 'monthly' : $allTypes->first();

                $tableData = [];

                foreach ($packages as $package) {
                    $priceMap = [];
                    $featureMap = [];

                    foreach ($package['plan_prices'] as $type => $prices) {
                        $priceMap[$type] = collect($prices)
                            ->map(function ($price) use ($package) {
                                $features = collect($package['features_by_price_id'][$price->id] ?? [])
                                    ->pluck('name')
                                    ->values()
                                    ->all();

                                return [
                                    'id' => $price->id,
                                    'price' => (float) $price->price,
                                    'days' => $price->days,
                                    'features' => $features,
                                ];
                            })
                            ->values()
                            ->all();

                        // Features across all pricing tiers of this billing type
                        $featureMap[$type] = collect($priceMap[$type])
                            ->flatMap(fn($price) => $price['features'])
                            ->unique()
                            ->values()
                            ->all();
                    }

                    $tableData[] = [
                        'id' => $package['id'],
                        'name' => $package['name'],
                        'tagline' => $package['short_desc'],
                        'prices' => $priceMap,
                        'features' => $featureMap,
                    ];
                }
            @endphp



            <div class="text-center mb-5 reveal">
                <div class="billing-toggle" id="globalBillingToggle">

                    @foreach ($allTypes as $type)
                        <button type="button" class="billing-toggle-btn {{ $type === $defaultGlobalType ? 'active' : '' }}"
                            data-type="{{ $type }}" onclick="switchGlobalBilling('{{ $type }}')">
                            {{ ucfirst(str_replace('_', ' ', $type)) }}
                        </button>
                    @endforeach

                </div>
            </div>

            <div id="planComparisonWrapper" class="plan-table-wrapper reveal"></div>

            <script id="planTableData" type="application/json">
                {!! json_encode([
                    'defaultType' => $defaultGlobalType,
                    'packages' => $tableData,
                ]) !!}
            </script>
        </div>


        <!-- New Assign Plan Modal -->
        <div class="modal fade plan-modal" id="assignPlanModal" tabindex="-1" aria-labelledby="assignPlanModalTitle"
            aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered modal-lg">

                <div class="modal-content">

                    <div class="modal-header align-items-start">
                        <div>
                            <div class="section-label text-white">Assign Plan</div>

                            <h3 class="modal-title fw-black mt-1" id="assignPlanModalTitle">
                                Selected Plan
                            </h3>

                            <p class="mb-0 mt-2 text-white-50" id="assignPlanDescription">
                                Plan details will appear here.
                            </p>

                            <div class="modal-plan-price">
                                <strong id="assignPlanPrice">$0.00</strong>
                                <span id="assignPlanPeriod">/month</span>
                            </div>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body p-4 p-md-5">

                        <h5 class="fw-bold mb-3">Plan Features</h5>

                        <ul class="modal-feature-list" id="assignPlanFeatures"></ul>

                        <div class="payment-summary">

                            <div class="payment-total">
                                <span>Total</span>
                                <strong id="assignPlanTotal">$0.00</strong>
                            </div>

                            <p class="small text-muted mt-2 mb-0" id="assignPlanNote"></p>

                        </div>

                        <button type="button" class="btn paypal-btn btn-lg w-100 mt-3" id="confirmAssignPlan">

                            Assign Plan

                        </button>

                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        const tableData = JSON.parse(
            document.getElementById('planTableData').textContent
        );

        const PLAN_DATA = tableData.packages;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                } [char];
            });
        }

        function switchGlobalBilling(type) {

            // Update active billing tab
            document.querySelectorAll('#globalBillingToggle .billing-toggle-btn')
                .forEach(button => {
                    button.classList.toggle(
                        'active',
                        button.dataset.type === type
                    );
                });

            // renderComparisonTable(type);
            renderComparisonTable(type)
        }



        function renderComparisonTable(type) {
            const data = loadPlanTableData();

            const packages = data.packages || [];
            const wrapper = document.getElementById("planComparisonWrapper");

            if (!wrapper || !packages.length) {
                return;
            }

            // Flatten all packages and their prices into separate columns
            const planColumns = [];

            packages.forEach((pkg) => {
                const prices = pkg.prices?.[type] || [];

                prices.forEach((priceRow) => {
                    planColumns.push({
                        packageId: pkg.id,
                        packageName: pkg.name,
                        tagline: pkg.tagline,
                        popular: pkg.popular,
                        priceId: priceRow.id,
                        price: priceRow.price,
                        days: priceRow.days,
                        features: priceRow.features || []
                    });
                });
            });

            if (!planColumns.length) {
                wrapper.innerHTML = '<div class="alert alert-info">No plans available for this billing period.</div>';
                return;
            }

            // Get unique features across all price tiers
            const rows = [
                ...new Set(
                    planColumns.flatMap(plan => plan.features)
                )
            ];

            const colsTemplate =
                "240px repeat(" + planColumns.length + ", minmax(160px, 1fr))";

            // Header columns
            const headerCells = planColumns.map((plan, i) => {
                const price = plan.price;

                const priceHtml =
                    price !== undefined && price !== null ?
                    '<strong>$' + Number(price).toFixed(2) + '</strong>' +
                    '<span> /' + type.replace(/_/g, " ") + '</span>' :
                    '<strong>N/A</strong>';

                const disabled =
                    price === undefined || price === null ?
                    "disabled" :
                    "";

                const popularClass = plan.popular ? "popular" : "";

                const popularTag = plan.popular ?
                    '<div class="popular-tag">Most Popular</div>' :
                    "";

                return `
                    <div class="plan-header-cell ${popularClass}"
                        style="--col-accent:${columnAccents[i % columnAccents.length]}">

                        ${popularTag}

                        <h3>${escapeHtml(plan.packageName)}</h3>

                        ${plan.tagline
                            ? `<p class="text-muted" style="font-size:12px;margin-bottom:0;">
                                                    ${escapeHtml(plan.tagline)}
                                                </p>`
                            : ""
                        }

                        <div class="plan-header-price">
                            ${priceHtml}
                        </div>

                        <button class="btn assign-btn"
                            data-plan-id="${plan.packageId}"
                            data-plan-price-id="${plan.priceId}"
                            data-primary-payment-type="${type}"
                            ${disabled}>

                            ${disabled ? "Not available" : "Use this plan"}

                        </button>
                    </div>
                `;
            }).join("");

            // Feature rows
            const bodyRows = rows.map((featureName, idx) => {

                const cells = planColumns.map((plan) => {

                    const has = plan.features.includes(featureName);

                    return `
                        <div class="plan-cell">
                            ${has
                                ? '<i class="bi bi-check-circle-fill"></i>'
                                : ''
                            }
                        </div>
                    `;
                }).join("");

                return `
                    <div class="plan-table-row">

                        <div class="plan-row-label">
                            <span class="plan-row-index">
                                ${String(idx + 1).padStart(2, "0")}
                            </span>

                            ${escapeHtml(featureName)}
                        </div>

                        ${cells}

                    </div>
                `;
            }).join("");

            // Same existing UI structure
            wrapper.innerHTML = `
                <div class="plan-table" style="--plan-cols:${colsTemplate}">

                    <div class="plan-table-header">

                        <div class="plan-label-cell">
                            Plans &amp; features
                        </div>

                        ${headerCells}

                    </div>

                    ${bodyRows}

                </div>
            `;

            const urlParams = new URLSearchParams(window.location.search);
            const userPin = urlParams.get("pin") || "";
            const from = urlParams.get("source") || "";
            // Bind purchase buttons
            wrapper.querySelectorAll(".assign-btn").forEach((button) => {

                button.addEventListener("click", () => {

                    openAssignModal(
                        button.dataset.planId,
                        button.dataset.primaryPaymentType,
                        button.dataset.planPriceId,
                        userPin,
                        from
                    );

                });

            });
        }


        // Render default billing duration
        document.addEventListener('DOMContentLoaded', function() {

            switchGlobalBilling(tableData.defaultType);

        });



        let assignSelectedPlan = null;
        let assignSelectedPrice = null;
        let assignUserPin = null;
        let mysource = null;

        function openAssignModal(planId, paymentType, planPriceId, userPin, source) {

            const plan = planData[String(planId)];

            if (!plan) {
                console.error("Plan not found:", planId);
                return;
            }

            const prices = plan.plan_prices?.[paymentType] ||
                plan.prices?.[paymentType] || [];

            const priceRow = prices.find(price =>
                String(price.id) === String(planPriceId)
            );

            if (!priceRow) {
                console.error("Pricing record not found:", planPriceId);
                return;
            }

            assignSelectedPlan = plan;
            assignSelectedPrice = priceRow;
            assignUserPin = userPin;
            mysource = source;

            const price = Number(priceRow.price || 0);

            document.getElementById("assignPlanModalTitle").textContent =
                plan.packageName;

            document.getElementById("assignPlanDescription").textContent =
                plan.short_desc || "Selected plan details";

            document.getElementById("assignPlanPrice").textContent =
                formatCurrency(price);

            document.getElementById("assignPlanPeriod").textContent =
                "/" + getBillingPeriod(paymentType);

            document.getElementById("assignPlanTotal").textContent =
                formatCurrency(price);

            document.getElementById("assignPlanNote").textContent =
                "Billing period: " + getBillingPeriod(paymentType);

            const features = priceRow.features || [];

            document.getElementById("assignPlanFeatures").innerHTML =
                features.map(feature => `
            <li>
                <i class="bi bi-check-circle-fill"></i>
                ${escapeHtml(feature)}
            </li>
        `).join("");

            // Open NEW modal only
            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("assignPlanModal")
            ).show();
        }




        document.getElementById("confirmAssignPlan").addEventListener("click", async function() {

            if (!assignSelectedPlan || !assignSelectedPrice) {
                return;
            }

            const button = this;

            button.disabled = true;
            button.textContent = "Redirecting to PayPal...";

            const payload = {
                user_pin: assignUserPin,
                source: mysource,
                plan_id: assignSelectedPlan.id,
                plan_price_id: assignSelectedPrice.id,
                payment_type: assignSelectedPrice.payment_type,
                price: assignSelectedPrice.price,
                days: assignSelectedPrice.days
            };

            console.log("Subscription payload:", payload);

            try {

                const baseurl = 'https://dash.xyzplayers.com/api/v3';
                const response = await fetch(`${baseurl}/app-subscription/subscribe`, {
                    method: "POST",

                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },

                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || "Subscription failed.");
                }

                if (!result.approval_url) {
                    throw new Error("PayPal approval URL not found.");
                }

                // Close assign modal
                const modalElement = document.getElementById("assignPlanModal");

                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    modal.hide();
                }

                // Redirect user to PayPal
                window.location.href = result.approval_url;

            } catch (error) {

                console.error("Subscription error:", error);

                showAlert(error.message || "Something went wrong.", "danger");

            } finally {

                button.disabled = false;
                button.textContent = "Assign Plan";

            }

        });
    </script>
    <style>
        .pkg-tabs {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .pkg-tab {
            padding: 4px 13px;
            border-radius: 99px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }

        .pkg-tab:hover {
            border-color: #10b981;
            color: #059669;
        }

        .pkg-tab.active {
            background: #059669;
            border-color: #059669;
            color: #fff;
        }
    </style>



    <div class="custom-alert" id="customAlert" role="status" aria-live="polite">
        <div class="alert-card">
            <i class="bi bi-check-circle-fill"></i>
            <div>
                <strong id="alertTitle">Success</strong>
                <div id="alertMessage">Your request has been received.</div>
            </div>
        </div>
    </div>
@endsection
