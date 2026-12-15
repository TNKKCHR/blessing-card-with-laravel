<?php

namespace Tests\Feature;

use Tests\TestCase;

class BlessingCardTest extends TestCase
{
    // ทดสอบว่าหน้าแรกเปิดได้ แสดงแบบฟอร์มครบ และมีลิงก์ไปยังไฟล์ CSS
    public function test_the_blessing_form_is_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Send a little')
            ->assertSee('href="'.asset('css/app.css').'"', false)
            ->assertSee('name="to"', false)
            ->assertSee('name="from"', false)
            ->assertSee('name="wish"', false);
    }

    // จำลองการส่งแบบฟอร์ม แล้วตรวจว่าข้อมูลถูกเก็บและแสดงบนการ์ด
    public function test_a_blessing_can_be_created_and_viewed_on_the_card(): void
    {
        $this->post('/card', [
            'to' => 'Avery',
            'from' => 'Sam',
            'wish' => 'May every day bring you joy.',
        ])
            ->assertRedirect('/card')
            ->assertSessionHas('blessing', [
                'to' => 'Avery',
                'from' => 'Sam',
                'wish' => 'May every day bring you joy.',
            ]);

        $this->get('/card')
            ->assertOk()
            ->assertSee('Avery')
            ->assertSee('Sam')
            ->assertSee('May every day bring you joy.');
    }

    // ตรวจว่าข้อความที่อาจเป็นโค้ด HTML ถูกแสดงเป็นข้อความ ไม่ถูกรันเป็นโค้ด
    public function test_blessing_text_is_escaped_on_the_card(): void
    {
        $this->withSession([
            'blessing' => [
                'to' => '<script>alert(1)</script>',
                'from' => 'Sam',
                'wish' => 'Stay wonderful.',
            ],
        ])
            ->get('/card')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    // ตรวจว่าหากยังไม่มีการ์ดหรือเว้นช่องจำเป็นไว้ ระบบจะนำกลับไปแก้แบบฟอร์ม
    public function test_the_card_requires_a_blessing_and_the_form_requires_all_fields(): void
    {
        $this->get('/card')->assertRedirect('/');

        $this->from('/')
            ->post('/card', ['to' => '', 'from' => '', 'wish' => ''])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['to', 'from', 'wish']);
    }
}
