@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm" style="background-color: #F7FAFC;">
                <div class="card-header bg-purple text-white" style="background-color: #6B46C1;">
                    <h2 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i> لوحة تحكم المعلم</h2>
                </div>
                <div class="card-body">
                    <p class="lead text-muted">مرحبًا، {{ Auth::user()->first_name . ' ' . Auth::user()->last_name }}! هنا يمكنك إدارة الدورات، الطلاب، والدردشة.</p>

                    @if (Auth::user()->hasRole('teacher'))
                        <div class="row mt-4">
                            <div class="col-md-8 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="fas fa-book-open me-2"></i>إدارة الدورات
                                        </h5>
                                        <p class="card-text">إنشاء وتعديل الدورات، إضافة محتوى تعليمي</p>
                                        <a href="{{ route('courses.create') }}" class="btn btn-purple mb-3">إضافة دورة جديدة</a>

                                        <!-- قسم الدورات الحالية -->
                                        <h4 class="text-dark mt-4">الدورات الحالية</h4>
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover">
                                                <thead class="bg-dark-blue text-white" style="background-color: #2D3748;">
                                                    <tr>
                                                        <th>الصورة</th>
                                                        <th>العنوان</th>
                                                        <th>المعلم</th>
                                                        <th>التاريخ</th>
                                                        <th>الإجراءات</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse ($courses as $course)
                                                        <tr>
                                                            <td>
                                                                @if ($course->image)
                                                                    <img src="{{ Storage::url($course->image) }}" alt="Course Image" style="max-width: 80px; max-height: 60px; object-fit: cover; border-radius: 5px;">
                                                                @else
                                                                    <span class="text-muted">بدون صورة</span>
                                                                @endif
                                                            </td>
                                                            <td>{{ $course->name ?? 'بدون عنوان' }}</td>
                                                            <td>{{ $course->teacher->first_name . ' ' . $course->teacher->last_name ?? 'بدون معلم' }}</td>
                                                            <td>{{ $course->created_at->format('Y-m-d') ?? 'بدون تاريخ' }}</td>
                                                            <td>
                                                                <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-purple btn-sm me-1">تعديل</a>
                                                                <form action="{{ route('courses.destroy', $course->id) }}" method="POST" style="display: inline; margin-right: 5px;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                                                </form>
                                                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#assignModal{{ $course->id }}">تعيين طالب</button>
                                                                <!-- Modal لتعيين الطالب موجود كما هو -->
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center">لا توجد دورات حاليًا.</td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <div class="card border-success h-100">
                                            <div class="card-body d-flex flex-column">
                                                <h5 class="card-title text-success">
                                                    <i class="fas fa-users me-2"></i>إدارة الطلاب
                                                </h5>
                                                <p class="card-text flex-grow-1">إضافة وتعديل بيانات الطلاب</p>
                                                <button id="loadStudents" class="btn btn-outline-success mt-auto">عرض الطلاب</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <div class="card border-warning h-100">
                                            <div class="card-body d-flex flex-column">
                                                <h5 class="card-title text-warning">
                                                    <i class="fas fa-comments me-2"></i>الدردشة
                                                </h5>
                                                <p class="card-text flex-grow-1">التواصل مع الطلاب والمناقشات الجماعية</p>
                                                <a href="{{ route('chat.index') }}" class="btn btn-outline-warning mt-auto">الدردشة الحية</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- جدول الطلاب -->
                                <div id="studentsTable" class="mt-3" style="display: none;">
                                    <div class="card border-info">
                                        <div class="card-body">
                                            <h5 class="card-title text-info">قائمة الطلاب</h5>
                                            <div class="table-responsive">
                                                <table class="table table-striped table-hover">
                                                    <thead class="bg-info text-white">
                                                        <tr>
                                                            <th>الاسم</th>
                                                            <th>الكورس</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="studentsBody">
                                                        <!-- سيتعرض هنا عبر AJAX -->
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const loadStudentsBtn = document.getElementById('loadStudents');
        const studentsTable = document.getElementById('studentsTable');
        const studentsBody = document.getElementById('studentsBody');

        loadStudentsBtn.addEventListener('click', function() {
            axios.get('/students/get')
                .then(response => {
                    studentsBody.innerHTML = ''; // مسح المحتوى السابق
                    response.data.forEach(student => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${student.name || 'بدون اسم'}</td>
                            <td>${student.course ? student.course.name : 'بدون كورس'}</td>
                        `;
                        studentsBody.appendChild(row);
                    });
                    studentsTable.style.display = 'block'; // عرض الجدول
                })
                .catch(error => {
                    console.error('خطأ في جلب الطلاب:', error);
                });
        });
    });
</script>
@endsection