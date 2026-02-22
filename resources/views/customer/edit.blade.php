@extends('layouts.master')
@section('content')
    <div class="main-container">
        <!-- Default Basic Forms Start -->
        <div class="pd-20 card-box mb-30">
            <div class="clearfix">
                <div class="my-2 pull-left">
                    <h4 class="text-blue h4">Edit Customer Section</h4>
                </div>
            </div>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('customer.update', $customer->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label"> Customer Name</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="name" type="text" value="{{$customer->name }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label"> Phone</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="phone" type="text" value="{{ $customer->phone }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label"> Email (optional)</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="email" type="email" value="{{ $customer->email }}" />
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-12 col-md-2 col-form-label"> Address</label>
                    <div class="col-sm-12 col-md-10">
                        <input class="form-control" name="address" type="text" value="{{ $customer->address }}" />
                    </div>
                </div>

                <div class=" btn-list">
                    <button type="submit" class="btn btn-primary active focus">
                        Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection