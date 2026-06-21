<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $post=Post::all();
        /*
        $post = new Post();
        //$post->Post::create(["titre"=>"ISEPAT", "contenu"=>"DBE6"]);
        $post->titre = "ISEPAT";
        $post->contenu ="DBE6";
        $post->categorie = "filiere";
        $post->save();
        return Post::all();
         $post = Post::find(1);
        return $post;
        */
        return view('index', compact('post'));
        
        
    }
    public function dbe(){
        return "<h1 style='color:red; text-align:center`'>Bonjours BDE</h1>";
    }
    public function afficher(){
        $name = "Aissatou";
       // return view('show', compact('name'));
       return view('show', ['name'=>$name]);
    }
    public function formulaire(){
        return view('formulaire');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre'=>'required',
            'contenu'=>'required',
            'categorie'=>'required'
        ]);
        $Utilisateur =Post::create([
            'titre'=>$request->titre,
            'contenu'=>$request->contenu,
            'categorie'=>$request->categorie
        ]);
        return redirect()->route('index')->with("success","insertion reussi");
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}

