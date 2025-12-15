@extends('layouts.app')

   @section('content')
       <div class="container-fluid">
           <div class="d-sm-flex align-items-center justify-content-between mb-4">
               <h1 class="h3 mb-0 text-gray-800">Add New Product</h1>
           </div>
           <div class="card shadow mb-4">
               <div class="card-body">
                   <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                       @csrf
                       <div class="form-group">
                           <label for="name">Name</label>
                           <input type="text" name="name" class="form-control" required>
                       </div>
                       <div class="form-group">
                           <label for="category">Category</label>
                           <input type="text" name="category" class="form-control" required>
                       </div>
                       <div class="form-group">
                           <label for="price">Price</label>
                           <input type="number" name="price" class="form-control" required>
                       </div>
                       <div class="form-group">
                           <label for="description">Description</label>
                           <textarea name="description" class="form-control" required></textarea>
                       </div>
                       <div class="form-group">
                           <label for="image">Image</label>
                           <input type="file" name="image" class="form-control-file">
                       </div>
                       <button type="submit" class="btn btn-primary">Add Product</button>
                   </form>
               </div>
           </div>
       </div>
   @endsection
