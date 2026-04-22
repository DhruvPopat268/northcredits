<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanDocumentMap extends Model
{
    use HasFactory;

    public function loanDocument()
    {
        return $this->belongsTo(LoanDocument::class, 'loan_document_id');
    }

}
