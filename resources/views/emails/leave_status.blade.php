<h2>Leave Request Status</h2>

<p>Hello {{ $leave->employee->name }},</p>

<p>Your leave request has been <strong>{{ $leave->status }}</strong>.</p>

<p>
Start Date: {{ $leave->start_date }} <br>
End Date: {{ $leave->end_date }}
</p>

<p>Thank you.</p>