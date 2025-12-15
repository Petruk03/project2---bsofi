@extends('layouts.app')

   @section('content')
       <div class="container-fluid">
           <div class="d-sm-flex align-items-center justify-content-between mb-4">
               <h1 class="h3 mb-0 text-gray-800">Edit Product</h1>
           </div>
           <div class="card shadow mb-4">
               <div class="card-body">
                   <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                       @csrf
                       @method('PUT')
                       <div class="form-group">
                           <label for="name">Name</label>
                           <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
                       </div>
                       <div class="form-group">
                           <label for="category">Category</label>
                           <input type="text" name="category" class="form-control" value="{{ $product->category }}" required>
                       </div>
                       <div class="form-group">
                           <label for="price">Price</label>
                           <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
                       </div>
                       <div class="form-group">
                           <label for="description">Description</label>
                           <textarea name="description" class="form-control" required>{{ $product->description }}</textarea>
                       </div>
                       <div class="form-group">
                           <label for="image">Image</label>
                           <input type="file" name="image" class="form-control-file">
                           @if ($product->image)
                               <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="100">
                           @endif
                       </div>
                       <button type="submit" class="btn btn-primary">Update</button>
                   </form>
               </div>
           </div>
       </div>
   @endsection
