<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveBalance extends Model
{
    protected $table = 'employee_leave_balances';

    protected $fillable = ['employee_id', 'leave_type_id', 'used_leave', 'balance_leave'];

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class,'leave_type_id');
    }

}
