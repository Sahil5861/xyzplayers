@extends('layout.default')
@section('mytitle', 'Package List')
@section('page', 'Packages Features / List')

<style>
    .enquiry-modal {
        border: 0;
        border-radius: 18px;
        overflow: hidden;

        box-shadow: 0 20px 60px rgba(15, 23, 42, .18);
    }

    .enquiry-modal-header {
        padding: 20px 24px;

        background: #f8fafc;

        border-bottom: 1px solid #eaecf0;
    }

    .enquiry-modal-header .modal-title {
        color: #101828;
        font-weight: 800;
    }

    .enquiry-modal-icon {
        width: 44px;
        height: 44px;

        display: flex;
        align-items: center;
        justify-content: center;

        margin-right: 12px;

        border-radius: 12px;

        background: linear-gradient(135deg,
                #e50914,
                #b20710);

        color: #fff;

        font-size: 18px;
    }

    .enquiry-subject-box {
        padding: 18px 20px;

        border-radius: 14px;

        background: #fff5f5;

        border: 1px solid #ffd6d8;
    }

    .enquiry-subject-box h4 {
        color: #b4232c;
        font-size: 20px;
        font-weight: 800;
    }

    .enquiry-info-card {
        height: 100%;

        padding: 14px 15px;

        border-radius: 12px;

        background: #f8fafc;

        border: 1px solid #eaecf0;
    }

    .enquiry-info-card span {
        display: block;

        margin-bottom: 5px;

        color: #98a2b3;

        font-size: 10px;

        font-weight: 800;

        text-transform: uppercase;

        letter-spacing: .05em;
    }

    .enquiry-info-card strong {
        display: block;

        color: #344054;

        font-size: 13px;

        word-break: break-word;
    }

    .enquiry-message-box {
        min-height: 120px;

        padding: 18px;

        border-radius: 12px;

        background: #f8fafc;

        border: 1px solid #eaecf0;

        color: #475467;

        font-size: 14px;

        line-height: 1.7;

        white-space: pre-wrap;
    }

    .enquiry-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;

    padding: 6px 11px;

    border-radius: 999px;

    font-size: 11px;
    font-weight: 700;

    white-space: nowrap;
}

.status-dot {
    width: 7px;
    height: 7px;

    border-radius: 50%;

    display: inline-block;
}


/* Pending */

.enquiry-status-pending {
    color: #c2410c;

    background: #fff7ed;

    border: 1px solid #fed7aa;
}

.enquiry-status-pending .status-dot {
    background: #f97316;

    box-shadow:
        0 0 0 3px rgba(249, 115, 22, .10);
}


/* Viewed */

.enquiry-status-viewed {
    color: #047857;

    background: #ecfdf5;

    border: 1px solid #a7f3d0;
}

.enquiry-status-viewed .status-dot {
    background: #10b981;

    box-shadow:
        0 0 0 3px rgba(16, 185, 129, .10);
}


/* Default */

.enquiry-status-default {
    color: #475467;

    background: #f8fafc;

    border: 1px solid #e4e7ec;
}

.enquiry-status-default .status-dot {
    background: #98a2b3;
}
</style>

@section('content')
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12 layout-spacing">
                <div class="widget widget-card-four">
                    <div class="widget-content">
                        <div class="w-content">
                            <div class="w-info">
                                <p class=""><small>Total Enquries</small></p>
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
                                <p class=""><small>Active Enquries</small></p>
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
                                <p class=""><small>Inactive Enquries</small></p>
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
                                <p class=""><small>Deleted Enquries</small></p>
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
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="tableItem">

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>S.No</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewEnquiryModal" tabindex="-1" role="dialog" aria-labelledby="viewEnquiryModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

            <div class="modal-content enquiry-modal">

                {{-- HEADER --}}
                <div class="modal-header enquiry-modal-header">

                    <div class="d-flex align-items-center">

                        <div class="enquiry-modal-icon">
                            <i class="fas fa-envelope-open-text"></i>
                        </div>

                        <div>
                            <h5 class="modal-title mb-1" id="viewEnquiryModalLabel">
                                Enquiry Details
                            </h5>

                            <small class="text-muted">
                                View enquiry information and message
                            </small>
                        </div>

                    </div>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>


                {{-- BODY --}}
                <div class="modal-body p-4">

                    {{-- Loading --}}
                    <div id="enquiryModalLoader" class="text-center py-5">

                        <div class="spinner-border text-primary" role="status">

                            <span class="sr-only">
                                Loading...
                            </span>

                        </div>

                        <p class="text-muted mt-3 mb-0">
                            Loading enquiry...
                        </p>

                    </div>


                    {{-- Content --}}
                    <div id="enquiryModalContent" style="display:none;">

                        {{-- SUBJECT --}}
                        <div class="enquiry-subject-box mb-4">

                            <div class="small text-muted mb-1">
                                Subject
                            </div>

                            <h4 id="enquirySubject" class="mb-0">
                                -
                            </h4>

                        </div>


                        {{-- USER INFO --}}
                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <div class="enquiry-info-card">

                                    <span>
                                        Name
                                    </span>

                                    <strong id="enquiryName">
                                        -
                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-4 mb-3">

                                <div class="enquiry-info-card">

                                    <span>
                                        Email
                                    </span>

                                    <strong id="enquiryEmail">
                                        -
                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-4 mb-3">

                                <div class="enquiry-info-card">

                                    <span>
                                        Phone
                                    </span>

                                    <strong id="enquiryPhone">
                                        -
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- TYPE + STATUS --}}
                        <div class="d-flex align-items-center gap-2 mb-4">
                            <span id="enquiryStatus">
                                -
                            </span>

                        </div>


                        {{-- MESSAGE --}}
                        <div>

                            <div class="small text-muted font-weight-bold mb-2">
                                Message
                            </div>

                            <div id="enquiryMessage" class="enquiry-message-box">
                            </div>

                        </div>


                        {{-- DATE --}}
                        <div class="mt-4 pt-3 border-top">

                            <small class="text-muted">
                                Submitted on:
                            </small>

                            <strong id="enquiryDate" class="ml-1">
                                -
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- FOOTER --}}
                <div class="modal-footer">

                    <button type="button" class="btn btn-light" data-dismiss="modal">
                        Close
                    </button>

                    {{-- Only for update_pin --}}
                    <a href="#" id="enquiryTakeAction" class="btn btn-primary" style="display:none;">

                        <i class="fas fa-external-link-alt mr-1"></i>
                        Take Action

                    </a>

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

