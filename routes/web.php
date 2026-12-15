<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// เมื่อเปิดหน้าแรก ให้แสดงแบบฟอร์มสำหรับเขียนคำอวยพร
Route::view('/', 'blessings.create')->name('blessings.create');

// รับข้อมูลที่ผู้ใช้ส่งมาจากแบบฟอร์ม แล้วตรวจสอบก่อนนำไปใช้
Route::post('/card', function (Request $request) {
    $blessing = $request->validate([
        // ต้องกรอกชื่อผู้รับและชื่อผู้ส่ง โดยแต่ละชื่อยาวได้ไม่เกิน 80 ตัวอักษร
        'to' => ['required', 'string', 'max:80'],
        'from' => ['required', 'string', 'max:80'],
        // ต้องเขียนคำอวยพร และจำกัดความยาวไว้ที่ 600 ตัวอักษร
        'wish' => ['required', 'string', 'max:600'],
    ]);

    // เก็บข้อมูลไว้ใน session เพื่อให้หน้า /card นำไปแสดงต่อได้
    $request->session()->put('blessing', $blessing);

    // ส่งผู้ใช้ไปยังหน้าแสดงการ์ด หลังบันทึกข้อมูลชั่วคราวเรียบร้อย
    return redirect()->route('blessings.show');
})->name('blessings.store');

// เปิดหน้า /card และดึงคำอวยพรที่เก็บไว้ใน session มาแสดง
Route::get('/card', function (Request $request) {
    $blessing = $request->session()->get('blessing');

    // ถ้ายังไม่มีข้อมูล เช่น เปิด /card โดยไม่กรอกแบบฟอร์ม ให้กลับไปหน้าแรก
    if (! $blessing) {
        return redirect()->route('blessings.create');
    }

    // ส่งข้อมูลคำอวยพรให้ไฟล์หน้าแสดงการ์ด
    return view('blessings.show', ['blessing' => $blessing]);
})->name('blessings.show');
