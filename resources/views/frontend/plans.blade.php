@extends('frontend.user-dashboard')

@section('title', 'Manage Plans')

@section('page_title')
    Manage Plans
@endsection

@section('page_description')
    Upgrade or change your subscription plan anytime.
@endsection

@push('css')
    <style>
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            align-items: stretch;
        }
f
        .plan-card {
            background: #fff;
            border: 1.5px solid #e5e7eb;
            border-radius: 20px;
            padding: 28px 24px;
            display: flex;
            flex-direction: column;
            transition: box-shadow .2s, border-color .2s, transform .2s;
            position: relative;
        }

        .plan-card:hover {
            box-shadow: 0 8px 32px rgba(0, 0, 0, .08);
            transform: translateY(-2px);
        }

        .plan-card.is-current {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .12);
        }

        .current-badge {
            position: absolute;
            top: 0px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #10b981, #0891b2);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 99px;
            letter-spacing: .05em;
            white-space: nowrap;
        }

        .plan-name {
            font-size: 1.1rem;
            font-weight: 800;
            color: #111827;
            margin: 0 0 4px;
        }

        .plan-desc {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 16px;
            line-height: 1.5;
        }

        .plan-price-wrap {
            margin-bottom: 12px;
        }

        .plan-price {
            font-size: 2rem;
            font-weight: 900;
            color: #111827;
        }

        .plan-period {
            font-size: 14px;
            color: #9ca3af;
            margin-left: 3px;
        }

        .pkg-tabs {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-bottom: 16px;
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

        .plan-features {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
            flex: 1;
        }

        .plan-features li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: #374151;
            padding: 5px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .plan-features li:last-child {
            border-bottom: none;
        }

        .plan-features li svg {
            flex-shrink: 0;
        }

        .plan-cta-btn {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            margin-top: auto;
        }

        .plan-cta-btn.btn-select {
            background: linear-gradient(135deg, #059669, #0891b2);
            color: #fff;
        }

        .plan-cta-btn.btn-select:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(5, 150, 105, .3);
        }

        .plan-cta-btn.btn-current {
            background: #f0fdf4;
            color: #059669;
            border: 1.5px solid #86efac;
            cursor: default;
        }

        .plan-cta-btn.btn-upgrade {
            background: linear-gradient(135deg, #f59e0b, #ef4444);
            color: #fff;
        }

        .plan-cta-btn.btn-upgrade:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, .3);
        }

        /* Current plan summary bar */
        .current-plan-bar {
            background: linear-gradient(135deg, rgba(16, 185, 129, .08), rgba(8, 145, 178, .06));
            border: 1.5px solid rgba(16, 185, 129, .2);
            border-radius: 16px;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 32px;
        }

        .current-plan-bar .cpb-label {
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 2px;
        }

        .current-plan-bar .cpb-value {
            font-size: 15px;
            font-weight: 800;
            color: #111827;
        }

        .cpb-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dcfce7;
            color: #15803d;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 99px;
            border: 1px solid #86efac;
        }
    </style>
@endpush

