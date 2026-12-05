@extends('backend.layouts.app')


@section('main')


<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Product Entry</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
          <div class="row">
            <div class="col-lg-6">
                <div class="card card-success card-outline mb-4">
                  <div class="card-header">
                    <div class="card-title">New Data Entry</div>
                  </div>
                  <div class="card-body">
                    
                    <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
                        @csrf
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product name</label>
                        <input type="text" name="name" class="form-control" id="defaultEmail" required value="{{old('name')}}" />
                        @error('name')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                      </div>

                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Category</label>
                        <select name="category" id="" class="form-control">
                          <option value="" selected disabled>Select One</option>
                          @foreach($cats as $cat)
                          <option value="{{$cat['id']}}">{{$cat['cat_name']}}</option>
                          @endforeach

                        </select>
                        
                      </div>

                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product details</label>
                        <textarea name="details" rows="6" class="form-control" id="defaultEmail" required>{{old('details')}}</textarea>
                        @error('details')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Product Quantity</label>
                        <input type="number" name="quantity" class="form-control" id="defaultEmail" required value="{{old('quantity')}}" />
                        @error('quantity')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Featured photo</label>
                        <input type="file" name="photo" class="form-control" id="defaultEmail" value="{{old('quantity')}}" />
                        @error('photo')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                      </div>
                      <div class="mb-3">
                        <label class="form-label" for="defaultEmail">Price</label>
                        <input type="number" name="price" class="form-control" id="defaultEmail" required value="{{old('price')}}" />
                        @error('price')
                        <div class="alert alert-danger">{{$message}}</div>
                        @enderror
                      </div>
                      <button class="btn btn-success" type="submit">
                        Submit
                      </button>
                    </form>

                    
                    </form>
                  </div>
                </div>
              </div>
          </div>

          
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>




@endsection