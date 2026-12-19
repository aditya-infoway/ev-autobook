<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#f2f4f7;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f2f4f7;padding:30px 0;">
<tr><td align="center">
<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.08);">

<tr><td style="background:#003399;padding:22px 30px;">
<span style="color:#fff;font-size:18px;font-weight:bold;">{{ $userCompany->companyName ?? 'Our Company' }}</span>
</td></tr>

<tr><td style="padding:30px;">
<p style="font-size:15px;color:#333;margin:0 0 15px;">Dear <strong>{{ $useraccount->accountName ?? 'Customer' }}</strong>,</p>

<p style="font-size:14px;color:#555;line-height:22px;margin:0 0 20px;">
Thank you for your interest in <strong>{{ $lead->modelName ?? '' }} {{ $lead->variantName ?? '' }}</strong>.
Please find attached the quotation for your reference.
</p>

<table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e0e5ee;border-radius:6px;font-size:13px;color:#333;">
<tr style="background:#f7f9fc;"><td style="font-weight:bold;width:45%;">Quotation No.</td><td>{{ $lead->quotationNo ?? '-' }}</td></tr>
<tr><td style="font-weight:bold;">Model</td><td>{{ $lead->modelName ?? '-' }}</td></tr>
<tr style="background:#f7f9fc;"><td style="font-weight:bold;">Variant</td><td>{{ $lead->variantName ?? '-' }}</td></tr>
<tr><td style="font-weight:bold;">Colour</td><td>{{ $lead->colourName ?? '-' }}</td></tr>
<tr style="background:#f7f9fc;"><td style="font-weight:bold;">Total Amount</td><td><strong>₹ {{ number_format($lead->totalAmount ?? 0, 2) }}</strong></td></tr>
</table>

<p style="font-size:13px;color:#777;margin:20px 0 0;">Complete quotation PDF is attached with this email.</p>

<p style="font-size:14px;color:#333;margin:25px 0 0;">
Regards,<br><strong>{{ $userCompany->companyName ?? '' }}</strong><br>
{{ $userCompany->mobileNo ?? '' }} {{ $userCompany->email ? '| '.$userCompany->email : '' }}
</p>
</td></tr>

<tr><td style="background:#f7f9fc;padding:15px 30px;font-size:11px;color:#999;text-align:center;">
This is a system generated email. Please do not reply directly.
</td></tr>

</table>
</td></tr>
</table>
</body>
</html>