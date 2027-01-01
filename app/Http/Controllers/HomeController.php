<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\AboutStudio;
use App\Models\About;
use App\Models\HowWeWork;
use App\Models\Advantage;
use App\Models\Tariff;
use App\Models\Contact;

class HomeController extends Controller
{
    public function index()
    {
        $about = About::first();
        $aboutStudio = AboutStudio::first();
        $howWeWork = HowWeWork::all();
        $advantages = Advantage::all();
        $tariffs = Tariff::all();
        $contacts = Contact::all();
        $projects = Project::with([
            'images' => function ($query) {
                $query->limit(3);
            }
        ])->limit(2)->get();
        return view('home', compact('about', 'aboutStudio', 'howWeWork', 'advantages', 'tariffs', 'contacts', 'projects'));
    }
}
