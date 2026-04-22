<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanType extends Model
{
    use HasFactory;

    public function loanTypeDocuments() {
        return $this->hasMany(LoanTypeDocument::class, 'loan_type_id');
    }

    public function loanTypeCriteria() {
        return $this->hasMany(LoanTypeCriteria::class, 'loan_type_id');
    }

    public function loanDocumentMap() {
        return $this->hasMany(LoanDocumentMap::class, 'loan_type_id');
    }

    public function loanEligibilityCriteriaMap() {
        return $this->hasMany(LoanEligibllityCriteriaMap::class, 'loan_type_id');
    }

}
