<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrescriptionDrug extends Model
{
    protected $table = 'prescription_drug';

    protected $fillable = ['prescription_id','drug_id','dosage','frequency','duration'];

    public function drug()
    {
        return $this->belongsTo(Drug::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }
}
