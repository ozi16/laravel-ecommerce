<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{
    public function index(Request $request)
    {
        $brands = Brand::latest();

        if (!empty($request->get('keyword'))) {
            $brands = $brands->where('name', 'like', '%' . $request->get('keyword') . '%');
        }

        $brands = $brands->paginate(10);
        return view('admin.brands.list', compact('brands'));
    }
    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:brands',

        ]);

        if ($validator->passes()) {
            $brands = new Brand();
            $brands->name = $request->name;
            $brands->slug = $request->slug;
            $brands->status = $request->status;
            $brands->save();

            $request->session()->flash('Brand created successfully');

            return response()->json([
                'status' => true,
                'message' => 'Brand created successfully',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function edit($id, Request $request)
    {
        $brands = Brand::find($id);
        if (empty($brands)) {
            return redirect()->route('brands.create');
        }
        return view('admin.brands.edit', compact('brands'));
    }

    public function update($id, Request $request)
    {
        $brands = Brand::find($id);

        if (empty($brands)) {
            $request->session()->flash('Brand not found');
            return response()->json([
                'status' => false,
                'notFound' => true,
                'errors' => 'Brand not found'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'slug' => 'required|unique:brands,slug,' . $brands->id . 'id'
        ]);

        if ($validator->passes()) {
            $brands->name = $request->name;
            $brands->slug = $request->slug;
            $brands->status = $request->status;
            $brands->save();

            $request->session()->flash('success', '');
            return response()->json([
                'status' => true,
                'message' => 'Brand updated successfully',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
    }

    public function destroy($id, Request $request)
    {
        $brands = Brand::find($id);
        if (empty($brands)) {
            $request->session()->flash('Brand not found');
            return response()->json([
                'status' => false,
                'notFound' => true,
                'errors' => 'Brand not found'
            ]);
        }
        $brands->delete();
        $request->session()->flash('success', 'brand success deleted');

        return response()->json([
            'status' => true,
            'message' => 'Brand success deleted'
        ]);
    }
}
