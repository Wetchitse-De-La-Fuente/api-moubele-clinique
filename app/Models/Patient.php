<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients';
    protected $fillable = ['noms_prenoms', 'date_de_naissance', 'lieu_de_naissance', 'profession', 'adresse', 'ethnie', 'situation_matrimoniale', 'motif_de_consultation', 'histoire_de_la_maladie', 'antecedents', 'te', 'poids', 'taille', 'pouls', 'tension_arterielle', 'glycemie', 'examen_clinique', 'resume_syndromique', 'hypothese_diagnostic', 'paraclinique', 'biologie', 'imagerie', 'anopath', 'diagnostic_positif', 'conduite_a_tenir'];
}