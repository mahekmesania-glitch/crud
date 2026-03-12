<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;

class FormController extends Controller
{

    public function index()
    {
        $forms = Form::all();
        return view('forms.index', compact('forms'));
    }

    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        // Gets all form inputs

        if(isset($data['hobbies'])){
            $data['hobbies'] = implode(',', $data['hobbies']);
        }

        // Checkbox returns array like: sports,music
        // implode() converts array into string for database storage.

        if($request->hasFile('file')){
            $file = $request->file('file');
            $name = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            $data['file'] = $name;
        }

        Form::create($data);
        //Inserts record into database.

        return redirect('/forms');
    }

    public function edit($id)
    {
        $form = Form::find($id);
        // Finds specific record by ID.

        return view('forms.edit', compact('form'));
        // Sends that record to edit page.
    }

    public function update(Request $request, $id)
    {
        $form = Form::find($id);

        $data = $request->all();

        if(isset($data['hobbies'])){
            $data['hobbies'] = implode(',', $data['hobbies']);
        }

        if($request->hasFile('file')){
            $file = $request->file('file');
            $name = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $name);
            $data['file'] = $name;
        }

        $form->update($data);
        // Updates the existing record.

        return redirect('/forms');
    }

    public function destroy($id)
    {
        Form::destroy($id);
        // Deletes record from database.
        
        return redirect('/forms');
    }
}