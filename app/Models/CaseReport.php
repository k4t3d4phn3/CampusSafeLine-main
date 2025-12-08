<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseReport extends Model
{
    use HasFactory, SoftDeletes;
    protected $primaryKey = 'case_id';
 public $incrementing = false;
protected $keyType = 'string';

    protected $table = 'case_reports';

    protected $fillable = [
        'case_id',
        'pin_hash',
        'category',
        'description',
        'location',
        'incident_date',
        'reporter_id',
        'assigned_officer_id',
        'status',
        'internal_notes',
        'resolution_notes',
    'resolved_at',
    'resolved_by',
    ];

    protected $casts = [
        'incident_date' => 'datetime',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
        'deleted_at'    => 'datetime',
    ];




    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Reporter (user who submitted the report)
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    // Assigned officer (user assigned to the case)
    public function assignedOfficer()
    {
        return $this->belongsTo(User::class, 'assigned_officer_id');
    }

    // Evidence files related to the case
    public function evidences()
    {
        return $this->hasMany(Evidence::class, 'case_report_id');
    }

    public function officer()
{
    return $this->belongsTo(User::class, 'assigned_officer_id');
}

public function messages()
{
    return $this->hasMany(Message::class, 'case_report_id');
}

}