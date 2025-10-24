@extends("template")
@section("title","Add category")
@section("content")
    <form action="/category/save" method="POST">
        @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Name</label>
            <input type="text" class="form-control" id="exampleInputEmail1" name="name">
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
