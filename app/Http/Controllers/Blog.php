<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Blog extends Controller
{
    public function homePage()
    {
        return view('blog.screens.home');
    }

       public function aboutPage()
    {
        return view('blog.screens.about');
    }

           public function pricePage()
    {
        return view('blog.screens.price');
    }

             public function blogPage()
    {
        return view('blog.screens.blog');
    }

                 public function singleBlogPage()
    {
        return view('blog.screens.single_blog');
    }

                  public function contactPage()
    {
        return view('blog.screens.contact');
    }
}
