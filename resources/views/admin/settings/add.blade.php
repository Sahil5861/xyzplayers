```blade
@extends('layout.default')

@section('mytitle', 'Website Settings')
@section('page', 'Website Settings')

@section('content')
<div class="layout-px-spacing">
    <div class="row layout-top-spacing">

        {{-- Success / Error Messages --}}
        <div class="col-12">

            @if(session()->has('message'))
                <div class="alert alert-success alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ session()->get('message') }}</strong>
                </div>
            @endif

            @if(session()->has('error'))
                <div class="alert alert-danger alert-block">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <strong>{{ session()->get('error') }}</strong>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">×</button>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>

        {{-- Settings Form --}}
        <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">
            <div class="widget-content widget-content-area br-6">

                <form method="POST"
                      action="{{ route('admin.settings.save') }}">

                    @csrf

                    <div class="form-row">

                        <div class="col-12">
                            <h4>Website Settings</h4>
                            <hr>
                        </div>

                        {{-- Site Name --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sitename">Site Name *</label>

                                <input
                                    type="text"
                                    name="sitename"
                                    id="sitename"
                                    class="form-control"
                                    value="{{ old('sitename', $settings->sitename ?? '') }}"
                                    placeholder="Enter site name"
                                    maxlength="255"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Demo Minutes --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="demo_minutes">Demo Minutes *</label>

                                <input
                                    type="number"
                                    name="demo_minutes"
                                    id="demo_minutes"
                                    class="form-control"
                                    value="{{ old('demo_minutes', $settings->demo_minutes ?? 0) }}"
                                    placeholder="Enter demo minutes"
                                    min="0"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Demo Minutes --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="demo_minutes_text">Demo Minutes Text</label>

                                <input
                                    type="text"
                                    name="demo_minutes_text"
                                    id="demo_minutes_text"
                                    class="form-control"
                                    value="{{ old('demo_minutes_text', $settings->demo_minutes_text ?? '') }}"
                                    placeholder="Enter demo minutes Text"
                                    required
                                >
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status *</label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-control"
                                    required
                                >
                                    <option value="1"
                                    {{ $settings->status == 1 ? 'selected' : '' }}>
                                        Active
                                    </option>

                                    <option value="0"
                                        {{ $settings->status == 0 ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <button
                        class="btn btn-primary submit-fn mt-4"
                        type="submit"
                    >
                        Save Settings
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>
@endsection

@section('footer')
@endsection
```