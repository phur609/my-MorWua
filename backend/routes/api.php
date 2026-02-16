<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController; // ✅ นำเข้า Profile ให้เรียบร้อย

// ==========================================
// 1️⃣ กลุ่ม Auth (ระบบสมาชิก)
// ==========================================
Route::group(['prefix' => 'auth'], function () {
    
    // 🔓 Public (ไม่ต้อง Login ก็เข้าได้)
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    // 🔒 Protected (ต้องล็อกอิน)
    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::post('me', [AuthController::class, 'me']);
    });
});

// ==========================================
// 2️⃣ กลุ่ม Data ทั่วไป (ต้องล็อกอินทั้งหมด)
// ==========================================
Route::group(['middleware' => 'auth:api'], function () {

    // 👤 จัดการโปรไฟล์ส่วนตัว
    Route::put('profile', [ProfileController::class, 'update']);

    // 🐮 ทะเบียนสัตว์ (Animal)
    Route::get('animals', [AnimalController::class, 'index']); // ดูทั้งหมด
    Route::post('animals', [AnimalController::class, 'store']); // เพิ่มใหม่
    Route::get('animals/{id}', [AnimalController::class, 'show']); // ดูรายตัว
    Route::put('animals/{id}', [AnimalController::class, 'update']); // แก้ไขข้อมูล
    Route::delete('animals/{id}', [AnimalController::class, 'destroy']); // ลบข้อมูล

    // 🚑 ระบบแจ้งป่วย (เกษตรกร)
    Route::post('cases', [CaseController::class, 'store']); // แจ้งป่วย
    Route::get('my-cases', [CaseController::class, 'myCases']); // ดูประวัติ

    // 🩺 ระบบสัตวแพทย์ (Vet)
    Route::get('vet/pending-cases', [CaseController::class, 'getPendingCases']); // ดูงานรอรับ
    Route::get('vet/my-tasks', [CaseController::class, 'getMyTasks']); // ดูงานที่กำลังทำ
    Route::get('vet/history', [CaseController::class, 'getVetHistory']); // ดูประวัติ
    Route::post('vet/accept/{id}', [CaseController::class, 'acceptCase']); // กดรับงาน
    Route::post('vet/finish/{id}', [CaseController::class, 'finishCase']); // บันทึกผลรักษาและปิดงาน

    // 👑 ระบบผู้ดูแลระบบ (Admin)
    Route::get('admin/stats', [AdminController::class, 'getStats']); // ดึงสถิติ Dashboard
    Route::get('admin/users', [AdminController::class, 'getUsers']); // ดูสมาชิกทั้งหมด
    Route::post('admin/users/vet', [AdminController::class, 'createVet']); // เพิ่มสัตวแพทย์
    Route::put('admin/users/{id}', [AdminController::class, 'updateUser']); // แก้ไขข้อมูลสมาชิก
    Route::delete('admin/users/{id}', [AdminController::class, 'deleteUser']); // ลบสมาชิก
    Route::get('/admin/animals', [\App\Http\Controllers\AdminController::class, 'getAllAnimals']);
    Route::get('/admin/export/cases', [\App\Http\Controllers\AdminController::class, 'exportCases']);
    Route::get('/admin/export/animals', [\App\Http\Controllers\AdminController::class, 'exportAnimals']);
Route::get('/admin/cases', [\App\Http\Controllers\AdminController::class, 'getAllCases']);


});