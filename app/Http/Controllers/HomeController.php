<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application home page.
     */
    public function index(): View|RedirectResponse
    {
        // If user is authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        // Show home page for guests
        return view('home');
    }

    /**
     * Show the about page.
     */
    public function about(): View
    {
        return view('about');
    }

    /**
     * Show the features page.
     */
    public function features(): View
    {
        return view('features');
    }

    /**
     * Show the pricing page.
     */
    public function pricing(): View
    {
        return view('pricing');
    }

    /**
     * Show the contact page.
     */
    public function contact(): View
    {
        return view('contact');
    }
}
