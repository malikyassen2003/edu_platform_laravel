<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage courses', ['only' => ['index', 'create', 'store', 'edit', 'update', 'destroy', 'assignStudent']]);
    }

    public function index()
    {
        $courses = Course::where('teacher_id', Auth::id())->get(); // فلترة لدورات المعلم الحالي
        $students = User::where('role', 'student')->get();
        return view('courses.index', compact('courses', 'students'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description']);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $data['teacher_id'] = Auth::id();
        Course::create($data);

        return redirect()->route('courses.index')->with('success', 'تم إضافة الدورة بنجاح');
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('courses.index')->with('error', 'لا يمكنك تعديل دورة غير ملكك');
        }
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('courses.index')->with('error', 'لا يمكنك تعديل دورة غير ملكك');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'description']);
        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($data);

        return redirect()->route('courses.index')->with('success', 'تم تعديل الدورة بنجاح');
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('courses.index')->with('error', 'لا يمكنك حذف دورة غير ملكك');
        }
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->students()->detach(); // إزالة العلاقات مع الطلاب
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'تم حذف الدورة بنجاح');
    }

    public function assignStudent(Request $request, $courseId)
    {
        $course = Course::findOrFail($courseId);
        if ($course->teacher_id !== Auth::id()) {
            return redirect()->route('courses.index')->with('error', 'لا يمكنك تعيين طالب لدورة غير ملكك');
        }

        $request->validate([
            'student_id' => 'required|exists:users,id',
        ]);

        $studentId = $request->input('student_id');

        if ($course->students()->where('user_id', $studentId)->exists()) {
            return redirect()->back()->with('error', 'الطالب مسجل بالفعل في هذه الدورة');
        }

        $course->students()->attach($studentId);
        return redirect()->route('courses.index')->with('success', 'تم تعيين الطالب للدورة بنجاح');
    }
}