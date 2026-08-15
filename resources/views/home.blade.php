@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @php
                        $unreadNotifications = Auth::check() ? (Auth::user()->unreadNotifications ?? collect())->count() : 0;
                    @endphp

                    @if ($unreadNotifications > 0)
                        <div class="alert alert-info">
                            لديك {{ $unreadNotifications }} إشعار جديد! <a href="#" class="btn btn-sm btn-primary">عرض الإشعارات</a>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-8">
                            @if (Auth::check())
                                <h4> Hi, {{ Auth::user()->first_name . ' ' . (Auth::user()->last_name ?? '') ?: 'User' }}!</h4>
                                <p class="lead">Email : {{ Auth::user()->email ?? 'N/A' }}</p>
                                
                                @if(Auth::user()->hasRole('teacher'))
                                    <div class="alert alert-warning">
                                        <i class="fas fa-chalkboard-teacher me-2"></i>
                                        <strong>دورك: معلم</strong>
                                        <br>
                                        يمكنك إدارة الدورات والطلاب
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="fas fa-user-graduate me-2"></i>
                                        <strong>دورك: طالب</strong>
                                        <br>
                                        يمكنك التسجيل في الدورات والمشاركة في الدردشة
                                    </div>
                                @endif

                                @if(Auth::user()->gender)
                                    <p><strong>Gender:</strong> {{ Auth::user()->gender == 'male' ? 'Male' : 'Female' }}</p>
                                @endif

                                @if(Auth::user()->birthdate)
                                    <p><strong>Date Of Birth :</strong> {{ Auth::user()->birthdate->format('Y-m-d') }}</p>
                                @endif

                                @if(Auth::user()->hobbies && count(Auth::user()->hobbies ?? []) > 0)
                                    <div class="mt-3">
                                        <h6>Your Interests :</h6>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach(Auth::user()->hobbies ?? [] as $hobby)
                                                <span class="badge bg-secondary">{{ $hobby ?? 'N/A' }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @else
                                <p>لم يتم تسجيل الدخول.</p>
                            @endif
                        </div>
                        @if (Auth::check() && Auth::user()->hasRole('teacher'))
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="fas fa-book me-2"></i>إدارة الدورات
                                        </h5>
                                        <p class="card-text">أضف، عدل، أو احذف الدورات الخاصة بك</p>
                                        <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">إدارة الدورات</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <h5 class="card-title text-success">
                                            <i class="fas fa-users me-2"></i>إدارة الطلاب
                                        </h5>
                                        <p class="card-text">عرض وإدارة قائمة الطلاب</p>
                                        <a href="{{ route('students.index') }}" class="btn btn-outline-success">إدارة الطلاب</a>
                                    </div>
                                </div>
                            </div>
                        @elseif (Auth::check())
                            <div class="col-md-6 mb-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h5 class="card-title text-info">
                                            <i class="fas fa-book-open me-2"></i>دوراتي
                                        </h5>
                                        <p class="card-text">عرض الدورات المسجّل فيها، المواد الدراسية</p>
                                        <a href="{{ route('courses.index') }}" class="btn btn-outline-info">عرض الدورات</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="col-md-6 mb-3">
                            <div class="card border-warning">
                                <div class="card-body">
                                    <h5 class="card-title text-warning">
                                        <i class="fas fa-comments me-2"></i>الدردشة
                                    </h5>
                                    <p class="card-text">التواصل مع المدرسين أو الطلاب</p>
                                    <a href="{{ route('chat.index', Auth::check() && Auth::user()->hasRole('teacher') ? (User::where('role', 'student')->first()->id ?? 1) : (User::where('role', 'teacher')->first()->id ?? 1)) }}" class="btn btn-outline-warning">الدردشة الحية</a>
                                </div>
                            </div>
                        </div>
                        @if (Auth::check())
                            <div class="col-md-6 mb-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary">
                                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل الخروج
                                        </h5>
                                        <p class="card-text">قم بتسجيل الخروج من حسابك</p>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-primary">تسجيل الخروج</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection