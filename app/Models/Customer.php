<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    public function luCompanyName() {
        return $this->belongsTo(LuCompanyName::class, 'lu_company_name_id');
    }

    public function luSalaryMode() {
        return $this->belongsTo(LuSalaryMode::class, 'lu_salary_mode_id');
    }

    public function luEducation() {
        return $this->belongsTo(LuEducation::class, 'lu_education_id');
    }

    public function luProfession() {
        return $this->belongsTo(LuProfession::class, 'lu_profession_id');
    }


}
