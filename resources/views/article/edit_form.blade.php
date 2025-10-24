@extends("template")
@section("title","Add Post")
@section("content")
    <form action="/article/{{$article->id}}" method="POST">
        @csrf
        @method("PUT")
        <input type="hidden" value="{{$article->id}}" name="id">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Title</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="{{$article->title}}" name="title">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
@endsection
