<?php

namespace Tests\Feature;

use App\Enums\ProjectTypesEnum;
use App\Mail\EnquiryReceived;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class EnquiryFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_contact_page_lists_every_project_type(): void
    {
        $this->get(route('contact.us'))
            ->assertOk()
            ->assertSeeInOrder([
                'value="House"',
                'value="Renovation"',
                'value="Office"',
                'value="Shop or Restaurant"',
                'value="Other"',
            ], false);
    }

    #[TestWith(['House', ProjectTypesEnum::House])]
    #[TestWith(['Renovation', ProjectTypesEnum::Renovation])]
    #[TestWith(['Office', ProjectTypesEnum::Office])]
    #[TestWith(['Shop or Restaurant', ProjectTypesEnum::ShopOrRestaurant])]
    #[TestWith(['Other', ProjectTypesEnum::Other])]
    public function test_an_enquiry_is_saved_and_emailed_for_each_project_type(string $submittedType, ProjectTypesEnum $savedType): void
    {
        Mail::fake();

        $this->post(route('contact.us.store'), $this->enquiryData(['project_type' => $submittedType]))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $this->assertSame($savedType, Enquiry::sole()->project_type);

        Mail::assertSent(EnquiryReceived::class, function (EnquiryReceived $mail) use ($submittedType): bool {
            return str_contains($mail->render(), '<td>'.$submittedType.'</td>');
        });
    }

    public function test_an_unknown_project_type_is_rejected(): void
    {
        Mail::fake();

        $this->post(route('contact.us.store'), $this->enquiryData(['project_type' => 'Golden Visa']))
            ->assertSessionHasErrors('project_type');

        $this->assertDatabaseEmpty('enquiries');
        Mail::assertNothingSent();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string|int>
     */
    private function enquiryData(array $overrides = []): array
    {
        return [
            'form_started_at' => time() - 10,
            'name' => 'Test Visitor',
            'phone' => '+92 300 0000000',
            'project_type' => 'House',
            'place' => 'Islamabad',
            'agreement' => '1',
            ...$overrides,
        ];
    }
}
