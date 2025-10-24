@extends("template")
@section("title","Delete Category")
@section("content")
    <form action="/category/delete_form/{{ $category->id }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>
@endsection
