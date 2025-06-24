@extends('backend.app')

@section('title', 'Home UGC')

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
                    <li class="breadcrumb-item text-muted">
                        CMS
                    </li>

                    <li class="breadcrumb-item text-muted"> UGC </li>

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
                        <h1 class="mb-4">UGC Content</h1>
                        <form action="{{ route('admin.cms.home.ugc.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 mt-4">
                                    <label for="title" class="form-label">Title</label>
                                         <textarea name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                        placeholder="Enter Title" rows="7">{{ old('title',$data->title ?? "") }}</textarea>
                                    @error('title')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label for="creators" class="form-label">Creators</label>

                                         <input name="creators" id="creators" class="form-control @error('creators') is-invalid @enderror"
                                        placeholder="Enter creators" value="{{ old('creators',$data->creators ?? "") }}" rows="7">
                                    @error('creators')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6 mt-4">
                                    <label for="brands" class="form-label">
                                        Brands
                                    </label>
                                    <input name="brands" id="brands" class="form-control @error('brands') is-invalid @enderror"
                                        placeholder="Enter brands" value="{{ old('brands',$data->brands ?? "") }}" rows="7">
                                    @error('brands')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mt-4">
                                    <label for="projects" class="form-label">
                                        Projects
                                    </label>
                                    <input name="projects" id="projects" class="form-control @error('projects') is-invalid @enderror"
                                        placeholder="Enter projects" value="{{ old('projects',$data->projects ?? "") }}" rows="7">
                                    @error('projects')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mt-4">
                                    <label for="satisfaction" class="form-label">
                                        Satisfaction
                                    </label>
                                    <input name="satisfaction" id="satisfaction" class="form-control @error('satisfaction') is-invalid @enderror"
                                        placeholder="Enter satisfaction" value="{{ old('satisfaction',$data->satisfaction ?? "") }}" rows="7">
                                    @error('satisfaction')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>




                            <div class=" mt-4">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea name="description"  class="form-control @error('description') is-invalid @enderror"
                                        placeholder="Enter Description" rows="7">{{ old('description',$data->description ?? "") }}</textarea>
                                    @error('description')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                            </div>
                            <div class="mt-4">
                                <input type="submit" class="btn btn-primary btn-lg" value="Submit">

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
        ClassicEditor
            .create(document.querySelector('#description'))
            .catch(error => {
                console.error(error);
            });

            ClassicEditor
            .create(document.querySelector('#title'))
            .catch(error => {
                console.error(error);
            });

    </script>
@endpush
