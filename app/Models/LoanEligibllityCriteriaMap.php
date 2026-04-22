<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanEligibllityCriteriaMap extends Model
{
    use HasFactory;

    public function loanEligibllityCriteria()
    {
        return $this->belongsTo(LoanEligibllityCriteria::class, 'loan_eligibllity_criteria_id');
    }
}
