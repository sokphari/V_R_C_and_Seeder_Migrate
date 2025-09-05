<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductsController extends Controller
{
    //
    public function index(){
        $Products = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100],
            ['id' => 2, 'name' => 'Product 2', 'price' => 200],
            ['id' => 3, 'name' => 'Product 3', 'price' => 300],
        ];
        return view('welcome',['allProducts' => $Products]);
    }


    public function show(){
        return view('about',[
            [
                'id' => 1,
                'name' => 'Product 1',
                'price' => 100
            ],
            [
                'id' => 2,
                'name' => 'Product 2',
                'price' => 200
            ],
            [
                'id' => 3,
                'name' => 'Product 3',
                'price' => 300
            ]
        ]
    );
    }
}
