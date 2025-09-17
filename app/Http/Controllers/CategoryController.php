<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index(){
       $categ= Category::all();
        return response()->json($categ);
    }
    public function store(StoreCategoryRequest $request){
       

        $categ=Category::create($request->validated());
        return response()->json($categ);

    }

}
