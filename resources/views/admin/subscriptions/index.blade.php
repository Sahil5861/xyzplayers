@extends('layout.default')
@section('mytitle', 'Package List')
@section('page', 'Packages Features / List')

@section('content')
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
                <div class="widget widget-card-four">
                    <div class="widget-content">
                        <div class="w-content">
                            <div class="w-info">
                                <p class=""><small>Total Subscriptions</small></p>
                                <h6 class="value" id="totalRecords">--</h6>
                                <!-- <p class=""><small>Total Packages</small></p> -->
                            </div>
                            <div class="">
                                <div class="w-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-trello">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <rect x="7" y="7" width="3" height="9"></rect>
                                        <rect x="14" y="7" width="3" height="5"></rect>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
                <div class="widget widget-card-four">
                    <div class="widget-content">
                        <div class="w-content">
                            <div class="w-info">
                                <p class=""><small>Active Subscriptions</small></p>
                                <h6 class="value" id="activeRecords">--</h6>
                                <!-- <p class=""><small>Total Packages</small></p> -->
                            </div>
                            <div class="">
                                <div class="w-icon" style="background-color: #8dbf42;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-trello">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <rect x="7" y="7" width="3" height="9"></rect>
                                        <rect x="14" y="7" width="3" height="5"></rect>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
                <div class="widget widget-card-four">
                    <div class="widget-content">
                        <div class="w-content">
                            <div class="w-info">
                                <p class=""><small>Inactive Subscriptions</small></p>
                                <h6 class="value" id="inactiveRecords">--</h6>
                                <!-- <p class=""><small>Total Packages</small></p> -->
                            </div>
                            <div class="">
                                <div class="w-icon" style="background-color:#e2a03f">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-trello">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <rect x="7" y="7" width="3" height="9"></rect>
                                        <rect x="14" y="7" width="3" height="5"></rect>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
                <div class="widget widget-card-four">
                    <div class="widget-content">
                        <div class="w-content">
                            <div class="w-info">
                                <p class=""><small>Deleted Subscriptions</small></p>
                                <h6 class="value" id="deletedRecords">--</h6>
                                <!-- <p class=""><small>Total Packages</small></p> -->
                            </div>
                            <div class="">
                                <div class="w-icon" style="background-color: #e7515a">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" class="feather feather-trello">
                                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                                        </rect>
                                        <rect x="7" y="7" width="3" height="9"></rect>
                                        <rect x="14" y="7" width="3" height="5"></rect>
                                    </svg>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-sm-12  layout-spacing">

                <div class="widget-content widget-content-area br-6">

                    <div id="delete_bd_ms"></div>
                    @if (session()->has('message'))
                        <div class="alert alert-success alert-block">
                            <button type="button" class="close" data-dismiss="alert">×</button>
                            <strong>{{ session()->get('message') }}</strong>
                        </div>
                    @endif
                    {{-- <div class="text-right">
                    <a href="{{route('admin.plan.features-add')}}" class="btn btn-primary mb-2">Add +</a>
                </div> --}}
                    <div class="table-responsive mb-4 mt-4">

                        <table id="multi-column-ordering" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>User Email</th>
                                    <th>Subscription ID</th>
                                    <th>Plan name</th>
                                    <th>Amount</th>
                                    <!-- <th>Discount Price</th> -->
                                    <!-- <th>M. S. For Admin</th> -->
                                    <th>Status</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tableItem">

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>User Email</th>
                                    <th>Subscription ID</th>
                                    <th>Plan name</th>
                                    <th>Amount</th>
                                    <!-- <th>Discount Price</th> -->
                                    <!-- <th>M. S. For Admin</th> -->
                                    <th>Status</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog action-modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="d_title"></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="delete_user_deletemsg">Do you want to delete this <span id="d_body"></span>?</p>
                </div>
                <input type="hidden" name="id" id="d_id" value="">
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">No</button>
                    <button type="button" class="btn btn-danger" onclick="delete_row(this);">Yes, Delete</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>


    <div class="modal fade" id="cancelSubscriptionModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Cancel Subscription</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body text-center">

                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 45px;"></i>

                    <h5 class="mt-3">Are you sure?</h5>

                    <p class="text-muted">
                        Do you really want to cancel this subscription?
                        This action will stop future recurring payments.
                    </p>

                </div>

                <div class="modal-footer justify-content-center">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        No, Keep It
                    </button>

                    <button type="button" class="btn btn-danger" id="confirmCancelSubscription">
                        Yes, Cancel Subscription
                    </button>

                </div>

            </div>
        </div>
    </div>

@endsection

@section('footer')

    <script type="text/javascript">
        $(document).ready(function() {

            // DataTable
            $('#multi-column-ordering').DataTable({
                processing: true,
                serverSide: true,
                order: [1, 'asc'],
                ajax: "{{ route('admin.subscriptions.list') }}",
                columns: [{
                        data: 's_no'
                    },
                    {
                        data: 'user_email'
                    },
                    {
                        data: 'subscription_id'
                    },
                    {
                        data: 'plan_name'
                    },
                    {
                        data: 'amount'
                    },
                    // { data: 'plan_logo' },
                    // { data: 'discount' },
                    // { data: 'max_profit_percentage_for_admin' },
                    {
                        data: 'status'
                    },
                    {
                        data: 'start_date'
                    },
                    {
                        data: 'end_date'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                drawCallback: function(settings) {

                    var response = settings.json;
                    $('#totalRecords').text(response.totalRecords);
                    $('#activeRecords').text(response.activeRecords);
                    $('#inactiveRecords').text(response.inactiveRecords);
                    $('#deletedRecords').text(response.deletedRecords);
                    console.log(response);
                    updateIcon()
                },
            });
        });

        function deleteRowModal(id) {
            $('#d_title').text('Features')
            $('#d_id').val(id);
            $('#delete_modal').modal('show');
        }

        function delete_row() {
            var id = $('#d_id').val();
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.plan.features-delete') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                success: function(data) {
                    $('#delete_modal').modal('hide');
                    $('#multi-column-ordering').DataTable().ajax.reload();
                }
            })
        }


        let cancelSubscriptionUrl = '';

        $(document).on('click', '.cancel-subscription', function() {

            cancelSubscriptionUrl = $(this).data('url');

            $('#cancelSubscriptionModal').modal('show');

        });

        $('#confirmCancelSubscription').on('click', function() {

            let button = $(this);

            button.prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin"></i> Cancelling...');

            $.ajax({
                type: 'GET',
                url: cancelSubscriptionUrl,

                success: function(response) {

                    $('#cancelSubscriptionModal').modal('hide');

                    $('#multi-column-ordering').DataTable().ajax.reload(null, false);

                    $('#multi-column-ordering').DataTable().ajax.reload();

                },

                error: function(xhr) {

                    let message = xhr.responseJSON?.message ||
                        'Unable to cancel subscription. Please try again.';

                    // toastr.error(message);

                },

                complete: function() {

                    button.prop('disabled', false)
                        .html('Yes, Cancel Subscription');

                }
            });

        });
    </script>


    <!-- footer script if required -->
@endsection