@section('content')

    {{-- Current plan summary bar --}}
    @if ($subscription)
        <div class="current-plan-bar">
            <div style="display:flex; gap:32px; flex-wrap:wrap;">
                <div>
                    <div class="cpb-label">Current Plan</div>
                    <div class="cpb-value">{{ data_get($subscription, 'plan.name', '—') }}</div>
                </div>
                <div>
                    <div class="cpb-label">Billing Cycle</div>
                    <div class="cpb-value">
                        {{ ucfirst(str_replace('_', ' ', data_get($subscription, 'billing_cycle', '—'))) }}</div>
                </div>
                <div>
                    <div class="cpb-label">Amount</div>
                    <div class="cpb-value">${{ number_format((float) data_get($subscription, 'amount', 0), 2) }}</div>
                </div>
                <div>
                    <div class="cpb-label">Next Billing</div>
                    <div class="cpb-value">
                        @if (data_get($subscription, 'next_billing_date'))
                            {{ date('d M Y', strtotime($subscription->next_billing_date)) }}
                        @else
                            —
                        @endif
                    </div>
                </div>
            </div>
            <span class="cpb-badge">
                <i class="bi bi-check-circle-fill"></i>
                {{ ucfirst(data_get($subscription, 'status', 'inactive')) }}
            </span>
        </div>
    @else
        <div class="alert"
            style="background:#fef3c7; border:1px solid #fbbf24; border-radius:12px; padding:14px 20px; margin-bottom:28px; color:#92400e; font-weight:600;">
            <i class="bi bi-info-circle me-2"></i>
            You don't have an active subscription. Choose a plan below to get started.
        </div>
    @endif

    {{-- Plans Grid --}}
    @php
        $billingOrder = ['one_day', 'monthly', 'half_yearly', 'yearly'];

        $currentPlanPriceId = data_get($subscription, 'plan_price_id');
        $currentBillingCycle = data_get($subscription, 'billing_cycle');

        $availableTypes = collect($packages)
            ->flatMap(function ($package) {
                return collect($package['plan_prices'] ?? [])
                    ->keys()
                    ->all();
            })
            ->unique()
            ->filter(fn($type) => in_array($type, $billingOrder))
            ->sortBy(fn($type) => array_search($type, $billingOrder))
            ->values();

        $defaultType = $availableTypes->contains('monthly') ? 'monthly' : $availableTypes->first();

        // print_r($availableTypes);
        // echo $defaultType;
        // exit;

    @endphp

    <div class="pricing-section">

        {{-- Billing Tabs --}}
        <div class="pkg-tabs billing-tabs mb-4" id="billingTabs">

            @foreach ($availableTypes as $type)
                <button type="button" class="pkg-tab {{ $type === $defaultType ? 'active' : '' }}"
                    onclick="switchBillingCycle('{{ $type }}')" data-type="{{ $type }}">

                    {{ ucfirst(str_replace('_', ' ', $type)) }}

                </button>
            @endforeach

        </div>


        {{-- Pricing Cards --}}
        @foreach ($availableTypes as $type)
            <div class="plans-grid billing-panel" id="billing-panel-{{ $type }}"
                style="{{ $type === $defaultType ? '' : 'display:none;' }}">

                @foreach ($packages as $package)
                    @php
                        $pkgId = $package['id'];

                        $prices = collect($package['plan_prices'][$type] ?? []);

                        $featuresByPriceId = $package['features_by_price_id'] ?? [];
                    @endphp

                    @foreach ($prices as $price)
                        @php
                            $priceId = $price->id;

                            $features = $featuresByPriceId[$priceId] ?? [];

                            $isCurrent =
                                (string) $currentPlanPriceId === (string) $priceId && $currentBillingCycle === $type;
                        @endphp

                        <div class="plan-card p-4 {{ $isCurrent ? 'is-current' : '' }}" id="card-{{ $priceId }}"
                            data-plan-id="{{ $pkgId }}" data-plan-price-id="{{ $priceId }}">

                            @if ($isCurrent)
                                <div class="current-badge">
                                    ✓ Current Plan
                                </div>
                            @endif

                            <h3 class="plan-name">
                                {{ $package['name'] }}
                            </h3>

                            <p class="plan-desc">
                                {{ $package['short_desc'] }}
                            </p>

                            {{-- Price --}}
                            <div class="plan-price-wrap">

                                <span class="plan-price">
                                    ${{ number_format((float) $price->price, 2) }}
                                </span>

                                <span class="plan-period">
                                    /{{ str_replace('_', ' ', $type) }}
                                </span>

                            </div>

                            {{-- Price option label --}}
                            <div class="text-muted small mb-3">
                                @if ($price->payment_type === 'monthly')
                                    @if (count($prices) > 1)
                                        Option {{ $loop->iteration }}
                                    @endif
                                @endif
                            </div>

                            {{-- Features --}}
                            <ul class="plan-features">

                                @forelse ($features as $feature)
                                    <li>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            style="flex-shrink:0">

                                            <circle cx="12" cy="12" r="12" fill="#10b981" />

                                            <polyline points="6 12 10 16 18 8" stroke="white" stroke-width="2.2"
                                                stroke-linecap="round" fill="none" />
                                        </svg>

                                        {{ $feature['name'] }}
                                    </li>

                                @empty

                                    <li class="text-muted">
                                        No features available.
                                    </li>
                                @endforelse

                            </ul>

                            {{-- CTA --}}
                            <button type="button" class="plan-cta-btn {{ $isCurrent ? 'btn-current' : 'btn-select' }}"
                                data-plan-id="{{ $pkgId }}" data-plan-price-id="{{ $priceId }}"
                                data-payment-type="{{ $type }}"
                                data-paypal-plan-id="{{ $price->paypal_plan_id ?? '' }}"
                                {{ $isCurrent ? 'disabled' : '' }} onclick="{{ $isCurrent ? '' : 'selectPlan(this)' }}">

                                @if ($isCurrent)
                                    <i class="bi bi-check2-circle me-2"></i>
                                    Current Plan
                                @else
                                    <i class="bi bi-arrow-up-circle me-2"></i>
                                    Select Plan
                                @endif

                            </button>

                        </div>
                    @endforeach
                @endforeach

            </div>
        @endforeach

    </div>
    {{-- Confirm Plan Modal --}}
    <div id="confirm-modal"
        style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.45);
            z-index:9999; align-items:center; justify-content:center; padding:15px;">

        <div
            style="background:#fff; border-radius:20px; padding:28px;
        max-width:460px; width:100%; max-height:90vh; overflow-y:auto;
        box-shadow:0 20px 60px rgba(0,0,0,.2);">

            <h4 style="font-weight:800; margin:0 0 8px; color:#111827;">
                Confirm Plan Change
            </h4>

            <p id="modal-desc" style="color:#6b7280; font-size:14px; margin-bottom:20px;">
                You are about to switch plans.
            </p>

            {{-- Plan Details --}}
            <div style="background:#f9fafb; border-radius:12px; padding:16px; margin-bottom:20px;">

                <div style="display:flex; justify-content:space-between; gap:10px; margin-bottom:10px;">
                    <span style="font-size:13px; color:#6b7280;">Package</span>
                    <strong id="modal-plan-name" style="font-size:13px; text-align:right;"></strong>
                </div>

                <div style="display:flex; justify-content:space-between; gap:10px; margin-bottom:10px;">
                    <span style="font-size:13px; color:#6b7280;">Billing Cycle</span>
                    <strong id="modal-billing" style="font-size:13px; text-align:right;"></strong>
                </div>

                <div style="display:flex; justify-content:space-between; gap:10px;">
                    <span style="font-size:13px; color:#6b7280;">Amount</span>
                    <strong id="modal-amount" style="font-size:15px; color:#059669;"></strong>
                </div>
            </div>

            {{-- Selected Features --}}
            <div style="margin-bottom:22px;">
                <h6 style="font-weight:700; font-size:14px; margin-bottom:12px;">
                    Included Features
                </h6>

                <ul id="modal-features" style="list-style:none; padding:0; margin:0; display:grid; gap:8px;">
                </ul>
            </div>

            {{-- Buttons --}}
            <div style="display:flex; gap:10px;">

                <button type="button" onclick="closeModal()"
                    style="flex:1; padding:11px; border-radius:10px;
                border:1.5px solid #e5e7eb; background:#fff;
                color:#111;
                font-weight:600; font-size:14px; cursor:pointer;">
                    Cancel
                </button>

                <form id="confirm-form" method="POST" onsubmit="handleFormSubmit(event)" style="flex:1;">

                    @csrf

                    <input type="hidden" name="user_id" id="user_id" value="{{ $user->id }}">
                    <input type="hidden" name="user_email" id="user_email" value="{{ $user->email }}">

                    <input type="hidden" name="plan_id" id="form-plan-id">
                    <input type="hidden" name="plan_price_id" id="form-plan-price-id">

                    <input type="hidden" name="payment_type" id="form-payment-type">
                    <input type="hidden" name="paypal_plan_id" id="form-paypal-plan-id">

                    <button type="submit" id="confirm-submit"
                        style="width:100%; padding:11px; border-radius:10px;
                    border:none; background:linear-gradient(135deg,#059669,#0891b2);
                    color:#fff; font-weight:700; font-size:14px; cursor:pointer;">

                        <i class="bi bi-check2-circle me-1"></i>
                        Confirm
                    </button>

                </form>
            </div>
        </div>
    </div>

    {{-- JS data --}}
    <script>
        const CURRENT_PLAN_ID = @json($currentPlanId ?? null);
        const CURRENT_BILLING = @json($currentBillingCycle ?? '');

        const PLAN_DATA = {
            @foreach ($packages as $package)
                {{ $package['id'] }}: {
                    id: {{ $package['id'] }},
                    name: @json($package['name']),

                    prices: {
                        @foreach ($package['plan_prices'] as $type => $prices)
                            @json($type): [
                                @foreach (collect($prices) as $price)
                                    {
                                        id: {{ $price->id }},
                                        planId: {{ $price->plan_id }},
                                        type: @json($price->payment_type),
                                        amount: {{ (float) $price->price }},
                                        paypalPlanId: @json($price->paypal_plan_id ?? ''),
                                        days: {{ (int) ($price->days ?? 30) }}
                                    },
                                @endforeach
                            ],
                        @endforeach
                    },

                    featuresByPriceId: {
                        @foreach ($package['features_by_price_id'] ?? [] as $priceId => $features)
                            @json((string) $priceId): [
                                @foreach ($features as $feature)
                                    @json($feature['name']),
                                @endforeach
                            ],
                        @endforeach
                    }
                },
            @endforeach
        };


        /**
         * Switch global billing cycle tabs
         */
        function switchBillingCycle(type) {

            // Hide all billing panels
            document.querySelectorAll('.billing-panel').forEach(panel => {
                panel.style.display = 'none';
            });

            // Show selected billing panel
            const selectedPanel = document.getElementById('billing-panel-' + type);

            if (selectedPanel) {
                selectedPanel.style.display = 'grid';
            }

            // Update active billing tab
            document.querySelectorAll('#billingTabs .pkg-tab').forEach(tab => {
                tab.classList.toggle('active', tab.dataset.type === type);
            });
        }


        document.addEventListener('DOMContentLoaded', function() {

            const activeTab = document.querySelector('#billingTabs .pkg-tab.active');

            if (activeTab) {
                switchBillingCycle(activeTab.dataset.type);
            }

        });


        /**
         * Format price
         */
        function formatPrice(amount) {
            return Number(amount || 0).toFixed(2);
        }


        /**
         * Billing cycle label
         */
        function formatBilling(type) {
            return type.replace(/_/g, ' ').toUpperCase();
        }


        /**
         * Render features
         */
        function renderFeatures(features) {
            if (!features || !features.length) {
                return '<li style="color:#9ca3af;font-size:13px;">No features listed.</li>';
            }

            return features.map(name => `
            <li style="display:flex;align-items:center;gap:8px;font-size:14px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                    style="flex-shrink:0;">
                    <circle cx="12" cy="12" r="12" fill="#10b981"/>
                    <polyline points="6 12 10 16 18 8"
                        stroke="white" stroke-width="2.2"
                        stroke-linecap="round" fill="none"/>
                </svg>
                <span>${escapeHtml(name)}</span>
            </li>
        `).join('');
        }


        /**
         * Prevent HTML injection in feature names
         */
        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value ?? '';
            return div.innerHTML;
        }


        /**
         * Switch billing cycle inside package card
         */
        function switchPlan(pkgId, type) {
            const data = PLAN_DATA[pkgId];

            if (!data) return;

            const prices = data.prices[type] || [];

            if (!prices.length) {
                console.warn('No prices available for:', pkgId, type);
                return;
            }

            // Default selected tier for this billing cycle
            const priceData = prices[0];

            // Update price
            document.getElementById('price-' + pkgId).textContent =
                '$' + formatPrice(priceData.amount);

            document.getElementById('period-' + pkgId).textContent =
                '/' + type.replace(/_/g, ' ');

            // Update exact price tier features
            const list = document.getElementById('features-' + pkgId);

            if (list) {
                const features = data.featuresByPriceId[String(priceData.id)] || [];
                list.innerHTML = renderFeatures(features);
            }

            // Update billing tabs
            document.querySelectorAll('#tabs-' + pkgId + ' .pkg-tab')
                .forEach(tab => {
                    tab.classList.toggle('active', tab.dataset.type === type);
                });

            // Update CTA data
            const cta = document.getElementById('cta-' + pkgId);

            if (!cta) return;

            cta.dataset.planId = data.id;
            cta.dataset.planPriceId = priceData.id;
            cta.dataset.paymentType = type;
            cta.dataset.paypalPlanId = priceData.paypalPlanId || '';
            cta.dataset.amount = priceData.amount;

            updateCurrentPlanButton(cta, data.id, priceData);
        }


        /**
         * Current plan detection
         */
        function updateCurrentPlanButton(cta, pkgId, priceData) {
            const card = document.getElementById('card-' + pkgId);

            // If current subscription stores PlanPrice ID, compare that instead.
            const currentPlanPriceId = @json($currentPlanPriceId ?? null);

            const nowCurrent =
                currentPlanPriceId != null ?
                String(priceData.id) === String(currentPlanPriceId) :
                (
                    String(pkgId) === String(CURRENT_PLAN_ID) &&
                    priceData.type === CURRENT_BILLING
                );

            if (nowCurrent) {
                cta.className = 'plan-cta-btn btn-current';
                cta.disabled = true;
                cta.innerHTML = '<i class="bi bi-check2-circle me-2"></i> Current Plan';
                cta.onclick = null;

                if (card) card.classList.add('is-current');
            } else {
                cta.className = 'plan-cta-btn btn-select';
                cta.disabled = false;
                cta.innerHTML = '<i class="bi bi-arrow-up-circle me-2"></i> Select Plan';
                cta.onclick = () => selectPlan(cta);

                if (card) card.classList.remove('is-current');
            }
        }


        /**
         * Select plan and open confirmation modal
         */
        function selectPlan(btn) {
            const pkgId = btn.dataset.planId;
            const planPriceId = btn.dataset.planPriceId;
            const type = btn.dataset.paymentType;

            const data = PLAN_DATA[pkgId];

            if (!data) {
                alert('Plan not found.');
                return;
            }

            const prices = data.prices[type] || [];

            const priceData = prices.find(price =>
                String(price.id) === String(planPriceId)
            );

            if (!priceData) {
                alert('Selected price not found.');
                return;
            }

            const features = data.featuresByPriceId[String(priceData.id)] || [];

            // Modal details
            document.getElementById('modal-plan-name').textContent = data.name;
            document.getElementById('modal-billing').textContent = formatBilling(type);
            document.getElementById('modal-amount').textContent = '$' + formatPrice(priceData.amount);

            document.getElementById('modal-desc').textContent =
                CURRENT_PLAN_ID ?
                'Your current plan will be cancelled and replaced.' :
                'You are subscribing to a new plan.';

            document.getElementById('modal-features').innerHTML =
                renderFeatures(features);

            // Form fields
            document.getElementById('form-plan-id').value = data.id;
            document.getElementById('form-plan-price-id').value = priceData.id;
            document.getElementById('form-payment-type').value = type;
            document.getElementById('form-paypal-plan-id').value = priceData.paypalPlanId;

            // Show modal
            document.getElementById('confirm-modal').style.display = 'flex';
        }


        /**
         * Submit confirmation
         */
        async function handleFormSubmit(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('confirm-submit');

            if (!submitBtn) {
                console.error('Submit button not found.');
                return;
            }

            const originalButtonHTML = submitBtn.innerHTML;

            // Prevent duplicate submission
            if (submitBtn.disabled) {
                return;
            }

            const payload = {
                user_id: document.getElementById('user_id').value,
                email: document.getElementById('user_email').value,

                // Add these if your API requires them:
                plan_id: document.getElementById('form-plan-id').value,
                plan_price_id: document.getElementById('form-plan-price-id').value,
                payment_type: document.getElementById('form-payment-type').value,
            };

            submitBtn.disabled = true;

            submitBtn.innerHTML = `
                <span class="spinner-border spinner-border-sm me-1"></span>
                Processing...
            `;

            try {

                const baseurl = 'https://dash.xyzplayers.com/api/v3';

                const response = await fetch(`${baseurl}/app-subscription/subscribe`, {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Subscription failed.');
                }

                if (!result.approval_url) {
                    throw new Error('PayPal approval URL not found.');
                }

                // Redirect to PayPal

                console.log(result);

                // return;
                window.location.href = result.approval_url;

            } catch (error) {

                console.error('Subscription error:', error);

                if (typeof showAlert === 'function') {
                    showAlert(error.message || 'Something went wrong.', 'danger');
                } else {
                    alert(error.message || 'Something went wrong.');
                }

            } finally {

                // Restore button only if redirect did not happen
                if (window.location.href !== 'about:blank') {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalButtonHTML;
                }

            }
        }


        /**
         * Close modal
         */
        function closeModal() {
            document.getElementById('confirm-modal').style.display = 'none';
        }


        /**
         * Close when clicking backdrop
         */
        document.getElementById('confirm-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection
