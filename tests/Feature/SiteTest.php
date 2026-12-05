<?php
namespace Tests\Feature;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class SiteTest extends TestCase { use RefreshDatabase; public function test_all_site_pages_render(): void { foreach(['/','/about','/services','/strength','/projects','/contact'] as $url) { $this->get($url)->assertOk(); } } public function test_contact_form_validates_and_saves_enquiry(): void { $this->from('/contact')->post('/contact',['name'=>'A Person','phone'=>'+91 98765 43210','service'=>'Split / window AC','message'=>'Please call me','website'=>''])->assertRedirect('/contact')->assertSessionHasNoErrors()->assertSessionHas('success'); $this->assertDatabaseHas('enquiries',['name'=>'A Person','phone'=>'+91 98765 43210']); } public function test_contact_form_requires_valid_fields(): void { $this->from('/contact')->post('/contact',['name'=>'','phone'=>'bad','service'=>'','message'=>''])->assertRedirect('/contact')->assertSessionHasErrors(['name','phone','service','message']); } }
