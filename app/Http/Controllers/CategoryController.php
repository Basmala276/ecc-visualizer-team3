<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(){
        $categories = DB::table('categories')
            ->join('users','categories.user_id','=','users.id')
            ->select('categories.id','categories.name','users.name as user_name')
            ->get();
        return view("category.category",compact('categories'));
    }

    public function add_form(){
        return view('category.add_form');
    }

    public function edit_form($id){
        $category = DB::table('categories')->where('id', $id)->first();
        return view('category.edit_form', compact('category'));
    }

    public function save_edit(Request $request){
        DB::table('categories')->where('id',$request->id)->update([
            'name' => $request->name,
            'user_id' => 1,
        ]);
        return redirect('/category/home');
    }

    public function delete_form($id){
        DB::table('categories')->where('id', $id)->delete();
        return redirect('/category/home');
    }

    public function save(Request $request){
        DB::table('categories')->insert([
            'name' => $request->name,
            'user_id' => 1,
        ]);
        return redirect('/category/home');
    }

    public function test(Request $request){
        dd($request->all());
    }
}
