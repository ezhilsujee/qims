<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    use HasFactory;
    protected $guard = 'employee';

protected $casts = [
    'previous_experience' => 'array',
    'interested_work' => 'array',
];

    protected $fillable = [
        'profile_image',
        'first_name',
        'last_name',
        'company_id',
        'employee_id',
        'username',
        'email',
        'password',
        'phone',
        'joining_date',
        'department_id',
        'designation_id',
        'user_role',
        'reporting_to',
        'about',
        'permissioncheck'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
    public function company()
{
    return $this->belongsTo(Company::class);
}
public function basicDetails()
{
    return $this->hasOne(EmployeeBasicDetail::class);
}
// In Employee model (Employee.php)
public function bankDetails()
{
    return $this->hasOne(EmployeeBankDetail::class); // Assuming one-to-one relationship
}
 public function personalDetails()
    {
        return $this->hasOne(EmployeePersonalDetail::class);
    }
   
    public function emergencyContact()
    {
        return $this->hasOne(EmergencyContact::class);
    }
public function agent()
{
    return $this->hasOne(EmployeeAgent::class, 'employee_id');
}

public function salary()
{
    return $this->hasOne(EmployeeSalary::class, 'employee_id');
}
public function familyMembers()
{
    return $this->hasMany(FamilyMember::class);
}
public function educationaldetails()
{
    return $this->hasMany(EducationDetail::class);
}
public function experience()
{
    return $this->hasOne(ExperienceDetail::class, 'employee_id');
}
public function certificates()
{
    return $this->hasOne(CourseDetail::class, 'employee_id');
}
public function address()
{
    return $this->hasOne(EmployeeAddress::class);
}
 public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

      public function mcompany()
{
    return $this->belongsTo(MCompany::class,'company_id', 'id');
}

    public function taskActivities()
    {
        return $this->hasMany(TaskActivity::class);
    }

    public function activeShift()
    {
        return $this->hasOne(ShiftAllocation::class)
                    ->where('status', 'active');
    }

    public function scopeManagers($query)
    {
    return $query->where('user_role', 'SManager');
    }
    // Projects where the user is the Project Managers
    public function managedProjects()
    {
        return $this->hasMany(Project::class, 'project_managers');
    }

    // Projects where the user is a team members
    public function memberProjects()
    {
        return $this->belongsToMany(Project::class, 'project_members');
    }
    public function shiftAllocations()
    {
        return $this->hasMany(ShiftAllocation::class);
    }
}
