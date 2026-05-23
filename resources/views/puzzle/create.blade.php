@extends('layout.dashboard-layout')

@section('content')

<div class="main-content">

    <section class="section">

        <div class="section-body">

            <div class="card shadow-sm border-0">

                <div class="card-header d-flex justify-content-between align-items-center">

                    <h4 class="mb-0">
                        Create Puzzle
                    </h4>

                    <a href="{{ route('puzzle.index') }}"
                       class="btn btn-dark btn-sm">
                        Back
                    </a>

                </div>

                <form method="POST"
                      action="{{ route('puzzle.store') }}"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>
                                        Puzzle Title
                                    </label>

                                    <input type="text"
                                           name="title"
                                           class="form-control"
                                           value="{{ old('title') }}">

                                    @error('title')

                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>
                                        Puzzle Image
                                    </label>

                                    <div class="mb-3">

                                        <img id="preview-image"
                                             src="https://via.placeholder.com/200"
                                             width="200"
                                             class="border rounded">

                                    </div>

                                    <input type="file"
                                           name="image"
                                           id="image-input"
                                           class="form-control">

                                    @error('image')

                                        <div class="text-danger">
                                            {{ $message }}
                                        </div>

                                    @enderror

                                </div>

                            </div>

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>
                                        Status
                                    </label>

                                    <select name="status"
                                            class="form-control">

                                        <option value="active">
                                            Active
                                        </option>

                                        <option value="inactive">
                                            Inactive
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="card-footer text-right">

                        <button class="btn btn-primary"
                                type="submit">

                            Create Puzzle

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </section>

</div>

@endsection

@section('js')

<script>

document
    .getElementById('image-input')
    .addEventListener('change', function(e) {

        const file = e.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(event) {

                document
                    .getElementById('preview-image')
                    .src = event.target.result;

            }

            reader.readAsDataURL(file);

        }

    });

</script>

@endsection