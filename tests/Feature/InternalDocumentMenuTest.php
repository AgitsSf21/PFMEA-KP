<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class InternalDocumentMenuTest extends TestCase
{
    use DatabaseTransactions;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::first() ?? User::factory()->create();
    }

    /** @test */
    public function authenticated_user_can_access_sop_page()
    {
        $response = $this->actingAs($this->user)->get(route('internal-doc.sop.index'));
        $response->assertStatus(200);
        $response->assertSee('SOP');
    }

    /** @test */
    public function authenticated_user_can_access_ik_page()
    {
        $response = $this->actingAs($this->user)->get(route('internal-doc.ik.index'));
        $response->assertStatus(200);
        $response->assertSee('IK');
    }

    /** @test */
    public function authenticated_user_can_access_form_page()
    {
        $response = $this->actingAs($this->user)->get(route('internal-doc.form.index'));
        $response->assertStatus(200);
        $response->assertSee('FORM');
    }

    /** @test */
    public function guest_cannot_access_internal_document_pages()
    {
        $this->get(route('internal-doc.sop.index'))->assertRedirect(route('login.show'));
        $this->get(route('internal-doc.ik.index'))->assertRedirect(route('login.show'));
        $this->get(route('internal-doc.form.index'))->assertRedirect(route('login.show'));
    }

    /** @test */
    public function sidebar_renders_internal_document_menu_and_submenus()
    {
        $response = $this->actingAs($this->user)->get(route('home.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Internal Document');
        $response->assertSee(route('internal-doc.sop.index'));
        $response->assertSee(route('internal-doc.ik.index'));
        $response->assertSee(route('internal-doc.form.index'));
    }
}
