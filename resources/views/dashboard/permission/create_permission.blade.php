@extends('layouts.dashboardapp')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="clearfix">
                <div class="pull-left">
                    <h4 class="text-blue h4">Add/Edit Permission</h4>
                </div>

                <form action="{{ route('permissions.storePermission', ['client' => $client]) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <select class="form-control" id="post" name="post">
                            <option value="">-Select Post-</option>
                            @foreach (config('constants.POST') as $post)
                                <option value="{{ $post['value'] }}">{{ $post['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Web Permissions Table --}}
                    <h4>Web Permissions</h4>
                    <table class="table table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Main Menu</th>
                                <th>Sub Menu</th>
                                <th>
                                    <input type="checkbox" id="checkAll"> <strong>Check All</strong>
                                </th>
                            </tr>
                        </thead>
                      <tbody>
                        @foreach ($web_menu as $mainMenu => $menus)
                            <tr class="table-primary">
                                <td rowspan="{{ count($menus) }}" class="fw-bold text-uppercase align-middle">
                                    {{ $mainMenu }}
                                </td>
                                @foreach ($menus as $index => $menu)
                                    @if ($index == 0)
                                        <td>{{ $menu->sub_menu }}</td>
                                        <td class="text-center">
                                            <input type="checkbox" class="permission-checkbox"
                                                name="permissions[{{ $menu->slug }}]" value="1"
                                                data-slug="{{ $menu->slug }}">
                                        </td>
                                    </tr>
                                    @else
                                    <tr>
                                        <td>{{ $menu->sub_menu }}</td>
                                        <td class="text-center">
                                            <input type="checkbox" class="permission-checkbox"
                                                name="permissions[{{ $menu->slug }}]" value="1"
                                                data-slug="{{ $menu->slug }}">
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                        @endforeach
                    </tbody>

                    </table>

                    <button type="submit" class="btn btn-primary mt-3">Save Permissions</button>
                </form>
            </div>
        </div>
    </div>

    {{-- jQuery AJAX for dynamic checkbox selection --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Check all functionality
            $('#checkAll').change(function() {
                $('.permission-checkbox').prop('checked', $(this).prop('checked'));
            });

            // Uncheck "Check All" if any individual checkbox is unchecked
            $('.permission-checkbox').change(function() {
                if ($('.permission-checkbox:checked').length === $('.permission-checkbox').length) {
                    $('#checkAll').prop('checked', true);
                } else {
                    $('#checkAll').prop('checked', false);
                }
            });

            // Fetch permissions on post change
            $('#post').change(function() {
                var post = $(this).val();
                var client = "{{ $client }}"; // Assuming $client is passed to the view
                var url = "{{ route('fetchpermissions', ['client' => $client, 'post' => '__POST__']) }}".replace('__POST__', post);

                if (post) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        success: function(response) {
                            // Reset all checkboxes
                            $(".permission-checkbox").prop('checked', false);
                            $('#checkAll').prop('checked', false);

                            // Loop through returned permissions and check the boxes
                            $.each(response, function(slug, status) {
                                if (status == 1) {
                                    $("input[data-slug='" + slug + "']").prop('checked', true);
                                }
                            });

                            // Check if all checkboxes are checked, then check "Check All"
                            if ($('.permission-checkbox:checked').length === $('.permission-checkbox').length) {
                                $('#checkAll').prop('checked', true);
                            }
                        }
                    });
                } else {
                    // If no post is selected, uncheck all checkboxes
                    $(".permission-checkbox").prop('checked', false);
                    $('#checkAll').prop('checked', false);
                }
            });
        });
    </script>
@endsection
