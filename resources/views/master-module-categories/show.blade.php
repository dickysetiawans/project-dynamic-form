@extends('layouts.app')
@section('title') Show Master Categories @endsection
@section('content')
<section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Show Master Categories</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
             <li class="breadcrumb-item"><a href="/">Home</a></li>
             <li class="breadcrumb-item"><a href="{{ route('master-module-categorys.index') }}">Master Categories</a></li>
             <li class="breadcrumb-item active">Show</li>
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
                <h3 class="card-title">Show</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

                <form>
                   
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label for="nama_category">Category Name</label>
                                    <input type="text" class="form-control" id="nama_category" name="nama_category" value="{{ old('nama_category', $category->nama_category) }}" readonly>
                                </div>
                            </div>  
                          </div>            
                    </div>
                    <div class="card-footer">
                      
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