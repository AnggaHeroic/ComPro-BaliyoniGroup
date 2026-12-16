<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'stats' => config('baliyoni.stats'),
            'values' => config('baliyoni.values'),
            'projects' => array_slice(config('baliyoni.projects'), 0, 3),
            'posts' => array_slice(config('baliyoni.news'), 0, 3),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['values' => config('baliyoni.values'), 'people' => config('baliyoni.management')]);
    }

    public function companies(): View
    {
        return view('pages.companies');
    }

    public function company(string $slug): View
    {
        $company = collect(config('baliyoni.companies'))->firstWhere('slug', $slug);
        abort_if($company === null, 404);

        return view('pages.company', ['company' => $company]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function news(): View
    {
        return view('pages.news', ['posts' => config('baliyoni.news')]);
    }

    public function newsShow(string $slug): View
    {
        $posts = collect(config('baliyoni.news'));
        $post = $posts->firstWhere('slug', $slug);
        abort_if($post === null, 404);

        return view('pages.news-show', ['post' => $post, 'others' => $posts->where('slug', '!=', $slug)->take(3)]);
    }

    public function careers(): View
    {
        return view('pages.careers', ['jobs' => config('baliyoni.jobs')]);
    }

    public function portfolio(): View
    {
        return view('pages.portfolio', ['projects' => config('baliyoni.projects')]);
    }

    public function portfolioShow(string $slug): View
    {
        $projects = collect(config('baliyoni.projects'));
        $project = $projects->firstWhere('slug', $slug);
        abort_if($project === null, 404);

        return view('pages.portfolio-show', [
            'project' => $project,
            'unit' => collect(config('baliyoni.companies'))->firstWhere('slug', $project['unit']),
            'others' => $projects->where('slug', '!=', $slug)->take(3),
        ]);
    }
}
