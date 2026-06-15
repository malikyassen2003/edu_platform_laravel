<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:manage students', ['only' => ['index', 'getStudents']]);
    }

    public function index()
    {
        $students = User::where('role', 'student')->get(); // استرجاع الطلاب من جدول users
        return view('students.index', compact('students'));
    }

    public function getStudents()
    {
        $students = User::where('role', 'student')->get(); // استرجاع الطلاب لـ AJAX
        return response()->json($students);
    }
}