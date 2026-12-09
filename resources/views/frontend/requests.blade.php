@extends('frontend.user-dashboard')

@section('title', 'My Requests')

@section('page_title')
    My Requests
@endsection

@push('css')
    <style>
        .request-type-badge {
            display: inline-flex;
            align-items: center;

            padding: 6px 12px;

            border-radius: 999px;

            background: #f8fafc;
            border: 1px solid #e5e7eb;

            color: #374151;

            font-size: 12px;
            font-weight: 700;
        }

        .request-message {
            color: #475467;
            font-size: 14px;
            line-height: 1.5;
        }

        .request-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            padding: 7px 12px;

            border-radius: 999px;

            font-size: 12px;
            font-weight: 800;

            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            display: inline-block;
        }

        .status-pending {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }

        .status-pending .status-dot {
            background: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, .12);
        }

        .status-viewed {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .status-viewed .status-dot {
            background: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, .12);
        }

        .status-default {
            background: #f3f4f6;
            color: #4b5563;
            border: 1px solid #e5e7eb;
        }

        .status-default .status-dot {
            background: #6b7280;
        }

        .request-date {
            color: #667085;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        #requestsTable {
            width: 100% !important;
        }

        #requestsTable td {
            vertical-align: middle;
        }

        .request-message {
            max-width: 350px;
            color: #475467;
            font-size: 14px;
            line-height: 1.5;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .request-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            padding: 6px 12px;
            border-radius: 999px;

            background: #f8fafc;
            border: 1px solid #e5e7eb;

            color: #374151;
            font-size: 12px;
            font-weight: 700;
        }

        .request-actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .request-action-btn {
            width: 34px;
            height: 34px;

            display: inline-flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;
            border: 1px solid #e5e7eb;

            background: #fff;

            transition: all .2s ease;
        }

        .request-action-btn:hover {
            transform: translateY(-2px);
        }

        .request-action-view {
            color: #2563eb;
        }

        .request-action-edit {
            color: #d97706;
        }

        .request-action-delete {
            color: #dc2626;
        }


        /* ==========================================
                           MODERN DATATABLE UI
                        ========================================== */

        .requests-table-wrapper {
            background: #fff;
            border: 1px solid #eaecf0;
            border-radius: 18px;
            overflow: hidden;
        }

        /* DataTable main wrapper */
        #requestsTable_wrapper {
            width: 100%;
        }

        /* ==========================================
                           TOP CONTROLS
                        ========================================== */

        #requestsTable_wrapper .dt-layout-row:first-child {
            padding: 18px 20px;
            margin: 0 !important;

            background: #fafafa;

            border-bottom: 1px solid #eaecf0;
        }

        /* Length selector */

        #requestsTable_wrapper .dt-length {
            display: flex;
            align-items: center;
            gap: 7px;

            color: #667085;

            font-size: 13px;
            font-weight: 500;
        }

        #requestsTable_wrapper .dt-length select {
            width: 80px;
            height: 36px;

            margin: 0 !important;
            padding: 0 25px 0 10px;

            border: 1px solid #d0d5dd !important;
            border-radius: 9px !important;

            background-color: #fff;

            color: #344054;

            font-size: 13px;

            outline: none;

            cursor: pointer;
        }

        #requestsTable_wrapper .dt-length select:focus {
            border-color: #e50914 !important;

            box-shadow: 0 0 0 3px rgba(229, 9, 20, .08);
        }


        /* ==========================================
                           SEARCH
                        ========================================== */

        #requestsTable_wrapper .dt-search {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #requestsTable_wrapper .dt-search label {
            color: #667085;

            font-size: 13px;
            font-weight: 600;
        }

        #requestsTable_wrapper .dt-search input {
            width: 220px;
            height: 38px;

            margin-left: 0 !important;

            padding: 0 13px 0 38px;

            border: 1px solid #d0d5dd !important;
            border-radius: 10px !important;

            background-color: #fff;

            color: #101828;

            font-size: 13px;

            outline: none;

            transition: all .2s ease;

            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2398A2B3' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");

            background-repeat: no-repeat;
            background-position: 13px center;
        }

        #requestsTable_wrapper .dt-search input::placeholder {
            color: #98a2b3;
        }

        #requestsTable_wrapper .dt-search input:focus {
            border-color: #e50914 !important;

            box-shadow:
                0 0 0 3px rgba(229, 9, 20, .08);
        }


        /* ==========================================
                           TABLE
                        ========================================== */

        #requestsTable {
            width: 100% !important;

            margin: 0 !important;

            border-collapse: separate !important;
            border-spacing: 0 !important;
        }

        /* Header */

        #requestsTable thead th {
            height: 48px;

            padding: 0 18px !important;

            background: #f8fafc !important;

            border-bottom: 1px solid #eaecf0 !important;

            color: #475467 !important;

            font-size: 11px !important;
            font-weight: 800 !important;

            text-transform: uppercase;
            letter-spacing: .05em;

            white-space: nowrap;
        }

        /* Remove weird default sorting background */

        #requestsTable thead th.dt-orderable-asc,
        #requestsTable thead th.dt-orderable-desc {
            background-image: none !important;
        }

        /* Sorting icon area */

        #requestsTable thead th .dt-column-order {
            opacity: .35;
        }

        #requestsTable thead th:hover .dt-column-order {
            opacity: .8;
        }


        /* ==========================================
                           TABLE BODY
                        ========================================== */

        #requestsTable tbody td {
            height: 62px;

            padding: 13px 18px !important;

            background: #fff;

            border-bottom: 1px solid #f2f4f7 !important;

            color: #344054;

            font-size: 13px;

            vertical-align: middle;
        }

        #requestsTable tbody tr {
            transition: background .18s ease;
        }

        #requestsTable tbody tr:hover td {
            background: #fff9f9;
        }

        #requestsTable tbody tr:last-child td {
            border-bottom: none !important;
        }


        /* Serial number */

        #requestsTable tbody td:first-child {
            width: 55px;

            color: #98a2b3;

            font-weight: 700;
        }


        /* ==========================================
                           MESSAGE
                        ========================================== */

        .request-message {
            max-width: 360px;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            color: #475467;

            font-size: 13px;
        }


        /* ==========================================
                           BOTTOM AREA
                        ========================================== */

        #requestsTable_wrapper .dt-layout-row:last-child {
            min-height: 64px;

            display: flex;
            align-items: center;

            padding: 13px 20px !important;

            margin: 0 !important;

            background: #fff;

            border-top: 1px solid #eaecf0;
        }

        /* Information text */

        #requestsTable_wrapper .dt-info {
            padding: 0 !important;

            color: #667085;

            font-size: 12px;
            font-weight: 500;
        }


        /* ==========================================
                           PAGINATION
                        ========================================== */

        #requestsTable_wrapper .dt-paging {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        #requestsTable_wrapper .dt-paging-button {
            min-width: 34px;
            height: 34px;

            display: inline-flex !important;
            align-items: center;
            justify-content: center;

            margin: 0 !important;
            padding: 0 9px !important;

            border: 1px solid transparent !important;
            border-radius: 9px !important;

            background: transparent !important;

            color: #667085 !important;

            font-size: 12px;
            font-weight: 600;

            transition: all .18s ease;
        }

        /* Hover */

        #requestsTable_wrapper .dt-paging-button:hover:not(.disabled) {
            background: #fff5f5 !important;

            border-color: #ffd6d8 !important;

            color: #e50914 !important;
        }

        /* Current page */

        #requestsTable_wrapper .dt-paging-button.current {
            background: #e50914 !important;

            border-color: #e50914 !important;

            color: #fff !important;

            box-shadow:
                0 4px 10px rgba(229, 9, 20, .18);
        }

        /* Disabled */

        #requestsTable_wrapper .dt-paging-button.disabled {
            opacity: .35;

            cursor: not-allowed;
        }


        /* ==========================================
                           TYPE BADGE
                        ========================================== */

        .request-type-badge {
            display: inline-flex;

            align-items: center;
            gap: 6px;

            padding: 6px 11px;

            border-radius: 999px;

            background: #fff5f5;

            border: 1px solid #ffd6d8;

            color: #b4232c;

            font-size: 11px;

            font-weight: 800;

            white-space: nowrap;
        }


        /* ==========================================
                           STATUS
                        ========================================== */

        .request-status {
            display: inline-flex;

            align-items: center;
            gap: 7px;

            padding: 6px 11px;

            border-radius: 999px;

            font-size: 11px;

            font-weight: 800;

            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            flex-shrink: 0;

            border-radius: 50%;
        }

        .status-pending {
            background: #fff7ed;

            border: 1px solid #fed7aa;

            color: #c2410c;
        }

        .status-pending .status-dot {
            background: #f97316;

            box-shadow: 0 0 0 3px rgba(249, 115, 22, .10);
        }

        .status-viewed {
            background: #ecfdf5;

            border: 1px solid #a7f3d0;

            color: #047857;
        }

        .status-viewed .status-dot {
            background: #10b981;

            box-shadow: 0 0 0 3px rgba(16, 185, 129, .10);
        }


        /* ==========================================
                           ACTION BUTTONS
                        ========================================== */

        .request-actions {
            display: flex;

            align-items: center;

            gap: 6px;
        }

        .request-action-btn {
            width: 34px;
            height: 34px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            padding: 0;

            border-radius: 9px;

            background: #fff;

            border: 1px solid #e4e7ec;

            font-size: 14px;

            transition: all .18s ease;
        }

        .request-action-btn:hover {
            transform: translateY(-1px);

            box-shadow: 0 4px 10px rgba(16, 24, 40, .08);
        }

        .request-action-view {
            color: #2563eb;
        }

        .request-action-view:hover {
            background: #eff6ff;

            border-color: #bfdbfe;
        }

        .request-action-edit {
            color: #d97706;
        }

        .request-action-edit:hover {
            background: #fffbeb;

            border-color: #fde68a;
        }

        .request-action-delete {
            color: #dc2626;
        }

        .request-action-delete:hover {
            background: #fef2f2;

            border-color: #fecaca;
        }


        /* ==========================================
                           EMPTY STATE
                        ========================================== */

        .dataTables_empty {
            padding: 0 !important;
        }

        .requests-empty-state {
            min-height: 300px;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: center;

            text-align: center;

            padding: 40px 20px;
        }

        .empty-icon {
            width: 70px;
            height: 70px;

            display: flex;

            align-items: center;
            justify-content: center;

            margin-bottom: 16px;

            border-radius: 20px;

            background: #fff5f5;

            border: 1px solid #ffd6d8;

            color: #e50914;

            font-size: 28px;
        }


        /* ==========================================
                           MOBILE
                        ========================================== */

        @media (max-width: 768px) {

            #requestsTable_wrapper .dt-layout-row:first-child {
                padding: 14px;
            }

            #requestsTable_wrapper .dt-search input {
                width: 170px;
            }

            #requestsTable_wrapper .dt-layout-row:last-child {
                padding: 12px 14px !important;
            }

            .requests-table-wrapper {
                border-radius: 14px;
            }
        }
    </style>

    <style>
        .requests-empty-state {
            min-height: 360px;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;

            text-align: center;

            padding: 50px 20px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 20px;

            border-radius: 24px;

            background: rgba(229, 9, 20, 0.08);

            color: #e50914;

            font-size: 2.5rem;
        }

        .requests-empty-state h4 {
            margin-bottom: 8px;

            font-weight: 800;
        }

        .requests-empty-state p {
            max-width: 450px;

            margin-bottom: 22px;

            color: #667085;
        }
    </style>
