@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm" style="background-color: #F7FAFC;">
                <div class="card-header bg-purple text-white">
                    <h2 class="mb-0"><i class="fas fa-edit"></i> تعديل الدورة</h2>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form action="{{ route('courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">العنوان</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $course->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">الوصف</label>
                            <textarea class="form-control" id="description" name="description" required>{{ old('description', $course->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">صورة الكورس</label>
                            <input type="file" class="form-control" id="image" name="image">
                            @if ($course->image)
                                <img src="{{ $course->image_url }}" alt="Course Image" style="max-width: 200px; margin-top: 10px;">
                            @endif
                        </div>
                        <button type="submit" class="btn btn-purple">حفظ</button>
                        <a href="{{ route('courses.index') }}" class="btn btn-dark-blue mt-2">العودة</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection