<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>New User Request</title>
</head>

<body style="
    margin:0;
    padding:0;
    background:#f4f6f8;
    font-family:Arial, Helvetica, sans-serif;
">

    <table width="100%"
           cellpadding="0"
           cellspacing="0"
           style="padding:40px 15px;">

        <tr>
            <td align="center">

                <table width="600"
                       cellpadding="0"
                       cellspacing="0"
                       style="
                           max-width:600px;
                           width:100%;
                           background:#ffffff;
                           border-radius:14px;
                           overflow:hidden;
                           box-shadow:0 8px 30px rgba(0,0,0,.08);
                       ">

                    {{-- HEADER --}}
                    <tr>
                        <td style="
                            background:#111827;
                            padding:25px 30px;
                            text-align:center;
                        ">

                            <h1 style="
                                margin:0;
                                color:#ffffff;
                                font-size:22px;
                            ">
                                {{ env('SITE_NAME_CAPS') }}
                            </h1>

                            <p style="
                                margin:7px 0 0;
                                color:#cbd5e1;
                                font-size:13px;
                            ">
                                New User Request
                            </p>

                        </td>
                    </tr>


                    {{-- CONTENT --}}
                    <tr>
                        <td style="padding:30px;">

                            <h2 style="
                                margin:0 0 8px;
                                color:#111827;
                                font-size:20px;
                            ">
                                New Request Received
                            </h2>

                            <p style="
                                margin:0 0 25px;
                                color:#667085;
                                font-size:14px;
                                line-height:1.6;
                            ">
                                A user has submitted a new request
                                from the customer dashboard.
                            </p>


                            {{-- REQUEST TYPE --}}
                            <div style="
                                padding:15px;
                                margin-bottom:12px;
                                background:#fff5f5;
                                border:1px solid #ffd6d8;
                                border-radius:10px;
                            ">

                                <div style="
                                    color:#667085;
                                    font-size:11px;
                                    font-weight:bold;
                                    text-transform:uppercase;
                                    margin-bottom:5px;
                                ">
                                    Request Type
                                </div>

                                <div style="
                                    color:#b4232c;
                                    font-size:15px;
                                    font-weight:bold;
                                ">
                                    {{ ucwords(str_replace('_', ' ', $enquiry->type)) }}
                                </div>

                            </div>


                            {{-- USER NAME --}}
                            <div style="
                                padding:13px 0;
                                border-bottom:1px solid #eaecf0;
                            ">

                                <strong style="color:#344054;">
                                    Name
                                </strong>

                                <span style="
                                    float:right;
                                    color:#667085;
                                ">
                                    {{ $enquiry->name }}
                                </span>

                            </div>


                            {{-- EMAIL --}}
                            <div style="
                                padding:13px 0;
                                border-bottom:1px solid #eaecf0;
                            ">

                                <strong style="color:#344054;">
                                    Email
                                </strong>

                                <span style="
                                    float:right;
                                    color:#667085;
                                ">
                                    {{ $enquiry->email }}
                                </span>

                            </div>


                            {{-- PHONE --}}
                            <div style="
                                padding:13px 0;
                                border-bottom:1px solid #eaecf0;
                            ">

                                <strong style="color:#344054;">
                                    Phone
                                </strong>

                                <span style="
                                    float:right;
                                    color:#667085;
                                ">
                                    {{ $enquiry->phone ?? '-' }}
                                </span>

                            </div>


                            {{-- MESSAGE --}}
                            <div style="
                                margin-top:22px;
                            ">

                                <div style="
                                    color:#344054;
                                    font-size:13px;
                                    font-weight:bold;
                                    margin-bottom:8px;
                                ">
                                    Message
                                </div>

                                <div style="
                                    padding:15px;
                                    background:#f8fafc;
                                    border:1px solid #eaecf0;
                                    border-radius:10px;
                                    color:#475467;
                                    font-size:14px;
                                    line-height:1.6;
                                ">
                                    {!! nl2br(e($enquiry->message)) !!}
                                </div>

                            </div>


                            {{-- STATUS --}}
                            <div style="
                                margin-top:20px;
                            ">

                                <span style="
                                    display:inline-block;
                                    padding:6px 12px;
                                    background:#fff7ed;
                                    border:1px solid #fed7aa;
                                    border-radius:20px;
                                    color:#c2410c;
                                    font-size:12px;
                                    font-weight:bold;
                                ">
                                    ● Pending
                                </span>

                            </div>

                        </td>
                    </tr>


                    {{-- FOOTER --}}
                    <tr>
                        <td style="
                            padding:20px 30px;
                            background:#f8fafc;
                            border-top:1px solid #eaecf0;
                            text-align:center;
                        ">

                            <p style="
                                margin:0;
                                color:#98a2b3;
                                font-size:12px;
                            ">
                                This is an automated notification from
                                {{ env('SITE_NAME_CAPS') }}.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>

    </table>

</body>
</html>