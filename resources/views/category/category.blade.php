@extends("template")
@section("title","categories")
@section("content")

<a href='/category/add_form' class='btn btn-success mb-3'>Add New Category</a>

<table class="table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Name</th>
            <th scope="col">User Name</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($categories as $k => $v)
        <tr>
            <th scope="row">{{ $v->id }}</th>
            <td>{{ $v->name }}</td>
            <td>{{ $v->user_name }}</td>
            <td>
                <!-- Edit link -->
                <a href="/category/edit_form/{{ $v->id }}" class="btn btn-success">Edit</a>

                <!-- Delete form -->
                <form action="/category/delete_form/{{ $v->id }}" method="POST" style="display:inline-block;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection
