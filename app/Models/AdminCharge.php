<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminCharge extends Model
{
    use HasFactory;

    protected $fillable = [
        'tds_charges',
        'admin_charges',
        'direct_amount',
        'direct_income_left',
        'direct_income_right',
        'pair_amount',
        'capping_of_pair',
        'activation_amount',
        'daily_roi_amount',
        'company_bep20_address',
        'company_qr_image',
        'first_sale_entry_amount',
        'id_prefix',
    ];
}
