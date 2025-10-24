@extends("template")
@section("title","Edit Category")
@section("content")
    <form action="/category/save_edit" method="POST">
        @csrf
        <input type="hidden" name="id" value="{{ $category->id }}">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}">
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
@endsection
