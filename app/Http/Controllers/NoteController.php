<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use App\Http\Requests\NoteStoreRequest;
use App\Http\Requests\NoteUpdateRequest;

class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     * 
     * 
     */
    public function createimage()
    {
        return view('image.upload');
    }

public function storeimage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');

            return back()->with('success', 'Image uploaded successfully')->with('path', $path);
        }

        return back()->with('error', 'No image uploaded');
    }



    public function index(): View
    {
        $notes = Note::latest()->paginate(2);
          
        return view('notes.index', compact('notes'))
                    ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {
        return view('notes.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(NoteStoreRequest $request): RedirectResponse
    {   
        Note::create($request->validated());
           
        return redirect()->route('notes.index')
                         ->with('success', 'Note created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
    public function show(Note $note): View
    {
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
  public function edit(Note $note): View
    {
        return view('notes.edit', compact('note'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
 /*  public function update(NoteUpdateRequest $request, Note $note): RedirectResponse
{
    $note->update($request->validated());
    
    return redirect()->route('notes.index')
                     ->with('success', 'Note updated successfully');
}*/

public function update(NoteUpdateRequest $request, Note $note): RedirectResponse
{
    $note->title = $request->input('title');
    $note->content = $request->input('content');
    $note->save();

    return redirect()->route('notes.index')
                     ->with('success', 'Note updated successfully');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Note  $note
     * @return \Illuminate\Http\Response
     */
     public function destroy(Note $note): RedirectResponse
    {
        $note->delete();
           
        return redirect()->route('notes.index')
                        ->with('success', 'Note deleted successfully');
    }
}
