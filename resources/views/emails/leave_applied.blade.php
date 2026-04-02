<h2>New Leave Application</h2>

<p><strong>Employee:</strong> {{ $leave->employee->name }}</p>
<p><strong>Type:</strong> {{ $leave->leave_type }}</p>
<p><strong>Start Date:</strong> {{ $leave->start_date }}</p>
<p><strong>End Date:</strong> {{ $leave->end_date }}</p>
<p><strong>Total Days:</strong> {{ $leave->total_days }}</p>
<p><strong>Reason:</strong> {{ $leave->reason }}</p>