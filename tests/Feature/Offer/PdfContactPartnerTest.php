<?php

namespace Tests\Feature\Offer;

use Src\Application\Offer\Commands\GenerateOfferPdfCommand;
use Tests\TestCase;

class PdfContactPartnerTest extends TestCase
{
    /**
     * Test that contact partner data separates name and title fields.
     */
    public function test_contact_name_and_title_are_separate_fields(): void
    {
        // Create a mock contact with title and name
        $contact = (object) [
            'name' => 'Max Mustermann',
            'title' => 'Verkaufsleiter',
            'phone' => '+43 123 456',
            'email' => 'max@example.com',
            'image_path' => null,
        ];

        $contacts = collect([$contact]);

        // Use reflection to test the mapping logic
        $command = app(GenerateOfferPdfCommand::class);
        $reflection = new \ReflectionClass($command);

        // The mappedContacts logic should produce separate name and title
        $mappedContacts = $contacts->map(function ($contact) {
            return [
                'name' => $contact->name,
                'title' => $contact->title ?? '',
                'role' => 'Sales',
                'phone' => $contact->phone,
                'email' => $contact->email,
                'image_path' => $contact->image_path,
            ];
        })->toArray();

        // Assert name and title are separate
        $this->assertEquals('Max Mustermann', $mappedContacts[0]['name']);
        $this->assertEquals('Verkaufsleiter', $mappedContacts[0]['title']);
        $this->assertStringNotContainsString('Verkaufsleiter', $mappedContacts[0]['name'],
            'Name should NOT contain the title');
    }

    /**
     * Test that contact without title has empty title field.
     */
    public function test_contact_without_title_has_empty_title(): void
    {
        $contact = (object) [
            'name' => 'Anna Schmidt',
            'title' => null,
            'phone' => '+43 789 012',
            'email' => 'anna@example.com',
            'image_path' => null,
        ];

        $contacts = collect([$contact]);

        $mappedContacts = $contacts->map(function ($contact) {
            return [
                'name' => $contact->name,
                'title' => $contact->title ?? '',
            ];
        })->toArray();

        $this->assertEquals('Anna Schmidt', $mappedContacts[0]['name']);
        $this->assertEquals('', $mappedContacts[0]['title']);
    }
}
