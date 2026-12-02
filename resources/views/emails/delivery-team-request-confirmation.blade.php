@php
    $siteName = $data->site_name ?? config('app.name', 'Nepreva Global Solutions');
    $hasRequestDetails = collect([
        $contact->company,
        $contact->service,
        $contact->role,
        $contact->volume,
        $contact->timeline,
        $contact->engagement_model,
    ])->contains(fn($value) => filled($value));
@endphp
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="x-apple-disable-message-reformatting" />
    <meta name="format-detection" content="telephone=no, date=no, address=no, email=no" />
    <meta name="color-scheme" content="light" />
    <meta name="supported-color-schemes" content="light" />
    <title>{{ $siteName }} - Delivery Team Request Confirmation</title>
    <style type="text/css">
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
            border-collapse: collapse;
        }
        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            outline: none;
            text-decoration: none;
            display: block;
        }
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            min-width: 100%;
            background-color: #F4F6FB;
            -webkit-font-smoothing: antialiased;
        }
        @media only screen and (max-width: 620px) {
            .email-container {
                width: 100% !important;
                max-width: 100% !important;
            }
            .email-card {
                padding: 24px 18px !important;
            }
            .data-table .label-col,
            .data-table .val-col {
                display: block !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }
            .data-table .label-col {
                border-bottom: none !important;
                padding-bottom: 4px !important;
            }
            .data-table .val-col {
                padding-top: 2px !important;
                padding-bottom: 12px !important;
                border-bottom: 1px solid #EDF2F7 !important;
            }
            .hero-title {
                font-size: 20px !important;
            }
            .brand-meta {
                display: block !important;
                text-align: left !important;
                padding-top: 8px !important;
            }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#F4F6FB; font-family:Arial, Helvetica, sans-serif; color:#142640;">
    {{-- Hidden preheader --}}
    <div style="display:none; font-size:1px; color:#F4F6FB; line-height:1px; max-height:0; max-width:0; opacity:0; overflow:hidden; mso-hide:all;">
        Your delivery team request has been successfully received by {{ $siteName }}.
    </div>
    {{-- Outer wrapper --}}
    <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="background-color:#F4F6FB;">
        <tr>
            <td align="center" style="padding:36px 16px 40px;">
                {{-- Brand information --}}
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:620px; margin-bottom:14px;" role="presentation">
                    <tr>
                        <td align="left" style="font-size:11px; font-weight:700; color:#5A6B85; letter-spacing:0.06em; text-transform:uppercase;">
                            {{ $siteName }} &bull; Delivery Team Request
                        </td>
                        <td align="right" class="brand-meta" style="font-size:11px; color:#8C9BB0;">
                            Request Confirmation
                        </td>
                    </tr>
                </table>
                {{-- Main card --}}
                <table class="email-container" border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="max-width:620px; background-color:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; overflow:hidden;">
                    {{-- Accent stripe --}}
                    <tr>
                        <td height="5" style="background-color:#1F3A74; border-bottom:2px solid #83BD42; font-size:0; line-height:0;">
                            &nbsp;
                        </td>
                    </tr>
                    {{-- Card content --}}
                    <tr>
                        <td class="email-card" style="padding:36px 36px 32px;">
                            {{-- Logo and status --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="margin-bottom:24px;">
                                <tr>
                                    <td align="left" valign="middle">
                                        <a href="{{ url('/') }}" target="_blank" style="text-decoration:none;">
                                           <img src="{{ asset('themes-assets/img/logo-white.webp') }}" alt="{{ $siteName }}" width="175" style="display:block; width:175px; max-width:175px; height:auto;" />
                                        </a>
                                    </td>

                                    <td align="right" valign="middle">
                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#EEF6DF; border-radius:20px;">
                                            <tr>
                                                <td style="padding:7px 12px; font-size:11px; font-weight:700; color:#4C7716; letter-spacing:0.04em; text-transform:uppercase;">
                                                    Request Received
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            {{-- Divider --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="margin-bottom:22px;">
                                <tr>
                                    <td height="1" style="background-color:#EDF2F7; font-size:0; line-height:0;">
                                        &nbsp;
                                    </td>
                                </tr>
                            </table>
                            {{-- Heading --}}
                            <h1 class="hero-title" style="margin:0 0 8px; font-size:22px; font-weight:700; color:#142640; line-height:1.3;">
                                Your Delivery Team Request Has Been Received
                            </h1>
                            <p style="margin:0 0 20px; font-size:14px; color:#5A6B85; line-height:1.7;">
                                Hello <strong style="color:#142640;">{{ $contact->name ?? 'There' }}</strong>,
                            </p>
                            <p style="margin:0 0 14px; font-size:14px; color:#5A6B85; line-height:1.7;">
                                Thank you for submitting your delivery team request to
                                <strong style="color:#142640;">{{ $siteName }}</strong>.
                            </p>
                            <p style="margin:0 0 24px; font-size:14px; color:#5A6B85; line-height:1.7;">
                                We have successfully received your requirements.
                                Our team will carefully review your request and contact
                                you shortly to discuss the next steps.
                            </p>
                            {{-- Request details --}}
                            @if($hasRequestDetails)
                                <h3 style="margin:0 0 14px; font-size:16px; font-weight:700; color:#142640;">
                                    Your Request Details
                                </h3>
                                <table class="data-table" border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="border:1px solid #E2E8F0; border-radius:10px; overflow:hidden; background-color:#FFFFFF; margin-bottom:24px;">
                                    {{-- Company --}}
                                    @if(filled($contact->company))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; border-bottom:1px solid #EDF2F7; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Company
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; border-bottom:1px solid #EDF2F7; font-size:14px; font-weight:600; color:#142640;">
                                            {{ $contact->company }}
                                        </td>
                                    </tr>
                                    @endif

                                    {{-- Service --}}
                                    @if(filled($contact->service))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; border-bottom:1px solid #EDF2F7; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Service
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; border-bottom:1px solid #EDF2F7; font-size:14px; font-weight:600; color:#142640;">
                                            {{ $contact->service }}
                                        </td>
                                    </tr>
                                    @endif

                                    {{-- Role --}}
                                    @if(filled($contact->role))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; border-bottom:1px solid #EDF2F7; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Role
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; border-bottom:1px solid #EDF2F7; font-size:14px; font-weight:600; color:#142640;">
                                            {{ $contact->role }}
                                        </td>
                                    </tr>
                                    @endif

                                    {{-- Volume --}}
                                    @if(filled($contact->volume))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; border-bottom:1px solid #EDF2F7; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Volume
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; border-bottom:1px solid #EDF2F7; font-size:14px; color:#142640;">
                                            {{ $contact->volume }}
                                        </td>
                                    </tr>
                                    @endif

                                    {{-- Timeline --}}
                                    @if(filled($contact->timeline))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; border-bottom:1px solid #EDF2F7; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Timeline
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; border-bottom:1px solid #EDF2F7; font-size:14px; color:#142640;">
                                            {{ $contact->timeline }}
                                        </td>
                                    </tr>
                                    @endif

                                    {{-- Engagement Model --}}
                                    @if(filled($contact->engagement_model))
                                    <tr>
                                        <td class="label-col" width="150" valign="top" style="padding:13px 16px; background-color:#F8FAFC; font-size:12px; font-weight:700; color:#475569; text-transform:uppercase; letter-spacing:0.05em;">
                                            Engagement Model
                                        </td>

                                        <td class="val-col" valign="top" style="padding:13px 16px; font-size:14px; font-weight:600; color:#142640;">
                                            {{ $contact->engagement_model }}
                                        </td>
                                    </tr>
                                    @endif
                                </table>
                            @endif

                            {{-- Closing message --}}
                            <p style="margin:0 0 16px; font-size:14px; color:#5A6B85; line-height:1.7;">
                                We look forward to understanding your business needs
                                and exploring how we can work together.
                            </p>

                            {{-- Bottom divider --}}
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="margin-bottom:22px;">
                                <tr>
                                    <td height="1" style="background-color:#EDF2F7; font-size:0; line-height:0;">
                                        &nbsp;
                                    </td>
                                </tr>
                            </table>

                            {{-- Signature --}}
                            <p style="margin:0 0 4px; font-size:14px; font-weight:600; color:#142640;">
                                Best Regards,
                            </p>
                            <p style="margin:0; font-size:13px; color:#5A6B85; line-height:1.7;">
                                <strong style="color:#1F3A74;">{{ $siteName }}</strong><br />
                                Chartered Accountant-led Accounting &amp; Finance Delivery<br />
                                Kathmandu, Nepal
                            </p>
                        </td>
                    </tr>
                </table>

                {{-- Footer --}}
                <table border="0" cellpadding="0" cellspacing="0" width="100%" role="presentation" style="max-width:620px; margin-top:20px;">
                    <tr>
                        <td align="center" style="font-size:12px; color:#8C9BB0; line-height:1.6; padding:0 16px;">
                            This email was automatically generated by the delivery team
                            request system on
                            <span style="color:#5A6B85;">{{ $siteName }}</span>.
                            <br />
                            Please keep your request confirmation for future reference.
                            <br /><br />
                            &copy; {{ date('Y') }} {{ $siteName }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
