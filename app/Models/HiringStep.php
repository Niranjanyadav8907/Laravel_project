<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HiringStep extends Model
{
    protected $table = 'hiring_steps';

    protected $fillable = [
        'step_order',
        'step_label', 
        'step_text',
    ];
}