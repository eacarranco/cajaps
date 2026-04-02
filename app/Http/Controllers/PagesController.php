<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    protected array $pages = [
        'calendar' => ['view' => 'calender', 'title' => 'Calendar'],
        'profile' => ['view' => 'profile', 'title' => 'Profile'],
        'form-elements' => ['view' => 'form.form-elements', 'title' => 'Form Elements'],
        'basic-tables' => ['view' => 'tables.basic-tables', 'title' => 'Basic Tables'],
        'blank' => ['view' => 'blank', 'title' => 'Blank'],
        'error-404' => ['view' => 'errors.error-404', 'title' => 'Error 404'],
        'line-chart' => ['view' => 'chart.line-chart', 'title' => 'Line Chart'],
        'bar-chart' => ['view' => 'chart.bar-chart', 'title' => 'Bar Chart'],
        'signin' => ['view' => 'auth.signin', 'title' => 'Sign In'],
        'signup' => ['view' => 'auth.signup', 'title' => 'Sign Up'],
        'alerts' => ['view' => 'ui-elements.alerts', 'title' => 'Alerts'],
        'avatars' => ['view' => 'ui-elements.avatars', 'title' => 'Avatars'],
        'badges' => ['view' => 'ui-elements.badges', 'title' => 'Badges'],
        'buttons' => ['view' => 'ui-elements.buttons', 'title' => 'Buttons'],
        'images' => ['view' => 'ui-elements.images', 'title' => 'Images'],
        'videos' => ['view' => 'ui-elements.videos', 'title' => 'Videos'],
    ];

    public function show(string $page)
    {
        if (!array_key_exists($page, $this->pages)) {
            abort(404);
        }

        $data = $this->pages[$page];
        return view('pages.' . $data['view'], ['title' => $data['title']]);
    }
}
