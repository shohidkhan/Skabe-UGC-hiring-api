@extends('backend.app')
@section('title', 'Add category')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Dashboard <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary"> Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Add Category </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <section>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-body">
                        <h1 class="mb-4">Add Category</h1>
                        <form action="{{ route('admin.categories.store') }}" method="POST">
                            @csrf

                            <div class="mt-4">
                                <label for="name" class="form-label">Name</label>
                                <input name="name[]" id="input-example" style="padding-left: 10px;" class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter category name" value="{{ old('name') }}" autofocus>
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mt-4">
                                <label for="type">Type</label>
                                <select name="type" id="" class="form-control">
                                    <option value="">Select Type</option>
                                    <option value="ugc">UGC Creator</option>
                                    <option value="company">Company/Brand</option>
                                </select>
                            </div>

                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-danger btn-lg">Back</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection


@push('script')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            var input = document.querySelector('#input-example');
            new Tagify(input,{
                enforceWhitelist: false,
                delimiters: ",",
            });
        });
    </script>
@endpush
