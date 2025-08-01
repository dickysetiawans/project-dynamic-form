@extends('layouts.app')
@section('title') Edit Master Categories @endsection
@section('content')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Edit Master Categories</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('master-module-categorys.index') }}">Master Categories</a></li>
             <li class="breadcrumb-item active">Edit</li>
           </ol>


          </div>
          <br>
          
        </div>
      </div><!-- /.container-fluid -->
</section>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-12">
            <div class="col-md-12">
            <!-- general form elements -->
            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Edit</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <form action="{{ route('master-module-categorys.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="nama_category">Category Name</label>
                                    <input type="text" class="form-control" id="nama_category" name="nama_category" value="{{ old('nama_category', $category->nama_category) }}" required>
                                </div>
                            </div>  
                          </div>            
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-info">Simpan</button>
                        <a class="btn btn-info" href="{{ route('master-module-categorys.index') }}">Back</a>
                    </div>  
                </form>
            </div>
          </div>
        </div>
      </div>
  </div>
</section>
@endsection