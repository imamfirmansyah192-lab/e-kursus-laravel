<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberCourseController;

use App\Models\User;
use App\Models\Course;
use App\Models\Mentor;

Route::get('/', [LandingController::class, 'index']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register-proses', [AuthController::class, 'registerProses']);

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login-proses', [AuthController::class, 'loginProses']);
Route::get('/logout', [AuthController::class, 'logout']);

//admin
Route::get('/admin', [AdminController::class, 'dashboard']);
//mentor di admin
Route::get('/mentor', [MentorController::class, 'index']);
Route::post('/mentor/store', [MentorController::class, 'store']);
Route::get('/mentor/edit/{id}', [MentorController::class, 'edit']);
Route::post('/mentor/update/{id}', [MentorController::class, 'update']);
Route::get('/mentor/delete/{id}', [MentorController::class, 'delete']);
//kursus di admin
Route::get('/course', [CourseController::class, 'index']);
Route::post('/course/store', [CourseController::class, 'store']);
Route::get('/course/delete/{id}', [CourseController::class, 'delete']);
//anggota di admin
Route::get('/anggota', [AnggotaController::class, 'index']);
Route::post('/anggota/store', [AnggotaController::class, 'store']);
Route::get('/anggota/edit/{id}', [AnggotaController::class, 'edit']);
Route::post('/anggota/update/{id}', [AnggotaController::class, 'update']);
Route::get('/anggota/delete/{id}', [AnggotaController::class, 'delete']);

//halaman anggota
Route::get('/member', [MemberController::class, 'dashboard']);

Route::get('/member/course', [MemberCourseController::class, 'index']);
Route::post('/member/course/{id}', [MemberCourseController::class, 'store']);
Route::get('/member/mycourse', [MemberCourseController::class, 'myCourse']);

Route::get('/member/course/delete/{id}', [MemberCourseController::class,'delete']);