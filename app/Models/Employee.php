<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'employees';

    protected $fillable = [
        'id',
        'name',
        'email',
        'mobile',
        'department',
        'designation',
        'status',
        'photo',
        'salary',
        'joining_date',
        'address',
        'user_id'
    ];

    public function departmentData()
    {

        return $this->belongsTo(Department::class, 'department');
    }

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(EmployeeLeaveBalance::class, 'employee_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
}
