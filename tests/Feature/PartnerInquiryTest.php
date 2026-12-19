<?php

namespace Tests\Feature;

use Tests\TestCase;

class PartnerInquiryTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_partner_forms_send_the_correct_details_to_whatsapp(): void
    {
        foreach (['supplier' => 'Supplier', 'agent' => 'Agent', 'workshop' => 'Gem workshop applicant'] as $type => $label) {
            $response = $this->post(route('partner.store'), ['type' => $type, 'name' => 'Sam Perera', 'email' => 'sam@example.com', 'phone' => '0771234567', 'address' => 'Galle, Sri Lanka', 'details' => 'Gemstone experience']);

            $response->assertRedirect();
            $location = $response->headers->get('Location');
            $this->assertStringStartsWith('https://wa.me/94766567710?text=', $location);
            $this->assertStringContainsString($label, urldecode($location));
            $this->assertStringContainsString('Sam Perera', urldecode($location));
            $this->assertStringContainsString('Galle, Sri Lanka', urldecode($location));
        }
    }

    public function test_partner_inquiries_require_valid_details_and_type(): void
    {
        $this->from(route('partner'))->post(route('partner.store'), ['type' => 'invalid', 'email' => 'invalid'])->assertRedirect(route('partner'))->assertSessionHasErrors(['type', 'name', 'email', 'phone', 'address']);
    }
}