@endsection

@section('footer')
    <script type="text/javascript">
        $(document).ready(function() {

            // DataTable
            $('#multi-column-ordering').DataTable({
                processing: true,
                serverSide: true,
                order: [1, 'asc'],
                ajax: "{{ route('admin.enquries.list') }}",
                columns: [{
                        data: 's_no',
                        name: 's_no',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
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


        $(document).on('click', '.view-enquiry', function() {

            const button = $(this);

            const id = button.data('id');

            $('#enquiryTakeAction').hide();


            /*
            |--------------------------------------------------------------------------
            | Reset modal
            |--------------------------------------------------------------------------
            */

            $('#enquiryModalLoader').show();

            $('#enquiryModalContent').hide();


            $('#enquirySubject').text('-');
            $('#enquiryName').text('-');
            $('#enquiryEmail').text('-');
            $('#enquiryPhone').text('-');
            $('#enquiryStatus').html('-');
            $('#enquiryMessage').text('');
            $('#enquiryDate').text('-');


            /*
            |--------------------------------------------------------------------------
            | Open modal immediately
            |--------------------------------------------------------------------------
            */

            $('#viewEnquiryModal').modal('show');


            /*
            |--------------------------------------------------------------------------
            | AJAX
            |--------------------------------------------------------------------------
            */

            $.ajax({

                url: "{{ url('enquiries') }}/" + id + "/data",

                type: "GET",

                success: function(response) {

                    if (!response.status) {

                        alert(
                            response.message ||
                            'Unable to load enquiry.'
                        );

                        return;
                    }


                    const data = response.data;

                    if (data.type === 'update_pin') {

                        $('#enquiryTakeAction')
                            .attr(
                                'href',
                                "{{ url('/edit-user') }}/" + data.user_id
                            )
                            .show();

                    } else {

                        $('#enquiryTakeAction').hide();

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Fill modal
                    |--------------------------------------------------------------------------
                    */

                    $('#enquirySubject')
                        .text(data.subject);

                    $('#enquiryName')
                        .text(data.name);

                    $('#enquiryEmail')
                        .text(data.email);

                    $('#enquiryPhone')
                        .text(data.phone);


                    $('#enquiryMessage')
                        .text(data.message);

                    $('#enquiryDate')
                        .text(data.created_at);


                    /*
                    |--------------------------------------------------------------------------
                    | Status
                    |--------------------------------------------------------------------------
                    */

                    if (data.status === 'viewed') {

                        $('#enquiryStatus').html(`
                            <span class="badge badge-success"
                                style="
                                    padding:6px 11px;
                                    border-radius:20px;
                                    background:#ecfdf5;
                                    color:#047857;
                                    border:1px solid #a7f3d0;
                                ">

                                <i class="fas fa-check-circle mr-1"></i>
                                Viewed

                            </span>
                        `);

                    } else {

                        $('#enquiryStatus').html(`
                            <span class="badge badge-warning"
                                style="
                                    padding:6px 11px;
                                    border-radius:20px;
                                    background:#fff7ed;
                                    color:#c2410c;
                                    border:1px solid #fed7aa;
                                ">

                                <i class="fas fa-clock mr-1"></i>
                                Pending

                            </span>
                        `);

                    }


                    /*
                    |--------------------------------------------------------------------------
                    | Show content
                    |--------------------------------------------------------------------------
                    */

                    $('#enquiryModalLoader').hide();

                    $('#enquiryModalContent').fadeIn(200);


                    /*
                    |--------------------------------------------------------------------------
                    | Reload DataTable
                    |--------------------------------------------------------------------------
                    */

                    if ($.fn.DataTable.isDataTable('#enquiriesTable')) {

                        $('#enquiriesTable')
                            .DataTable()
                            .ajax
                            .reload(null, false);

                    }

                },

                error: function(xhr) {

                    $('#enquiryModalLoader').hide();

                    $('#enquiryModalContent').show();

                    $('#enquiryMessage').html(`
                        <div class="text-danger">
                            Unable to load enquiry details.
                        </div>
                    `);

                }

            });

        });
    </script>


    <!-- footer script if required -->
@endsection