@endpush

@section('page_description')
    Submit and track your support requests, enquiries, and assistance.
@endsection
@section('content')



    <div class="row g-4">

        <div class="col-xl-12 col-12">

            <div class="detail-card">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h2 class="h4 fw-bold mb-1">
                            My Requests
                        </h2>

                        <p class="text-muted mb-0">
                            View and manage your submitted requests.
                        </p>
                    </div>

                    {{-- ADD REQUEST BUTTON --}}
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#addRequestModal">

                        <i class="bi bi-plus-lg me-1"></i>
                        New Request

                    </button>

                </div>


                {{-- REQUESTS --}}
                @if ($requests->count())
                    <div class="table-responsive">
                        <table id="requestsTable" class="table align-middle w-100">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Type</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                            </tbody>

                        </table>
                    </div>
                @else
                    {{-- EMPTY STATE --}}
                    <div class="requests-empty-state">

                        <div class="empty-icon">
                            <i class="bi bi-inbox"></i>
                        </div>

                        <h4>
                            No Requests Found
                        </h4>

                        <p>
                            You haven't submitted any requests yet.
                            Create a new request and our team will get back to you.
                        </p>

                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#addRequestModal">

                            <i class="bi bi-plus-lg me-1"></i>
                            Create Your First Request

                        </button>

                    </div>
                @endif

            </div>

        </div>

    </div>


    {{-- ADD REQUEST MODAL --}}
    <div class="modal fade" id="addRequestModal" tabindex="-1" aria-labelledby="addRequestModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">

                    <div>
                        <h5 class="modal-title fw-bold" id="addRequestModalLabel">
                            Create New Request
                        </h5>

                        <small class="text-muted" id="requestModalDescription">
                            Submit your request to our support team.
                        </small>
                    </div>

                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>

                </div>


                <form id="requestForm" method="POST" action="{{ route('requests.store') }}">

                    @csrf

                    {{-- Used only while editing --}}
                    <input type="hidden" name="_method" id="requestMethod" value="POST">


                    <div class="modal-body">

                        {{-- TYPE --}}
                        <div class="mb-3">

                            <label for="request_type" class="form-label fw-semibold">
                                Request Type
                            </label>

                            <select name="type" id="request_type" class="form-select" required>

                                <option value="">
                                    Select Request Type
                                </option>

                                <option value="update_pin">
                                    Update Pin
                                </option>

                            </select>

                        </div>


                        {{-- MESSAGE --}}
                        <div class="mb-3">

                            <label for="request_message" class="form-label fw-semibold">
                                Message
                            </label>

                            <textarea name="message" id="request_message" class="form-control" rows="5" placeholder="Describe your request..."
                                required></textarea>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button type="submit" class="btn btn-danger" id="requestSubmitBtn">

                            <i class="bi bi-send me-1"></i>

                            <span>Submit Request</span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    @push('js')
        <script>
            let requestsTable;

            $(document).ready(function() {

                /*
                |--------------------------------------------------------------------------
                | DataTable
                |--------------------------------------------------------------------------
                */

                requestsTable = $('#requestsTable').DataTable({

                    processing: true,
                    serverSide: true,

                    ajax: {
                        url: "{{ route('requests.data') }}",
                        type: "GET"
                    },

                    columns: [

                        {
                            data: 's_no',
                            name: 's_no',
                            orderable: false,
                            searchable: false
                        },

                        {
                            data: 'type',
                            name: 'type'
                        },

                        {
                            data: 'message',
                            name: 'message'
                        },

                        {
                            data: 'status',
                            name: 'status',
                            orderable: false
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

                    order: [
                        [4, 'desc']
                    ],

                    pageLength: 10,

                    responsive: true,

                    language: {
                        emptyTable: `
                            <div class="requests-empty-state">

                                <div class="empty-icon">
                                    <i class="bi bi-inbox"></i>
                                </div>

                                <h4>No Requests Found</h4>

                                <p>
                                    You haven't submitted any requests yet.
                                    Create a new request and our team will get back to you.
                                </p>

                                <button type="button"
                                        class="btn btn-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addRequestModal">

                                    <i class="bi bi-plus-lg me-1"></i>
                                    Create Your First Request

                                </button>

                            </div>
                        `
                    }

                });


                /*
                |--------------------------------------------------------------------------
                | NEW REQUEST
                |--------------------------------------------------------------------------
                */

                $(document).on(
                    'click',
                    '[data-bs-target="#addRequestModal"]:not(.edit-request)',
                    function() {

                        resetRequestForm();

                    }
                );


                /*
                |--------------------------------------------------------------------------
                | EDIT REQUEST
                |--------------------------------------------------------------------------
                */

                $(document).on('click', '.edit-request', function() {

                    const id = $(this).data('id');

                    const modalElement =
                        document.getElementById('addRequestModal');

                    const modal =
                        bootstrap.Modal.getOrCreateInstance(modalElement);


                    $.ajax({

                        url: "{{ url('/requests') }}/" + id + "/edit-data",

                        type: "GET",

                        beforeSend: function() {

                            $('#requestModalDescription')
                                .text('Loading request details...');

                            $('#requestSubmitBtn')
                                .prop('disabled', true);

                        },

                        success: function(response) {

                            if (!response.status) {

                                alert(
                                    response.message ||
                                    'Unable to load request.'
                                );

                                return;
                            }


                            const data = response.data;


                            /*
                            |--------------------------------------------------------------------------
                            | Fill Form
                            |--------------------------------------------------------------------------
                            */

                            $('#request_type')
                                .val(data.type);

                            $('#request_message')
                                .val(data.message);


                            /*
                            |--------------------------------------------------------------------------
                            | Edit Mode
                            |--------------------------------------------------------------------------
                            */

                            $('#addRequestModalLabel')
                                .text('Edit Request');

                            $('#requestModalDescription')
                                .text(
                                    'Update your request details below.'
                                );


                            $('#requestSubmitBtn')
                                .html(`
                                    <i class="bi bi-check-lg me-1"></i>
                                    <span>Update Request</span>
                                `)
                                .prop('disabled', false);


                            $('#requestForm')
                                .attr(
                                    'action',
                                    "{{ url('/requests') }}/" + data.id
                                );


                            $('#requestMethod')
                                .val('PUT');


                            /*
                            |--------------------------------------------------------------------------
                            | Open Modal
                            |--------------------------------------------------------------------------
                            */

                            modal.show();

                        },

                        error: function(xhr) {

                            alert(
                                xhr.responseJSON?.message ||
                                'Unable to load request.'
                            );

                        },

                        complete: function() {

                            $('#requestSubmitBtn')
                                .prop('disabled', false);

                        }

                    });

                });


                /*
                |--------------------------------------------------------------------------
                | CREATE / UPDATE FORM AJAX
                |--------------------------------------------------------------------------
                */

                $(document).on('submit', '#requestForm', function(e) {

                    e.preventDefault();


                    const form = $(this);

                    const submitButton =
                        $('#requestSubmitBtn');

                    const originalButton =
                        submitButton.html();


                    /*
                    |--------------------------------------------------------------------------
                    | Button Loading
                    |--------------------------------------------------------------------------
                    */

                    submitButton
                        .prop('disabled', true)
                        .html(`
                    <span class="spinner-border spinner-border-sm me-2"
                          role="status">
                    </span>
                    Saving...
                `);
                    /*
                    |--------------------------------------------------------------------------
                    | AJAX
                    |--------------------------------------------------------------------------
                    */

                    $.ajax({

                        url: form.attr('action'),

                        type: 'POST',

                        data: form.serialize(),

                        success: function(response) {

                            if (!response.status) {

                                alert(
                                    response.message ||
                                    'Something went wrong.'
                                );

                                return;
                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Close Modal
                            |--------------------------------------------------------------------------
                            */

                            const modalElement =
                                document.getElementById('addRequestModal');

                            const modal =
                                bootstrap.Modal.getInstance(
                                    modalElement
                                );

                            if (modal) {
                                modal.hide();
                            }


                            /*
                            |--------------------------------------------------------------------------
                            | Reset Form
                            |--------------------------------------------------------------------------
                            */

                            resetRequestForm();


                            /*
                            |--------------------------------------------------------------------------
                            | Reload DataTable
                            |--------------------------------------------------------------------------
                            */

                            requestsTable.ajax.reload(
                                null,
                                false
                            );


                            /*
                            |--------------------------------------------------------------------------
                            | Success Message
                            |--------------------------------------------------------------------------
                            */

                            showRequestToast(
                                response.message ||
                                'Request saved successfully.'
                            );

                        },

                        error: function(xhr) {

                            let message =
                                'Unable to save request.';

                            if (xhr.responseJSON) {

                                if (xhr.responseJSON.message) {
                                    message =
                                        xhr.responseJSON.message;
                                }

                                if (xhr.responseJSON.errors) {

                                    const errors =
                                        xhr.responseJSON.errors;

                                    message =
                                        Object.values(errors)
                                        .flat()
                                        .join('\n');
                                }
                            }

                            alert(message);

                        },

                        complete: function() {

                            submitButton
                                .prop('disabled', false)
                                .html(originalButton);

                        }

                    });
                });


                /*
                |--------------------------------------------------------------------------
                | RESET FORM
                |--------------------------------------------------------------------------
                */

                function resetRequestForm() {

                    $('#requestForm')[0].reset();


                    $('#requestForm')
                        .attr(
                            'action',
                            "{{ route('requests.store') }}"
                        );


                    $('#requestMethod')
                        .val('POST');


                    $('#addRequestModalLabel')
                        .text('Create New Request');


                    $('#requestModalDescription')
                        .text(
                            'Submit your request to our support team.'
                        );


                    $('#requestSubmitBtn')
                        .html(`
                        <i class="bi bi-send me-1"></i>
                        <span>Submit Request</span>
                    `)
                        .prop('disabled', false);

                }


                /*
                |--------------------------------------------------------------------------
                | SUCCESS TOAST
                |--------------------------------------------------------------------------
                */

                function showRequestToast(message) {

                    const toastHtml = `
                        <div class="position-fixed bottom-0 end-0 p-4"
                            style="z-index: 99999;">

                            <div class="toast show border-0 shadow-lg"
                                role="alert">

                                <div class="toast-body d-flex align-items-center gap-2">

                                    <i class="bi bi-check-circle-fill text-success"></i>

                                    <span>${message}</span>

                                </div>

                            </div>

                        </div>
                    `;

                    const toast =
                        $(toastHtml).appendTo('body');


                    setTimeout(function() {

                        toast.fadeOut(
                            300,
                            function() {
                                $(this).remove();
                            }
                        );

                    }, 3000);

                }


                $(document).on('click', '.delete-request', function() {

                    const button = $(this);
                    const id = button.data('id');

                    Swal.fire({
                        title: 'Delete Request?',
                        text: 'This request will be permanently deleted.',
                        icon: 'warning',

                        showCancelButton: true,

                        confirmButtonText: 'Yes, Delete',
                        cancelButtonText: 'Cancel',

                        confirmButtonColor: '#e50914',
                        cancelButtonColor: '#667085',

                        reverseButtons: true,

                        customClass: {
                            popup: 'request-delete-popup',
                            confirmButton: 'swal-confirm-btn',
                            cancelButton: 'swal-cancel-btn'
                        }

                    }).then((result) => {

                        if (!result.isConfirmed) {
                            return;
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | Loading
                        |--------------------------------------------------------------------------
                        */

                        button
                            .prop('disabled', true)
                            .html(`
            <span class="spinner-border spinner-border-sm"
                  role="status">
            </span>
        `);


                        /*
                        |--------------------------------------------------------------------------
                        | AJAX DELETE
                        |--------------------------------------------------------------------------
                        */

                        $.ajax({

                            url: "{{ url('/requests') }}/" + id,

                            type: "DELETE",

                            data: {
                                _token: "{{ csrf_token() }}"
                            },

                            success: function(response) {

                                if (!response.status) {

                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Unable to Delete',
                                        text: response.message ||
                                            'Something went wrong.',
                                        confirmButtonColor: '#e50914'
                                    });

                                    return;
                                }


                                /*
                                |--------------------------------------------------------------------------
                                | Reload DataTable
                                |--------------------------------------------------------------------------
                                */

                                requestsTable.ajax.reload(
                                    null,
                                    false
                                );


                                /*
                                |--------------------------------------------------------------------------
                                | Success
                                |--------------------------------------------------------------------------
                                */

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: response.message ||
                                        'Request deleted successfully.',
                                    confirmButtonColor: '#e50914',
                                    timer: 1800,
                                    showConfirmButton: false
                                });

                            },

                            error: function(xhr) {

                                let message =
                                    'Unable to delete request.';

                                if (xhr.responseJSON?.message) {
                                    message = xhr.responseJSON.message;
                                }

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Delete Failed',
                                    text: message,
                                    confirmButtonColor: '#e50914'
                                });

                            },

                            complete: function() {

                                button
                                    .prop('disabled', false)
                                    .html(`
                    <i class="bi bi-trash"></i>
                `);

                            }

                        });

                    });

                });

            });
        </script>
    @endpush

@endsection
