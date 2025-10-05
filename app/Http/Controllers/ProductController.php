<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\File;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;


class ProductController extends Controller
{
    //this method will show product page
    public function index(){
        $products= Product::orderBy('created_at','DESC')->get();
         return view('products.list',[
            'products'=>$products
         ]);

    }

    //this method will show cretae product page
    public function create(){
        return view('products.create');
    }

    //this method will store or insert product in db
    public function store(Request $request){
        $rules=[
            'name'=>'required|min:5',
            'sku'=>'required|min:3',
            'price'=>'required|numeric',
        ];
        if($request->image !=""){
              $rules['image']='image';
        }
      $validator = Validator::make($request->all(),$rules);

      if ($validator->fails()){
        return redirect()->route('products.create')->withInput()->withErrors(  $validator);
      }
      //here we will inser product in db
       $product=new Product();
       $product->name=$request->name;
       $product->sku=$request->sku;
       $product->price=$request->price;
       $product->descripion=$request->description;
       $product->save();

     if($request->image !=""){
              
       $image=$request->image;
       $ext=$image->getClientOriginalExtension();
       $imageName=time().'.'.$ext;  //unique image name


       //save image in product directory
       $image->move(public_path('uploads/products'), $imageName);

    //save image in db
       $product->image=$imageName;
       $product->save();

        }
   
       return redirect()->route('products.index')->with('success','product added sucessfully');

       //here we will store image


       
    }

    //this method will show edit product page
    public function edit($id){
        $product= Product::findOrFail($id);
        return view('products.edit',[
            'product'=>$product
        ]);

    }

    //this method will update product page
    public function update($id,Request $request){
         $product= Product::findOrFail($id);
         $rules=[
            'name'=>'required|min:5',
            'sku'=>'required|min:3',
            'price'=>'required|numeric',
        ];
        if($request->image !=""){
              $rules['image']='image';
        }
      $validator = Validator::make($request->all(),$rules);

      if ($validator->fails()){
        return redirect()->route('products.edit',$product->id)->withInput()->withErrors(  $validator);
      }
      //here we will update product in db
       $product->name=$request->name;
       $product->sku=$request->sku;
       $product->price=$request->price;
       $product->descripion=$request->description;
       $product->save();

     if($request->image !=""){  
        File::delete(public_path('uploads/products/' . $product->image));

              
       $image=$request->image;
       $ext=$image->getClientOriginalExtension();
       $imageName=time().'.'.$ext;  //unique image name


       //save image in product directory
       $image->move(public_path('uploads/products'), $imageName);

    //save image in db
       $product->image=$imageName;
       $product->save();

        }
   
       return redirect()->route('products.index')->with('success','product updated sucessfully');


    }

    
    //this method will delete produact 
    public function destroy($id){
        $product = Product::findOrFail($id);
        //delete image
        File::delete(public_path('uploads/products/'.$product->image));

        //delete product form database
        $product->delete();

        return redirect()->route('products.index')->with('success','product deleted sucessfully');


    }
}
