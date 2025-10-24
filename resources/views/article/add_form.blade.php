@extends("template")
@section("title","Add Article")
@section("content")
    <form action="/article" method="POST">
        @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Title</label>
            <input type="text" class="form-control" id="exampleInputEmail1" name="title">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
