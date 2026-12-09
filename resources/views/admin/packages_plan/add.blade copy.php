@extends('layout.default')
@section('mytitle', 'Manage Packages')
@if (isset($plan))
    @section('page', 'Packages / Update')
@endif
@if (!isset($plan))
    @section('page', 'Packages / Add')
@endif
@section('content')
    <!-- <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"> -->

    <style>
        .price-error {
            color: #e7515a;
            font-size: 13px;
            letter-spacing: 1px;
            margin-top: 5px;
            margin-left: 2px;
        }
    </style>

    <div class="layout-px-spacing">
        <div class="row layout-top-spacing">
            <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">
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
                        $types = [
                            'Basic' => 'basic',
                            'Standard' => 'standard',
                            'Premium' => 'premium',
                        ];

                        $payment_types = [
                            'Monthly' => 'monthly',
                            'Quaterly' => 'quaterly',
                            'Half Yearly' => 'half-yearly',
                            'Yearly' => 'yearly',
                        ];
                    @endphp

                    <div class="text-right">
                        <a href="{{ route('admin.package-plan') }}" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left mx-2"></i>Back</a>
                    </div>
                    <!-- <div class="row"> -->
                    <form id="user-form" method="post" action="{{ route('admin.package-plan.store') }}"
                        enctype="multipart/form-data" novalidate class="simple-example">
                        @csrf
                        <input type="hidden" name="id"
                            value="@if (isset($plan)) {{ $plan->id }} @endif">

                        <div class="form-row">
                            <div class="col-md-6 mb-4">
                                <label for="fullName">Title*</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Title"
                                    value="{{ old('title') }}@if (isset($plan)) {{ $plan->name }} @endif"
                                    required>
                                <div class="invalid-feedback">
                                    @error('title')
                                        {{ $message }}
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="fullName">Type</label>
                                <select name="type" class="form-control">
                                    <option value="">--Select Type--</option>
                                    @foreach ($types as $key => $value)
                                        <option value="{{ $value }}" {{ (isset($plan) && $plan->type == $value) ? 'selected' : '' }} >{{ $key }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    @error('status')
                                        {{ $message }}
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-12 mb-4">
                                <label>Plan Pricing</label>

                                <div class="card">

                                    <div class="card-body" id="pricing-box">

                                        @if (isset($plan) && count($plan_features) > 0)
                                        @foreach ($plan_prices as $key1 => $plan_price)
                                        <div class="row pricing-row mb-2">
                                            <div class="col-md-4">
                                                <select name="payment_type[]" class="form-control">
                                                    <option value="monthly" {{ $plan_price->payment_type == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                                    <option value="quarterly" {{ $plan_price->payment_type == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                                                    <option value="half_yearly" {{ $plan_price->payment_type == 'half_yearly' ? 'selected' : '' }}>Half Yearly</option>
                                                    <option value="yearly" {{ $plan_price->payment_type == 'yearly' ? 'selected' : '' }}>Yearly</option>
                                                </select>
                                            </div>
    
                                            <div class="col-md-4">
                                                <input type="number" name="price[]" class="form-control" placeholder="Enter Price" value="{{ $plan_price->price }}">
                                            </div>
    
                                            @if($key1 == 0)                                        
                                            <div class="col-md-4">
                                                <button type="button" onclick="addPricingRow()" class="btn btn-primary btn-sm">+ Add</button>
                                            </div>
                                            @else
                                            <div class="col-md-4">
                                                <button type="button" onclick="removePricingRow(this)" class="btn btn-danger btn-sm">Remove</button>
                                            </div>
                                            @endif
                                        </div>    
                                        @endforeach

                                        @else  
                                        <div class="row pricing-row">
                                            <div class="col-md-4">
                                                <select name="payment_type[]" class="form-control">
                                                    <option value="one_day">One Day</option>
                                                    <option value="monthly">Monthly</option>
                                                    <option value="quarterly">Quarterly</option>
                                                    <option value="half_yearly">Half Yearly</option>
                                                    <option value="yearly">Yearly</option>
                                                </select>
                                            </div>
    
                                            <div class="col-md-4">
                                                <input type="number" name="price[]" class="form-control" placeholder="Enter Price">
                                            </div>
    
                                            <div class="col-md-4">
                                                <button type="button" onclick="addPricingRow()" class="btn btn-primary btn-sm">+ Add</button>
                                            </div>
                                        </div>
                                        @endif
                                    </div>


                                </div>
                            </div>


                            <div class="col-md-12 mb-4">
                                <label for="features">Plan Features</label>

                                <div class="card">
                                    <div class="card-body features-box">

                                        @if (isset($plan) && count($plan_features) > 0)
                                            @foreach ($plan_features as $key => $item)
                                                <div class="row pricing-row d-flex align-items-center">
                                                    <div class="col-md-4 mb-3">
                                                        <select name="features[]" class="form-control select2">
                                                            <option value="">--Select Feature--</option>
                                                            @foreach ($features as $feature)
                                                                <option value="{{ $feature->id }}" {{ $item->feature_id == $feature->id ? 'selected' : '' }}>{{ $feature->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-md-4 mb-3">
                                                        <input type="text" name="feature_desc[]" class="form-control"
                                                            value="{{ $item->short_desc }}"
                                                            placeholder="Enter Description">
                                                    </div>

                                                    <div class="col-md-4 mb-3 d-flex gap-2">
                                                        @if ($key == 0)
                                                            <button type="button" onclick="addRow()" class="btn btn-sm btn-primary">+ Add Row</button>
                                                        @else 
                                                            <button type="button" onclick="removeRow(this)" class="btn btn-sm btn-danger">Remove</button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                        <div class="row feature-row d-flex align-items-center">
                                            <div class="col-md-4 mb-3">
                                                <select name="features[]" class="form-control select2">
                                                    <option value="">--Select Feature--</option>
                                                    @foreach ($features as $feature)
                                                        <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <input type="text" name="feature_desc[]" class="form-control"
                                                    placeholder="Enter Description">
                                            </div>

                                            <div class="col-md-4 mb-3 d-flex gap-2">
                                                <button type="button" onclick="addRow()" class="btn btn-sm btn-primary">+
                                                    Add Row</button>
                                            </div>
                                        </div>
                                        @endif

                                    </div>
                                </div>
                            </div>



                            <div class="col-md-6 mb-4">
                                <label for="fullName">Status</label>
                                <select name="status" id="status" class="form-control">
                                    <option value="1" @if (isset($plan) && $plan->status == 1) {{ 'selected' }} @endif>
                                        Active</option>
                                    <option value="0" @if (isset($plan) && $plan->status == 0) {{ 'selected' }} @endif>
                                        De-Active</option>
                                </select>
                                <div class="invalid-feedback">
                                    @error('status')
                                        {{ $message }}
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="short_desc">Enter Short desc*</label>
                                <textarea name="short_desc" id="short_desc" cols="30" rows="2" class="form-control">{{isset($plan) ? $plan->short_desc : ''}}</textarea>
                            </div>
                        </div>
                        @if (isset($plan))
                            <button class="btn btn-primary submit-fn mt-2" type="submit">Update</button>
                        @else
                            <button class="btn btn-primary submit-fn mt-2" type="submit">Add</button>
                        @endif
                    </form>
                    <!-- </div> -->
                </div>
            </div>
        </div>

    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // initial select2
            $('.select2').select2({
                width: '100%'
            });
        });

        // ADD ROW
        function addRow() {

            let row = `
                <div class="row feature-row d-flex align-items-center">
                    <div class="col-md-4 mb-3">
                        <select name="features[]" class="form-control select2">
                            <option value="">--Select Feature--</option>
                            @foreach ($features as $feature)
                                <option value="{{ $feature->id }}">{{ $feature->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <input type="text" name="feature_desc[]" class="form-control" placeholder="Enter Description">
                    </div>

                    <div class="col-md-4 mb-3 d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Remove</button>
                    </div>
                </div>
                `;

            $('.features-box').append(row);

            // re-init select2 for new element
            $('.select2').select2({
                width: '100%'
            });
        }

        function addPricingRow() {
            let row = `
            <div class="row pricing-row mt-2">
                <div class="col-md-4">
                    <select name="payment_type[]" class="form-control">
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="half_yearly">Half Yearly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <input type="number" name="price[]" class="form-control" placeholder="Enter Price">
                </div>

                <div class="col-md-4">
                    <button type="button" onclick="removePricingRow(this)" class="btn btn-danger btn-sm">Remove</button>
                </div>
            </div>`;

            $('#pricing-box').append(row);
        }

        function removePricingRow(btn){
            $(btn).closest('.pricing-row').remove();
        }

        // REMOVE ROW
        function removeRow(btn) {
            $(btn).closest('.feature-row').remove();
        }
    </script>


@endsection

@section('footer')

    <!-- footer script if required -->
@endsection
