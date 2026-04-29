@extends('layouts.dashboardapp')


@section('content')
@php
  $selectedCategory = session('selectedCategory') ?? null;
@endphp
    <div class="row">

        <div class="col-md-12">


            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Add Inventory Category</h4>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
             @endif
            <form method="POST" action="{{ url("{$client}/addInventoryCategory") }}">
                @csrf

                <!----------------------School Info ------------------------------->
                <div class="clearfix">
                    <div class="pull-left">
                        @if (request('msg'))
                            <h6 class="text-green h6">
                                {{ 'New Inventory Category saved successfully.' }}
                            </h6>
                        @endif
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-5 col-sm-12">
                        <div class="form-group">
                            <label>Category Name</label>
                            <input type="text" value="{{ $selectedCategory ? $selectedCategory->category_name : '' }}" name="category_name" value="" required
                                class="form-control">
                            <input type="hidden" value="{{ $selectedCategory ? $selectedCategory->slug : '' }}" name="slug" value="" required
                                class="form-control">
                        </div>
                    </div>

                    <div class="col-md-5 col-sm-12">
                        <div class="form-group">
                            <label>Description</label>
                            <input type="text" name="description" class="form-control" value="{{ $selectedCategory ? $selectedCategory->description : '' }}">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-12">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary mt-4">Add Category</button>

                        </div>
                    </div>
                </div>

            </form>


            <table class="table" id="prinAlltableContent">
                <thead>
                    <tr>
                        <th>Sr. No</th>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @php $index = 1 @endphp
                    @foreach($categories as $category)
                        <tr>
                            <td>{{ $index++ }}</td>
                            <td>{{ $category->category_name }}</td>
                            <td>{{ $category->description }}</td>
                            <td>
                                <a href="{{ route('editInventoryCategory', ['id' => $category->id, 'client' => $client]) }}">
                                    <i class="icon-copy fa fa-edit" aria-hidden="true"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>

    <script>
        function printAll() {
            // Clone the modal body content
            var printableContent = document.getElementById('prinAlltableContent').cloneNode(true);

            // Create a new window and append the cloned content
            var printWindow = window.open('', '_blank');
            printWindow.document.body.appendChild(printableContent);

            // Trigger the print functionality
            printWindow.print();
        }
    </script>
@endsection
