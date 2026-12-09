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
            top: -12px;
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

    {{-- Plans grid --}}
    <div class="plans-grid" id="plans-grid">

        @php
            $currentPlanId = data_get($subscription, 'plan.id');
            $currentBillingCycle = data_get($subscription, 'billing_cycle');
        @endphp

        @foreach ($packages as $package)
            @php
                $defaultType = $package['default_type'];
                $planPrices = $package['plan_prices'];
                $featuresByType = $package['features_by_type'];
                $pkgId = $package['id'];
                $defaultPrice = $planPrices[$defaultType]->first();
                $isCurrent = $pkgId == $currentPlanId && $defaultType == $currentBillingCycle;
            @endphp

            <div class="plan-card {{ $isCurrent ? 'is-current' : '' }}" id="card-{{ $pkgId }}"
                data-plan-id="{{ $pkgId }}">

                @if ($isCurrent)
                    <div class="current-badge">✓ Current Plan</div>
                @endif

                <h3 class="plan-name">{{ $package['name'] }}</h3>
                <p class="plan-desc">{{ $package['short_desc'] }}</p>

                {{-- Price --}}
                <div class="plan-price-wrap">
                    <span class="plan-price" id="price-{{ $pkgId }}">
                        ${{ number_format($defaultPrice->price, 2) }}
                    </span>
                    <span class="plan-period" id="period-{{ $pkgId }}">
                        /{{ str_replace('_', ' ', $defaultType) }}
                    </span>
                </div>

                {{-- Billing type tabs --}}
                @if (count($planPrices) > 1)
                    <div class="pkg-tabs" id="tabs-{{ $pkgId }}">
                        @foreach ($planPrices as $type => $prices)
                            <button class="pkg-tab {{ $type === $defaultType ? 'active' : '' }}"
                                onclick="switchPlan({{ $pkgId }}, '{{ $type }}')"
                                data-type="{{ $type }}">
                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                            </button>
                        @endforeach
                    </div>
                @endif

                {{-- Features --}}
                <ul class="plan-features" id="features-{{ $pkgId }}">
                    @foreach ($featuresByType[$defaultType] ?? [] as $feature)
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" flex-shrink="0">
                                <circle cx="12" cy="12" r="12" fill="#10b981" />
                                <polyline points="6 12 10 16 18 8" stroke="white" stroke-width="2.2" stroke-linecap="round"
                                    fill="none" />
                            </svg>
                            {{ $feature['name'] }}
                        </li>
                    @endforeach
                </ul>

                {{-- CTA button --}}
                <button class="plan-cta-btn {{ $isCurrent ? 'btn-current' : 'btn-select' }}" id="cta-{{ $pkgId }}"
                    data-plan-id="{{ $pkgId }}" data-payment-type="{{ $defaultType }}"
                    data-paypal-plan-id="{{ $defaultPrice->paypal_plan_id ?? '' }}" {{ $isCurrent ? 'disabled' : '' }}
                    onclick="{{ $isCurrent ? '' : 'selectPlan(this)' }}">
                    @if ($isCurrent)
                        <i class="bi bi-check2-circle me-2"></i> Current Plan
                    @else
                        <i class="bi bi-arrow-up-circle me-2"></i> Select Plan
                    @endif
                </button>

            </div>
        @endforeach

    </div>

    {{-- Confirm modal --}}
    <div id="confirm-modal"
        style="
            display:none; position:fixed; inset:0;
            background:rgba(0,0,0,.45); z-index:9999;
            align-items:center; justify-content:center;
        ">
        <div
            style="
                background:#fff; border-radius:20px;
                padding:32px 28px; max-width:420px; width:90%;
                box-shadow: 0 20px 60px rgba(0,0,0,.2);
            ">
            <h4 style="font-weight:800; margin:0 0 8px; color:#111827;">Confirm Plan Change</h4>
            <p style="color:#6b7280; font-size:14px; margin:0 0 20px;" id="modal-desc">
                You are about to switch plans.
            </p>

            <div style="background:#f9fafb; border-radius:12px; padding:14px 16px; margin-bottom:20px;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:13px; color:#6b7280;">New Plan</span>
                    <strong id="modal-plan-name" style="font-size:13px;"></strong>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span style="font-size:13px; color:#6b7280;">Billing Cycle</span>
                    <strong id="modal-billing" style="font-size:13px;"></strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="font-size:13px; color:#6b7280;">Amount</span>
                    <strong id="modal-amount" style="font-size:13px; color:#059669;"></strong>
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <button onclick="closeModal()"
                    style="flex:1; padding:11px; border-radius:10px; border:1.5px solid #e5e7eb;
                       background:#fff; font-weight:600; font-size:14px; cursor:pointer;">
                    Cancel
                </button>
                <form id="confirm-form" method="POST" onsubmit="handleFormSubmit(event);" style="flex:1;">
                    @csrf
                    <input type="hidden" name="user_id" id="user_id" value="{{ $user->id }}">
                    <input type="hidden" name="user_email" id="user_email" value="{{ $user->email }}">
                    <input type="hidden" name="plan_id" id="form-plan-id">
                    <input type="hidden" name="payment_type" id="form-payment-type">
                    <input type="hidden" name="paypal_plan_id"id="form-paypal-plan-id">
                    <button type="submit"
                        style="
                    width:100%; padding:11px; border-radius:10px; border:none;
                    background:linear-gradient(135deg,#059669,#0891b2);
                    color:#fff; font-weight:700; font-size:14px; cursor:pointer;
                "
                        id="confirm-submit">

                        <i class="bi bi-check2-circle me-1"></i> Confirm
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- JS data --}}
    <script>
        const CURRENT_PLAN_ID = {{ $currentPlanId ?? 'null' }};
        const CURRENT_BILLING = '{{ $currentBillingCycle ?? '' }}';

        const PLAN_DATA = {
            @foreach ($packages as $package)
                {{ $package['id'] }}: {
                    name: '{{ addslashes($package['name']) }}',
                    prices: {
                        @foreach ($package['plan_prices'] as $type => $prices)
                            '{{ $type }}': {
                                amount: '{{ number_format($prices->first()->price, 2) }}',
                                paypalPlanId: '{{ $prices->first()->paypal_plan_id ?? '' }}'
                            },
                        @endforeach
                    },
                    features: {
                        @foreach ($package['features_by_type'] as $type => $feats)
                            '{{ $type }}': [
                                @foreach ($feats as $feat)
                                    '{{ addslashes($feat['name']) }}',
                                @endforeach
                            ],
                        @endforeach
                    }
                },
            @endforeach
        };


        const handleFormSubmit = (e) => {
            e.preventDefault();

            const form = e.target;
            const submitBtn = document.getElementById('confirm-submit');

            const params = new URLSearchParams({
                user_id: document.getElementById("user_id").value,
                paypal_plan_id: document.getElementById("form-paypal-plan-id").value,
                email: document.getElementById("user_email").value,
                plan_id: document.getElementById("form-plan-id").value,
                type: document.getElementById("form-payment-type").value,
            });

            console.log(params.toString());
            submitBtn.innerHTML = 'Procesing...';
            // closeModal();
            window.location.href = "/paypal/subscribe?" + params.toString();
        };

        function switchPlan(pkgId, type) {
            const data = PLAN_DATA[pkgId];
            if (!data) return;

            const priceData = data.prices[type] || {};

            // Update price + period
            document.getElementById('price-' + pkgId).textContent = '$' + (priceData.amount || '0.00');
            document.getElementById('period-' + pkgId).textContent = '/' + type.replace(/_/g, ' ');

            // Update features
            const list = document.getElementById('features-' + pkgId);
            const feats = data.features[type] || [];
            list.innerHTML = feats.length ?
                feats.map(name => `
            <li>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="12" fill="#10b981"/>
                    <polyline points="6 12 10 16 18 8" stroke="white" stroke-width="2.2"
                        stroke-linecap="round" fill="none"/>
                </svg>
                ${name}
            </li>`).join('') :
                `<li style="color:#9ca3af; font-size:13px;">No features listed.</li>`;

            // Update active tab
            document.querySelectorAll('#tabs-' + pkgId + ' .pkg-tab')
                .forEach(t => t.classList.toggle('active', t.dataset.type === type));

            // Update CTA button data
            const cta = document.getElementById('cta-' + pkgId);
            cta.dataset.paymentType = type;
            cta.dataset.paypalPlanId = priceData.paypalPlanId || '';

            // Re-evaluate if this is now the current plan
            const nowCurrent = (pkgId == CURRENT_PLAN_ID && type === CURRENT_BILLING);
            const card = document.getElementById('card-' + pkgId);

            if (nowCurrent) {
                cta.className = 'plan-cta-btn btn-current';
                cta.disabled = true;
                cta.innerHTML = '<i class="bi bi-check2-circle me-2"></i> Current Plan';
                cta.onclick = null;
                card.classList.add('is-current');
            } else {
                cta.className = 'plan-cta-btn btn-select';
                cta.disabled = false;
                cta.innerHTML = '<i class="bi bi-arrow-up-circle me-2"></i> Select Plan';
                cta.onclick = () => selectPlan(cta);
                card.classList.remove('is-current');
            }
        }

        function selectPlan(btn) {
            const pkgId = btn.dataset.planId;
            const type = btn.dataset.paymentType;
            const paypalId = btn.dataset.paypalPlanId;
            const data = PLAN_DATA[pkgId];
            const priceData = data.prices[type] || {};

            // Fill modal
            document.getElementById('modal-plan-name').textContent = data.name;
            document.getElementById('modal-billing').textContent = type.replace(/_/g, ' ').toUpperCase();
            document.getElementById('modal-amount').textContent = '$' + (priceData.amount || '0.00');
            document.getElementById('modal-desc').textContent =
                CURRENT_PLAN_ID ?
                'Your current plan will be cancelled and replaced.' :
                'You are subscribing to a new plan.';

            // Fill hidden form inputs
            document.getElementById('form-plan-id').value = pkgId;
            document.getElementById('form-payment-type').value = type;
            document.getElementById('form-paypal-plan-id').value = paypalId;

            // Show modal
            const modal = document.getElementById('confirm-modal');
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('confirm-modal').style.display = 'none';
        }

        // Close on backdrop click
        document.getElementById('confirm-modal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>

@endsection
