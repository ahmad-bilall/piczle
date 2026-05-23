@extends('layout.dashboard-layout')

@section('css')

<link rel="stylesheet" href="{{asset('assets/bundles/datatables/datatables.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css')}}">

@endsection

@section('content')

<x-delete-modal id="deleteModal" name-id="name" form-id="deleteForm" title="Deleted" />

<div class="main-content">

    <section class="section">

        <!-- SAME AS CATEGORY -->
        <div class="d-flex justify-content-end pb-3">

            <a href="{{ route('puzzle.create') }}"
               class="btn btn-primary text-white">

                + Add New

            </a>

        </div>

        <div class="section-body">

            <x-sweet-alert />

            <div class="card">

                <div class="card-header">
                    <h4>Puzzle List</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-striped" id="table-1">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Status</th>
                                    <th>Pieces</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($puzzles as $data)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <img src="{{ asset($data->image) }}"
                                             width="100">
                                    </td>

                                    <td>{{ $data->title }}</td>

                                    <td>

                                        @if($data->status == 'active')

                                            <span class="badge badge-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $data->pieces->count() }}
                                    </td>

                                    <td>

                                        <!-- VIEW -->
                                        <a href="{{ route('puzzle.show', $data->id) }}"
                                           class="btn btn-sm btn-info">

                                            View

                                        </a>

                                        <!-- STATUS (SAME STYLE AS CATEGORY BUTTON) -->
                                        <a href="{{ route('puzzle.status', $data->id) }}"
                                           class="btn btn-sm btn-warning">

                                            @if($data->status == 'active')
                                                Deactivate
                                            @else
                                                Activate
                                            @endif

                                        </a>

                                        <!-- EDIT -->
                                        <a href="{{ route('puzzle.edit', $data->id) }}"
                                           class="btn btn-sm btn-primary">

                                            Edit

                                        </a>

                                        <!-- DELETE -->
                                        <form id="deleteForm-{{ $data->id }}"
                                              action="{{ route('puzzle.destroy', $data->id) }}"
                                              method="POST"
                                              style="display:inline-block;">

                                            @csrf
                                            @method('DELETE')

                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="confirmDelete('deleteForm-{{ $data->id }}', '{{ $data->title }}')">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No Puzzle Found
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

@endsection

@section('js')

<script src="{{asset('assets/bundles/datatables/datatables.min.js')}}"></script>
<script src="{{asset('assets/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{asset('assets/js/page/datatables.js')}}"></script>

<script>
function confirmDelete(formId, itemName) {

    Swal.fire({
        title: `Delete ${itemName}?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {

        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }

    });
}
</script>

@endsection