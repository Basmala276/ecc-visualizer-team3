@extends("template")
@section("title","Articles")
@section("content")
    <a href="/article/create" class="btn btn-success">Add New Article</a>

    <table class="table">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Title</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($articles as $k=>$v)
            <tr>
                <th scope="row">{{$v->id}}</th>
                <td>{{$v->title}}</td>
                <td>
                    <a href="article/{{$v->id}}/edit" class="btn btn-success">Edit</a>
                    <form action="/article/{{$v->id}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
