<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    use HasFactory;

    protected $fillable = ['interest_id', 'interest_desc', 'required_id', 'main_categorie_id', 'detail', 'name', 'position_id', 'phone', 'email', 'company_name', 'attachment'];

    public function interest()
    {
        return $this->belongsTo(Interest::class);
    }

    public function required()
    {
        return $this->belongsTo(Required::class);
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class, 'main_categorie_id')->where('type_id', 1);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }
}
