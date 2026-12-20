<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class OrderWithoutPaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_confirmation_does_not_require_a_payment_method(): void
    {
        Notification::fake();
        Bus::fake();

        $this->assertFalse(Schema::hasColumn('wallets', 'pay_method'));
        $this->assertFalse(Schema::hasColumn('orders', 'pay_method'));

        $user = User::create([
            'name' => 'Customer',
            'phone' => '0999000000',
            'password' => 'password123',
            'location' => 'Damascus',
            'role' => 'customer',
        ]);
        $wallet = $user->wallet()->create(['balance' => 100]);
        $cart = $user->cart()->create();
        $book = Book::create([
            'title' => 'Example',
            'author' => 'Author',
            'description' => 'Description',
            'price' => 20,
            'quantity' => 5,
        ]);
        $cart->books()->attach($book->id, [
            'quantity' => 2,
            'return_date' => today()->addDays(7)->toDateString(),
        ]);

        $response = $this->actingAs($user)->postJson('/api/confirmOrder', []);

        $response->assertOk()->assertJsonPath('payment_status', 'pending');
        $this->assertArrayNotHasKey('pay_method', $response->json());
        $this->assertEquals(100, $wallet->fresh()->balance);
        $this->assertDatabaseCount('orders', 1);
    }

}
