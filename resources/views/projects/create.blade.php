
   <x-app-layout>
       <div class="container py-5">
           <h1>Tambah Produk</h1>
           <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
               @csrf
               <div class="form-group mb-3">
                   <label for="category_id">Kategori</label>
                   <select name="category_id" class="form-control" required>
                       @foreach ($categories as $category)
                           <option value="{{ $category->id }}">{{ $category->name }}</option>
                       @endforeach
                   </select>
                   @error('category_id') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <div class="form-group mb-3">
                   <label for="name">Nama Produk</label>
                   <input type="text" name="name" class="form-control" required>
                   @error('name') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <div class="form-group mb-3">
                   <label for="description">Deskripsi</label>
                   <textarea name="description" class="form-control" rows="5"></textarea>
                   @error('description') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <div class="form-group mb-3">
                   <label for="price">Harga</label>
                   <input type="number" name="price" class="form-control" step="0.01" required>
                   @error('price') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <div class="form-group mb-3">
                   <label for="stock">Stok</label>
                   <input type="number" name="stock" class="form-control" required>
                   @error('stock') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <div class="form-group mb-3">
                   <label for="image">Gambar</label>
                   <input type="file" name="image" class="form-control">
                   @error('image') <span class="text-danger">{{ $message }}</span> @enderror
               </div>
               <button type="submit" class="btn btn-primary">Tambah</button>
           </form>
       </div>
   </x-app-layout>
   ```
