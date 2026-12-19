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
<p style="font-size:15px;color:#333;margin:0 0 15px;">Dear <strong>{{ $data->accountName ?? 'Customer' }}</strong>,</p>

@if($type === 'before')
<p style="font-size:14px;color:#555;line-height:22px;margin:0 0 20px;">
This is a friendly reminder that your <strong>{{ $serviceLabel }}</strong> for
<strong>{{ $data->modelName ?? '' }} {{ $data->variantName ?? '' }}</strong>
is scheduled on <strong>{{ $dueDate }}</strong>. Please plan your visit to our service center.
</p>
@else
<p style="font-size:14px;color:#555;line-height:22px;margin:0 0 20px;">
Your <strong>{{ $serviceLabel }}</strong> for
<strong>{{ $data->modelName ?? '' }} {{ $data->variantName ?? '' }}</strong>
is due <strong>today ({{ $dueDate }})</strong>. Please visit our service center at your earliest convenience.
</p>
@endif

<table width="100%" cellpadding="8" cellspacing="0" style="border:1px solid #e0e5ee;border-radius:6px;font-size:13px;color:#333;">
<tr style="background:#f7f9fc;"><td style="font-weight:bold;width:45%;">Service</td><td>{{ $serviceLabel }}</td></tr>
<tr><td style="font-weight:bold;">Service Due Date</td><td>{{ $dueDate }}</td></tr>
<tr style="background:#f7f9fc;"><td style="font-weight:bold;">Model</td><td>{{ $data->modelName ?? '-' }}</td></tr>
<tr><td style="font-weight:bold;">Variant</td><td>{{ $data->variantName ?? '-' }}</td></tr>
<tr style="background:#f7f9fc;"><td style="font-weight:bold;">Colour</td><td>{{ $data->colourName ?? '-' }}</td></tr>
<tr><td style="font-weight:bold;">Chassis No.</td><td>{{ $data->chassisNo ?? '-' }}</td></tr>
<tr style="background:#f7f9fc;"><td style="font-weight:bold;">Service Type</td><td>{{ $data->serviceType ?? '-' }}</td></tr>
</table>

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