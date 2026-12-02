@extends('layouts.app')

@section('title', 'Login')

<div style="margin:0; padding:0; background-color:#f8fafc; font-family:Arial, Helvetica, sans-serif; color:#1e293b;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:540px; background-color:#ffffff; border:1px solid #e2e8f0; border-radius:8px; overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td style="padding:24px 32px; background-color:#2563eb; text-align:left;">
                            <span style="font-size:20px; font-weight:bold; color:#ffffff; letter-spacing:0.5px;">
                                LEARNMS
                            </span>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:32px;">
                            <h2 style="margin:0 0 12px 0; font-size:18px; color:#0f172a;">
                                Hello {{ $user->name }},
                            </h2>
                            <p style="margin:0 0 20px 0; font-size:14px; line-height:1.6; color:#475569;">
                                We received a request to reset the password for your <strong>LEARNMS</strong> account.
                                Click the button below to choose a new password:
                            </p>

                            {{-- Action Button --}}
                            <table cellpadding="0" cellspacing="0" style="margin:24px 0;">
                                <tr>
                                    <td style="background-color:#2563eb; border-radius:6px;">
                                        <a href="{{ $resetUrl }}" target="_blank"
                                            style="display:inline-block; padding:12px 24px; font-size:14px; font-weight:bold; color:#ffffff; text-decoration:none;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px 0; font-size:13px; line-height:1.6; color:#64748b;">
                                This password reset link will expire in <strong>{{ $expire }} minutes</strong>. If
                                you did not request a password reset, no further action is required.
                            </p>

                            {{-- Fallback URL --}}
                            <div style="margin-top:24px; padding-top:16px; border-top:1px solid #e2e8f0;">
                                <p style="margin:0 0 6px 0; font-size:12px; color:#94a3b8;">
                                    If you're having trouble clicking the button, copy and paste this URL into your
                                    browser:
                                </p>
                                <p style="margin:0; font-size:11px; word-break:break-all; color:#2563eb;">
                                    {{ $resetUrl }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td
                            style="padding:16px 32px; background-color:#f8fafc; border-top:1px solid #e2e8f0; text-align:center;">
                            <p style="margin:0; font-size:12px; color:#94a3b8;">
                                &copy; {{ date('Y') }} LEARNMS Learning Management System. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</div>
