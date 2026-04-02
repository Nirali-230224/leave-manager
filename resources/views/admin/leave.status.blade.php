<h2>Leave Status Update</h2>

<p>Hello {{ $leave->employee->name }},</p>

<p>Your leave request has been <strong>{{ $leave->status }}</strong>.</p>

<p><strong>From:</strong> {{ $leave->start_date }}</p>
<p><strong>To:</strong> {{ $leave->end_date }}</p>

<p>Thank you</p>