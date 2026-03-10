<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\ViewException;
use PhpParser\Node\Expr\Cast\String_;
use Psy\CodeCleaner\FunctionReturnInWriteContextPass;

class Product extends Controller
{
    //
    public function showMaster(Request $request){
        $name = null;
        $products = null;
        if($request->get('search')){
            $products = Products::where("name", "like", "%" . $request->get("search") . "%")->orderBy("id", "ASC")->paginate(5);
            if($products->isEmpty()){
                $name = "Not Found.";
            }
        }
        else{
            $products = Products::orderBy("id", "ASC")->paginate(5);
        }
        
        return view("master", [
            "products" => $products,
            "name" => $name
        ]);
    }
    
    public function showEdit($id){
        $findId = Products::find($id);
        if($findId == null){
            return redirect()->back();
        }
        return view('edit', [
            "product" => $findId,
        ]);
    }

    public function update(Request $request, $id){
        $validation = Validator::make($request->all(), [
            "name" => "required|min:3",
            "price" => "required|min:1|numeric",
            "qty" => "required|min:1|numeric",
            "description" => "required|min:5"
        ]);
        $productId = Products::find($id);
        if($validation->fails()){
            return redirect()->back()->withInput()->withErrors($validation);
        }

        $productId->name = $request->input("name");
        $productId->price = $request->input("price");
        $productId->qty = $request->input("qty");
        $productId->description = $request->input("description");
        if($request->file("image") != null){
            if($request->old_image != null){
                if(File::exists(public_path("uploads/" . $request->old_image))){
                    File::delete(public_path("uploads/" . $request->old_image));
                }
            }
            $file = $request->file("image");
            $extension = $file->getClientOriginalExtension();
            $fileName = rand(1, 999999) . "." . $extension;
            $file->move(public_path("uploads"), $fileName);
        }else{
            $fileName = $request->old_image;
        }
        $productId->image = $fileName;
        $productId->save();
        return redirect()->route('products_list')->with("success", "Update is successfully.");
    }

    public function showCreate(){
        return view("create");
    }
    public function showDelete(){
        return view("delete");
    }

    public function store(Request $request){
        $validation = Validator::make($request->all(),[
            "name" => "required|min:3",
            "description" => "required|min:5",
            "price" => "required|numeric",
            "qty" => "required|numeric",
            "image" => "nullable|image|mimes:jpg,jpeg,png, gif|max:2048" 
        ]);
        

        if($validation->passes()){
            // passes method use for check rule of validation
            $product = new Products();
            $product->name = $request->input("name");
            $product->description = $request->input("description");
            $product->price = $request->input("price");
            $product->qty = $request->input("qty");
            if($request->file("image") != null){
                //catch image
                $fileImage = $request->file("image");
                //get extension of image
                $extension = $fileImage->getClientOriginalExtension(); // Example: jpg, png
                //set name image follow random number
                $fileName = rand(1, 9999999) . "." . $extension;
                //create folder uploads in public folder, and then move image to that folder
                $fileImage->move(public_path("uploads"), $fileName); //or $fileImage->move(public_path("uploads/$fileName"));
                //assign fileName of image to column image in table of database 
                $product->image = $fileName;
            }
            //use session 
            session()->flash("success", "Product Created Successfully.");
            $product->save();

            return response()->json([
                "status" => 200,
                "message" => "Product Created Successfully.",                
            ]);
        }
        return response()->json([
            "status" => 500,
            "message" => "Validation Error.",
            "errors" => $validation->errors(),
        ]);
        
    }
    public function delete($id){
        $findProduct = Products::find($id);
        if($findProduct == null){
            return redirect()->back();
        }
        if($findProduct->image != null){
            $image_path = public_path("uploads/" . $findProduct->image);
            if(File::exists($image_path)){
                File::delete($image_path);
            }
        }
        $findProduct->delete();
        return redirect()->back(); // with mehod is the same session too.
    }

    public function multipleDelete(Request $request)
    {
        $product = new Products();
        $multipleId = $request->id;
        $arrayId = explode(",", $multipleId);

        foreach ($arrayId as $id) {
            $dataId = Products::find($id);
            if ($dataId !== null) {
                $path = public_path("uploads/") . $dataId->image;
                if (File::exists($path)) {
                    File::delete($path);
                }
            }
        }

        $multipleDelete = $product->whereIn("id", $arrayId)->delete();

        if ($multipleDelete == true) {
            return response()->json([
                "status" => 200,
                "message" => "Products deleted successfully.",
                "error" => "Products deletion failed."
            ]);
        }
    }
    
    public function downloadPDF($id){
        $product = Products::where("id", "=", $id)->get()->first();

        $pdf = Pdf::loadView('pdf.invoice', [
            "product" => $product
        ])->setPaper('a4')->setOption([
            'temDir' => public_path(),
            'chroot' => public_path() 
        ]);

        return $pdf->download('invoice.pdf');
    }
}
