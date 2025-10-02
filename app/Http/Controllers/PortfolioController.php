<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()
    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'Rong Restaurant',

            'title' => 'Chinese Restaurant',

            'location' => 'PH, Manila',

            'bio' => 'We Sell Authentic Chinese Foods With Love',

            'profile_image' => 'https://static.vecteezy.com/system/resources/previews/000/067/283/original/asian-food-vector-logo.jpg',

            'About Us' => 'We make sure to give an authentic chinese dining experience near your area',


            
        ];

        return view('portfolio.index', compact('portfolio'));

    }
    public function projects()

    {
        $portfolio = [

            'name' => 'Rong Restaurant',

            'products' => [
                [

                'title' => 'Steamed Bun',

                'description' => 'A Hot Steamy Bun that warms up your heart!',

                

                        ],
                ],

            'product' => [
                [

                'title' => 'Chinese Egg Noodles',

                'description' => 'A Warm Soup and Delicious Egg Noodles Said to prolong your Life!',


                        ],
                ],

            'product3' => [
                [

                'title' => 'Spring Rolls',

                'description' => 'Meaty! Crunchy Delight!',

                        ],
                ],
        ];

        return view('portfolio.projects', compact('portfolio'));

    }
    public function contact()

    {
        $portfolio = [

            'name' => 'Name:Jerome',

            'email' => 'Email:darkenedhydra02@gmail.com',
 
            'message' => 'Message:',

        ];

        return view('portfolio.contact', compact('portfolio'));

    }

}