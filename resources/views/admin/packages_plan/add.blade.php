@extends('layout.default')
@section('mytitle', 'Manage Packages')
@section('page', isset($plan) ? 'Packages / Update' : 'Packages / Add')

@section('content')
<style>
.pricing-card {
    border: 1px solid #e0e6ed;
    border-radius: 8px;
    padding: 16px;
    margin-bottom: 16px;
    background: #f8fafc;
}
.pricing-card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 14px;
}
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 8px;
    background: #fff;
    border: 1px solid #e0e6ed;
    border-radius: 6px;
    padding: 12px;
    margin-top: 10px;
}
.feature-checkbox-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    cursor: pointer;
}
.feature-checkbox-item input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #059669;
    cursor: pointer;
}
.duration-badge {
    background: #dcfce7;
    color: #15803d;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 99px;
    border: 1px solid #86efac;
}
</style>

<div class="layout-px-spacing">
    <div class="row layout-top-spacing">
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">

                @if (session()->has('message'))
                    <div class="alert alert-success alert-block">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        <strong>{{ session()->get('message') }}</strong>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $types = ['Basic' => 'basic', 'Standard' => 'standard', 'Premium' => 'premium', 'SandBox' => 'sandbox'];
                    $durationMap = ['one_day' => 1, 'monthly' => 1, 'quarterly' => 3, 'half_yearly' => 6, 'yearly' => 13];

                    // Build existing features per pricing type for edit mode
                    // $existingFeatures = ['monthly' => [1, 3, 5], 'yearly' => [1, 2]] 
                    $existingFeaturesByType = [];
                    if (isset($plan) && isset($plan_features)) {
                        foreach ($plan_features as $pf) {
                            $existingFeaturesByType[$pf->payment_type][] = $pf->feature_id;
                        }
                    }
                @endphp

                <div class="text-right mb-3">
                    <a href="{{ route('admin.package-plan') }}" class="btn btn-primary btn-sm">
                        <i class="fa fa-arrow-left mx-2"></i>Back
                    </a>
                </div>

                <form id="plan-form" method="post" action="{{ route('admin.package-plan.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ isset($plan) ? $plan->id : '' }}">

                    <div class="form-row">

                        {{-- Title --}}
                        <div class="col-md-6 mb-4">
                            <label>Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="title" placeholder="Plan Title"
                                value="{{ old('title', isset($plan) ? $plan->name : '') }}" required>
                        </div>

                        {{-- Type --}}
                        <div class="col-md-6 mb-4">
                            <label>Type <span class="text-danger">*</span></label>
                            <select name="type" class="form-control" required>
                                <option value="">-- Select Type --</option>
                                @foreach ($types as $label => $value)
                                    <option value="{{ $value }}"
                                        {{ (isset($plan) && $plan->type == $value) ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-4">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ (isset($plan) && $plan->status == 1) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (isset($plan) && $plan->status == 0) ? 'selected' : '' }}>De-Active</option>
                            </select>
                        </div>

                        {{-- Short Description --}}
                        <div class="col-md-6 mb-4">
                            <label>Short Description</label>
                            <textarea name="short_desc" class="form-control" rows="2">{{ isset($plan) ? $plan->short_desc : '' }}</textarea>
                        </div>

                        {{-- ── PRICING + FEATURES ── --}}
                        <div class="col-md-12 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="mb-0" style="font-size:15px; font-weight:600;">Plan Pricing & Features</label>
                                <button type="button" onclick="addPricingBlock()" class="btn btn-primary btn-sm">
                                    + Add Pricing Tier
                                </button>
                            </div>

                            <div id="pricing-blocks">

                                @php
                                    // For edit: use existing prices; for create: one empty block

                                    $selectedFeatureIds = [];
                                    $pricingRows = isset($plan_prices) && count($plan_prices) > 0
                                        ? $plan_prices
                                        : [['payment_type' => 'monthly', 'price' => '', 'days' => 1]];
                                @endphp

                                @if (isset($plan_prices))                                    
                                @foreach ($pricingRows as $idx => $row)
                                    @php
                                        $pType = is_array($row) ? $row['payment_type'] : $row->payment_type;
                                        $pPrice = is_array($row) ? ($row['price'] ?? '') : $row->price;
                                        // $selectedFeatureIds = $existingFeaturesByType[$pType] ?? [];

                                        // print_r(is_array($row));exit;
                                        $selectedFeatureIds = is_array($row) ? ($row['features']->pluck('feature_id')->toArray() ?? []) : $row->features->pluck('feature_id')->toArray();



                                    @endphp

                                    <div class="pricing-card" data-index="{{ $idx }}">
                                        <div class="pricing-card-header">
                                            {{-- Payment type --}}
                                            <div style="flex:1">
                                                <label style="font-size:12px;color:#64748b;">Payment Type</label>
                                                <select name="payment_type[]" class="form-control payment-type-select" onchange="updateDuration(this)">
                                                    <option value="one_day"    {{ $pType == 'one_day'    ? 'selected' : '' }}>One Day</option>
                                                    <option value="monthly"    {{ $pType == 'monthly'    ? 'selected' : '' }}>Monthly</option>
                                                    <option value="quarterly"  {{ $pType == 'quarterly'  ? 'selected' : '' }}>Quarterly</option>
                                                    <option value="half_yearly" {{ $pType == 'half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                                                    <option value="yearly"     {{ $pType == 'yearly'     ? 'selected' : '' }}>Yearly</option>
                                                </select>
                                            </div>

                                            {{-- Price --}}
                                            <div style="flex:1">
                                                <label style="font-size:12px;color:#64748b;">Price ($)</label>
                                                <input type="number" name="price[]" class="form-control"
                                                    placeholder="0.00" value="{{ $pPrice }}" step="0.01" min="0">
                                            </div>

                                            {{-- Duration (auto) --}}
                                            <div style="flex:1">
                                                <label style="font-size:12px;color:#64748b;">Duration (months)</label>
                                                <input type="number" name="duration[]" class="form-control duration-input"
                                                    placeholder="Months"
                                                    value="{{ $durationMap[$pType] ?? 1 }}"
                                                    min="1" readonly
                                                    style="background:#f1f5f9; cursor:not-allowed;">
                                            </div>

                                            {{-- Remove button --}}
                                            @if ($idx > 0)
                                            <div style="padding-top:20px;">
                                                <button type="button" onclick="removePricingBlock(this)"
                                                    class="btn btn-danger btn-sm">Remove</button>
                                            </div>
                                            @endif
                                        </div>

                                        {{-- Features for this pricing tier --}}
                                        <div>
                                            <label style="font-size:13px; font-weight:600; color:#374151;">
                                                Features for this plan
                                            </label>
                                            <div class="features-grid">
                                                @foreach ($features as $feature)
                                                    <label class="feature-checkbox-item">
                                                        <input type="checkbox"
                                                            name="features[{{ $idx }}][]"
                                                            value="{{ $feature->id }}"
                                                            {{ in_array($feature->id, $selectedFeatureIds) ? 'checked' : '' }}>
                                                        {{ $feature->name }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>

                                    </div>
                                @endforeach

                                @else 
                                <div class="pricing-card" data-index="0">
                                    <div class="pricing-card-header">
                                        {{-- Payment type --}}
                                        <div style="flex:1">
                                            <label style="font-size:12px;color:#64748b;">Payment Type</label>
                                            <select name="payment_type[]" class="form-control payment-type-select" onchange="updateDuration(this)">
                                                <option value="one_day"   >One Day</option>
                                                <option value="monthly"   >Monthly</option>
                                                <option value="quarterly" >Quarterly</option>
                                                <option value="half_yearly">Half Yearly</option>
                                                <option value="yearly"    >Yearly</option>
                                            </select>
                                        </div>

                                        {{-- Price --}}
                                        <div style="flex:1">
                                            <label style="font-size:12px;color:#64748b;">Price ($)</label>
                                            <input type="number" name="price[]" class="form-control"
                                                placeholder="0.00" step="0.01" min="0">
                                        </div>

                                        {{-- Duration (auto) --}}
                                        <div style="flex:1">
                                            <label style="font-size:12px;color:#64748b;">Duration (months)</label>
                                            <input type="number" name="duration[]" class="form-control duration-input"
                                                placeholder="Months"
                                                min="1" readonly
                                                style="background:#f1f5f9; cursor:not-allowed;">
                                        </div>

                                        {{-- Remove button --}}
                                    </div>

                                    {{-- Features for this pricing tier --}}
                                    <div>
                                        <label style="font-size:13px; font-weight:600; color:#374151;">
                                            Features for this plan
                                        </label>
                                        <div class="features-grid">
                                            @foreach ($features as $feature)
                                                <label class="feature-checkbox-item">
                                                    <input type="checkbox"
                                                        name="features[0][]"
                                                        value="{{ $feature->id }}">
                                                    {{ $feature->name }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                                @endif

                            </div>
                        </div>

                    </div>{{-- /form-row --}}

                    <button class="btn btn-primary mt-2" type="submit">
                        {{ isset($plan) ? 'Update Plan' : 'Create Plan' }}
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

{{-- Features JSON for JS --}}
<script>
const ALL_FEATURES = @json($features->map(fn($f) => ['id' => $f->id, 'name' => $f->name]));

const DURATION_MAP = {
    'one_day':    1,
    'monthly':    1,
    'quarterly':  3,
    'half_yearly': 6,
    'yearly':     13
};

let blockCount = {{ count($pricingRows) }};

function updateDuration(selectEl) {
    const card = selectEl.closest('.pricing-card');
    const durationInput = card.querySelector('.duration-input');
    durationInput.value = DURATION_MAP[selectEl.value] || 1;
}

function addPricingBlock() {
    const idx = blockCount++;
    const block = document.createElement('div');
    block.className = 'pricing-card';
    block.dataset.index = idx;

    const featuresHtml = ALL_FEATURES.map(f => `
        <label class="feature-checkbox-item">
            <input type="checkbox" name="features[${idx}][]" value="${f.id}">
            ${f.name}
        </label>
    `).join('');

    block.innerHTML = `
        <div class="pricing-card-header">
            <div style="flex:1">
                <label style="font-size:12px;color:#64748b;">Payment Type</label>
                <select name="payment_type[]" class="form-control payment-type-select" onchange="updateDuration(this)">
                    <option value="one_day">One Day</option>
                    <option value="monthly">Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="half_yearly">Half Yearly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>
            <div style="flex:1">
                <label style="font-size:12px;color:#64748b;">Price ($)</label>
                <input type="number" name="price[]" class="form-control" placeholder="0.00" step="0.01" min="0">
            </div>
            <div style="flex:1">
                <label style="font-size:12px;color:#64748b;">Duration (months)</label>
                <input type="number" name="duration[]" class="form-control duration-input"
                    value="1" min="1" readonly
                    style="background:#f1f5f9; cursor:not-allowed;">
            </div>
            <div style="padding-top:20px;">
                <button type="button" onclick="removePricingBlock(this)" class="btn btn-danger btn-sm">Remove</button>
            </div>
        </div>
        <div>
            <label style="font-size:13px; font-weight:600; color:#374151;">Features for this plan</label>
            <div class="features-grid">${featuresHtml}</div>
        </div>
    `;

    document.getElementById('pricing-blocks').appendChild(block);
}

function removePricingBlock(btn) {
    btn.closest('.pricing-card').remove();
}
</script>
@endsection