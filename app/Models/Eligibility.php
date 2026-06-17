<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eligibility extends Model
{
    protected $fillable = [
        'experience',
        'education',
        'education_note',
        'tech_stacks',
        'stages',
        'note_text',
        'portal_link_text',
        'portal_url',
    ];
}