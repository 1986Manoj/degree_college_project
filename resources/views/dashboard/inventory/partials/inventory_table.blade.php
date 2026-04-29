<table class="table hover data-table-export nowrap" data-order='[[0, "desc"]]' data-page-length="10">
    <thead>
        <tr>
            <th>ID</th>
            <th>Item Name</th>
            <th>Category Name</th>
            <th>Min Stock</th>
            <th>Edit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>{{ $item->id }}</td>
            <td>{{ $item->item_name }}</td>
            <td>{{ $item->category->category_name }}</td>
            <td>{{ $item->min_stock }} {{ $item->unit }}</td>
            <td>
                <a href="javascript:void(0);" onclick="editItem({{ $item->id }})">
                    <i class="icon-copy fa fa-edit" aria-hidden="true"></i> Edit
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
