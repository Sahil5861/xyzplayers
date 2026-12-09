@extends('layout.default')
@section('mytitle', 'Manage Packages')
@if(isset($plan))
@section('page', 'Packages  / Update')
@endif
@if(!isset($plan))
@section('page', 'Packages  / Add')
@endif
@section('content')
<!-- <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css"> -->

<style>
    .price-error{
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
                @if(session()->has('message'))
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
                <!-- <div class="row"> -->
                    <form id="user-form"  method="post" action="{{route('admin.plan.features-store')}}" enctype="multipart/form-data" novalidate class="simple-example" >
                        @csrf
                        <input type="hidden" name="id" value="@if(isset($feature)){{$feature->id}}@endif">

                        <div class="form-row">
                            <div class="col-md-6 mb-4">
                                <label for="fullName">Title*</label>
                                <input type="text" class="form-control" id="title" name="title" placeholder="Title" value="{{old('title')}}@if(isset($feature)){{$feature->name}}@endif" required>
                                <div class="invalid-feedback">
                                    @error('title') {{ $message }} @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="fullName">Status</label>
                                <select name="status" id="status" class="form-control select">
                                    <option value="1" @if(isset($feature) && $feature->status == 1){{'selected'}}@endif>Active</option>
                                    <option value="0" @if(isset($feature) && $feature->status == 0){{'selected'}}@endif>De-Active</option>
                                </select>
                                <div class="invalid-feedback">
                                    @error('status') {{ $message }} @enderror
                                </div>
                            </div>
                        </div>
                        @if(isset($feature))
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

    function check_price(){
        // var plan_type = $('#plan_type').val();
        // var price = $("#price").val();
        // var plan_max_price = $('#plan_max_price').val();
        // if(plan_type == 0 && Number(price) > Number(plan_max_price)){
        //     $('.price-error').html('price should not be greater than '+plan_max_price+'.');
        //     return false;   
        // }else{
        //     $('.price-error').html('');
        // }
    }

    //Admin Profit
    function min_profit_percent(){
        var price = $("#price").val();
        var min_profit_percent = $('#min_profit_percentage_for_admin').val();
        var min_profit_price = (price * min_profit_percent) / 100;
        $('#min_profit_price_for_admin').val(min_profit_price);
    }

    function max_profit_percent(){
        var price = $("#price").val();
        var max_profit_percent = $('#max_profit_percentage_for_admin').val();
        var max_profit_price = (price * max_profit_percent) / 100;
        $('#max_profit_price_for_admin').val(max_profit_price);
    }

    function min_profit_price(){
        var price = $("#price").val();
        var min_profit_price = $('#min_profit_price_for_admin').val();
        var min_profit_percent = (min_profit_price * 100) / price;
        $('#min_profit_percentage_for_admin').val(min_profit_percent);
    }

    function max_profit_price(){
        check_price();
    }

    $(document).ready(function(){

        if ($('#plan_type').val() == 0) {
            $('#default_validity').html('(Default 3 days)')
            $('#plan_validity').val(3).prop('disabled', true);
        }
        else{
            $('#default_validity').html('(Default 30 days)')
            $('#plan_validity').prop('disabled', false);
        }

        $('#plan_type').change(function (){

            if($(this).val() == 0){
                $('#max_price').show();
                $('#default_validity').html('(Default 3 days)')
                $('#plan_validity').val(3).prop('disabled', true);
                // $('.netadminprice').show();
            }else{
                $('#max_price').hide();
                $('#default_validity').html('(Default 30 days)')
                $('#plan_validity').prop('disabled', false);
                // $('.netadminprice').hide();
            }

            check_price();
        })

        $('#genre').change(function(){
            var genre = $(this).val();
            var html = '';
            $('#undo_redo').empty();
            // $('#undo_redo_to').empty();
            $.ajax({
            url: "{{ url('get-channel-by-genre') }}",
            method: 'post',
            data: {
                'genre': genre,
                "_token": "{{ csrf_token() }}"
            },
            success: function(result){
                var response = JSON.parse(result);
                $.each(response, function(index, value){
                    html += '<option value="'+value.id+'">'+value.channel_number+'-'+value.channel_name+'</option>';
                })
                $('#undo_redo').append(html);
            }
        });
        })
    });

</script>


@endsection

@section('footer')

<!-- footer script if required -->
@endsection
