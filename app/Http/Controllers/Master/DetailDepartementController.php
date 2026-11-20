<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\DetailDepartement;
use Illuminate\Http\Request;

class DetailDepartementController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $detail_dept = DetailDepartement::all();
        return view('departments.detail_departemen.index', compact('detail_dept'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('departments.detail_departemen.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required',
            'code' => 'required',
            'departement_id' => 'required',
        ]);
    
        $resource = new DetailDepartement();
        $resource->name = $validatedData['name'];
        $resource->code = $validatedData['code'];
        $resource->departement_id = $validatedData['departement_id'];
        $resource->save();
    
        return redirect()->route('detail_departments.index')->with('success', 'Detail department created successfully');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(DetailDepartement $detailDepartement)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\View\View
     */
    public function edit(DetailDepartement $detailDepartement, $id)
    {
        $detail_dept = DetailDepartement::findOrFail($id);
        return view('departments.detail_departemen.edit', compact('detail_dept'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, DetailDepartement $detailDepartement, $id)
    {
        $resource = DetailDepartement::findOrFail($id);
        $resource->update($request->all());

        return redirect()->route('detail_departments.index')->with('success', 'detail updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(DetailDepartement $detailDepartement, $id)
    {
        $resource = DetailDepartement::findOrFail($id);
        $resource->delete();
        return redirect()->route('detail_departments.index')->withSuccess(__('Detail Department deleted successfully.'));
    }
}
