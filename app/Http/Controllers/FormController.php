<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormController extends Controller
{
    public function index() 
    {
        return view('forms.index');
    }

    public function show ($id): View
    {
        $survey = Survey::find($id);
        return view('forms.show', compact('survey'));
    }
}
